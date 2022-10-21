<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSaleRatioAmendmentHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sale_ratio_amendment_histories', function (Blueprint $table) {
            $table->id();
            $table->double('local_sale_ratio')->nullable();
            $table->double('foreign_sale_ratio')->nullable();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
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
        Schema::dropIfExists('sale_ratio_amendment_histories');
    }
}
