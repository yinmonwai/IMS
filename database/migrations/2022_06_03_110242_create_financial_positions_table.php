<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFinancialPositionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('financial_positions', function (Blueprint $table) {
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

            $table->double('LastYearIncomeKyat')->nullable();
            $table->double('CurrentIncomeKyat')->nullable();
            $table->double('EstimatedIncomeKyat')->nullable();
            $table->double('LastYearIncomeUS')->nullable();
            $table->double('CurrentIncomeUS')->nullable();
            $table->double('EstimatedIncomeUS')->nullable();
            $table->double('LastYearExpendKyat')->nullable();
            $table->double('CurrentExpendKyat')->nullable();
            $table->double('EstimatedExpendKyat')->nullable();
            $table->double('LastYearExpendUS')->nullable();
            $table->double('CurrentExpendUS')->nullable();
            $table->double('EstimatedExpendUS')->nullable();
            $table->double('LastYearProfitPreTaxKyat')->nullable();
            $table->double('CurrentProfitPreTaxKyat')->nullable();
            $table->double('EstimatedProfitPreTaxKyat')->nullable();
            $table->double('LastYearProfitPreTaxUS')->nullable();
            $table->double('CurrentProfitPreTaxUS')->nullable();
            $table->double('EstimatedProfitPreTaxUS')->nullable();
            $table->double('LastYearCommercialTaxKyat')->nullable();
            $table->double('CurrentCommercialTaxKyat')->nullable();
            $table->double('EstimatedCommercialTaxKyat')->nullable();
            $table->double('LastYearCommercialTaxUS')->nullable();
            $table->double('CurrentCommercialTaxUS')->nullable();
            $table->double('EstimatedCommercialTaxUS')->nullable();
            $table->double('LastYearIncomeTaxKyat')->nullable();
            $table->double('CurrentIncomeTaxKyat')->nullable();
            $table->double('EstimatedIncomeTaxKyat')->nullable();
            $table->double('LastYearIncomeTaxUS')->nullable();
            $table->double('CurrentIncomeTaxUS')->nullable();
            $table->double('EstimatedIncomeTaxUS')->nullable();
            $table->double('LastYearProfitPostTaxKyat')->nullable();
            $table->double('CurrentProfitPostTaxKyat')->nullable();
            $table->double('EstimatedProfitPostTaxKyat')->nullable();
            $table->double('LastYearProfitPostTaxUS')->nullable();
            $table->double('CurrentProfitPostTaxUS')->nullable();
            $table->double('EstimatedProfitPostTaxUS')->nullable();
            $table->double('FinancialLastYearTotalKyat')->nullable();
            $table->double('FinancialLastYearTotalUS')->nullable();
            $table->double('FinancialCurrentTotalKyat')->nullable();
            $table->double('FinancialCurrentTotalUS')->nullable();
            $table->double('FinancialEstimatedTotalKyat')->nullable();
            $table->double('FinancialEstimatedTotalUS')->nullable();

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
        Schema::dropIfExists('financial_positions');
    }
}
