<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photo_rolls', function (Blueprint $table) {
            $table->id();
            $table->string('roll');
            $table->unsignedInteger('year')->default(0);
            $table->unsignedInteger('count')->default(0);
            $table->boolean('off_camera')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photo_rolls');
    }
};
