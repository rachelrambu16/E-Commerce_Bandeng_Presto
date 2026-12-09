<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $foreignKeyExists = collect(Schema::getForeignKeys('transaction_details'))
            ->contains(fn (array $foreignKey) => $foreignKey['columns'] === ['transaction_id']);

        if (! $foreignKeyExists) {
            Schema::table('transaction_details', function (Blueprint $table): void {
                $table->foreign('transaction_id')
                    ->references('id')
                    ->on('transactions')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('transaction_details', function (Blueprint $table): void {
            $table->dropForeign(['transaction_id']);
        });
    }
};
