
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trajets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('conducteur_id')->nullable();
            $table->string('depart');
            $table->string('destination');
            $table->date('date_depart');
            $table->time('heure_depart');
            $table->integer('places_disponibles');
            $table->decimal('prix', 8, 2);
         $table->string('telephone');
            $table->text('commentaire')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->string('statut')->default('Disponible');
            $table->timestamps();

           
            $table->foreign('conducteur_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trajets');
    }
};
