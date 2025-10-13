<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payroll_bonuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->string('bonus_type');
            $table->decimal('amount', 10, 2);
            $table->text('description')->nullable();
            $table->boolean('is_taxable')->default(true);
            $table->date('applied_date');
            $table->timestamps();

            $table->index(['payroll_id', 'employee_id']);
            $table->index('bonus_type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('payroll_bonuses');
    }
};
