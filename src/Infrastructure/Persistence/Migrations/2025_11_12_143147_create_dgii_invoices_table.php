<?php

namespace Infrastructure\Persistence\Migrations;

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
        Schema::create('dgii_invoices', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');

            $table->uuid('track_id')->unique();
            $table->foreignId('dgii_invoice_type_id')->constrained('dgii_invoice_types');

            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('cert_id')->nullable()->constrained('certs')->cascadeOnDelete();

            $table->string('dgii_qr_url', 255)->nullable();
            $table->boolean('external_sign')->default(false);

            $table->string('signed_xml_path');
            $table->string('integral_signed_xml_path')->nullable();
            $table->string('security_code')->nullable();
            $table->dateTime('signature_date');
            $table->string('sequence_number', 13);

            $table->json('request')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dgii_invoices');
    }
};
