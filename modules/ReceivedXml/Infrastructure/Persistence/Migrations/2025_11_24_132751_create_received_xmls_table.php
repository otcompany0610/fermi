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
        Schema::create('received_xmls', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('deleted_by')->nullable()->constrained('users');

            $table->foreignId('sender_id')->constrained('customers');
            $table->foreignId('buyer_id')->constrained('customers');
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();

            $table->string('xml_path');

            $table->string('sequence_number', 13)->nullable();
            $table->string('security_code')->nullable();
            $table->dateTime('signature_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('received_xmls');
    }
};
