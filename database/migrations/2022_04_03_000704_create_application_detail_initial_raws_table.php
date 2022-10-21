<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationDetailInitialRawsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_detail_initial_raws', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('raw_id')->nullable();
            $table->unsignedBigInteger('status_id')->nullable();
            $table->text('Description')->nullable();
            $table->integer('proposalHsCode_id')->nullable();
            $table->integer('firstHsCode_id')->nullable();
            $table->integer('hsCode_id')->nullable();
            $table->string('Unit')->nullable();
            $table->double('UnitPrice')->nullable();
            $table->integer('currency_id')->nullable();
            $table->double('ExchangeRate')->nullable();
            $table->double('Qty')->nullable();
            $table->double('TotalPrice')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('itemType_id');
            $table->integer('IsTaxExempted');
            $table->integer('IsTaxExemptedCO')->nullable();
            $table->integer('rawType_id')->nullable();
            $table->integer('IsActive')->nullable();

            $table->double('ImportQty')->nullable();            
            
            $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('application_detail_initial_raws');
    }
}
