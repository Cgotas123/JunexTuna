<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Only add employee_id if it doesn't exist
        if (Schema::hasTable('payrolls') && !Schema::hasColumn('payrolls', 'employee_id')) {
            Schema::table('payrolls', function (Blueprint $table) {
                $table->foreignId('employee_id')->after('id')->constrained()->onDelete('cascade');
                $table->string('payroll_period')->after('employee_id');
                $table->date('pay_date')->after('payroll_period');
                $table->decimal('basic_salary', 10, 2)->after('pay_date');
                $table->decimal('overtime_pay', 10, 2)->default(0)->after('basic_salary');
                $table->decimal('holiday_pay', 10, 2)->default(0)->after('overtime_pay');
                $table->decimal('bonuses', 10, 2)->default(0)->after('holiday_pay');
                $table->decimal('allowances', 10, 2)->default(0)->after('bonuses');
                $table->decimal('deductions', 10, 2)->default(0)->after('allowances');
                $table->decimal('tax_amount', 10, 2)->default(0)->after('deductions');
                $table->decimal('net_salary', 10, 2)->after('tax_amount');
                $table->enum('status', ['draft', 'processed', 'approved', 'paid'])->default('draft')->after('net_salary');
                $table->integer('days_worked')->default(0)->after('status');
                $table->integer('days_absent')->default(0)->after('days_worked');
                $table->integer('late_minutes')->default(0)->after('days_absent');
                $table->text('notes')->nullable()->after('late_minutes');
            });
        }
    }

    public function down()
    {
        // Safe down method
        if (Schema::hasTable('payrolls') && Schema::hasColumn('payrolls', 'employee_id')) {
            Schema::table('payrolls', function (Blueprint $table) {
                $table->dropForeign(['employee_id']);
                $table->dropColumn([
                    'employee_id', 'payroll_period', 'pay_date', 'basic_salary',
                    'overtime_pay', 'holiday_pay', 'bonuses', 'allowances',
                    'deductions', 'tax_amount', 'net_salary', 'status',
                    'days_worked', 'days_absent', 'late_minutes', 'notes'
                ]);
            });
        }
    }
};