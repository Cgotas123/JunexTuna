<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Drop the existing empty table if it exists
        if (Schema::hasTable('payrolls')) {
            Schema::dropIfExists('payrolls');
        }

        // Create the payrolls table with correct structure
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->string('payroll_period');
            $table->date('pay_date');
            $table->decimal('basic_salary', 10, 2);
            $table->decimal('overtime_pay', 10, 2)->default(0);
            $table->decimal('holiday_pay', 10, 2)->default(0);
            $table->decimal('bonuses', 10, 2)->default(0);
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
            
            // Prevent duplicate payrolls for same employee and period
            $table->unique(['employee_id', 'payroll_period']);
        });

        // Also recreate payroll_items table if needed
        if (Schema::hasTable('payroll_items')) {
            Schema::dropIfExists('payroll_items');
        }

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

    public function down()
    {
        Schema::dropIfExists('payroll_items');
        Schema::dropIfExists('payrolls');
    }
};