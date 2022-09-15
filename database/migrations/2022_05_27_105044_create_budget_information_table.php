<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBudgetInformationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('budget_information', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('profile_id');
            $table->text('budgetYear'); 
            $table->double('gross'); 
            $table->double('remainProfit'); 
            $table->unsignedBigInteger('currency_id');
            $table->foreign('profile_id')->references('id')->on('profiles');
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
            $table->foreign('currency_id')->references('id')->on('currencies');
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
        Schema::dropIfExists('budget_information');
    }
}
