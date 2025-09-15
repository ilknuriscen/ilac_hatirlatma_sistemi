<?php

// Gerekli sınıfları import ediyoruz
use Illuminate\Foundation\Console\ClosureCommand;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule; // Zamanlayıcı için Schedule sınıfı

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

// Mevcut inspire komutu tanımı
Artisan::command('inspire', function () {
    /** @var ClosureCommand $this */
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// --- IlaclariSifirla Komutu için Zamanlanmış Görev Tanımı ---
// Bu komut, App\Console\Commands\IlaclariSifirla sınıfında tanımlanan komuttur.
Schedule::command('ilac:sifirla-alindi-durumu') // Çalıştırılacak komutun imzası
         ->weekly()                             // Haftalık olarak çalışacak
         ->mondays()                            // Sadece Pazartesi günleri çalışacak
         ->at('00:00');                         // Saat tam 00:00'da çalışacak
// ----------------------------------------------------------

