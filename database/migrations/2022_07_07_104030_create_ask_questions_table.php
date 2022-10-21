<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAskQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ask_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->string('ChangeType')->nullable();
            $table->string('IsChangeRaw')->nullable();
            $table->string('IsChangeMachine')->nullable();
            $table->string('IsChangeInv')->nullable();
            $table->string('IsChangeEmployee')->nullable();
            $table->integer('IsChangeShare')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('ask_questions');
    }
}
