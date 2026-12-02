<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0058_record', function (Blueprint $table) {
            $table->id();
            $table->string('visit_title');
            $table->dateTime('booked_for')->nullable();
            $table->unsignedInteger('duration_min')->default(0);
            $table->string('visit_state');
            $table->boolean('reminder_sent')->default(false);
            $table->text('floor_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0058_record');
    }
};
