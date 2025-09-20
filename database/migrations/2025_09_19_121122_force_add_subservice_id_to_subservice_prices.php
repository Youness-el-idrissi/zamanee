<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('subservice_prices', function (Blueprint $t) {
            // Ajoute la colonne si elle n'existe pas
            if (!Schema::hasColumn('subservice_prices', 'subservice_id')) {
                $t->unsignedBigInteger('subservice_id')->after('id');
                $t->index('subservice_id', 'subprice_subservice_id_idx');
                // FK avec cascade
                $t->foreign('subservice_id', 'subprice_subservice_id_fk')
                  ->references('id')->on('subservices')
                  ->onDelete('cascade');
            }

            // Ajoute sort si absent
            if (!Schema::hasColumn('subservice_prices', 'sort')) {
                $t->unsignedInteger('sort')->default(0)->index('subprice_sort_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::table('subservice_prices', function (Blueprint $t) {
            if (Schema::hasColumn('subservice_prices', 'subservice_id')) {
                // Supprime d'abord la FK si elle existe
                try { $t->dropForeign('subprice_subservice_id_fk'); } catch (\Throwable $e) {}
                try { $t->dropIndex('subprice_subservice_id_idx'); } catch (\Throwable $e) {}
                $t->dropColumn('subservice_id');
            }
            if (Schema::hasColumn('subservice_prices', 'sort')) {
                try { $t->dropIndex('subprice_sort_idx'); } catch (\Throwable $e) {}
                $t->dropColumn('sort');
            }
        });
    }
};
