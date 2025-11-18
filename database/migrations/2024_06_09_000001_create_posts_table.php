<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->text('content');
            $table->string('image', 255)->nullable();
            $table->unsignedBigInteger('author_id');
            $table->timestamp('published_at')->nullable();
            $table->index('published_at'); // Ajout d'un index sur published_at pour les requêtes publiques
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Ne créez PAS la table post_category ici si la table categories n'est pas encore créée !
        // Déplacez la création de la table post_category dans une migration séparée
    }

    public function down()
    {
        // Drop la table pivot d'abord pour éviter les erreurs de clé étrangère
        Schema::dropIfExists('post_category');
        Schema::dropIfExists('posts');
    }
};
