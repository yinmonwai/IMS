<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProposalRawEditHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proposal_raw_edit_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('raw_id')->nullable();
            $table->text('Description');
            $table->integer('proposalHsCode_id')->nullable();
            $table->integer('firstHsCode_id')->nullable();
            $table->integer('hsCode_id')->nullable();
            $table->string('Unit')->nullable();
            $table->double('UnitPrice')->nullable();
            $table->integer('currency_id')->nullable();
            $table->double('Qty')->nullable();
            $table->integer('country_id')->nullable();
            $table->integer('itemType_id')->nullable();
            $table->integer('IsTaxExempted')->nullable();
            $table->integer('rawType_id')->nullable();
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
        Schema::dropIfExists('proposal_raw_edit_histories');
    }
}
