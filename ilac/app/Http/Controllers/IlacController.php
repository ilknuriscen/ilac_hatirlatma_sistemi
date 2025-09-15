<?php

namespace App\Http\Controllers;

use App\Models\Ilac;
use App\Models\Gun;
use App\Models\IlacAdi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Log;

class IlacController extends Controller
{
    public function index()
    {
        $ilaclarGunlereGore = [];
        $gunler = Gun::orderBy('gun_sira')->pluck('gun_adi', 'id')->all();

        foreach ($gunler as $gun_id => $gun_adi) {
            $ilaclarGunlereGore[$gun_id] = [
                'gun_adi' => $gun_adi,
                'ilaclar' => []
            ];
        }

        $ilaclar = Ilac::with('gun')->orderBy('gun_id')->orderBy('saat')->get();

        foreach ($ilaclar as $ilac) {
            if ($ilac->gun && isset($ilaclarGunlereGore[$ilac->gun->id])) {
                $ilaclarGunlereGore[$ilac->gun->id]['ilaclar'][] = $ilac;
            }
        }

        $bugun = Carbon::now()->dayOfWeekIso;
        $doluKutular = $this->doluKutulariGetir();
        $gunlerDizisi = Gun::orderBy('gun_sira')->get()->keyBy('id')->all();


        return view('ilaclar.index', compact('ilaclarGunlereGore', 'bugun', 'doluKutular', 'gunlerDizisi'));
    }

