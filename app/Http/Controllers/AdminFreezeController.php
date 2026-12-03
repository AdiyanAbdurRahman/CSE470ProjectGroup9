<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminFreezeController extends Controller
{
    public function index()
    {
        $users = User::where('is_frozen', true)
            ->orderByRaw('reactivation_requested_at is null')
            ->orderBy('reactivation_requested_at')
            ->get();

        return view('admin.freeze.index', compact('users'));
    }

    public function approve(User $user)
    {
        if (! $user->is_frozen) {
            return back()->withErrors(['frozen' => 'This account is not frozen.']);
        }

        $user->is_frozen = false;
        $user->frozen_at = null;
        $user->reactivation_requested_at = null;
        $user->save();

        return redirect()->route('admin.freeze.index')->with('success', $user->name . ' has been reactivated.');
    }

    public function reject(User $user)
    {
        $user->reactivation_requested_at = null;
        $user->save();

        return redirect()->route('admin.freeze.index')->with('success', 'Request rejected. ' . $user->name . ' stays frozen.');
    }
}