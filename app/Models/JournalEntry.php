<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_id',
        'invoice_number',
        'supplier_name',
        'date',
        'description',
        'amount_ht',
        'tva',
        'amount',
        'debit_account',
        'credit_account',
    ];

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }
}
