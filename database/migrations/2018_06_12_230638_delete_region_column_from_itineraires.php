<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class DeleteRegionColumnFromItineraires extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('caravane_itineraires', function (Blueprint $table) {
            //
            $table->dropColumn('region');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('caravane_itineraires', function (Blueprint $table) {
            //
            $table->string('region')->nullable();

        });
    }
}
