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
        Schema::create('charities', function (Blueprint $table) {
            $table->id('charity_id');

            $table->foreignId('organization_id')->constrained('organizations', 'organization_id')->cascadeOnDelete();
            
            $table->string('charity_name');
            $table->string('charity_type');
            $table->text('charity_desc')->nullable();
            $table->date('charity_date_start');
            $table->date('charity_date_end');
            $table->string('charity_hero')->nullable();
            $table->decimal('charity_target_fund', 15, 2)->default(0);
            $table->decimal('charity_total_fund', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charities');
    }
};
