<?php

namespace App\Http\Controllers;

use App\Models\ClientProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class ClientProfileController extends Controller
{
    public function create()
    {
        $accountants = User::where('user_type', 'accountant')->get();
        return view('client.profile.create', compact('accountants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'accountant_id' => 'required|exists:users,id',
        ]);

        $accountant_id = $request->accountant_id;
        if ($accountant_id) {
            $accountant = User::find($accountant_id);
            if ($accountant->user_type !== 'accountant') {
                return back()->withErrors(['accountant_id' => 'Invalid accountant selected.']);
            }
        }

        ClientProfile::create([
            'user_id' => Auth::id(),
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'company_name' => $request->company_name,
            'accountant_id' => $accountant_id,
        ]);

        return redirect()->route('client.dashboard');
    }

    public function edit()
    {
        $profile = Auth::user()->clientProfile;
        return view('client.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'phone_number' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
        ]);

        $profile = Auth::user()->clientProfile;
        $profile->update([
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'company_name' => $request->company_name,
        ]);

        return redirect()->route('client.dashboard')->with('status', 'profile-updated');
    }
}
