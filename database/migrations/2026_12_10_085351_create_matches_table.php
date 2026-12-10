<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('help_seeker_id')
                ->constrained('participants');
            $table->foreignId('buddy_id')
                ->constrained('participants');
            $table->foreignId('employee_id')
                ->constrained('users');
            $table->dateTime('matched_at');
            $table->text('reason')->nullable();
            $table->dateTime('ended_at')->nullable();
            $table->text('end_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
