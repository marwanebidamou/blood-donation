<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmployeeCentersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_centers', function (Blueprint $table) {
            $table->integer('employee_id', false, true);
            $table->integer('center_id', false, true);
            
            $table->primary(['employee_id', 'center_id']);

            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('center_id')->references('id')->on('centres');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employee_centers');
    }
}
