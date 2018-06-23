<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCaravanesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('caravanes', function (Blueprint $table) {
            $table->integer('id', false, true);

            $table->string('description')->nullable();     
            $table->string('slogan')->nullable();
            $table->string('objectif')->nullable();
            $table->string('duree')->nullable();                       

            $table->timestamps();
            $table->softDeletes();

            $table->primary('id');
            $table->foreign('id')->references('id')->on('centres')->onDelete('cascade');          
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('caravanes');
    }
}
