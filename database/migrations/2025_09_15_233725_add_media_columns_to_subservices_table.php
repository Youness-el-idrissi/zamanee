<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('subservices', function (Blueprint $t) {
            if (!Schema::hasColumn('subservices', 'cover_image')) {
                $t->string('cover_image')->nullable();
            }
            if (!Schema::hasColumn('subservices', 'gallery')) {
                $t->json('gallery')->nullable();
            }
            if (!Schema::hasColumn('subservices', 'video_url')) {
                $t->string('video_url')->nullable();
            }
            if (!Schema::hasColumn('subservices', 'video_file')) {
                $t->string('video_file')->nullable();
            }
            if (!Schema::hasColumn('subservices', 'duration_minutes')) {
                $t->unsignedSmallInteger('duration_minutes')->nullable();
            }
            if (!Schema::hasColumn('subservices', 'total_likes')) {
                $t->unsignedInteger('total_likes')->default(0);
            }
            if (!Schema::hasColumn('subservices', 'is_active')) {
                $t->boolean('is_active')->default(true)->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('subservices', function (Blueprint $t) {
            if (Schema::hasColumn('subservices', 'cover_image')) $t->dropColumn('cover_image');
            if (Schema::hasColumn('subservices', 'gallery')) $t->dropColumn('gallery');
            if (Schema::hasColumn('subservices', 'video_url')) $t->dropColumn('video_url');
            if (Schema::hasColumn('subservices', 'video_file')) $t->dropColumn('video_file');
            if (Schema::hasColumn('subservices', 'duration_minutes')) $t->dropColumn('duration_minutes');
            if (Schema::hasColumn('subservices', 'total_likes')) $t->dropColumn('total_likes');
            if (Schema::hasColumn('subservices', 'is_active')) $t->dropColumn('is_active');
        });
    }
};
