<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposalCapitalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposal_capitals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('currency_id')->nullable();

            $table->double('ForeignCapitalAmount')->nullable();
            $table->double('ApproveInvestAmountUSD')->nullable();
            $table->double('ApproveInvestAmountMMK')->nullable();
            $table->double('TotalApproveAmount')->nullable();
            $table->double('cashLocal')->nullable();
            $table->double('cashForeign')->nullable();
            $table->double('loanLocal')->nullable();
            $table->double('loanForeign')->nullable();
        
            $table->double('cashMMK')->nullable();
            $table->double('cashUSD')->nullable();
            $table->double('machineMMK')->nullable();
            $table->double('machineUSD')->nullable();
            $table->double('rawMMK')->nullable();
            $table->double('rawUSD')->nullable();
            $table->double('constructionMMK')->nullable();
            $table->double('constructionUSD')->nullable();
            $table->double('vehicleMMK')->nullable();
            $table->double('vehicleUSD')->nullable();
            $table->double('buildingMMK')->nullable();
            $table->double('buildingUSD')->nullable();
            $table->double('furnitureMMK')->nullable();
            $table->double('furnitureUSD')->nullable();
            $table->double('intellectualUSD')->nullable();
            $table->double('intellectualMMK')->nullable();
    
            $table->double('cashTotal')->nullable();
            $table->double('machineTotal')->nullable();
            $table->double('vehicleTotal')->nullable();
            $table->double('rawTotal')->nullable();
            $table->double('buildingTotal')->nullable();
            $table->double('constructionTotal')->nullable();
            $table->double('furnitureTotal')->nullable();
            $table->double('intellectualTotal')->nullable();
      
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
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
        Schema::dropIfExists('proposal_capitals');
    }
}
