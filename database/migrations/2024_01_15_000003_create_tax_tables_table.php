<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tax_tables', function (Blueprint $table) {
            $table->id();
            $table->year('year');
            $table->decimal('bracket_min', 12, 2);
            $table->decimal('bracket_max', 12, 2)->nullable();
            $table->decimal('tax_rate', 6, 4)->default(0);
            $table->decimal('base_tax', 10, 2)->default(0);
            $table->decimal('excess_rate', 6, 4);
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['year', 'is_active']);
            $table->index('bracket_min');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tax_tables');
    }
};
