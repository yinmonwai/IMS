<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParentCompanyAmendmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('parent_company_amendments', function (Blueprint $table) {
            $table->id();
            $table->text('ParentCompanyName');
            $table->text('ParentRegistrationNo');
            $table->unsignedBigInteger('parentEstablishCountry');
            $table->text('parentAddress');
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->integer('checkParentCompanyName')->nullable();
            $table->integer('checkParentCompanyRegNo')->nullable();
            $table->integer('checkParentCountry')->nullable();
            $table->integer('checkParentAddress')->nullable();
            $table->foreign('parentEstablishCountry')->references('id')->on('countries');
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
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
        Schema::dropIfExists('parent_company_amendments');
    }
}
