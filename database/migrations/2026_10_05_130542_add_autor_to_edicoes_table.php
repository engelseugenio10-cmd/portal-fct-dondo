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

        Schema::table('edicoes', function (Blueprint $table) {
            if (!Schema::hasColumn('edicoes', 'autor')) {
                $table->string('autor')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('edicoes')) {
            return;
        }

        Schema::table('edicoes', function (Blueprint $table) {
            if (Schema::hasColumn('edicoes', 'autor')) {
                $table->dropColumn('autor');
            }
        });
    }
};