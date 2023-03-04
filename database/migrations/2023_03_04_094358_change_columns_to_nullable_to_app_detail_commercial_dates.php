<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnsToNullableToAppDetailCommercialDates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_detail_commercial_dates', function (Blueprint $table) {

            $table->date('CommercialDate')->nullable()->change();
            $table->text('TaxExemptedTerm')->nullable()->change();
            $table->date('TaxExemptedDate')->nullable()->change();
            $table->text('Law')->nullable()->change();
            $table->text('TaxExemptedLaw')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('app_detail_commercial_dates', function (Blueprint $table) {
            $table->date('CommercialDate')->change();
            $table->text('TaxExemptedTerm')->change();
            $table->date('TaxExemptedDate')->change();
            $table->text('Law')->change();
            $table->text('TaxExemptedLaw')->change();
        });
    }
}
