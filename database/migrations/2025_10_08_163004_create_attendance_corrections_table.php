<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('attendance_corrections', function (Blueprint $table) {
            // Change the enum values to match controller logic
            $table->enum('correction_type', ['clock_in', 'clock_out', 'both_times', 'no_change'])->change();
        });
    }

    public function down()
    {
        Schema::table('attendance_corrections', function (Blueprint $table) {
            $table->enum('correction_type', ['clock_in', 'clock_out', 'both'])->change();
        });
    }
};