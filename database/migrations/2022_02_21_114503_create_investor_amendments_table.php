<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvestorAmendmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investor_amendments', function (Blueprint $table) {
            $table->id();
            $table->text('InvestorName')->nullable();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('InvestorNationality_id')->nullable();
            $table->text('LocalAddress')->nullable();
            $table->text('ForeignAddress')->nullable();
            $table->text('InvestorPassport')->nullable();
            $table->text('NRC')->nullable();
            $table->text('phoneNo')->nullable();
            $table->integer('checkInvestorName')->nullable();
            $table->integer('checkAddress')->nullable();
            $table->integer('checkNationality')->nullable();
            $table->foreign('InvestorNationality_id')->references('id')->on('nationalities');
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
        Schema::dropIfExists('investor_amendments');
    }
}
