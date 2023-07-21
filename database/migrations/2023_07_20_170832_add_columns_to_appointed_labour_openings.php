<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToAppointedLabourOpenings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('appointed_labour_openings', function (Blueprint $table) {
            $table->text('AirlineTicket')->nullable();
            $table->string('AirlineTicketFileSize')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('appointed_labour_openings', function (Blueprint $table) {
            $table->dropColumn('AirlineTicket');
            $table->dropColumn('AirlineTicketFileSize');
        });
    }
}
