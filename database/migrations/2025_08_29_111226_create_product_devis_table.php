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
        Schema::create('product_devis', function (Blueprint $table) {
            $table->id();
            // Relation to demande_devis
            $table->foreignId('demande_devis_id')
                ->constrained('demande_devis')
                ->cascadeOnDelete();

            // Product reference
            $table->foreignId('product_id')
                ->constrained('ec_products')
                ->cascadeOnDelete();

            // Fields
            $table->integer('qte');
            $table->decimal('prix_init', 15, 2);
            $table->decimal('prix_total', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_devis');
    }
};
