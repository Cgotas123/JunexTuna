<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('overtime_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('rule_type');
            $table->decimal('multiplier', 5, 2);
            $table->decimal('min_hours', 5, 2)->default(0);
            $table->decimal('max_hours', 5, 2)->nullable();
            $table->boolean('applies_to_weekends')->default(false);
            $table->boolean('applies_to_holidays')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('rule_type');
            $table->index('is_active');
        });
    }

    public function down()
    {
        Schema::dropIfExists('overtime_rules');
    }
};
