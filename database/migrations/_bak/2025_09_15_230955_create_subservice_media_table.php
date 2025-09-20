<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('subservice_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subservice_id')->constrained('subservices')->cascadeOnDelete();
            $table->string('path')->nullable(); // storage path si upload
            $table->string('url')->nullable();  // URL externe (CDN)
            $table->string('title_fr')->nullable();
            $table->string('title_ar')->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('subservice_media'); }
};
