<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('total_amount_taxed', 15, 2)->change();
            $table->decimal('total_taxes', 15, 2)->nullable()->change();
            $table->decimal('total_amount', 15, 2)->change();
            $table->decimal('total_itbis_retained', 15, 2)->nullable()->change();
            $table->decimal('total_isr_retained', 15, 2)->nullable()->change();
            $table->decimal('total_discounts', 15, 2)->nullable()->change();
            $table->decimal('total_surcharges', 15, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->float('total_amount_taxed', 10)->change();
            $table->float('total_taxes', 10)->nullable()->change();
            $table->float('total_amount', 10)->change();
            $table->float('total_itbis_retained', 10)->nullable()->change();
            $table->float('total_isr_retained', 10)->nullable()->change();
            $table->float('total_discounts', 10)->nullable()->change();
            $table->float('total_surcharges', 10)->nullable()->change();
        });
    }
};
