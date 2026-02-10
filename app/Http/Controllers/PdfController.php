<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PdfController extends Controller
{
    public function download($id)
    {
        $journalEntry = JournalEntry::findOrFail($id);

        // Ensure the journal entry belongs to a bill uploaded by the authenticated user
        // OR the authenticated user is an accountant
        if ($journalEntry->bill->user_id !== Auth::id() && Auth::user()->user_type !== 'accountant') {
            abort(403);
        }

        $pdf = Pdf::loadView('pdf.journal_entry', compact('journalEntry'));

        return $pdf->download('journal_entry_' . $journalEntry->id . '.pdf');
    }
}
