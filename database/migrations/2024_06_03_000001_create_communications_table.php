<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('communications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('direction');
            $table->string('subject');
            $table->text('body');
            $table->string('from_email');
            $table->string('to_email');
            $table->boolean('read')->default(false);
            $table->timestamps();

            $table->index(['client_id', 'direction']);
            $table->index(['direction', 'read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communications');
    }
};
