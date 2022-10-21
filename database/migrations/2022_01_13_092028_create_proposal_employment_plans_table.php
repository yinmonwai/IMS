<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposalEmploymentPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposal_employment_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->integer('localYear1')->nullable();
            $table->integer('foreignYear1')->nullable();
            $table->integer('localYear2')->nullable();
            $table->integer('foreignYear2')->nullable();
            $table->integer('localYear3')->nullable();
            $table->integer('foreignYear3')->nullable();
            $table->integer('localYear4')->nullable();
            $table->integer('foreignYear4')->nullable();
            $table->integer('localYear5')->nullable();
            $table->integer('foreignYear5')->nullable();
            $table->integer('localYear6')->nullable();
            $table->integer('foreignYear6')->nullable();
            $table->integer('localYear7')->nullable();
            $table->integer('foreignYear7')->nullable();
            $table->integer('localYear8')->nullable();
            $table->integer('foreignYear8')->nullable();
            $table->integer('localYear9')->nullable();
            $table->integer('foreignYear9')->nullable();
            $table->integer('localYear10')->nullable();
            $table->integer('foreignYear10')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('proposal_employment_plans');
    }
}
