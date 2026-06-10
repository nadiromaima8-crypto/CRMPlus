<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('assigned_to')->nullable();
            $table->dateTime('date_time');
            $table->string('priority')->default('Medium');
            $table->text('description')->nullable();
            $table->boolean('completed')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'completed']);
            $table->index('date_time');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
