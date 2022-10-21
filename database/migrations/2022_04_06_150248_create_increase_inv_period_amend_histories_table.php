<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncreaseInvPeriodAmendHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('increase_inv_period_amend_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->date('InvestmentStartDate')->nullable();
            $table->date('InvestmentEndDate')->nullable();
            $table->text('InvestmentPeriod')->nullable();
            $table->integer('InvYear')->nullable();
            $table->integer('InvMonth')->nullable();
            $table->integer('InvDay')->nullable();
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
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
        Schema::dropIfExists('increase_inv_period_amend_histories');
    }
}
