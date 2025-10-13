<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Ensure email field exists and is unique
            $table->string('email')->unique()->after('last_name');
            
            // Add any other missing fields
            $table->string('position')->default('Staff')->after('email');
            $table->string('department')->default('General')->after('position');
            $table->date('hire_date')->after('department');
            $table->string('status')->default('active')->after('hire_date');
            $table->string('employee_number')->unique()->after('status');
        });
    }

    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['email', 'position', 'department', 'hire_date', 'status', 'employee_number']);
        });
    }
};