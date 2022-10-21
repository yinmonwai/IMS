<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserIdAndProfileAttachDescriptionIdToProfileAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profile_attatchments', function (Blueprint $table) {
            $table->integer('user_id')->nullable()->after('profile_id');
            $table->integer('profile_attach_description_id')->nullable()->after('FilePath');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('profile_attatchments', function (Blueprint $table) {
            $table->dropColumn('user_id');
            $table->dropColumn('profile_attach_description_id');
        });
    }
}
