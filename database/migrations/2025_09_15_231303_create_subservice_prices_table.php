<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('subservice_prices', function (Blueprint $t) {
            if (!Schema::hasColumn('subservice_prices','subservice_id')) {
                // si des lignes existent déjà, commence en nullable, backfill, puis NOT NULL (plus tard)
                $t->foreignId('subservice_id')->nullable()->constrained('subservices')->cascadeOnDelete();
            }
            if (!Schema::hasColumn('subservice_prices','sort')) {
                $t->unsignedInteger('sort')->default(0)->index();
            }
        });
    }
    public function down(): void {
        Schema::table('subservice_prices', function (Blueprint $t) {
            if (Schema::hasColumn('subservice_prices','subservice_id')) {
                $t->dropConstrainedForeignId('subservice_id'); // Laravel >=10
            }
            if (Schema::hasColumn('subservice_prices','sort')) {
                $t->dropColumn('sort');
            }
        });
    }
};

