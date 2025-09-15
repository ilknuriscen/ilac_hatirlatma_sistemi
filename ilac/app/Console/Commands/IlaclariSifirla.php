<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Ilac; // Ilac modelinizi import edin

class IlaclariSifirla extends Command
{
    
    protected $signature = 'ilac:sifirla-alindi-durumu'; 
    
    protected $description = 'Haftalik olarak ilaclar tablosundaki tum "alindi" durumlarini false olarak gunceller';

    
    public function handle()
    {
        try {
            Ilac::query()->update(['alindi' => false]);

            $this->info('Tum ilaclarin "alindi" durumu basariyla haftalik olarak false yapildi.');
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Haftalik "alindi" durumu sifirlama sirasinda bir hata olustu: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}