<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('week_events', function (Blueprint $table) {
            $table->id();
            $table->string('weekday');
            $table->string('title');
            $table->string('time_word');
            $table->boolean('out')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('week_events');
    }
};
