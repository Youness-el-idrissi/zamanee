<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('subservice_prices', function (Blueprint $t) {
            // FK déjà ajoutée plus tôt, on ne la touche pas ici.

            if (!Schema::hasColumn('subservice_prices','label_fr')) {
                // si tu avais une colonne "label", on peut la renommer plutôt que créer :
                if (Schema::hasColumn('subservice_prices','label')) {
                    // require doctrine/dbal si rename -> sinon commente la ligne suivante et garde label_fr séparé
                    $t->renameColumn('label','label_fr');
                } else {
                    $t->string('label_fr',180)->nullable()->after('subservice_id');
                }
            }

            if (!Schema::hasColumn('subservice_prices','label_ar')) {
                $t->string('label_ar',180)->nullable()->after('label_fr');
            }

            if (!Schema::hasColumn('subservice_prices','amount_cents')) {
                $t->unsignedInteger('amount_cents')->default(0)->after('label_ar');
            }

            if (!Schema::hasColumn('subservice_prices','currency')) {
                $t->char('currency',3)->default('MAD')->after('amount_cents');
            }

            if (!Schema::hasColumn('subservice_prices','sort')) {
                $t->unsignedInteger('sort')->default(0)->after('currency')->index();
            }

            if (!Schema::hasColumn('subservice_prices','is_active')) {
                $t->boolean('is_active')->default(true)->after('sort')->index();
            }

            // timestamps si absents
            if (!Schema::hasColumn('subservice_prices','created_at')) {
                $t->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('subservice_prices','updated_at')) {
                $t->timestamp('updated_at')->nullable();
            }
        });

        // Backfill optionnel : si tu avais une ancienne colonne "price" décimale
        if (Schema::hasColumn('subservice_prices','price') && Schema::hasColumn('subservice_prices','amount_cents')) {
            DB::statement('UPDATE subservice_prices SET amount_cents = ROUND(price * 100) WHERE (amount_cents = 0 OR amount_cents IS NULL) AND price IS NOT NULL');
            // Tu peux ensuite drop "price" dans une migration séparée si tu veux.
        }
    }

    public function down(): void
    {
        Schema::table('subservice_prices', function (Blueprint $t) {
            // on peut laisser vide pour éviter de casser en rollback,
            // ou supprimer les colonnes ajoutées si nécessaire.
        });
    }
};
