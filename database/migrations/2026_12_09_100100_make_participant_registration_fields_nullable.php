<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->string('address')->nullable()->change();
            $table->string('phone_number')->nullable()->change();
            $table->integer('age')->nullable()->change();
            $table->foreignId('region_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->string('address')->nullable(false)->change();
            $table->string('phone_number')->nullable(false)->change();
            $table->integer('age')->nullable(false)->change();
            $table->foreignId('region_id')->nullable(false)->change();
        });
    }
};

