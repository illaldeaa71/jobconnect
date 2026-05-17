<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // recruteur
            $table->string('titre');
            $table->text('description');
            $table->string('entreprise');
            $table->string('lieu');
            $table->enum('type_contrat', ['CDI', 'CDD', 'Stage', 'Freelance', 'Alternance']);
            $table->decimal('salaire_min', 8, 2)->nullable();
            $table->decimal('salaire_max', 8, 2)->nullable();
            $table->string('secteur');
            $table->string('niveau_experience')->default('Débutant');
            $table->date('date_limite')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offres');
    }
};
