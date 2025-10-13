<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('leaves', function (Blueprint $table) {
            if (!Schema::hasColumn('leaves', 'processed_at')) {
                $table->timestamp('processed_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('leaves', 'processed_by')) {
                $table->string('processed_by')->nullable()->after('processed_at');
            }
        });
    }

    public function down()
    {
        Schema::table('leaves', function (Blueprint $table) {
            if (Schema::hasColumn('leaves', 'processed_at')) {
                $table->dropColumn('processed_at');
            }
            if (Schema::hasColumn('leaves', 'processed_by')) {
                $table->dropColumn('processed_by');
            }
        });
    }
};
