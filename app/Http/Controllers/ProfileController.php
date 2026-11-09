<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{

    public function show(Request $request)
    {
        return view('profile.show', ['user' => $request->user()]);
    }


    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['required', 'regex:/^(\+8801|01)[3-9]\d{8}$/',
                          Rule::unique('users', 'phone')->ignore($user->id)],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $user->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }


    public function pinForm()
    {
        return view('profile.pin');
    }


    public function updatePin(Request $request)
    {
        $data = $request->validate([
            'current_pin' => ['required', 'digits_between:4,6'],
            'new_pin'     => ['required', 'digits_between:4,6', 'confirmed', 'different:current_pin'],
        ]);

        $user = $request->user();

        if (!Hash::check($data['current_pin'], $user->transaction_pin)) {
            return back()->withErrors(['current_pin' => 'Current PIN is incorrect.']);
        }

        $user->update(['transaction_pin' => Hash::make($data['new_pin'])]);

        return redirect()->route('profile.show')->with('success', 'Transaction PIN changed.');
    }
}