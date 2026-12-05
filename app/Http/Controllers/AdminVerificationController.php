<?php

namespace App\Http\Controllers;

use App\Models\IdentityVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminVerificationController extends Controller
{
    public function index()
    {
        $items = IdentityVerification::with('user')
            ->orderByRaw("status = 'pending' desc")
            ->latest('id')
            ->get();

        return view('admin.verification.index', compact('items'));
    }

    public function document(IdentityVerification $verification)
    {
        abort_unless(Storage::exists($verification->document_path), 404);

        return view('admin.verification.document', compact('verification'));
    }

    public function file(IdentityVerification $verification)
    {
        abort_unless(Storage::exists($verification->document_path), 404);

        return Storage::response($verification->document_path);
    }
    

    public function approve(IdentityVerification $verification)
    {
        if ($verification->status !== 'pending') {
            return back()->withErrors(['status' => 'Only pending submissions can be reviewed.']);
        }

        $verification->status = 'approved';
        $verification->admin_note = null;
        $verification->save();

        return redirect()->route('admin.verification.index')->with('success', 'Verification approved.');
    }

    public function reject(Request $request, IdentityVerification $verification)
    {
        if ($verification->status !== 'pending') {
            return back()->withErrors(['status' => 'Only pending submissions can be reviewed.']);
        }

        $data = $request->validate([
            'admin_note' => ['required', 'string', 'max:255'],
        ]);

        $verification->status = 'rejected';
        $verification->admin_note = $data['admin_note'];
        $verification->save();

        return redirect()->route('admin.verification.index')->with('success', 'Verification rejected.');
    }
}