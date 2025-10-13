<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('attendance_corrections', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('attendance_corrections', 'requested_clock_in')) {
                $table->time('requested_clock_in')->nullable()->after('current_clock_out');
            }
            if (!Schema::hasColumn('attendance_corrections', 'requested_clock_out')) {
                $table->time('requested_clock_out')->nullable()->after('requested_clock_in');
            }
            if (!Schema::hasColumn('attendance_corrections', 'correction_date')) {
                $table->date('correction_date')->nullable()->after('requested_clock_out');
            }
            if (!Schema::hasColumn('attendance_corrections', 'correction_type')) {
                $table->string('correction_type')->nullable()->after('correction_date');
            }
            if (!Schema::hasColumn('attendance_corrections', 'processed_at')) {
                $table->timestamp('processed_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('attendance_corrections', 'processed_by')) {
                $table->string('processed_by')->nullable()->after('processed_at');
            }
        });
    }

    public function down()
    {
        Schema::table('attendance_corrections', function (Blueprint $table) {
            $columns = [
                'requested_clock_in', 'requested_clock_out', 'correction_date',
                'correction_type', 'processed_at', 'processed_by'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('attendance_corrections', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
