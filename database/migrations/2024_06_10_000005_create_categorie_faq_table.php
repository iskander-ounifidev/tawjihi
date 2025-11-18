<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('categorie_faq', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->timestamps();
        });

        // Ajout de la colonne de liaison dans la table faq
        Schema::table('faq', function (Blueprint $table) {
            $table->unsignedBigInteger('categorie_faq_id')->nullable()->after('id');
            $table->foreign('categorie_faq_id')->references('id')->on('categorie_faq')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('faq', function (Blueprint $table) {
            $table->dropForeign(['categorie_faq_id']);
            $table->dropColumn('categorie_faq_id');
        });
        Schema::dropIfExists('categorie_faq');
    }
};
