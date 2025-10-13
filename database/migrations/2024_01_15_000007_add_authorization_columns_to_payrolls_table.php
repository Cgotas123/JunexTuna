<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('payrolls', function (Blueprint $table) {
            if (!Schema::hasColumn('payrolls', 'authorized_at')) {
                $table->timestamp('authorized_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('payrolls', 'authorized_by')) {
                $table->string('authorized_by')->nullable()->after('authorized_at');
            }
            if (!Schema::hasColumn('payrolls', 'disbursed_at')) {
                $table->timestamp('disbursed_at')->nullable()->after('authorized_by');
            }
            if (!Schema::hasColumn('payrolls', 'disbursed_by')) {
                $table->string('disbursed_by')->nullable()->after('disbursed_at');
            }
        });
    }

    public function down()
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $columns = ['authorized_at', 'authorized_by', 'disbursed_at', 'disbursed_by'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('payrolls', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
