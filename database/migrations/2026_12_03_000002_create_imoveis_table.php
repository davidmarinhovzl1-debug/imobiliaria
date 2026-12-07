<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imoveis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('concelho_id')->constrained('concelhos');
            $table->string('titulo', 150);
            $table->string('finalidade', 20);
            $table->string('tipologia', 10)->nullable(); // um terreno não tem tipologia
            $table->unsignedInteger('preco');
            $table->unsignedInteger('area');
            $table->date('data_publicacao');
            $table->text('descricao');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imoveis');
    }
};
