<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\HsCode;

class AddColumnToActualServices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('actual_services', function (Blueprint $table) {
            $table->foreignIdFor(HsCode::class)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('actual_services', function (Blueprint $table) {
            Schema::dropIfExists('actual_services');
        });
    }
}
