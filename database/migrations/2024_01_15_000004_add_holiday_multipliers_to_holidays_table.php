<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('holidays', function (Blueprint $table) {
            $table->decimal('pay_multiplier', 5, 2)->nullable()->after('type');
            $table->decimal('overtime_multiplier', 5, 2)->nullable()->after('pay_multiplier');
        });
    }

    public function down()
    {
        Schema::table('holidays', function (Blueprint $table) {
            $table->dropColumn(['pay_multiplier', 'overtime_multiplier']);
        });
    }
};
