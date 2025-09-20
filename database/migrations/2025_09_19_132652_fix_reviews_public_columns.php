<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('reviews', function (Blueprint $t) {
            // user_id nullable si pas déjà
            if (Schema::hasColumn('reviews', 'user_id')) {
                try { $t->foreignId('user_id')->nullable()->change(); } catch (\Throwable $e) {}
            }
            if (!Schema::hasColumn('reviews','first_name')) {
                $t->string('first_name', 120)->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('reviews','last_name')) {
                $t->string('last_name', 120)->nullable()->after('first_name');
            }
            if (!Schema::hasColumn('reviews','phone')) {
                $t->string('phone', 40)->nullable()->after('last_name');
            }
        });
    }
    public function down(): void {
        Schema::table('reviews', function (Blueprint $t) {
            if (Schema::hasColumn('reviews','phone')) $t->dropColumn('phone');
            if (Schema::hasColumn('reviews','last_name')) $t->dropColumn('last_name');
            if (Schema::hasColumn('reviews','first_name')) $t->dropColumn('first_name');
            // on ne remet pas user_id NOT NULL en down pour éviter les surprises
        });
    }
};
