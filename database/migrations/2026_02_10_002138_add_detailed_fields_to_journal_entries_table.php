<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->string('invoice_number')->nullable()->after('bill_id');
            $table->string('supplier_name')->nullable()->after('invoice_number');
            $table->decimal('amount_ht', 10, 2)->default(0)->after('description');
            $table->decimal('tva', 10, 2)->default(0)->after('amount_ht');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropColumn(['invoice_number', 'supplier_name', 'amount_ht', 'tva']);
        });
    }
};
