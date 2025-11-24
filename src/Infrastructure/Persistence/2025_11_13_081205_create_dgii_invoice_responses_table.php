<?php

namespace Infrastructure\Persistence;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dgii_invoice_responses', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');

            $table->foreignId('dgii_invoice_response_status_id')->constrained('dgii_invoice_response_statuses');
            $table->foreignId('dgii_environment_id')->constrained('dgii_environments');
            $table->foreignId('dgii_invoice_id')->constrained('dgii_invoices');

            $table->json('response')->nullable();
            $table->string('track_id')->nullable();

            $table->boolean('sequence_consumed')->default(false);
            $table->dateTime('date_received')->nullable();

            $table->text('dgii_message')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dgii_invoice_responses');
    }
};
