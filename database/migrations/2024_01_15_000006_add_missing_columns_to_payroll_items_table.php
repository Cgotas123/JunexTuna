<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('payroll_items', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('payroll_items', 'sss_contribution')) {
                $table->decimal('sss_contribution', 10, 2)->default(0)->after('holiday_pay');
            }
            if (!Schema::hasColumn('payroll_items', 'philhealth_contribution')) {
                $table->decimal('philhealth_contribution', 10, 2)->default(0)->after('sss_contribution');
            }
            if (!Schema::hasColumn('payroll_items', 'pagibig_contribution')) {
                $table->decimal('pagibig_contribution', 10, 2)->default(0)->after('philhealth_contribution');
            }
            if (!Schema::hasColumn('payroll_items', 'tax_amount')) {
                $table->decimal('tax_amount', 10, 2)->default(0)->after('pagibig_contribution');
            }
            if (!Schema::hasColumn('payroll_items', 'late_deductions')) {
                $table->decimal('late_deductions', 10, 2)->default(0)->after('tax_amount');
            }
            if (!Schema::hasColumn('payroll_items', 'absent_deductions')) {
                $table->decimal('absent_deductions', 10, 2)->default(0)->after('late_deductions');
            }
            if (!Schema::hasColumn('payroll_items', 'days_worked')) {
                $table->integer('days_worked')->default(0)->after('net_salary');
            }
            if (!Schema::hasColumn('payroll_items', 'overtime_hours')) {
                $table->decimal('overtime_hours', 8, 2)->default(0)->after('days_worked');
            }
            if (!Schema::hasColumn('payroll_items', 'adjustment_notes')) {
                $table->text('adjustment_notes')->nullable()->after('overtime_hours');
            }
        });
    }

    public function down()
    {
        Schema::table('payroll_items', function (Blueprint $table) {
            $columns = [
                'sss_contribution', 'philhealth_contribution', 'pagibig_contribution',
                'tax_amount', 'late_deductions', 'absent_deductions',
                'days_worked', 'overtime_hours', 'adjustment_notes'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('payroll_items', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
