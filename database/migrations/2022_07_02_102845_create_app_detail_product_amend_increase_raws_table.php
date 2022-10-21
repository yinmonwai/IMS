<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppDetailProductAmendIncreaseRawsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_detail_product_amend_increase_raws', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('status_id')->nullable();
            $table->text('Description')->nullable();
            $table->integer('proposalHsCode_id')->nullable();
            $table->integer('firstHsCode_id')->nullable();
            $table->integer('hsCode_id')->nullable();
            $table->string('Unit');
            $table->double('UnitPrice');
            $table->double('Qty');
            $table->double('TotalPrice')->nullable();
            $table->integer('itemType_id')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->integer('IsTaxExempted');
            $table->integer('IsTaxExemptedCO')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            // $table->foreign('applicationHead_id')->references('id')->on('application_heads');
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
        Schema::dropIfExists('app_detail_product_amend_increase_raws');
    }
}
