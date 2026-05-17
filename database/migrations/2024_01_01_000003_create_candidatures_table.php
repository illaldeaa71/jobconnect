<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offre_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // candidat
            $table->text('lettre_motivation');
            $table->string('cv_path')->nullable();
            $table->enum('statut', ['en_attente', 'vue', 'acceptee', 'refusee'])->default('en_attente');
            $table->text('commentaire_recruteur')->nullable();
            $table->timestamps();

            // Un candidat ne peut postuler qu'une fois par offre
            $table->unique(['offre_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};
