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
        Schema::create('dgii_responses', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->json('response')->nullable();
            $table->string('track_id')->nullable();
            $table->string('env')->nullable();
            $table->string('status')->nullable();
            $table->boolean('sequence_consumed')->default(false);
            $table->dateTime('date_received')->nullable();
            $table->foreignId('xml_id')->nullable()->constrained('xmls')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dgii_responses');
    }
};
