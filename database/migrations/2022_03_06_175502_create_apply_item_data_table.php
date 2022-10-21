<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplyItemDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apply_item_data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->string('status_id');
            $table->string('InvoiceNo')->nullable();
            $table->date('InvoiceDate')->nullable();
            $table->text('DepartmentName')->nullable();
            $table->text('PermitNo')->nullable();
            $table->date('PermitDate')->nullable();
            $table->text('RecommendLetterNo')->nullable();
            $table->date('RecommendLetterDate')->nullable();
            $table->double('InvestmentIncome')->nullable();
            $table->double('ExportIncome')->nullable();
            $table->text('Reason')->nullable();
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
        Schema::dropIfExists('apply_item_data');
    }
}
