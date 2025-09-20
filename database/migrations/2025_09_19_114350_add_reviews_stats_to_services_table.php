<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('services', function (Blueprint $t) {
            if (!Schema::hasColumn('services','avg_rating')) {
                $t->decimal('avg_rating',3,2)->default(0);
            }
            if (!Schema::hasColumn('services','reviews_count')) {
                $t->unsignedInteger('reviews_count')->default(0);
            }
            $t->index(['avg_rating','reviews_count']);
        });
    }

    public function down(): void {
        Schema::table('services', function (Blueprint $t) {
            if (Schema::hasColumn('services','avg_rating')) $t->dropColumn('avg_rating');
            if (Schema::hasColumn('services','reviews_count')) $t->dropColumn('reviews_count');
        });
    }
};
