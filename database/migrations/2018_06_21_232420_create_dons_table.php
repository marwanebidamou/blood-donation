<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dons', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('donneur_id')->unsigned()->nullable();
            $table->integer('centre_id')->unsigned()->nullable();
            $table->integer('itineraire_id')->unsigned()->nullable();
            $table->date('date')->nullable();
            $table->time('heure')->nullable();
            $table->string('observation')->nullable();
            $table->integer('rdv_id')->unsigned()->nullable();

            $table->foreign('donneur_id')->references('id')->on('donneurs');
            $table->foreign('centre_id')->references('id')->on('centres');
            $table->foreign('itineraire_id')->references('id')->on('caravane_itineraires');
            $table->foreign('rdv_id')->references('id')->on('rdv');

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
        Schema::dropIfExists('dons');
    }
}
