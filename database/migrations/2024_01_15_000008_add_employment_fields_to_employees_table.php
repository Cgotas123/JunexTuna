<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'employment_type')) {
                $table->string('employment_type')->default('full_time')->after('department');
            }
            if (!Schema::hasColumn('employees', 'pay_frequency')) {
                $table->string('pay_frequency')->default('monthly')->after('employment_type');
            }
        });
    }

    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'employment_type')) {
                $table->dropColumn('employment_type');
            }
            if (Schema::hasColumn('employees', 'pay_frequency')) {
                $table->dropColumn('pay_frequency');
            }
        });
    }
};
