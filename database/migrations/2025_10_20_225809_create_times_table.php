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
        Schema::create('times', function (Blueprint $table) {
                        $table->uuid('id')->primary();
            $table->timestamps();
            $table->string('nome');
            $table->string('pais');
            $table->string('estadio');
            $table->date('data_fundacao');
            $table->boolean('is_campeao_mundial');
            $table->integer('quantidade_titulos_nacionais');
            $table->decimal("valor_mercado", total:15, places:2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('times');
    }
};
