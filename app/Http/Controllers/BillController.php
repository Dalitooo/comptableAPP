<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Bill;
use Illuminate\Support\Str;

class BillController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'picture' => 'required|image|max:2048', // Max 2MB
        ]);

        $path = $request->file('picture')->store('bills', 'public');
        $reference = 'BILL-' . strtoupper(uniqid());

        Bill::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'reference' => $reference,
            'picture_path' => $path,
        ]);

        return redirect()->route('client.dashboard')->with('status', 'bill-uploaded');
    }
}
