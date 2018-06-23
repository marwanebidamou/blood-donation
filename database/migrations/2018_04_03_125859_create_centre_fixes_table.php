<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCentreFixesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('centre_fixes', function (Blueprint $table) {
            $table->integer('id', false, true);

            $table->string('adresse')->nullable();     
            $table->string('image')->nullable();
            $table->integer('location_id')->unsigned()->nullable();
            $table->integer('ville_id')->unsigned()->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->primary('id');
            $table->foreign('id')->references('id')->on('centres')->onDelete('cascade');

            $table->foreign('location_id')->references('id')->on('locations');
            $table->foreign('ville_id')->references('id')->on('villes');           

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('centre_fixes');
    }
}
