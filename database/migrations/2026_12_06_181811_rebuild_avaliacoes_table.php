<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('PRAGMA foreign_keys = OFF;');

        Schema::dropIfExists('avaliacoes_temp');

        Schema::create('avaliacoes_temp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('edicao_id')->constrained('edicoes')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->unsignedTinyInteger('nota');
            $table->unsignedTinyInteger('estrelas')->nullable();
            $table->text('comentario')->nullable();
            $table->timestamps();
            $table->unique(['edicao_id', 'user_id']);
        });

        if (Schema::hasTable('avaliacoes')) {
            DB::statement('INSERT OR IGNORE INTO avaliacoes_temp (id, edicao_id, user_id, nota, estrelas, comentario, created_at, updated_at)
                           SELECT id, edicao_id, user_id, nota, estrelas, comentario, created_at, updated_at FROM avaliacoes');
            Schema::drop('avaliacoes');
        }

        Schema::rename('avaliacoes_temp', 'avaliacoes');

        DB::statement('PRAGMA foreign_keys = ON;');
    }

    public function down(): void
    {
        Schema::dropIfExists('avaliacoes');
    }
};