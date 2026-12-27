<?php

namespace App\Http\Controllers;

use App\Models\Dispute;
use Illuminate\Http\Request;

class AdminDisputeController extends Controller
{
    /**
     * Display all customer disputes.
     */
    public function index()
    {
        $disputes = Dispute::with(['user', 'transaction'])
            ->latest()
            ->paginate(10);

        return view('admin.disputes.index', compact('disputes'));
    }

    /**
     * Approve a pending dispute.
     */
    public function approve(Request $request, Dispute $dispute)
    {
        $validated = $request->validate([
            'admin_response' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        if ($dispute->status !== 'pending') {
            return back()->withErrors([
                'dispute' => 'This dispute has already been resolved.',
            ]);
        }

        $dispute->update([
            'status' => 'approved',
            'admin_response' => $validated['admin_response'],
        ]);

        return redirect()
            ->route('admin.disputes.index')
            ->with('success', 'Dispute approved successfully.');
    }

    /**
     * Reject a pending dispute.
     */
    public function reject(Request $request, Dispute $dispute)
    {
        $validated = $request->validate([
            'admin_response' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        if ($dispute->status !== 'pending') {
            return back()->withErrors([
                'dispute' => 'This dispute has already been resolved.',
            ]);
        }

        $dispute->update([
            'status' => 'rejected',
            'admin_response' => $validated['admin_response'],
        ]);

        return redirect()
            ->route('admin.disputes.index')
            ->with('success', 'Dispute rejected successfully.');
    }
}
