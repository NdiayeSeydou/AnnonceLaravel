<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('commandes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('annonce_id')->constrained('annonces')->onDelete('cascade');
        $table->string('nom');
        $table->string('prenom');
        $table->string('email');
        $table->date('date_debut');
        $table->date('date_fin');
        $table->enum('status', ['en_attente', 'accepte', 'refuse'])->default('en_attente');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
