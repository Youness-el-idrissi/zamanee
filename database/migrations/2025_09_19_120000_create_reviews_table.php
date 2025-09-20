<?php
// database/migrations/2025_09_19_120000_alter_reviews_for_public_feedback.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('reviews', function (Blueprint $t) {
            // rendre user_id nullable (avis anonymes / publics)
            $t->foreignId('user_id')->nullable()->change();

            // infos publiques optionnelles
            $t->string('first_name', 120)->nullable()->after('user_id');
            $t->string('last_name', 120)->nullable()->after('first_name');
            $t->string('phone', 40)->nullable()->after('last_name');
        });
    }
    public function down(): void {
        Schema::table('reviews', function (Blueprint $t) {
            $t->dropColumn(['first_name','last_name','phone']);
            $t->foreignId('user_id')->nullable(false)->change();
        });
    }
};
