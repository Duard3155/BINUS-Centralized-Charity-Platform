<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('charities', 'charity_date')) {
            Schema::table('charities', function (Blueprint $table) {
                $table->dropColumn('charity_date');
            });
        }

        if (!Schema::hasColumn('charities', 'charity_date_start')) {
            Schema::table('charities', function (Blueprint $table) {
                $table->date('charity_date_start')->nullable();
            });
        }

        if (!Schema::hasColumn('charities', 'charity_date_end')) {
            Schema::table('charities', function (Blueprint $table) {
                $table->date('charity_date_end')->nullable();
            });
        }
    }

    public function down(): void
    {
        //
    }
};
