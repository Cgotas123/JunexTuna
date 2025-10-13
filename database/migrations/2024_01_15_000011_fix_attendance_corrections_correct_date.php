<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('attendance_corrections', function (Blueprint $table) {
            // Add correct_date column if it doesn't exist
            if (!Schema::hasColumn('attendance_corrections', 'correct_date')) {
                $table->date('correct_date')->nullable()->after('correction_date');
            }
            
            // Make correction_date nullable if it isn't already
            if (Schema::hasColumn('attendance_corrections', 'correction_date')) {
                $table->date('correction_date')->nullable()->change();
            }
        });
    }

    public function down()
    {
        Schema::table('attendance_corrections', function (Blueprint $table) {
            if (Schema::hasColumn('attendance_corrections', 'correct_date')) {
                $table->dropColumn('correct_date');
            }
        });
    }
};
