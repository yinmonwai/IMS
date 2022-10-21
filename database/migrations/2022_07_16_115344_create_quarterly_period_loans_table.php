<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuarterlyPeriodLoansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quarterly_period_loans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quarterly_report_id')->nullable();
            $table->unsignedBigInteger('profile_id');
            $table->unsignedBigInteger('quarterly_share_id');
            $table->unsignedBigInteger('loanType_id');
            $table->unsignedBigInteger('currency_id');
            $table->double('debtInsLast');
            $table->double('newDebtLast');
            $table->double('debtExtLast');
            $table->double('totalDebtLast');
            $table->double('debtIns');
            $table->double('newDebt');
            $table->double('debtExt');
            $table->double('debt');
            $table->double('totalDebtIns');
            $table->double('totalNewDebt');
            $table->double('totalDebtExt');
            $table->double('totalDebt');
            $table->foreign('quarterly_report_id')->references('id')->on('quarterly_period_reports');
            $table->foreign('loanType_id')->references('id')->on('loan_types');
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
        Schema::dropIfExists('quarterly_period_loans');
    }
}
