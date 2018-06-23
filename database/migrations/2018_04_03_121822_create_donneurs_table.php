<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDonneursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('donneurs', function (Blueprint $table) {
            $table->integer('id', false, true);
            $table->string('code_postal')->nullable();            
            $table->string('cin')->nullable();
            $table->string('groupe_sanguin')->nullable();
            $table->date('derniere_don')->nullable();            
            $table->integer('ville_id',false,true)->nullable();

            $table->primary('id');
            $table->foreign('id')->references('id')->on('users')->onDelete('cascade');

            $table->foreign('ville_id')->references('id')->on('villes');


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
        Schema::dropIfExists('donneurs');
    }
}
