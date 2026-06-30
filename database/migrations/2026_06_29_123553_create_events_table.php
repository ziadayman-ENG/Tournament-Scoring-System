<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // category: sport (رياضي) أو academic (أكاديمي)
            $table->enum('category', ['sport', 'academic']);
            // mode: individual (فردي) أو team (جماعي)
            $table->enum('mode', ['individual', 'team']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};