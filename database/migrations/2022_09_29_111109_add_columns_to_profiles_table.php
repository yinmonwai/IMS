<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->integer('main_investor_type')->nullable();

            $table->text('investor_individual_local_fax')->nullable();
            $table->text('investor_individual_foreign_fax')->nullable();

            $table->text('investor_company_name')->nullable();
            $table->text('investor_company_registration_no')->nullable();
            $table->text('investor_company_registration_date')->nullable();
            $table->integer('investor_company_country_id')->nullable();
            $table->text('investor_company_phone')->nullable();
            $table->text('investor_company_fax')->nullable();
            $table->text('investor_company_email')->nullable();
            $table->text('investor_company_address')->nullable();

            $table->text('investor_gov_department_name')->nullable();
            $table->text('investor_gov_ministry_name')->nullable();
            $table->text('investor_gov_phone')->nullable();
            $table->text('investor_gov_fax')->nullable();
            $table->text('investor_gov_email')->nullable();
            $table->text('investor_gov_address')->nullable();

            $table->text('parent_company_registration_date')->nullable();
            $table->text('parent_company_phone')->nullable();
            $table->text('parent_company_fax')->nullable();
            $table->text('parent_company_email')->nullable();

            $table->text('parent_gov_ministry_name')->nullable();
            $table->text('parent_gov_phone')->nullable();
            $table->text('parent_gov_fax')->nullable();
            $table->text('parent_gov_email')->nullable();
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
            $table->dropColumn('main_investor_type');

            $table->dropColumn('investor_individual_local_fax');
            $table->dropColumn('investor_individual_foreign_fax');

            $table->dropColumn('investor_company_name');
            $table->dropColumn('investor_company_registration_no');
            $table->dropColumn('investor_company_registration_date');
            $table->dropColumn('investor_company_country_id');
            $table->dropColumn('investor_company_phone');
            $table->dropColumn('investor_company_fax');
            $table->dropColumn('investor_company_email');
            $table->dropColumn('investor_company_address');

            $table->dropColumn('investor_gov_department_name');
            $table->dropColumn('investor_gov_ministry_name');
            $table->dropColumn('investor_gov_phone');
            $table->dropColumn('investor_gov_fax');
            $table->dropColumn('investor_gov_email');
            $table->dropColumn('investor_gov_address');

            $table->dropColumn('parent_company_registration_date');
            $table->dropColumn('parent_company_phone');
            $table->dropColumn('parent_company_fax');
            $table->dropColumn('parent_company_email');

            $table->dropColumn('parent_gov_ministry_name');
            $table->dropColumn('parent_gov_phone');
            $table->dropColumn('parent_gov_fax');
            $table->dropColumn('parent_gov_email');
        });
    }
}
