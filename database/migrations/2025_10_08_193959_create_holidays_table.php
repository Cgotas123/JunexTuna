<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('holidays')) {
            Schema::create('holidays', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->date('date');
                $table->enum('type', ['regular', 'special', 'national'])->default('regular');
                $table->text('description')->nullable();
                $table->boolean('is_recurring')->default(true);
                $table->timestamps();
                
                $table->index('date'); // Add index for better performance
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('holidays');
    }
};