<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMoreColumnsToProfiles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profiles', function (Blueprint $table) {
            //main current organization
            $table->boolean('hasCurrentInvestor')->default(false);
            $table->integer('current_main_investor_type')->nullable();
            $table->text('current_investor_individual_local_fax')->nullable();
            $table->text('current_investor_individual_foreign_fax')->nullable();
            $table->text('current_investorType')->nullable();
            $table->text('current_InvestorName')->nullable();
            $table->text('current_NRC')->nullable();
            $table->text('current_phoneNo')->nullable();
            $table->text('current_emailAddress')->nullable();
            $table->foreignId('current_InvestorNationality_id')->nullable()->references('id')->on('nationalities');
            $table->text('current_InvestorPassport')->nullable();
            $table->text('current_LocalAddress')->nullable();
            $table->text('current_ForeignAddress')->nullable();

            $table->text('current_investor_company_name')->nullable();
            $table->text('current_investor_company_registration_no')->nullable();
            $table->text('current_investor_company_registration_date')->nullable();
            $table->foreignId('current_investor_company_country_id')->nullable()->references('id')->on('countries');
            $table->text('current_investor_company_phone')->nullable();
            $table->text('current_investor_company_fax')->nullable();
            $table->text('current_investor_company_email')->nullable();
            $table->text('current_investor_company_address')->nullable();

            $table->text('current_investor_gov_department_name')->nullable();
            $table->text('current_investor_gov_ministry_name')->nullable();
            $table->text('current_investor_gov_phone')->nullable();
            $table->text('current_investor_gov_fax')->nullable();
            $table->text('current_investor_gov_email')->nullable();
            $table->text('current_investor_gov_address')->nullable();

            //Parent current organization
            $table->text('current_parent_company_registration_date')->nullable();
            $table->text('current_parent_company_phone')->nullable();
            $table->text('current_parent_company_fax')->nullable();
            $table->text('current_parent_company_email')->nullable();
            $table->text('current_ParentOrganizationType')->nullable();
            $table->text('current_ParentCompanyName')->nullable();
            $table->text('current_ParentRegistrationNo')->nullable();
            $table->text('current_parentAddress')->nullable();
            $table->foreignId('current_parentEstablishCountry')->nullable()->references('id')->on('countries');

            $table->text('current_ParentGovName')->nullable();
            $table->text('current_parent_gov_ministry_name')->nullable();
            $table->text('current_parent_gov_phone')->nullable();
            $table->text('current_parent_gov_fax')->nullable();
            $table->text('current_parent_gov_email')->nullable();

            //Ultimate current organization
            $table->text('current_ultimate_organization_type')->nullable();
            $table->text('current_ultimate_company_name')->nullable();
            $table->text('current_ultimate_company_registration_no')->nullable();
            $table->date('current_ultimate_company_registration_date')->nullable();
            $table->text('current_ultimate_company_fax')->nullable();
            $table->text('current_ultimate_company_phone')->nullable();
            $table->text('current_ultimate_company_email')->nullable();

            $table->text('current_ultimate_gov_name')->nullable();
            $table->text('current_ultimate_gov_fax')->nullable();
            $table->text('current_ultimate_gov_phone')->nullable();
            $table->text('current_ultimate_gov_email')->nullable();
            $table->text('current_ultimate_gov_ministry_name')->nullable();
            $table->text('current_ultimate_address')->nullable();
            $table->foreignId('current_ultimate_established_country')->nullable()->references('id')->on('countries');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('current_parentEstablishCountry');
            $table->dropConstrainedForeignId('current_investor_company_country_id');
            $table->dropConstrainedForeignId('current_InvestorNationality_id');
            $table->dropConstrainedForeignId('current_ultimate_established_country');

            $table->dropColumn([
                'hasCurrentInvestor',
                'current_main_investor_type',
                'current_investor_individual_local_fax',
                'current_investor_individual_foreign_fax',
                'current_investorType',
                'current_InvestorName',
                'current_NRC',
                'current_phoneNo',
                'current_emailAddress',
                'current_InvestorPassport',
                'current_LocalAddress',
                'current_ForeignAddress',
                'current_investor_company_name',
                'current_investor_company_registration_no',
                'current_investor_company_registration_date',
                'current_investor_company_phone',
                'current_investor_company_fax',
                'current_investor_company_email',
                'current_investor_company_address',
                'current_investor_gov_department_name',
                'current_investor_gov_ministry_name',
                'current_investor_gov_phone',
                'current_investor_gov_fax',
                'current_investor_gov_email',
                'current_investor_gov_address',
                'current_parent_company_registration_date',
                'current_parent_company_phone',
                'current_parent_company_fax',
                'current_parent_company_email',
                'current_ParentOrganizationType',
                'current_ParentCompanyName',
                'current_ParentRegistrationNo',
                'current_parentAddress',
                'current_ParentGovName',
                'current_parent_gov_ministry_name',
                'current_parent_gov_phone',
                'current_parent_gov_fax',
                'current_parent_gov_email',
                'current_ultimate_organization_type',
                'current_ultimate_company_name',
                'current_ultimate_company_registration_no',
                'current_ultimate_company_registration_date',
                'current_ultimate_company_fax',
                'current_ultimate_company_phone',
                'current_ultimate_company_email',
                'current_ultimate_gov_name',
                'current_ultimate_gov_fax',
                'current_ultimate_gov_phone',
                'current_ultimate_gov_email',
                'current_ultimate_gov_ministry_name',
                'current_ultimate_address',
            ]);
        });
    }
}
