<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoanApprovalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loan_approvals', function (Blueprint $table) {
            $table->id();
            $table->text('loan_info_id')->nullable();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('loanType_id')->nullable();
            $table->text('loanAmendType');
            $table->text('LoanOrganization')->nullable();
            $table->double('LoanAmount')->nullable();
            $table->text('interest')->nullable();
            $table->double('inCashMMK')->nullable();
            $table->double('inKindMMK')->nullable();
            $table->double('inCashUSD')->nullable();
            $table->double('inKindUSD')->nullable();

            $table->double('originalCapital')->nullable();
            $table->double('changeCapital')->nullable();
            $table->double('originalLoan')->nullable();
            $table->double('changeLoan')->nullable();
            $table->double('originalAmount')->nullable();
            $table->double('changeAmount')->nullable();
            $table->unsignedBigInteger('currency_id')->nullable();
            $table->integer('check_loan_remove')->nullable();
            $table->integer('check_invest_amt_change')->nullable();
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
        Schema::dropIfExists('loan_approvals');
    }
}
