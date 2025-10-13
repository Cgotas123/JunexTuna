<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Only create payrolls table if it doesn't exist or is empty
        if (!Schema::hasTable('payrolls') || count(Schema::getColumnListing('payrolls')) === 0) {
            Schema::create('payrolls', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_id')->constrained()->onDelete('cascade');
                $table->string('payroll_period');
                $table->date('pay_date');
                $table->decimal('basic_salary', 10, 2);
                $table->decimal('overtime_pay', 10, 2)->default(0);
                $table->decimal('holiday_pay', 10, 2)->default(0);
                $tabale->decimal('bonuses', 10, 2)->default(0);
                $table->decimal('allowances', 10, 2)->default(0);
                $table->decimal('deductions', 10, 2)->default(0);
                $table->decimal('tax_amount', 10, 2)->default(0);
                $table->decimal('net_salary', 10, 2);
                $table->enum('status', ['draft', 'processed', 'approved', 'paid'])->default('draft');
                $table->integer('days_worked')->default(0);
                $table->integer('days_absent')->default(0);
                $table->integer('late_minutes')->default(0);
                $table->text('notes')->nullable();
                $table->timestamps();
                
                $table->unique(['employee_id', 'payroll_period']);
            });
        }

        // Only create payroll_items table if it doesn't exist or is empty
        if (!Schema::hasTable('payroll_items') || count(Schema::getColumnListing('payroll_items')) === 0) {
            Schema::create('payroll_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('payroll_id')->constrained()->onDelete('cascade');
                $table->foreignId('employee_id')->constrained()->onDelete('cascade');
                $table->decimal('basic_salary', 10, 2);
                $table->decimal('overtime_pay', 10, 2)->default(0);
                $table->decimal('holiday_pay', 10, 2)->default(0);
                $table->decimal('late_deductions', 10, 2)->default(0);
                $table->decimal('absent_deductions', 10, 2)->default(0);
                $table->decimal('adjustments', 10, 2)->default(0);
                $table->decimal('tax_amount', 10, 2)->default(0);
                $table->decimal('net_salary', 10, 2);
                $table->integer('days_worked')->default(0);
                $table->decimal('overtime_hours', 5, 2)->default(0);
                $table->text('adjustment_notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        // Don't drop tables in down method to be safe
    }
};