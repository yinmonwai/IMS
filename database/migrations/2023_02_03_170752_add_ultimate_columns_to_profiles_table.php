<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUltimateColumnsToProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->text('ultimate_organization_type')->nullable();
            $table->text('ultimate_company_name')->nullable();
            $table->text('ultimate_company_registration_no')->nullable();
            $table->date('ultimate_company_registration_date')->nullable();
            $table->text('ultimate_company_fax')->nullable();
            $table->text('ultimate_company_phone')->nullable();
            $table->text('ultimate_company_email')->nullable();
            $table->text('ultimate_gov_name')->nullable();
            $table->text('ultimate_gov_fax')->nullable();
            $table->text('ultimate_gov_phone')->nullable();
            $table->text('ultimate_gov_email')->nullable();
            $table->text('ultimate_gov_ministry_name')->nullable();
            $table->text('ultimate_address')->nullable();
            $table->foreignId('ultimate_established_country')->nullable()->references('id')->on('countries');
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
            $table->dropConstrainedForeignId('ultimate_established_country');
            $table->dropColumn([
                'ultimate_organization_type',
                'ultimate_company_name',
                'ultimate_company_registration_no',
                'ultimate_company_registration_date',
                'ultimate_company_fax',
                'ultimate_company_phone',
                'ultimate_company_email',
                'ultimate_gov_name',
                'ultimate_gov_fax',
                'ultimate_gov_phone',
                'ultimate_gov_email',
                'ultimate_gov_ministry_name',
                'ultimate_address',
            ]);
        });
    }
}
