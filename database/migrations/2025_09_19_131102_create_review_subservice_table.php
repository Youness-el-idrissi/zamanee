<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ✅ Si la table existe déjà, on ne fait rien
        if (Schema::hasTable('review_subservice')) {
            return;
        }

        Schema::create('review_subservice', function (Blueprint $t) {
            $t->id();
            $t->foreignId('review_id')->constrained()->cascadeOnDelete();
            $t->foreignId('subservice_id')->constrained()->cascadeOnDelete();
            $t->unique(['review_id','subservice_id']);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_subservice');
    }
};
