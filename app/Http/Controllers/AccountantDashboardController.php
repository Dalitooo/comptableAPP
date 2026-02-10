<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountantDashboardController extends Controller
{
    public function index()
    {
        $clients = Auth::user()->assignedClients()->with('user')->get();
        // Get client IDs
        $clientUserIds = $clients->pluck('user_id');
        // Fetch bills for those users
        $bills = \App\Models\Bill::whereIn('user_id', $clientUserIds)->with(['user', 'journalEntry'])->latest()->get();

        return view('accountant.dashboard', compact('clients', 'bills'));
    }
}
