<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_missing_columns_to_employees_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Add user_id column if it doesn't exist
            if (!Schema::hasColumn('employees', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            }
            
            // Add other missing columns
            $columnsToAdd = [
                'employee_id',
                'first_name', 
                'last_name',
                'email',
                'phone',
                'address',
                'city',
                'state', 
                'zip_code',
                'country',
                'date_of_birth',
                'hire_date',
                'position',
                'department',
                'employment_type',
                'base_salary',
                'pay_frequency',
                'bank_name',
                'bank_account_number',
                'social_security_number',
                'emergency_contact_name',
                'emergency_contact_phone',
                'status',
                'notes'
            ];
            
            foreach ($columnsToAdd as $column) {
                if (!Schema::hasColumn('employees', $column)) {
                    switch ($column) {
                        case 'employee_id':
                            $table->string('employee_id')->unique()->nullable();
                            break;
                        case 'first_name':
                        case 'last_name':
                        case 'email':
                            $table->string($column);
                            break;
                        case 'phone':
                        case 'address':
                        case 'city':
                        case 'state':
                        case 'zip_code':
                        case 'country':
                        case 'bank_name':
                        case 'bank_account_number':
                        case 'social_security_number':
                        case 'emergency_contact_name':
                        case 'emergency_contact_phone':
                            $table->string($column)->nullable();
                            break;
                        case 'date_of_birth':
                        case 'hire_date':
                            $table->date($column)->nullable();
                            break;
                        case 'position':
                        case 'department':
                            $table->string($column);
                            break;
                        case 'employment_type':
                            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'temporary'])->default('full_time');
                            break;
                        case 'base_salary':
                            $table->decimal('base_salary', 10, 2)->default(0);
                            break;
                        case 'pay_frequency':
                            $table->enum('pay_frequency', ['monthly', 'bi_weekly', 'weekly'])->default('monthly');
                            break;
                        case 'status':
                            $table->enum('status', ['active', 'inactive', 'suspended', 'terminated'])->default('active');
                            break;
                        case 'notes':
                            $table->text('notes')->nullable();
                            break;
                    }
                }
            }
        });
    }

    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            // You can optionally remove columns here if needed
        });
    }
};