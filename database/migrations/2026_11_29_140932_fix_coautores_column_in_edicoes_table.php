<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('edicoes')) {
            return;
        }

        Schema::table('edicoes', function (Blueprint $table) {
            if (!Schema::hasColumn('edicoes', 'coautores')) {
                $table->text('coautores')->nullable();
            }
            if (!Schema::hasColumn('edicoes', 'palavras_chave')) {
                $table->string('palavras_chave')->nullable();
            }
            if (!Schema::hasColumn('edicoes', 'tipo_documento')) {
                $table->string('tipo_documento')->nullable();
            }
            if (!Schema::hasColumn('edicoes', 'orientador')) {
                $table->string('orientador')->nullable();
            }
            if (!Schema::hasColumn('edicoes', 'ano_academico')) {
                $table->integer('ano_academico')->nullable();
            }
            if (!Schema::hasColumn('edicoes', 'similaridade_porcentagem')) {
                $table->decimal('similaridade_porcentagem', 5, 2)->default(0);
            }
            if (!Schema::hasColumn('edicoes', 'similaridade_revista_id')) {
                $table->unsignedBigInteger('similaridade_revista_id')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('edicoes')) {
            return;
        }

        Schema::table('edicoes', function (Blueprint $table) {
            foreach ([
                'coautores',
                'palavras_chave',
                'tipo_documento',
                'orientador',
                'ano_academico',
                'similaridade_porcentagem',
                'similaridade_revista_id',
            ] as $coluna) {
                if (Schema::hasColumn('edicoes', $coluna)) {
                    $table->dropColumn($coluna);
                }
            }
        });
    }
};