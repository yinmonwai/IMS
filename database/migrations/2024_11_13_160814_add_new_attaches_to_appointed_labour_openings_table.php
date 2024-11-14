<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewAttachesToAppointedLabourOpeningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('appointed_labour_openings', function (Blueprint $table) {
            $table->text('Passport')->nullable();
            $table->text('PassportFileSize')->nullable();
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
            $table->dropColumn('Passport');
            $table->dropColumn('PassportFileSize');
        });
    }
}
