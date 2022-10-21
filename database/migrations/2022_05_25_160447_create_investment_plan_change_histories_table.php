<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvestmentPlanChangeHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investment_plan_change_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->unsignedBigInteger('profile_id');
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
 
            $table->unsignedBigInteger('currency_id')->nullable();
            $table->double('cashTotal')->nullable();
            $table->double('machineTotal')->nullable();
            $table->double('vehicleTotal')->nullable();
            $table->double('rawTotal')->nullable();
            $table->double('buildingTotal')->nullable();
            $table->double('constructionTotal')->nullable();
            $table->double('furnitureTotal')->nullable();
            $table->double('intellectualTotal')->nullable();
            $table->foreign('profile_id')->references('id')->on('profiles');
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
        Schema::dropIfExists('investment_plan_change_histories');
    }
}
