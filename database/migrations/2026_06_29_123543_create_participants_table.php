<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // team_id ممكن يكون فاضي (null) لو الشخص فرد مستقل
            $table->foreignId('team_id')->nullable()->constrained('teams')->nullOnDelete();
            // النوع: individual (فرد) أو team_member (عضو فريق)
            $table->enum('type', ['individual', 'team_member']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};