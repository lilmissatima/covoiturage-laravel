<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
          

            $table->string('password');
               $table->enum('role', ['conducteur','passager'])->default('passager');

           
            $table->float('moyenne_conducteur')->default(0);
            $table->float('moyenne_passager')->default(0);
            $table->integer('nb_trajets_conducteur')->default(0);
            $table->integer('nb_trajets_passager')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
