<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ClientProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $accountants = User::where('user_type', 'accountant')->get();
        // Fetch bills uploaded by the current client, eager loading the journal entry
        $bills = Auth::user()->bills()->with('journalEntry')->latest()->get();

        return view('client.dashboard', compact('accountants', 'bills'));
    }

    public function assignAccountant(Request $request)
    {
        $request->validate([
            'accountant_id' => 'required|exists:users,id',
        ]);

        $accountant = User::find($request->accountant_id);

        if ($accountant->user_type !== 'accountant') {
            return back()->withErrors(['accountant_id' => 'Selected user is not an accountant.']);
        }

        $profile = Auth::user()->clientProfile;
        $profile->update([
            'accountant_id' => $request->accountant_id,
        ]);

        return redirect()->route('client.dashboard')->with('status', 'accountant-assigned');
    }
}
