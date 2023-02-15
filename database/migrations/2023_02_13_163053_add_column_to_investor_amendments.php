<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToInvestorAmendments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('investor_amendments', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('main_investor_type')->nullable();

            // Common Fileds
            $table->text('emailAddress')->nullable();

            // Investor Individual
            $table->string('investorType')->nullable();
            $table->text('investor_individual_local_fax')->nullable();
            $table->text('investor_individual_foreign_fax')->nullable();

            // Investor Company
            $table->text('investor_company_name')->nullable();
            $table->text('investor_company_registration_no')->nullable();
            $table->date('investor_company_registration_date')->nullable();
            $table->bigInteger('investor_company_country_id')->nullable();
            $table->text('investor_company_phone')->nullable();
            $table->text('investor_company_fax')->nullable();
            $table->text('investor_company_email')->nullable();
            $table->text('investor_company_address')->nullable();

            // Investor Government
            $table->text('investor_gov_department_name')->nullable();
            $table->text('investor_gov_ministry_name')->nullable();
            $table->string('investor_gov_phone')->nullable();
            $table->string('investor_gov_fax')->nullable();
            $table->text('investor_gov_email')->nullable();
            $table->text('investor_gov_address')->nullable();
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('investor_amendments', function (Blueprint $table) {
            $table->dropColumn([
                'main_investor_type',
                'emailAddress',
                'investorType',
                'investor_individual_local_fax',
                'investor_individual_foreign_fax',
                'investor_company_name',
                'investor_company_registration_no',
                'investor_company_registration_date',
                'investor_company_country_id',
                'investor_company_phone',
                'investor_company_fax',
                'investor_company_email',
                'investor_company_address',
                'investor_gov_department_name',
                'investor_gov_ministry_name',
                'investor_gov_phone',
                'investor_gov_fax',
                'investor_gov_email',
                'investor_gov_address'
            ]);
        });
    }
}
