// database/migrations/xxxx_xx_xx_xxxxxx_create_users_table.php - CORRIGÉ
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration // Adaptez le nom de la classe au nom du fichier
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 100)->unique();
            $table->timestamp('email_verified_at')->nullable(); // Bonne pratique à ajouter
            $table->string('password', 255);
            $table->enum('role', ['admin', 'editor', 'visitor'])->default('visitor');
            $table->rememberToken(); // Utilise la bonne méthode pour le token "Se souvenir de moi"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};