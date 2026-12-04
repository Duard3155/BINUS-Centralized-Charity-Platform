<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// not needed, i only used it for updating the column

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('charities', function (Blueprint $table) {
            $table->dropColumn('charity_date');

            $table->date('charity_date_start');
            $table->date('charity_date_end');
        });
    }
    public function down(): void
    {
        Schema::table('charities', function (Blueprint $table) {
            $table->dropColumn([
                'charity_date_start',
                'charity_date_end'
            ]);

            $table->date('charity_date')->nullable();
        });
    }
};
