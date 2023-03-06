<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnParentCompanyAmendments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('parent_company_amendments', function (Blueprint $table) {
            $table->text('parentGovName')->nullable();
            $table->text('parentMinistryName')->nullable();
            $table->text('phone')->nullable();
            $table->text('fax')->nullable();
            $table->text('email')->nullable();
            $table->date('parentRegistrationDate')->nullable();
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
        Schema::table('parent_company_amendments', function (Blueprint $table) {
            //
            $table->dropColumn([
                'parentGovName',
                'parentMinistryName',
                'phone',
                'fax',
                'email',
                'parentRegistrationDate',
                'ParentOrganizationType',
            ]);
        });
    }
}
