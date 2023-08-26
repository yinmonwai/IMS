<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToApplicationDetailLabours extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('application_detail_labours', function (Blueprint $table) {
            $table->string('CurrentAppointedLabourLocal')->nullable();
            $table->text('CurrentAppointedLabourLocalFileSize')->nullable();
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
            $table->dropColumn('CurrentAppointedLabourLocal');
            $table->dropColumn('CurrentAppointedLabourLocalFileSize');
        });
    }
}
