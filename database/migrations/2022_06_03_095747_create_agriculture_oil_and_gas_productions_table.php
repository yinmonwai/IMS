<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgricultureOilAndGasProductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('agriculture_oil_and_gas_productions', function (Blueprint $table) {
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

            $table->string('ProductionCounting')->nullable();
            $table->double('LastYearProductionQty')->nullable();
            $table->double('LastYearProductionAmt')->nullable();
            $table->double('CurrentProductionQty')->nullable();
            $table->double('CurrentProductionAmt')->nullable();
            $table->double('EstimatedProductionQty')->nullable();
            $table->double('EstimatedProductionAmt')->nullable();
            $table->string('ExportCounting')->nullable();
            $table->double('LastYearExportQty')->nullable();
            $table->double('LastYearExportAmt')->nullable();
            $table->double('CurrentExportQty')->nullable();
            $table->double('CurrentExportAmt')->nullable();
            $table->double('EstimatedExportQty')->nullable();
            $table->double('EstimatedExportAmt')->nullable();
            $table->string('SaleCountingUS')->nullable();
            $table->double('LastYearSaleQtyUS')->nullable();
            $table->double('LastYearSaleAmtUS')->nullable();
            $table->double('CurrentSaleQtyUS')->nullable();
            $table->double('CurrentSaleAmtUS')->nullable();
            $table->double('EstimatedSaleQtyUS')->nullable();
            $table->double('EstimatedSaleAmtUS')->nullable();
            $table->string('SaleCountingKyat')->nullable();
            $table->double('LastYearSaleQtyKyat')->nullable();
            $table->double('LastYearSaleAmtKyat')->nullable();
            $table->double('CurrentSaleQtyKyat')->nullable();
            $table->double('CurrentSaleAmtKyat')->nullable();
            $table->double('EstimatedSaleQtyKyat')->nullable();
            $table->double('EstimatedSaleAmtKyat')->nullable();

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
        Schema::dropIfExists('oil_and_gas_productions');
    }
}
