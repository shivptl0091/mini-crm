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
        if (!Schema::hasColumn('leads', 'assigned_to')) {

            Schema::table('leads', function (Blueprint $table) {

                $table->unsignedBigInteger('assigned_to')
                      ->nullable()
                      ->after('status');

            });

        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('leads', 'assigned_to')) {

            Schema::table('leads', function (Blueprint $table) {

                $table->dropColumn('assigned_to');

            });

        }
    }
};