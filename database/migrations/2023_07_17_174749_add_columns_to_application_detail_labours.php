<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToApplicationDetailLabours extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('application_detail_labours', function (Blueprint $table) {
            $table->text('TaxReturnsAttach')->nullable();
            $table->string('TaxReturnsFileSize')->nullable();
            $table->text('LastQuarterlyReportAttach')->nullable();
            $table->string('LastQuarterlyReportFileSize')->nullable();
            $table->text('AirlineTicket')->nullable();
            $table->string('AirlineTicketFileSize')->nullable();
            $table->boolean('final')->nullable();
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
        Schema::table('application_detail_labours', function (Blueprint $table) {
            $table->dropColumn('TaxReturnsAttach');
            $table->dropColumn('TaxReturnsFileSize');
            $table->dropColumn('LastQuarterlyReportAttach');
            $table->dropColumn('LastQuarterlyReportFileSize');
            $table->dropColumn('AirlineTicket');
            $table->dropColumn('AirlineTicketFileSize');
            $table->dropColumn('final');
            $table->dropColumn('working_year');
            $table->dropColumn('working_month');
        });
    }
}
