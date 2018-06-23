<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRdvTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rdv', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('donneur_id')->unsigned()->nullable();
            $table->integer('centre_id')->unsigned()->nullable();
            $table->integer('itineraire_id')->unsigned()->nullable();
            $table->date('date_planifier')->nullable();
            $table->time('heure_planifier')->nullable();
            $table->string('statut')->nullable();
            $table->string('observation')->nullable();

            $table->integer('don_id')->unsigned()->nullable();

            $table->foreign('donneur_id')->references('id')->on('donneurs');
            $table->foreign('centre_id')->references('id')->on('centres');

            $table->foreign('itineraire_id')->references('id')->on('caravane_itineraires');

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
        Schema::dropIfExists('rdv');
    }
}
