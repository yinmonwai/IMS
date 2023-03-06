<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToParentCompanyAmendmentHistories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('parent_company_amendment_histories', function (Blueprint $table) {
            $table->text('ParentCompanyName')->nullable()->change();
            $table->text('ParentRegistrationNo')->nullable()->change();
            $table->unsignedBigInteger('parentEstablishCountry')->nullable()->change();
            $table->text('parentAddress')->nullable()->change();

            $table->date('parentRegistrationDate')->nullable();
            $table->text('parentGovName')->nullable();
            $table->text('parentMinistryName')->nullable();
            $table->text('phone')->nullable();
            $table->text('fax')->nullable();
            $table->text('email')->nullable();
            $table->text('ParentOrganizationType')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('parent_company_amendment_histories', function (Blueprint $table) {
            //

            $table->text('ParentCompanyName')->change();
            $table->text('ParentRegistrationNo')->change();
            $table->unsignedBigInteger('parentEstablishCountry')->change();
            $table->text('parentAddress')->change();

            $table->dropColumn([
                'parentRegistrationDate',
                'parentGovName',
                'parentMinistryName',
                'phone',
                'fax',
                'email',
                'ParentOrganizationType',
            ]);
        });
    }
}
