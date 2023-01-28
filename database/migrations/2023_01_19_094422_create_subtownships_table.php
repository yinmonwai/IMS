<?php

use App\Models\Township;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubtownshipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subtownships', function (Blueprint $table) {
            $table->id();
            $table->string('subtownship_name');
            $table->string('subtownship_name_mm');
            $table->foreignIdFor(Township::class);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subtownships');
    }
}
