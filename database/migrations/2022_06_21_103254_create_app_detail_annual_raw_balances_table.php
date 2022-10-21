<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppDetailAnnualRawBalancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_detail_annual_raw_balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->integer('status_id')->nullable();
            $table->text('BudgetYear')->nullable();
            $table->double('ApprovedQty')->nullable();
            $table->double('ApprovedAmt')->nullable();
            $table->double('ApprovedImportQty')->nullable();
            $table->double('ApprovedImportAmt')->nullable();
            $table->double('ImportLicenceQty')->nullable();
            $table->double('ImportLicenceAmt')->nullable();
            $table->double('ActualImportQty')->nullable();
            $table->double('ActualImportAmt')->nullable();
            $table->double('ActualManufactureQty')->nullable();
            $table->double('ActualManufactureAmt')->nullable();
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
        Schema::dropIfExists('app_detail_annual_raw_balances');
    }
}
