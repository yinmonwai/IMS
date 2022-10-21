<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCostofOperationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('costof_operations', function (Blueprint $table) {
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

            $table->double('LastYearMaintenceCostKyat')->nullable();
            $table->double('LastYearMaintenceCostUS')->nullable();
            $table->double('CurrentMaintenceCostKyat')->nullable();
            $table->double('CurrentMaintenceCostUS')->nullable();
            $table->double('EstimatedMaintenceCostKyat')->nullable();
            $table->double('EstimatedMaintenceCostUS')->nullable();
            $table->double('LastYearDepositKyat')->nullable();
            $table->double('LastYearDepositUS')->nullable();
            $table->double('CurrentDepositKyat')->nullable();
            $table->double('CurrentDepositUS')->nullable();
            $table->double('EstimatedDepositKyat')->nullable();
            $table->double('EstimatedDepositUS')->nullable();

            $table->double('LastYearRoomRentKyat')->nullable();
            $table->double('LastYearRoomRentUS')->nullable();
            $table->double('CurrentRoomRentKyat')->nullable();
            $table->double('CurrentRoomRentUS')->nullable();
            $table->double('EstimatedRoomRentKyat')->nullable();
            $table->double('EstimatedRoomRentUS')->nullable();
            $table->double('LastYearFoodKyat')->nullable();
            $table->double('LastYearFoodUS')->nullable();
            $table->double('CurrentFoodKyat')->nullable();
            $table->double('CurrentFoodUS')->nullable();
            $table->double('EstimatedFoodKyat')->nullable();
            $table->double('EstimatedFoodUS')->nullable();
            $table->double('LastYearLandLeaseKyat')->nullable();
            $table->double('LastYearLandLeaseUS')->nullable();
            $table->double('CurrentLandLeaseKyat')->nullable();
            $table->double('CurrentLandLeaseUS')->nullable();
            $table->double('EstimatedLandLeaseKyat')->nullable();
            $table->double('EstimatedLandLeaseUS')->nullable();

            $table->double('LastYearRawKyat')->nullable();
            $table->double('LastYearRawUS')->nullable();
            $table->double('CurrentRawKyat')->nullable();
            $table->double('CurrentRawUS')->nullable();
            $table->double('EstimatedRawKyat')->nullable();
            $table->double('EstimatedRawUS')->nullable();
            $table->double('LastYearLabourCostKyat')->nullable();
            $table->double('LastYearLabourCostUS')->nullable();
            $table->double('CurrentLabourCostKyat')->nullable();
            $table->double('CurrentLabourCostUS')->nullable();
            $table->double('EstimatedLabourCostKyat')->nullable();
            $table->double('EstimatedLabourCostUS')->nullable();
            $table->double('LastYearFactoryCostKyat')->nullable();
            $table->double('LastYearFactoryCostUS')->nullable();
            $table->double('CurrentFactoryCostKyat')->nullable();
            $table->double('CurrentFactoryCostUS')->nullable();
            $table->double('EstimatedFactoryCostKyat')->nullable();
            $table->double('EstimatedFactoryCostUS')->nullable();
            $table->double('LastYearDistributionCostKyat')->nullable();
            $table->double('LastYearDistributionCostUS')->nullable();
            $table->double('CurrentDistributionCostKyat')->nullable();
            $table->double('CurrentDistributionCostUS')->nullable();
            $table->double('EstimatedDistributionCostKyat')->nullable();
            $table->double('EstimatedDistributionCostUS')->nullable();

            $table->double('LastYearOperationCostKyat')->nullable();
            $table->double('LastYearOperationCostUS')->nullable();
            $table->double('CurrentOperationCostKyat')->nullable();
            $table->double('CurrentOperationCostUS')->nullable();
            $table->double('EstimatedOperationCostKyat')->nullable();
            $table->double('EstimatedOperationCostUS')->nullable();

            $table->double('LastYearSalaryKyat')->nullable();
            $table->double('LastYearSalaryUS')->nullable();
            $table->double('CurrentSalaryKyat')->nullable();
            $table->double('CurrentSalaryUS')->nullable();
            $table->double('EstimatedSalaryKyat')->nullable();
            $table->double('EstimatedSalaryUS')->nullable();
            $table->double('LastYearServiceCostKyat')->nullable();
            $table->double('LastYearServiceCostUS')->nullable();
            $table->double('CurrentServiceCostKyat')->nullable();
            $table->double('CurrentServiceCostUS')->nullable();
            $table->double('EstimatedServiceCostKyat')->nullable();
            $table->double('EstimatedServiceCostUS')->nullable();
            $table->double('LastYearAdminCostKyat')->nullable();
            $table->double('LastYearAdminCostUS')->nullable();
            $table->double('CurrentAdminCostKyat')->nullable();
            $table->double('CurrentAdminCostUS')->nullable();
            $table->double('EstimatedAdminCostKyat')->nullable();
            $table->double('EstimatedAdminCostUS')->nullable();
            $table->double('LastYearOtherCostKyat')->nullable();
            $table->double('LastYearOtherCostUS')->nullable();
            $table->double('CurrentOtherCostKyat')->nullable();
            $table->double('CurrentOtherCostUS')->nullable();
            $table->double('EstimatedOtherCostKyat')->nullable();
            $table->double('EstimatedOtherCostUS')->nullable();
            $table->double('LastYearInsuranceKyat')->nullable();
            $table->double('LastYearInsuranceUS')->nullable();
            $table->double('CurrentInsuranceKyat')->nullable();
            $table->double('CurrentInsuranceUS')->nullable();
            $table->double('EstimatedInsuranceKyat')->nullable();
            $table->double('EstimatedInsuranceUS')->nullable();
            $table->double('LastYearDepreciationKyat')->nullable();
            $table->double('LastYearDepreciationUS')->nullable();
            $table->double('CurrentDepreciationKyat')->nullable();
            $table->double('CurrentDepreciationUS')->nullable();
            $table->double('EstimatedDepreciationKyat')->nullable();
            $table->double('EstimatedDepreciationUS')->nullable();
            $table->double('LastYearInterestKyat')->nullable();
            $table->double('LastYearInterestUS')->nullable();
            $table->double('CurrentInterestKyat')->nullable();
            $table->double('CurrentInterestUS')->nullable();
            $table->double('EstimatedInterestKyat')->nullable();
            $table->double('EstimatedInterestUS')->nullable();
            $table->double('LastYearCommercialTaxKyat')->nullable();
            $table->double('LastYearCommercialTaxUS')->nullable();
            $table->double('CurrentCommercialTaxKyat')->nullable();
            $table->double('CurrentCommercialTaxUS')->nullable();
            $table->double('EstimatedCommercialTaxKyat')->nullable();
            $table->double('EstimatedCommercialTaxUS')->nullable();
            $table->double('LastYearIncomeTaxKyat')->nullable();
            $table->double('LastYearIncomeTaxUS')->nullable();
            $table->double('CurrentIncomeTaxKyat')->nullable();
            $table->double('CurrentIncomeTaxUS')->nullable();
            $table->double('EstimatedIncomeTaxKyat')->nullable();
            $table->double('EstimatedIncomeTaxUS')->nullable();
            $table->double('LastYearOtherKyat')->nullable();
            $table->double('LastYearOtherUS')->nullable();
            $table->double('CurrentOtherKyat')->nullable();
            $table->double('CurrentOtherUS')->nullable();
            $table->double('EstimatedOtherKyat')->nullable();
            $table->double('EstimatedOtherUS')->nullable();
            $table->double('LastYearTotalKyat')->nullable();
            $table->double('LastYearTotalUS')->nullable();
            $table->double('CurrentTotalKyat')->nullable();
            $table->double('CurrentTotalUS')->nullable();
            $table->double('EstimatedTotalKyat')->nullable();
            $table->double('EstimatedTotalUS')->nullable();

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
        Schema::dropIfExists('costof_operations');
    }
}
