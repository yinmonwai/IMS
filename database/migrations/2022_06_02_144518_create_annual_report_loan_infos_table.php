<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnualReportLoanInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('annual_report_loan_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('report_id')->nullable();
            $table->double('ProposalLoanPrincipal')->nullable();
            $table->double('ProposalLoanInterest')->nullable();
            $table->double('ProposalForeignPrincipal')->nullable();
            $table->double('ProposalForeignInterest')->nullable();
            $table->double('FiscalYearLoanPrincipal')->nullable();
            $table->double('FiscalYearLoanInterest')->nullable();
            $table->double('FiscalYearForeignPrincipal')->nullable();
            $table->double('FiscalYearForeignInterest')->nullable();
            $table->double('DebtLoanPrincipal')->nullable();
            $table->double('DebtLoanInterest')->nullable();
            $table->double('DebtForeignPrincipal')->nullable();
            $table->double('DebtForeignInterest')->nullable();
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
        Schema::dropIfExists('annual_report_loan_infos');
    }
}
