<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0520_crew', function (Blueprint $table) {
            $table->id();
            $table->string('crew_name');
            $table->string('shift_name');
            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->date('review_on')->nullable();
            $table->text('crew_note')->nullable();
            $table->string('emergency_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0520_crew');
    }
};
