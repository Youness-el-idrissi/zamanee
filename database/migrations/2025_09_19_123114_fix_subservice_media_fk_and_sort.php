<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::table('subservice_media', function (Blueprint $t) {
      // FK attendue par hasMany()
      if (!Schema::hasColumn('subservice_media', 'subservice_id')) {
        $t->unsignedBigInteger('subservice_id')->nullable()->index();
      } else {
        $t->index('subservice_id');
      }

      // Colonne de tri
      if (!Schema::hasColumn('subservice_media', 'sort')) {
        $t->unsignedInteger('sort')->default(0)->index();
      }

      // Champs utiles (optionnels)
      if (!Schema::hasColumn('subservice_media','path'))     $t->string('path')->nullable();
      if (!Schema::hasColumn('subservice_media','url'))      $t->string('url')->nullable();
      if (!Schema::hasColumn('subservice_media','title_fr')) $t->string('title_fr')->nullable();
      if (!Schema::hasColumn('subservice_media','title_ar')) $t->string('title_ar')->nullable();
    });

    // Optionnel: contrainte FK (tu peux commenter si ça gêne)
    // Schema::table('subservice_media', function (Blueprint $t) {
    //   try { $t->foreign('subservice_id')->references('id')->on('subservices')->cascadeOnDelete(); } catch (\Throwable $e) {}
    // });
  }

  public function down(): void {}
};
