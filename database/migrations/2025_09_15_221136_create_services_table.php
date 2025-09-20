<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique()->nullable();
            $table->string('name_fr');
            $table->string('name_ar')->nullable();
            $table->text('description_fr')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('icon')->nullable();
            $table->string('video_url')->nullable();
            $table->boolean('is_active')->default(false);
            $table->string('cover_image')->nullable();
            $table->string('video_file')->nullable();
            $table->json('gallery')->nullable(); // <- si ton MySQL < 5.7, mets TEXT
            $table->timestamps();
        });

    }

    public function down(): void {
        Schema::dropIfExists('services');
    }
};
