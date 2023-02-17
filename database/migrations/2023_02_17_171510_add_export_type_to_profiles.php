<?php

use App\Models\ExportType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExportTypeToProfiles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->foreignId('product_export_type_id')->nullable()->references('id')->on('export_types');
            $table->foreignId('service_export_type_id')->nullable()->references('id')->on('export_types');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_export_type_id');
            $table->dropConstrainedForeignId('service_export_type_id');
        });
    }
}
