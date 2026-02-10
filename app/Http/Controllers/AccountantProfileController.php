<?php

namespace App\Http\Controllers;

use App\Models\AccountantProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountantProfileController extends Controller
{
    public function create()
    {
        return view('accountant.profile.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'phone_number' => 'nullable|string|max:255',
            'certification_number' => 'nullable|string|max:255',
            'years_of_experience' => 'nullable|integer',
        ]);

        AccountantProfile::create([
            'user_id' => Auth::id(),
            'phone_number' => $request->phone_number,
            'certification_number' => $request->certification_number,
            'years_of_experience' => $request->years_of_experience,
        ]);

        return redirect()->route('accountant.dashboard');
    }

    public function edit()
    {
        $profile = Auth::user()->accountantProfile;
        return view('accountant.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'phone_number' => 'nullable|string|max:255',
            'certification_number' => 'nullable|string|max:255',
            'years_of_experience' => 'nullable|integer',
        ]);

        $profile = Auth::user()->accountantProfile;
        $profile->update([
            'phone_number' => $request->phone_number,
            'certification_number' => $request->certification_number,
            'years_of_experience' => $request->years_of_experience,
        ]);

        return redirect()->route('accountant.dashboard')->with('status', 'profile-updated');
    }
}
