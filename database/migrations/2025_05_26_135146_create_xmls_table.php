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
        Schema::create('xmls', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('type')->nullable();
            $table->string('signed_xml_path')->nullable();
            $table->string('integral_signed_xml_path')->nullable();
            $table->string('security_code')->nullable();
            $table->dateTime('signature_date')->nullable();
            $table->string('sequence_number', 13)->nullable();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('cert_id')->nullable()->constrained('certs')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xmls');
    }
};
