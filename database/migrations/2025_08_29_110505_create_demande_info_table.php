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
        Schema::create('demande_info', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_devis_id')
                  ->constrained('demande_devis')
                  ->cascadeOnDelete();
                  
            $table->string('full_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('address')->nullable();

            // Company info
            $table->string('company_name')->nullable();
            $table->string('company_address')->nullable();
            $table->string('company_tax_code')->nullable();
            $table->string('company_email')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_info');
    }
};
