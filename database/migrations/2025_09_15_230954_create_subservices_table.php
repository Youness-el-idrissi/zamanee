<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('subservices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('service_slug');
            $table->string('slug')->unique();

            // i18n
            $table->string('name_fr');
            $table->string('name_ar')->nullable();
            $table->text('short_description_fr')->nullable();
            $table->text('short_description_ar')->nullable();
            $table->text('full_description_fr')->nullable();
            $table->text('full_description_ar')->nullable();

            // médias
            $table->string('cover_image')->nullable();
            $table->json('gallery')->nullable();
            $table->string('video_url')->nullable();   // <-- garder UNE seule fois
            $table->string('video_file')->nullable();

            // autres
            $table->unsignedInteger('duration_minutes')->nullable();
            $table->unsignedInteger('total_likes')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->engine = 'InnoDB';
        });
    }

    public function down(): void {
        Schema::dropIfExists('subservices');
    }

};
