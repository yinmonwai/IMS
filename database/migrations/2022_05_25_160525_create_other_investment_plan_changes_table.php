<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtherInvestmentPlanChangesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('other_investment_plan_changes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->unsignedBigInteger('other_proposal_capital_id')->nullable();
            $table->text('description')->nullable();
            $table->double('otherMMK')->nullable();
            $table->double('otherUSD')->nullable();
            $table->double('otherTotal')->nullable();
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
        Schema::dropIfExists('other_investment_plan_changes');
    }
}
