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
            $table->unsignedBigInteger('previous_currency_id')->nullable();
            $table->foreign('previous_currency_id')->references('id')->on('currencies');
            $table->text('TaxReturnsAttach')->nullable();
            $table->string('TaxReturnsFileSize')->nullable();
            $table->text('LastQuarterlyReportAttach')->nullable();
            $table->string('LastQuarterlyReportFileSize')->nullable();
            $table->text('AirlineTicket')->nullable();
            $table->string('AirlineTicketFileSize')->nullable();
            $table->text('CompanyExtractAttach')->nullable();
            $table->string('CompanyExtractFileSize')->nullable();
            $table->text('cvFormAtt')->nullable();
            $table->string('cvFormFilesize')->nullable();
            $table->boolean('final')->nullable();
            $table->string('working_year')->nullable();
            $table->string('working_month')->nullable();
            $table->text('visa_type')->nullable();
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
            $table->dropConstrainedForeignId('previous_currency_id');
            $table->dropColumn('TaxReturnsAttach');
            $table->dropColumn('TaxReturnsFileSize');
            $table->dropColumn('LastQuarterlyReportAttach');
            $table->dropColumn('LastQuarterlyReportFileSize');
            $table->dropColumn('AirlineTicket');
            $table->dropColumn('AirlineTicketFileSize');
            $table->dropColumn('CompanyExtractAttach');
            $table->dropColumn('CompanyExtractFileSize');
            $table->dropColumn('cvFormAtt');
            $table->dropColumn('cvFormFilesize');
            $table->dropColumn('final');
            $table->dropColumn('working_year');
            $table->dropColumn('working_month');
            $table->dropColumn('visa_type');
        });
    }
}
