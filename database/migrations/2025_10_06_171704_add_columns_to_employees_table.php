<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_columns_to_employees_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Check if columns exist before adding them
            if (!Schema::hasColumn('employees', 'employee_id')) {
                $table->string('employee_id')->unique()->after('id');
            }
            
            if (!Schema::hasColumn('employees', 'first_name')) {
                $table->string('first_name')->after('employee_id');
            }
            
            if (!Schema::hasColumn('employees', 'last_name')) {
                $table->string('last_name')->after('first_name');
            }
            
            if (!Schema::hasColumn('employees', 'email')) {
                $table->string('email')->unique()->after('last_name');
            }
            
            if (!Schema::hasColumn('employees', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            
            if (!Schema::hasColumn('employees', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }
            
            if (!Schema::hasColumn('employees', 'city')) {
                $table->string('city')->nullable()->after('address');
            }
            
            if (!Schema::hasColumn('employees', 'state')) {
                $table->string('state')->nullable()->after('city');
            }
            
            if (!Schema::hasColumn('employees', 'zip_code')) {
                $table->string('zip_code')->nullable()->after('state');
            }
            
            if (!Schema::hasColumn('employees', 'country')) {
                $table->string('country')->nullable()->after('zip_code');
            }
            
            if (!Schema::hasColumn('employees', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('country');
            }
            
            if (!Schema::hasColumn('employees', 'hire_date')) {
                $table->date('hire_date')->after('date_of_birth');
            }
            
            if (!Schema::hasColumn('employees', 'position')) {
                $table->string('position')->after('hire_date');
            }
            
            if (!Schema::hasColumn('employees', 'department')) {
                $table->string('department')->after('position');
            }
            
            if (!Schema::hasColumn('employees', 'employment_type')) {
                $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'temporary'])->after('department');
            }
            
            if (!Schema::hasColumn('employees', 'base_salary')) {
                $table->decimal('base_salary', 10, 2)->after('employment_type');
            }
            
            if (!Schema::hasColumn('employees', 'pay_frequency')) {
                $table->enum('pay_frequency', ['monthly', 'bi_weekly', 'weekly'])->after('base_salary');
            }
            
            if (!Schema::hasColumn('employees', 'bank_name')) {
                $table->string('bank_name')->nullable()->after('pay_frequency');
            }
            
            if (!Schema::hasColumn('employees', 'bank_account_number')) {
                $table->string('bank_account_number')->nullable()->after('bank_name');
            }
            
            if (!Schema::hasColumn('employees', 'social_security_number')) {
                $table->string('social_security_number')->nullable()->after('bank_account_number');
            }
            
            if (!Schema::hasColumn('employees', 'emergency_contact_name')) {
                $table->string('emergency_contact_name')->nullable()->after('social_security_number');
            }
            
            if (!Schema::hasColumn('employees', 'emergency_contact_phone')) {
                $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            }
            
            if (!Schema::hasColumn('employees', 'status')) {
                $table->enum('status', ['active', 'inactive', 'suspended', 'terminated'])->default('active')->after('emergency_contact_phone');
            }
            
            if (!Schema::hasColumn('employees', 'notes')) {
                $table->text('notes')->nullable()->after('status');
            }
        });
    }

    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            // You can remove columns here if needed, but it's safer to keep them
            // $table->dropColumn(['base_salary', 'position', ...]);
        });
    }
};