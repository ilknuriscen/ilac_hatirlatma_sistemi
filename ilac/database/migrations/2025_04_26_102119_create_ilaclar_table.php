<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIlaclarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ilaclar', function (Blueprint $table) {
            $table->id();
            $table->string('ad');
            $table->integer('gun_id');
            $table->time('saat');
            $table->string('dozaj');
            $table->integer('kutu');
            $table->boolean('alindi')->default(false);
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
        Schema::dropIfExists('ilaclar');
    }
}
