<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReplyLetterReceiversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reply_letter_receivers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->text('SendTo')->nullable();
            $table->text('CopyTo')->nullable();
            $table->text('Description')->nullable();
            $table->text('ApproveLetter')->nullable();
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
        Schema::dropIfExists('reply_letter_receivers');
    }
}
