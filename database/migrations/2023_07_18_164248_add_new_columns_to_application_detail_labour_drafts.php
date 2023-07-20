<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToApplicationDetailLabourDrafts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('application_detail_labour_drafts', function (Blueprint $table) {
            $table->text('TaxReturnsAttach')->nullable();
            $table->string('TaxReturnsFileSize')->nullable();
            $table->text('LastQuarterlyReportAttach')->nullable();
            $table->string('LastQuarterlyReportFileSize')->nullable();
            $table->string('working_year')->nullable();
            $table->string('working_month')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('application_detail_labour_drafts', function (Blueprint $table) {
            $table->dropColumn('TaxReturnsAttach');
            $table->dropColumn('TaxReturnsFileSize');
            $table->dropColumn('LastQuarterlyReportAttach');
            $table->dropColumn('LastQuarterlyReportFileSize');
            $table->dropColumn('working_year');
            $table->dropColumn('working_month');
        });
    }
}
