<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    // subservice_media
    Schema::table('subservice_media', function (Blueprint $t) {
      if (!Schema::hasColumn('subservice_media','sort'))      $t->unsignedInteger('sort')->default(0)->index();
      if (!Schema::hasColumn('subservice_media','title_fr'))  $t->string('title_fr')->nullable();
      if (!Schema::hasColumn('subservice_media','title_ar'))  $t->string('title_ar')->nullable();
      if (!Schema::hasColumn('subservice_media','path'))      $t->string('path')->nullable();
      if (!Schema::hasColumn('subservice_media','url'))       $t->string('url')->nullable();
    });

    // subservice_edu_videos
    Schema::table('subservice_edu_videos', function (Blueprint $t) {
      if (!Schema::hasColumn('subservice_edu_videos','sort'))     $t->unsignedInteger('sort')->default(0)->index();
      if (!Schema::hasColumn('subservice_edu_videos','title_fr')) $t->string('title_fr')->nullable();
      if (!Schema::hasColumn('subservice_edu_videos','title_ar')) $t->string('title_ar')->nullable();
      if (!Schema::hasColumn('subservice_edu_videos','url'))      $t->string('url')->nullable();
    });
  }
  public function down(): void {}
};
