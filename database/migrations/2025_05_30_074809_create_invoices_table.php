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
        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('payment_type');
            $table->string('modification_code')->nullable();
            $table->string('type');
            $table->date('date_release');
            $table->string('sequence_number', 13);
            $table->string('buyer_corporate_name')->nullable();
            $table->string('buyer_identification')->nullable();
            $table->date('sequence_due_date')->nullable();
            $table->date('payment_deadline')->nullable();
            $table->float('total_amount_taxed', 10);
            $table->float('total_taxes', 10)->nullable();
            $table->float('total_amount', 10);
            $table->float('total_itbis_retained', 10)->nullable();
            $table->float('total_isr_retained', 10)->nullable();
            $table->string('modified_sequence_number', 13)->nullable();
            $table->date('modified_date_release')->nullable();
            $table->boolean('buyer_is_foreigner')->default(false);
            $table->float('total_discounts', 10)->nullable();
            $table->float('total_surcharges', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
