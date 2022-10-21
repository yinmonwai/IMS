<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnualReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('annual_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->text('InvestorName')->nullable();
            $table->integer('businessType_id')->nullable();
            $table->date('FromDate')->nullable();
            $table->date('ToDate')->nullable();
            $table->text('P_NameofEnterprise')->nullable();
            $table->text('NameofEnterprise')->nullable();
            $table->text('P_PermitNo')->nullable();
            $table->text('PermitNo')->nullable();
            $table->date('P_PermitDate')->nullable();
            $table->date('PermitDate')->nullable();
            $table->text('P_BusinessType')->nullable();
            $table->text('BusinessType')->nullable();
            $table->date('P_JVAgreeDate')->nullable();
            $table->date('JVAgreeDate')->nullable();
            $table->date('P_LeaseAgreeDate')->nullable();
            $table->date('LeaseAgreeDate')->nullable();
            $table->date('P_BOTAgreeDate')->nullable();
            $table->date('BOTAgreeDate')->nullable();
            $table->text('P_NoofIncorporation')->nullable();
            $table->text('NoofIncorporation')->nullable();
            $table->date('P_DateofIncorporation')->nullable();
            $table->date('DateofIncorporation')->nullable();
            $table->text('P_CompanyAddress')->nullable();
            $table->text('CompanyAddress')->nullable();
            $table->text('P_BusinessLocation')->nullable();
            $table->text('BusinessLocation')->nullable();
            $table->date('P_GovApprovalDate')->nullable();
            $table->date('GovApprovalDate')->nullable();
            $table->double('P_LandLeasePayment')->nullable();
            $table->double('LandLeasePayment')->nullable();
            $table->date('P_LandLeaseDate')->nullable();
            $table->date('LandLeaseDate')->nullable();
            $table->double('P_BankGruranteeAmt')->nullable();
            $table->double('BankGruranteeAmt')->nullable();
            $table->date('P_BankGruranteeDate')->nullable();
            $table->date('BankGruranteeDate')->nullable();
            $table->double('P_BankInsuranceAmt')->nullable();
            $table->double('BankInsuranceAmt')->nullable();
            $table->date('P_BankInsuranceDate')->nullable();
            $table->date('BankInsuranceDate')->nullable();
            $table->text('P_NoofBuilding')->nullable();
            $table->text('NoofBuilding')->nullable();
            $table->date('P_ConstructionDate')->nullable();
            $table->date('ConstructionDate')->nullable();
            $table->text('P_ConstructionProgress')->nullable();
            $table->text('ConstructionProgress')->nullable();
            $table->date('P_PeriodInitialDate')->nullable();
            $table->date('PeriodInitialDate')->nullable();
            $table->date('P_PeriodOfficialDate')->nullable();
            $table->date('PeriodOfficialDate')->nullable();
            $table->date('P_CommencementDate')->nullable();
            $table->date('CommencementDate')->nullable();
            $table->date('P_Others')->nullable();
            $table->date('Others')->nullable();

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
        Schema::dropIfExists('annual_reports');
    }
}
