<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnsToNullableToParentCompanyAmendments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('parent_company_amendments', function (Blueprint $table) {
            $table->text('ParentCompanyName')->nullable()->change();
            $table->text('ParentRegistrationNo')->nullable()->change();
            $table->unsignedBigInteger('parentEstablishCountry')->nullable()->change();
            $table->text('parentAddress')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('nullable_to_parent_company_amendments', function (Blueprint $table) {
            $table->text('ParentCompanyName')->change();
            $table->text('ParentRegistrationNo')->change();
            $table->unsignedBigInteger('parentEstablishCountry')->change();
            $table->text('parentAddress')->change();
        });
    }
}
