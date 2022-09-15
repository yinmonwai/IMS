<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSaleRatioAmendmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sale_ratio_amendments', function (Blueprint $table) {
            $table->id();
            $table->double('local_sale_ratio')->nullable();
            $table->double('foreign_sale_ratio')->nullable();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->text('BODAttach')->nullable();
            $table->string('BODFileSize')->nullable();
            $table->text('CVAttach')->nullable();
            $table->string('CVFileSize')->nullable();
            $table->text('CapitalBroughtAtt')->nullable();
            $table->string('CapitalBroughtFileSize')->nullable();
            $table->text('PreviousAmendAttach')->nullable();
            $table->string('PreviousAmendFileSize')->nullable();
            $table->integer('checkCapital')->nullable();
            $table->integer('checkBOD')->nullable();
            $table->integer('checkCV')->nullable();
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
        Schema::dropIfExists('sale_ratio_amendments');
    }
}
