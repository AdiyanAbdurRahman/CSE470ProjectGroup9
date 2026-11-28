<?php

namespace App\Http\Controllers;

use App\Models\Biller;
use App\Models\RecurringBill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RecurringBillController extends Controller
{
    public function index(Request $request)
    {
        $bills = RecurringBill::where('user_id', $request->user()->id)
            ->with('biller')
            ->latest()
            ->get();

        $billers = Biller::all();

        return view('recurring.index', [
            'bills' => $bills,
            'billers' => $billers,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'biller_id' => 'required|exists:billers,id',
            'reference_number' => 'required|string|max:50',
            'next_due_date' => 'required|date|after_or_equal:today',
            'pin' => 'required|string',
        ]);

        $user = $request->user();

        if (!$user->transaction_pin || !Hash::check($request->pin, $user->transaction_pin)) {
            return redirect()
                ->route('recurring.index')
                ->withErrors(['pin' => 'Wrong PIN. Please try again.'])
                ->withInput($request->except('pin'));
        }

        RecurringBill::create([
            'user_id' => $user->id,
            'biller_id' => $request->biller_id,
            'reference_number' => $request->reference_number,
            'next_due_date' => $request->next_due_date,
            'status' => 'active',
        ]);

        return redirect()
            ->route('recurring.index')
            ->with('success', 'Recurring bill created!');
    }

    public function edit(Request $request, $id)
    {
        $bill = RecurringBill::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->firstOrFail();

        $billers = Biller::all();

        return view('recurring.edit', [
            'bill' => $bill,
            'billers' => $billers,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'biller_id' => 'required|exists:billers,id',
            'reference_number' => 'required|string|max:50',
            'next_due_date' => 'required|date|after_or_equal:today',
        ]);

        $bill = RecurringBill::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->firstOrFail();

        $bill->biller_id = $request->biller_id;
        $bill->reference_number = $request->reference_number;
        $bill->next_due_date = $request->next_due_date;
        $bill->save();

        return redirect()
            ->route('recurring.index')
            ->with('success', 'Recurring bill updated!');
    }

    public function cancel(Request $request, $id)
    {
        $bill = RecurringBill::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->firstOrFail();

        $bill->status = 'cancelled';
        $bill->save();

        return redirect()
            ->route('recurring.index')
            ->with('success', 'Recurring bill cancelled.');
    }
}