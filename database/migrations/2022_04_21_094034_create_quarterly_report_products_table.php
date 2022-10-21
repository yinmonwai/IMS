<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuarterlyReportProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quarterly_report_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('quarterly_report_id')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->text('product_description');
            $table->text('brand');
            $table->text('market_type');
            $table->text('qty');
            $table->text('unitPrice');
            $table->foreign('profile_id')->references('id')->on('profiles');
            $table->foreign('country_id')->references('id')->on('countries');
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
        Schema::dropIfExists('quarterly_report_products');
    }
}
