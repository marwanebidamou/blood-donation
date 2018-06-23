<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCaravaneItinerairesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('caravane_itineraires', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('caravane_id')->unsigned()->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();          
            $table->time('heure_debut')->nullable();
            $table->time('heure_fin')->nullable();
            $table->string('region')->nullable();                       
            $table->string('lieu')->nullable();                       
            $table->integer('ville_id')->unsigned()->nullable();
            $table->integer('location_id')->unsigned()->nullable();

            $table->foreign('location_id')->references('id')->on('locations');
            $table->foreign('ville_id')->references('id')->on('villes'); 
            $table->foreign('caravane_id')->references('id')->on('caravanes');   
              

            $table->timestamps();
            $table->softDeletes();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('caravane_itineraires');
    }
}
