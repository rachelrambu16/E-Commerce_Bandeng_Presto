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
        if (Schema::hasTable('transaction_details')) {
            return;
        }

        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            // The transactions table has the same migration timestamp and may
            // be created after this table on MySQL. Add this foreign key in a
            // later migration once both tables exist.
            $table->foreignId('transaction_id');
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity');
            $table->decimal('price', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};
