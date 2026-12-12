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
        if (!Schema::hasTable('edicoes')) {
            return;
        }

        if (!Schema::hasColumn('edicoes', 'motivo_rejeicao')) {
            Schema::table('edicoes', function (Blueprint $table) {
                $table->text('motivo_rejeicao')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('edicoes')) {
            return;
        }

        if (Schema::hasColumn('edicoes', 'motivo_rejeicao')) {
            Schema::table('edicoes', function (Blueprint $table) {
                $table->dropColumn('motivo_rejeicao');
            });
        }
    }
};