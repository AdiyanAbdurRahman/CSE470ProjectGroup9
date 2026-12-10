<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FreezeController extends Controller
{
    public function show(Request $request)
    {
        return view('freeze.show', ['user' => $request->user()]);
    }

    public function freeze(Request $request)
    {
        $user = $request->user();

        if ($user->is_frozen) {
            return back()->withErrors(['frozen' => 'Your account is already frozen.']);
        }

        $user->is_frozen = true;
        $user->frozen_at = now();
        $user->reactivation_requested_at = null;
        $user->save();

        return redirect()->route('freeze.show')->with('success', 'Your account has been frozen.');
    }

    public function requestReactivation(Request $request)
    {
        $user = $request->user();

        if (! $user->is_frozen) {
            return back()->withErrors(['frozen' => 'Your account is not frozen.']);
        }

        if ($user->reactivation_requested_at) {
            return back()->withErrors(['frozen' => 'You already sent a reactivation request.']);
        }

        $user->reactivation_requested_at = now();
        $user->save();

        return redirect()->route('freeze.show')->with('success', 'Reactivation request sent. Please wait for admin approval.');
    }
}