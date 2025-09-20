<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('subservice_edu_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subservice_id')->constrained('subservices')->cascadeOnDelete();
            $table->string('topic'); // ex: "hygiene" | "benefits" | ...
            $table->string('title_fr');
            $table->string('title_ar')->nullable();
            $table->text('description_fr')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('video_url'); // YouTube embed ou mp4
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('subservice_edu_videos'); }
};