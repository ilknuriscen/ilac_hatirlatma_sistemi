<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateIlacAdlariTable extends Migration
{
    public function up()
    {
        Schema::create('ilac_adlari', function (Blueprint $table) {
            $table->id();
            $table->string('ad')->unique();
            $table->timestamps();
        });

        // Örnek 10 ilaç adını buraya ekleyin
        $ilacAdlari = [
            ['ad' => 'Parol'],
            ['ad' => 'Aspirin'],
            ['ad' => 'Majezik'],
            ['ad' => 'Nurofen'],
            ['ad' => 'Apranax'],
            ['ad' => 'Benical'],
            ['ad' => 'Vermidon'],
            ['ad' => 'Arveles'],
            ['ad' => 'Dolorex'],
            ['ad' => 'Minoset'],
        ];

        DB::table('ilac_adlari')->insert($ilacAdlari);
    }

    public function down()
    {
        Schema::dropIfExists('ilac_adlari');
    }
}
