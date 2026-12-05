<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contributors', function (Blueprint $table) {
            // donors from the payment page don't need a student account
            $table->unsignedBigInteger('student_id')->nullable()->change();

            $table->string('donor_first_name')->nullable();
            $table->string('donor_last_name')->nullable();
            $table->string('donor_email')->nullable();
            $table->string('donor_phone')->nullable();
            $table->text('donor_message')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('contributors', function (Blueprint $table) {
            $table->dropColumn([
                'donor_first_name',
                'donor_last_name',
                'donor_email',
                'donor_phone',
                'donor_message',
            ]);
        });
    }
};
