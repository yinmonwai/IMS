<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFundRepatriationInformationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fund_repatriation_information', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('profile_id');
            $table->text('type')->nullable();
            $table->text('name'); 
            $table->unsignedBigInteger('nationality_id')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->text('passport')->nullable();
            $table->text('CompanyRegistrationNo')->nullable();
            $table->text('GovernmentAddress')->nullable();
            $table->double('ratio'); 
            $table->double('repatriateAmount'); 
            $table->unsignedBigInteger('currency_id');
            $table->text('receiver_bank')->nullable(); 
            $table->text('transfer_bank')->nullable(); 
            $table->text('bank_account_no')->nullable(); 
            $table->unsignedBigInteger('beneficiary_country_id')->nullable();
            $table->foreign('profile_id')->references('id')->on('profiles');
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
        Schema::dropIfExists('fund_repatriation_information');
    }
}
