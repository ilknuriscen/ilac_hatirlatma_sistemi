<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateGunlerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gunler', function (Blueprint $table) {
            $table->id();
            $table->string('gun_adi');
            $table->integer('gun_sira');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Varsayılan günleri ekle
        $gunler = [
            ['gun_adi' => 'Pazartesi', 'gun_sira' => 1],
            ['gun_adi' => 'Salı', 'gun_sira' => 2],
            ['gun_adi' => 'Çarşamba', 'gun_sira' => 3],
            ['gun_adi' => 'Perşembe', 'gun_sira' => 4],
            ['gun_adi' => 'Cuma', 'gun_sira' => 5],
            ['gun_adi' => 'Cumartesi', 'gun_sira' => 6],
            ['gun_adi' => 'Pazar', 'gun_sira' => 7],
        ];

        foreach ($gunler as $gun) {
            DB::table('gunler')->insert([
                'gun_adi' => $gun['gun_adi'],
                'gun_sira' => $gun['gun_sira'],
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gunler');
    }
}
