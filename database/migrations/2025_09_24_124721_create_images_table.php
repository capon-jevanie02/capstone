<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('file_path');
            $table->json('face_meta')->nullable();
            $table->boolean('ephemeral')->default(true);
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('images');
    }
};
