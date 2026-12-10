<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Http\Request;

class BeneficiaryController extends Controller
{
    public function index(Request $request)
    {
        $beneficiaries = Beneficiary::with('receiver')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('beneficiaries.index', compact('beneficiaries'));
    }

    public function create()
    {
        return view('beneficiaries.create');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'phone'    => ['required', 'regex:/^(\+8801|01)[3-9]\d{8}$/'],
            'nickname' => ['required', 'string', 'max:50'],
        ]);

        $local = preg_replace('/^\+88/', '', $data['phone']);

        $receiver = User::whereIn('phone', [$local, '+88' . $local])
            ->where('role', 'customer')
            ->first();

        if (!$receiver) {
            return back()->withErrors(['phone' => 'No registered customer has this phone number.'])->withInput();
        }

        if ($receiver->id === $user->id) {
            return back()->withErrors(['phone' => 'You cannot add yourself as a beneficiary.'])->withInput();
        }

        $exists = Beneficiary::where('user_id', $user->id)
            ->where('beneficiary_user_id', $receiver->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['phone' => 'This beneficiary is already saved.'])->withInput();
        }

        Beneficiary::create([
            'user_id'             => $user->id,
            'beneficiary_user_id' => $receiver->id,
            'nickname'            => $data['nickname'],
        ]);

        return redirect()->route('beneficiaries.index')->with('success', 'Beneficiary saved.');
    }

    public function edit(Request $request, Beneficiary $beneficiary)
    {
        abort_unless($beneficiary->user_id === $request->user()->id, 403);

        return view('beneficiaries.edit', compact('beneficiary'));
    }

    public function update(Request $request, Beneficiary $beneficiary)
    {
        abort_unless($beneficiary->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'nickname' => ['required', 'string', 'max:50'],
        ]);

        $beneficiary->update($data);

        return redirect()->route('beneficiaries.index')->with('success', 'Beneficiary updated.');
    }

    public function destroy(Request $request, Beneficiary $beneficiary)
    {
        abort_unless($beneficiary->user_id === $request->user()->id, 403);

        $beneficiary->delete();

        return redirect()->route('beneficiaries.index')->with('success', 'Beneficiary deleted.');
    }
}