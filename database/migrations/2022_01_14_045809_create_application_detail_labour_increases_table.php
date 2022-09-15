<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationDetailLabourIncreasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_detail_labour_increases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->unsignedBigInteger('profile_id');      
            $table->unsignedBigInteger('position_id');        
            $table->integer('quantity');
            $table->integer('old_quantity')->nullable();
            $table->unsignedBigInteger('labourType_id'); 
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
            $table->foreign('profile_id')->references('id')->on('profiles');
            $table->foreign('position_id')->references('id')->on('positions');
            $table->foreign('labourType_id')->references('id')->on('labour_types');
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
        Schema::dropIfExists('application_detail_labour_increases');
    }
}
