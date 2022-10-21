<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabourIncreaseOpeningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('labour_increase_openings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('position_id'); 
            $table->unsignedBigInteger('profile_id')->nullable(); 
            $table->unsignedBigInteger('user_id'); 
            $table->integer('quantity'); 
            $table->unsignedBigInteger('labourType_id'); 
            $table->enum('finish', ['yes', 'no']);
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('labourType_id')->references('id')->on('labour_types');
            $table->foreign('position_id')->references('id')->on('positions');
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
        Schema::dropIfExists('labour_increase_openings');
    }
}
