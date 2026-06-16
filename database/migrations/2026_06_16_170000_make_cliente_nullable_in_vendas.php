<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop existing foreign key, make column nullable, then re-add FK
        Schema::table('vendas', function (Blueprint $table) {
            $table->dropForeign('vendas_cliente_id_foreign');
        });

        // MySQL: modify column to allow NULL
        DB::statement('ALTER TABLE vendas MODIFY cliente_id BIGINT UNSIGNED NULL');

        Schema::table('vendas', function (Blueprint $table) {
            $table->foreign('cliente_id')->references('id')->on('clientes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendas', function (Blueprint $table) {
            $table->dropForeign('vendas_cliente_id_foreign');
        });

        DB::statement('ALTER TABLE vendas MODIFY cliente_id BIGINT UNSIGNED NOT NULL');

        Schema::table('vendas', function (Blueprint $table) {
            $table->foreign('cliente_id')->references('id')->on('clientes')->onDelete('cascade');
        });
    }
};
