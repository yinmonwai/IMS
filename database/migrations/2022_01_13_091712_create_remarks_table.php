<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRemarksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('remarks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->integer('ApplyTimes');
            $table->unsignedBigInteger('fromAdmin_id');
            $table->unsignedBigInteger('fromRank_id');
            $table->unsignedBigInteger('toAdmin_id');
            $table->unsignedBigInteger('toRank_id');
            $table->string('SubmittedStatus');
            $table->text('comment')->nullable();
            $table->date('CommentDate')->nullable();
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
            $table->foreign('fromAdmin_id')->references('id')->on('admins');
            $table->foreign('fromRank_id')->references('id')->on('ranks');
            $table->foreign('toAdmin_id')->references('id')->on('admins');
            $table->foreign('toRank_id')->references('id')->on('ranks');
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
        Schema::dropIfExists('remarks');
    }
}
