<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppDetailReinvestmentAmountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_detail_reinvestment_amounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('BudgetYear')->nullable();
            $table->text('ReinvestBudgetYear')->nullable();
            $table->text('FromDate')->nullable();
            $table->text('ToDate')->nullable();
            $table->double('Profit')->nullable();
            $table->integer('ReinvestCurrency')->nullable();
            $table->text('ApprovedYear')->nullable();
            $table->text('ApprovedYearFrom')->nullable();
            $table->text('ApprovedYearTo')->nullable();
            $table->text('TaxIncentiveYear')->nullable();
            $table->text('TaxYearFrom')->nullable();
            $table->text('TaxYearTo')->nullable();
            $table->double('TaxIncentiveProfit')->nullable();
            $table->integer('TaxCurrency')->nullable();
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
        Schema::dropIfExists('app_detail_reinvestment_amounts');
    }
}
