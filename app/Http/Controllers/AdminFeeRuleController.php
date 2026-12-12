<?php

namespace App\Http\Controllers;

use App\Models\TransactionFeeRule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminFeeRuleController extends Controller
{
    public function index()
    {
        $rules = TransactionFeeRule::orderBy('transaction_type')->get();

        return view('admin.fee-rules.index', compact('rules'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_type' => [
                'required',
                'string',
                'max:50',
                Rule::in(['cash_out']),
                'unique:transaction_fee_rules,transaction_type',
            ],
            'fee_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'fee_value' => ['required', 'numeric', 'min:0', 'max:1000000'],
        ]);

        TransactionFeeRule::create($data + [
            'is_active' => true,
        ]);

        return back()->with('success', 'Fee rule created successfully.');
    }

    public function update(Request $request, TransactionFeeRule $feeRule)
    {
        $data = $request->validate([
            'fee_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'fee_value' => ['required', 'numeric', 'min:0', 'max:1000000'],
        ]);

        $feeRule->update($data);

        return back()->with('success', 'Fee rule updated successfully.');
    }

    public function toggle(TransactionFeeRule $feeRule)
    {
        $feeRule->update([
            'is_active' => !$feeRule->is_active,
        ]);

        return back()->with('success', 'Fee rule status updated.');
    }

    public function destroy(TransactionFeeRule $feeRule)
    {
        $feeRule->delete();

        return back()->with('success', 'Fee rule deleted successfully.');
    }
}