    public function create()
    {
        $gunler = Gun::orderBy('gun_sira')->get();
        $ilacAdlari = IlacAdi::orderBy('ad')->pluck('ad', 'ad')->all();
        $doluKutular = $this->doluKutulariGetir();

        return view('ilaclar.create', compact('gunler', 'ilacAdlari', 'doluKutular'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'ad' => 'required|string|exists:ilac_adlari,ad',
            'gunler' => 'required|array|min:1',
            'gunler.*' => 'integer|exists:gunler,id',
            'saatler' => 'required|array|min:1',
            'saatler.*' => 'required|date_format:H:i',
            'dozaj' => 'required|numeric|min:0',
            'dozaj_birim' => 'required|string|in:mg,tane,yarım',
            'kutu' => [
                'required',
                'integer',
                'min:1',
                'max:10',
                Rule::unique('ilaclar', 'kutu')
            ],
        ], [
            'kutu.unique' => 'Bu kutu numarası zaten başka bir ilaç için kullanımda.', // Mesaj güncellendi
            'ad.exists' => 'Seçilen ilaç adı geçerli değil.',
            'gunler.required' => 'Lütfen en az bir gün seçiniz.',
            'gunler.min' => 'Lütfen en az bir gün seçiniz.',
            'gunler.*.exists' => 'Seçilen günlerden biri geçerli değil.',
            'saatler.required' => 'Lütfen en az bir saat giriniz.',
            'saatler.min' => 'Lütfen en az bir saat giriniz.',
            'saatler.*.required' => 'Lütfen tüm saat alanlarını doldurunuz.',
            'saatler.*.date_format' => 'Saat alanı geçerli bir formatta değil (SS:DD).',
        ]);

        if (count($validatedData['saatler']) !== count(array_unique($validatedData['saatler']))) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['saatler' => 'Lütfen farklı saatler giriniz.']);
        }

        $dozajBirim = $validatedData['dozaj_birim'];
        if ($dozajBirim === 'yarım') {
            $dozajBirim = 'yarim';
        }
        $dozajTam = $validatedData['dozaj'] . ' ' . $dozajBirim;

        $basariliKayitSayisi = 0;
        $gunSayisi = count($validatedData['gunler']);
        $saatSayisi = count($validatedData['saatler']);

        foreach ($validatedData['gunler'] as $gun_id) {
            foreach ($validatedData['saatler'] as $saat) {
                // Ilac::create() sonucunu $ilacKaydi değişkenine ata
                $ilacKaydi = Ilac::create([
                    'ad' => $validatedData['ad'],
                    'gun_id' => $gun_id,
                    'saat' => $saat,
                    'dozaj' => $dozajTam,
                    'kutu' => $validatedData['kutu'],
                    'alindi' => false,
                ]);

                // $ilacKaydi'nin null olup olmadığını kontrol et (kayıt başarılı mı?)
                if ($ilacKaydi) {
                    $basariliKayitSayisi++; // Sadece başarılı kayıtlarda sayacı artır

                    // Log mesajını oluştur ve kaydet
                    $logMessage = Carbon::now()->format('d.m.Y H:i:s') . " tarihinde Kutu " . $ilacKaydi->kutu . "'ya " . $ilacKaydi->ad . " ilacının kaydı oluşturuldu.";
                    Log::create(['message' => $logMessage]);
                } else {
                    // Opsiyonel: İlaç kaydı oluşturulamadıysa burada bir hata logu tutulabilir.
                    // \Illuminate\Support\Facades\Log::error('Ilac::create metodu null döndürdü.', [
                    //     'ad' => $validatedData['ad'], 'gun_id' => $gun_id, 'saat' => $saat, 'kutu' => $validatedData['kutu']
                    // ]);
                }
            }
        }

        if ($basariliKayitSayisi > 0) {
            $mesaj = sprintf(
                '%d gün ve %d farklı saat için toplam %d ilaç kaydı başarıyla eklendi.',
                $gunSayisi,
                $saatSayisi,
                $basariliKayitSayisi
            );
            return redirect()->route('ilaclar.index')->with('success', $mesaj);
        } else {
            // Eğer hiç kayıt başarılı olmadıysa (bir hata oluştuysa ve $ilacKaydi hep null döndüyse)
            return redirect()->back()->withInput()->with('error', 'İlaç kayıtları oluşturulamadı. Lütfen veritabanı loglarınızı kontrol edin veya bir hata oluştu.');
        }
    }


    public function alindiOlarakIsaretle($id)
    {
        $ilac = Ilac::find($id);

        if ($ilac) {
            $ilac->alindi = true;
            $ilac->save();

            $logMesaji = Carbon::now()->format('d.m.Y H:i:s') . " tarihinde Kutu " . $ilac->kutu . "'da bulunan " . $ilac->ad . " adlı ilaç alındı.";
            Log::create(['message' => $logMesaji]);
            return response()->json(['message' => 'İlaç alındı olarak işaretlendi.'], 200);
        }

        return response()->json(['message' => 'İlaç bulunamadı.'], 404);
    }

    public function tumIlaclariSifirla()
    {
        Ilac::query()->update(['alindi' => false]);
        return redirect()->route('ilaclar.index')
            ->with('success', 'Tüm ilaçlar sıfırlandı.');
    }

    public function destroy(Ilac $ilac)
    {
        $kutu = $ilac->kutu;
        $ilac->delete();
        $ayniKutudaIlacVarMi = Ilac::where('kutu', $kutu)->exists();
        $mesaj = 'İlaç başarıyla silindi.';
        if (!$ayniKutudaIlacVarMi) {
            $mesaj .= ' Kutu ' . $kutu . ' artık boş.';
        }
        return redirect()->route('ilaclar.index')
            ->with('success', $mesaj);
    }

    public function kutuTemizle($kutu)
    {
        Ilac::where('kutu', $kutu)->delete();
        return redirect()->route('ilaclar.index')
            ->with('success', 'Kutu ' . $kutu . ' temizlendi.');
    }

    public function api()
    {
        $ilaclar = Ilac::with('gun')->get()->map(function ($ilac) {
            return [
                'id' => $ilac->id,
                'ad' => $ilac->ad,
                'gun_sira' => $ilac->gun->gun_sira,
                'gun_adi' => $ilac->gun->gun_adi,
                'saat' => $ilac->saat->format('H:i'),
                'dozaj' => $ilac->dozaj,
                'kutu' => $ilac->kutu,
                'alindi' => $ilac->alindi,
            ];
        });

        return response()->json(['ilaclar' => $ilaclar]);
    }

    private function doluKutulariGetir()
    {
        return Ilac::distinct()->pluck('kutu')->toArray();
    }

    public function doluKutulariGetirAPI()
    {
        $doluKutular = $this->doluKutulariGetir();
        return response()->json(['dolu_kutular' => $doluKutular]);
    }

    public function gunleriGetirAPI()
    {
        $gunler = Gun::where('aktif', true)->orderBy('gun_sira')->get(['id', 'gun_adi', 'gun_sira']);
        return response()->json(['gunler' => $gunler]);
    }
}
