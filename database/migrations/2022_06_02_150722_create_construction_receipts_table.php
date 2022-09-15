<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConstructionReceiptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('construction_receipts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('report_id')->nullable();
            $table->date('LastYearStart')->nullable();
            $table->date('LastYearEnd')->nullable();
            $table->date('CurrentYearStart')->nullable();
            $table->date('CurrentYearEnd')->nullable();
            $table->date('EstimatedYearStart')->nullable();
            $table->date('EstimatedYearEnd')->nullable();
            $table->double('LastYearLandUse')->nullable();
            $table->double('CurrentLandUse')->nullable();
            $table->double('EstimatedLandUse')->nullable();
            $table->double('LastYearVehicle')->nullable();
            $table->double('CurrentVehicle')->nullable();
            $table->double('EstimatedVehicle')->nullable();
            $table->double('LastYearVehicleMedium')->nullable();
            $table->double('CurrentVehicleMedium')->nullable();
            $table->double('EstimatedVehicleMedium')->nullable();
            $table->double('LastYearPessengerBus')->nullable();
            $table->double('CurrentPessengerBus')->nullable();
            $table->double('EstimatedPessengerBus')->nullable();
            $table->double('LastYearTruckMedium')->nullable();
            $table->double('CurrentTruckMedium')->nullable();
            $table->double('EstimatedTruckMedium')->nullable();
            $table->double('LastYearTruckLarge')->nullable();
            $table->double('CurrentTruckLarge')->nullable();
            $table->double('EstimatedTruckLarge')->nullable();
            $table->double('LastYearBridgeUse')->nullable();
            $table->double('CurrentBridgeUse')->nullable();
            $table->double('EstimatedBridgeUse')->nullable();
            $table->double('LastYearIncome')->nullable();
            $table->double('CurrentIncome')->nullable();
            $table->double('EstimatedIncome')->nullable();
            $table->double('LastYearOthers')->nullable();
            $table->double('CurrentOthers')->nullable();
            $table->double('EstimatedOthers')->nullable();

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('profile_id')->references('id')->on('profiles');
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
        Schema::dropIfExists('construction_receipts');
    }
}
