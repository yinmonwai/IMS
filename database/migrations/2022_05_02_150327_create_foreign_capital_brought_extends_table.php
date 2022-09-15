<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateForeignCapitalBroughtExtendsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('foreign_capital_brought_extends', function (Blueprint $table) {
            $table->id();
            $table->date('CapitalBroughtDateFrom')->nullable();
            $table->date('CapitalBroughtDateTo')->nullable();
            $table->integer('capital_brought_year')->nullable();
            $table->integer('capital_brought_month')->nullable();
            $table->integer('investmentRatio')->nullable();
            $table->double('investAmountUSD')->nullable();
            $table->double('ApproveInvestAmountUSD')->nullable();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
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
        Schema::dropIfExists('foreign_capital_brought_extends');
    }
}
