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
        Schema::create('invoice_lines', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignUuid('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->string('type');
            $table->string('tax_type');
            $table->string('retention_type')->nullable();
            $table->float('amount_taxed', 10);
            $table->float('taxes', 10)->nullable();
            $table->float('amount', 10);
            $table->float('quantity');
            $table->string('name');
            $table->float('unit_price', 10)->nullable();
            $table->float('itbis_amount_retained', 10)->nullable();
            $table->float('isr_amount_retained', 10)->nullable();
            $table->float('total_discounts', 10)->nullable();
            $table->json('discounts_table')->nullable();
            $table->float('total_surcharges', 10)->nullable();
            $table->json('surcharges_table')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_lines');
    }
};
