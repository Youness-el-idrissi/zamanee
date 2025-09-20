<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('subservice_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subservice_id')->constrained('subservices')->cascadeOnDelete();
            $table->string('label_fr');
            $table->string('label_ar')->nullable();
            $table->integer('amount_cents');           // ex: 15000 => 150.00
            $table->string('currency', 3)->default('MAD');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('subservice_prices'); }
};