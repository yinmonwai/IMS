<?php

use App\Models\Currency;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActualServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('actual_services', function (Blueprint $table) {
            $table->id();

            $table->text('desc')->nullable();
            $table->text('remark')->nullable();
            $table->string('unit')->nullable();
            $table->double('qty')->nullable();
            $table->double('total')->nullable();
            $table->string('export_type')->nullable();

            $table->foreignIdFor(Currency::class)->nullable();

            $table->foreignIdFor(Profile::class);
            $table->foreignIdFor(User::class);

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
        Schema::dropIfExists('actual_services');
    }
}
