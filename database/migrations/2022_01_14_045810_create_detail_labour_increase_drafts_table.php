<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailLabourIncreaseDraftsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detail_labour_increase_drafts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');      
            $table->unsignedBigInteger('position_id');        
            $table->integer('quantity');
            $table->unsignedBigInteger('labourType_id'); 
            $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('detail_labour_increase_drafts');
    }
}
