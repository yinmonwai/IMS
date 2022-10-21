<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElectricityProductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('electricity_productions', function (Blueprint $table) {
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

            $table->string('AmtofElecCounting')->nullable();
            $table->double('LastYearAmtofElecQty')->nullable();
            $table->double('LastYearAmtofElecAmt')->nullable();
            $table->double('CurrentAmtofElecQty')->nullable();
            $table->double('CurrentAmtofElecAmt')->nullable();
            $table->double('EstimatedAmtofElecQty')->nullable();
            $table->double('EstimatedAmtofElecAmt')->nullable();
            $table->string('LossInProductCounting')->nullable();
            $table->double('LastYearLossInProductQty')->nullable();
            $table->double('LastYearLossInProductAmt')->nullable();
            $table->double('CurrentLossInProductQty')->nullable();
            $table->double('CurrentLossInProductAmt')->nullable();
            $table->double('EstimatedLossInProductQty')->nullable();
            $table->double('EstimatedLossInProductAmt')->nullable();
            $table->string('EmissionOfElecCounting')->nullable();
            $table->double('LastYearEmissionOfElecQty')->nullable();
            $table->double('LastYearEmissionOfElecAmt')->nullable();
            $table->double('CurrentEmissionOfElecQty')->nullable();
            $table->double('CurrentEmissionOfElecAmt')->nullable();
            $table->double('EstimatedEmissionOfElecQty')->nullable();
            $table->double('EstimatedEmissionOfElecAmt')->nullable();
            $table->string('AmtOfElecGovCounting')->nullable();
            $table->double('LastYearAmtOfElecGovQty')->nullable();
            $table->double('LastYearAmtOfElecGovAmt')->nullable();
            $table->double('CurrentAmtOfElecGovQty')->nullable();
            $table->double('CurrentAmtOfElecGovAmt')->nullable();
            $table->double('EstimatedAmtOfElecGovQty')->nullable();
            $table->double('EstimatedAmtOfElecGovAmt')->nullable();
            $table->string('AmtOfElecPublicCounting')->nullable();
            $table->double('LastYearAmtOfElecPublicQty')->nullable();
            $table->double('LastYearAmtOfElecPublicAmt')->nullable();
            $table->double('CurrentAmtOfElecPublicQty')->nullable();
            $table->double('CurrentAmtOfElecPublicAmt')->nullable();
            $table->double('EstimatedAmtOfElecPublicQty')->nullable();
            $table->double('EstimatedAmtOfElecPublicAmt')->nullable();
            $table->string('AmtOfElecStaffCounting')->nullable();
            $table->double('LastYearAmtOfElecStaffQty')->nullable();
            $table->double('LastYearAmtOfElecStaffAmt')->nullable();
            $table->double('CurrentAmtOfElecStaffQty')->nullable();
            $table->double('CurrentAmtOfElecStaffAmt')->nullable();
            $table->double('EstimatedAmtOfElecStaffQty')->nullable();
            $table->double('EstimatedAmtOfElecStaffAmt')->nullable();
            $table->string('AmtOfElecCommercialCounting')->nullable();
            $table->double('LastYearAmtOfElecCommercialQty')->nullable();
            $table->double('LastYearAmtOfElecCommercialAmt')->nullable();
            $table->double('CurrentAmtOfElecCommercialQty')->nullable();
            $table->double('CurrentAmtOfElecCommercialAmt')->nullable();
            $table->double('EstimatedAmtOfElecCommercialQty')->nullable();
            $table->double('EstimatedAmtOfElecCommercialAmt')->nullable();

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
        Schema::dropIfExists('electricity_productions');
    }
}
