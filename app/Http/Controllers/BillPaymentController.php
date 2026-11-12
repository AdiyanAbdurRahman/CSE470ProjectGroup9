<?php

namespace App\Http\Controllers;

use App\Models\Biller;
use App\Models\BillPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BillPaymentController extends Controller
{
    public function form()
    {
        $billers = Biller::all();

        return view('payments.form', ['billers' => $billers]);
    }

    public function preview(Request $request)
    {
        $request->validate([
            'biller_id' => 'required|exists:billers,id',
            'reference_number' => 'required|string|max:50',
        ]);

        $biller = Biller::find($request->biller_id);
        $amount = $biller->sample_amount;

        return view('payments.preview', [
            'biller' => $biller,
            'reference_number' => $request->reference_number,
            'amount' => $amount,
        ]);
    }

    public function pay(Request $request)
    {
        $request->validate([
            'biller_id' => 'required|exists:billers,id',
            'reference_number' => 'required|string|max:50',
            'pin' => 'required',
        ]);

        $user = $request->user();

        $pinIsCorrect = Hash::check($request->pin, $user->transaction_pin);

        if ($pinIsCorrect == false) {
            return redirect()->route('payments.form')
                ->withErrors(['pin' => 'Wrong PIN. Please try again.'])
                ->withInput();
        }

        $biller = Biller::find($request->biller_id);
        $amount = $biller->sample_amount;

        // TODO: frozen account check (Arnob F04)

        DB::beginTransaction();

        try {
            // TODO: wallet debit and transaction row (Adiyan)

            BillPayment::create([
                'user_id' => $user->id,
                'biller_id' => $biller->id,
                'reference_number' => $request->reference_number,
                'amount' => $amount,
                'status' => 'success',
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('payments.form')
                ->withErrors(['pin' => 'Payment failed. Please try again.']);
        }

        return redirect()->route('payments.form')
            ->with('success', 'Bill paid successfully.');
    }
}