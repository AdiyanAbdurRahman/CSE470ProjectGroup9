<?php

namespace App\Http\Controllers;

use App\Models\Dispute;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DisputeController extends Controller
{
    /**
     * Display the customer's dispute page.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Only show this customer's transactions.
        $transactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->get();

        // Only show disputes submitted by this customer.
        $disputes = Dispute::with('transaction')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('disputes.index', compact(
            'transactions',
            'disputes'
        ));
    }

    /**
     * Store a new customer dispute.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_id' => [
                'required',
                'integer',
            ],
            'reason' => [
                'required',
                'string',
                'max:100',
            ],
            'description' => [
                'required',
                'string',
                'min:20',
                'max:2000',
            ],
        ]);

        // Verify that the selected transaction belongs to this customer.
        $transaction = Transaction::where('user_id', $request->user()->id)
            ->findOrFail($validated['transaction_id']);

        // Create the dispute using the authenticated customer's ID.
        Dispute::create([
            'user_id' => $request->user()->id,
            'transaction_id' => $transaction->id,
            'reason' => $validated['reason'],
            'description' => $validated['description'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('disputes.index')
            ->with('success', 'Your dispute has been submitted successfully.');
    }
}
