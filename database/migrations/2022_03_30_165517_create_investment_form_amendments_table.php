<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvestmentFormAmendmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investment_form_amendments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('InvestmentType')->nullable();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->integer('checkFormOfInvest')->nullable();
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
        Schema::dropIfExists('investment_form_amendments');
    }
}
