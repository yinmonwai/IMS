<?php

use App\Models\Currency;
use App\Models\HsCode;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActualProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('actual_products', function (Blueprint $table) {
            $table->id();

            $table->text('desc')->nullable();
            $table->string('unit')->nullable();
            $table->text('brand')->nullable();
            $table->double('qty')->nullable();
            $table->double('total')->nullable();
            $table->string('export_type')->nullable();
            
            $table->foreignIdFor(HsCode::class)->nullable();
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
        Schema::dropIfExists('actual_products');
    }
}
