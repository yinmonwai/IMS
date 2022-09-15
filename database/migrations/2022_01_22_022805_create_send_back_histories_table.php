<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSendBackHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('send_back_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->integer('ApplyTimes');
            $table->date('SendBackDate');
            $table->text('SendBackComment');
            $table->unsignedBigInteger('sendbackAdmin_id');
            $table->unsignedBigInteger('sendbackRank_id');
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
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
        Schema::dropIfExists('send_back_histories');
    }
}
