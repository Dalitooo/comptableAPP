<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Bill;
use App\Models\JournalEntry;
use App\Services\OcrService;

class JournalEntryController extends Controller
{
    protected $ocrService;

    public function __construct(OcrService $ocrService)
    {
        $this->ocrService = $ocrService;
    }

    public function store($billId)
    {
        $bill = Bill::findOrFail($billId);

        // Call OCR Service
        $ocrData = $this->ocrService->extractData($bill->picture_path);

        // Create Journal Entry
        JournalEntry::create([
            'bill_id' => $bill->id,
            'invoice_number' => $ocrData['invoice_number'],
            'supplier_name' => $ocrData['supplier_name'],
            'date' => $ocrData['date'],
            'description' => $ocrData['description'],
            'amount_ht' => $ocrData['amount_ht'],
            'tva' => $ocrData['tva'],
            'amount' => $ocrData['amount'],
            'debit_account' => $bill->user->name ?? $ocrData['debit_account'],
            'credit_account' => $bill->user->name ?? $ocrData['credit_account'],
        ]);

        return redirect()->back()->with('status', 'ocr-processed');
    }

    public function edit($id)
    {
        $journalEntry = JournalEntry::findOrFail($id);
        return view('accountant.journal.edit', compact('journalEntry'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required|string',
            'amount' => 'required|numeric',
            'debit_account' => 'nullable|string',
            'credit_account' => 'nullable|string',
        ]);

        $journalEntry = JournalEntry::findOrFail($id);
        $journalEntry->update($request->all());

        return redirect()->route('accountant.dashboard')->with('status', 'journal-updated');
    }

    public function destroy($id)
    {
        $journalEntry = JournalEntry::findOrFail($id);
        $journalEntry->delete();

        return redirect()->route('accountant.dashboard')->with('status', 'journal-deleted');
    }
}
