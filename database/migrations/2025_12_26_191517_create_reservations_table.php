<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

   
            $table->foreignId('passager_id')->constrained('users')->onDelete('cascade');

           
            $table->foreignId('trajet_id')->constrained('trajets')->onDelete('cascade');

            $table->integer('places_reservees')->default(1);

           
            $table->enum('statut', ['active', 'annulee', 'terminee'])->default('active');

            $table->timestamp('annulee_a')->nullable();
            $table->enum('annulee_par', ['passager', 'conducteur'])->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
