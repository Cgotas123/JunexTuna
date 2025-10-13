<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('payrolls', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('payrolls', 'sss_contribution')) {
                $table->decimal('sss_contribution', 10, 2)->default(0)->after('allowances');
            }
            if (!Schema::hasColumn('payrolls', 'philhealth_contribution')) {
                $table->decimal('philhealth_contribution', 10, 2)->default(0)->after('sss_contribution');
            }
            if (!Schema::hasColumn('payrolls', 'pagibig_contribution')) {
                $table->decimal('pagibig_contribution', 10, 2)->default(0)->after('philhealth_contribution');
            }
            if (!Schema::hasColumn('payrolls', 'tax_amount')) {
                $table->decimal('tax_amount', 10, 2)->default(0)->after('pagibig_contribution');
            }
            if (!Schema::hasColumn('payrolls', 'late_deductions')) {
                $table->decimal('late_deductions', 10, 2)->default(0)->after('tax_amount');
            }
            if (!Schema::hasColumn('payrolls', 'absent_deductions')) {
                $table->decimal('absent_deductions', 10, 2)->default(0)->after('late_deductions');
            }
            if (!Schema::hasColumn('payrolls', 'total_deductions')) {
                $table->decimal('total_deductions', 10, 2)->default(0)->after('absent_deductions');
            }
            if (!Schema::hasColumn('payrolls', 'gross_salary')) {
                $table->decimal('gross_salary', 10, 2)->default(0)->after('total_deductions');
            }
            if (!Schema::hasColumn('payrolls', 'days_worked')) {
                $table->integer('days_worked')->default(0)->after('status');
            }
            if (!Schema::hasColumn('payrolls', 'days_absent')) {
                $table->integer('days_absent')->default(0)->after('days_worked');
            }
            if (!Schema::hasColumn('payrolls', 'late_minutes')) {
                $table->decimal('late_minutes', 8, 2)->default(0)->after('days_absent');
            }
            if (!Schema::hasColumn('payrolls', 'overtime_hours')) {
                $table->decimal('overtime_hours', 8, 2)->default(0)->after('late_minutes');
            }
            if (!Schema::hasColumn('payrolls', 'working_days')) {
                $table->integer('working_days')->default(0)->after('overtime_hours');
            }
        });
    }

    public function down()
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $columns = [
                'sss_contribution', 'philhealth_contribution', 'pagibig_contribution',
                'tax_amount', 'late_deductions', 'absent_deductions', 'total_deductions',
                'gross_salary', 'days_worked', 'days_absent', 'late_minutes',
                'overtime_hours', 'working_days'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('payrolls', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
