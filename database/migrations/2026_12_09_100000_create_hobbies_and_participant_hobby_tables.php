<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hobbies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('participant_hobby', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->foreignId('participant_id')
                ->constrained('participants')
                ->cascadeOnDelete();

            $table->foreignId('hobby_id')
                ->constrained('hobbies')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['participant_id', 'hobby_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participant_hobby');
        Schema::dropIfExists('hobbies');
    }
};

