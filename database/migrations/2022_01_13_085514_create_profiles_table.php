<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('status')->nullable();
            $table->text('CompanyName')->nullable();
            $table->text('PermitNo')->nullable();
            $table->date('PermitDate')->nullable();
            $table->text('CompanyRegistrationNo')->nullable();
            $table->date('CompanyRegistrationDate')->nullable()   ;
            $table->date('CommercialDate')->nullable();     
            $table->unsignedBigInteger('InvestmentType');
            $table->unsignedBigInteger('formOfInvestment')->nullable();
            $table->unsignedBigInteger('companyType_id')->nullable();
            $table->unsignedBigInteger('companyStatus_id')->nullable();
            $table->string('ForeginCompany')->nullable();
            $table->string('SmallCompany')->nullable();
            $table->text('OfficeAddress')->nullable();

            $table->text('investorType')->nullable();
            $table->text('InvestorName')->nullable();
            $table->text('NRC')->nullable();
            $table->text('phoneNo')->nullable();
            $table->unsignedBigInteger('InvestorNationality_id')->nullable();
            $table->text('InvestorPassport')->nullable();
            $table->text('LocalAddress')->nullable();
            $table->text('ForeignAddress')->nullable();
            
            $table->text('ParentOrganizationType')->nullable();
            $table->text('ParentCompanyName')->nullable();
            $table->text('ParentRegistrationNo')->nullable();
            $table->text('parentAddress')->nullable();
            $table->text('ParentGovName')->nullable();
            $table->unsignedBigInteger('parentEstablishCountry')->nullable();

            $table->double('local_sale_ratio')->nullable();
            $table->double('foreign_sale_ratio')->nullable();
    
            $table->unsignedBigInteger('businessActivity_id')->nullable();
            $table->text('BusinessTypeDes')->nullable();
            $table->string('BusinessSystem')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->text('remark')->nullable();
            $table->date('ApproveDate')->nullable();
            
            $table->foreign('parentEstablishCountry')->references('id')->on('countries');
            $table->foreign('InvestorNationality_id')->references('id')->on('nationalities');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('businessActivity_id')->references('id')->on('business_activities');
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
        Schema::dropIfExists('profiles');
    }
}
