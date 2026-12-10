<?php

namespace App\Http\Controllers;

use App\Models\IdentityVerification;
use Illuminate\Http\Request;

class IdentityVerificationController extends Controller
{
    public function show(Request $request)
    {
        $latest = IdentityVerification::where('user_id', $request->user()->id)
            ->latest('id')->first();

        $hasActive = $latest && in_array($latest->status, ['pending', 'approved']);

        return view('verification.show', compact('latest', 'hasActive'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'document_type'   => ['required', 'in:nid,passport,driving_license'],
            'document_number' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9\-]+$/'],
            'date_of_birth'   => ['required', 'date', 'before:today'],
            'document'        => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $hasActive = IdentityVerification::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($hasActive) {
            return back()->withErrors(['document' => 'You already have an active verification submission.']);
        }

        $path = $request->file('document')->store('identity-documents');

        IdentityVerification::create([
            'user_id'         => $user->id,
            'document_type'   => $data['document_type'],
            'document_number' => $data['document_number'],
            'date_of_birth'   => $data['date_of_birth'],
            'document_path'   => $path,
            'status'          => 'pending',
        ]);

        return redirect()->route('verification.show')
            ->with('success', 'Verification submitted. Status: pending.');
    }
}