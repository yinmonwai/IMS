<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCvFormAttToApplicationDetailLabourDraftsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('application_detail_labour_drafts', function (Blueprint $table) {
            $table->text('cvFormAtt')->nullable();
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
            $table->dropColumn('cvFormAtt');
        });
    }
}
