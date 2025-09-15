@extends('layouts.app')

@section('content')
    <style>
        .custom-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(3, auto);
            gap: 20px;
        }

        .kutu-card {
            background-color: #4a4a4a;
            border-radius: 15px;
            padding: 20px;
            color: white;
            text-align: center;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        .kutu-card:hover {
            transform: scale(1.05);
        }

        .kutu-card.dolu {
            border: 2px solid #dc3545;
        }

        .kutu-card.bos {
            border: 2px solid #28a745;
        }

        .kutu-btn {
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .kutu-btn:hover {
            transform: scale(1.05);
        }

        .info-panel {
            grid-column: 2 / span 2;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-box {
            background-color: #343a40;
            border-radius: 15px;
            padding: 25px;
            color: white;
            text-align: center;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
        }

        @media (max-width: 768px) {
            .custom-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .info-panel {
                grid-column: 1 / span 2;
            }
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
                        <span>Haftalık İlaç Programı</span>
                        <div>
                            <a href="{{ route('ilaclar.create') }}" class="btn btn-success btn-sm me-2"
                               style="border-radius: 30px; font-weight: 500; transition: all 0.3s ease;"
                               onmouseover="this.style.transform='scale(1.05)'"
                               onmouseout="this.style.transform='scale(1)'">
                                ➕ Yeni İlaç Ekle
                            </a>
                          
                        </div>
                    </div>

                    <div class="card-body" style="background-color: #2f2f2f;">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Kutu Yönetimi -->
                        <div class="mb-5">
                            <h5 class="text-white mb-3">Kutu Yönetimi</h5>
                            <div class="custom-grid">
                                @for ($i = 1; $i <= 10; $i++)
                                    @if ($i == 6)
                                        <!-- Bilgilendirme ekranı -->
                                        <div class="info-panel">
                                            <div class="info-box">
                                                <h6>ℹ️ Kutu Bilgilendirme</h6>
                                                <p>🟢 Boş kutulara ilaç ekleyebilirsiniz.<br>🔴 Dolu kutular temizlenebilir.</p>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="kutu-card {{ in_array($i, $doluKutular) ? 'dolu' : 'bos' }}">
                                        <h5>📦 Kutu {{ $i }}</h5>
                                        @if (in_array($i, $doluKutular))
                                            <span class="badge bg-danger mb-2">Dolu</span>
                                            <form action="{{ route('ilaclar.kutu.temizle', $i) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm kutu-btn"
                                                        onclick="return confirm('Bu kutuyu tamamen temizlemek istediğinize emin misiniz?')">
                                                    Kutuyu Temizle
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-success mb-2">Boş</span>
                                        @endif
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <!-- Günlük İlaç Programı -->
                        <div class="row">
                            @foreach ($ilaclarGunlereGore as $gun_id => $gunVerisi)
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100 {{ $gun_id == $bugun ? 'border border-success border-3' : '' }}"
                                         style="background-color: #3a3a3a; border-radius: 15px;">
                                        <div class="card-header text-white fw-bold fs-5 d-flex justify-content-between align-items-center"
                                             style="background-color: #2a2a2a; border-radius: 15px 15px 0 0;">
                                            <span>
                                                @if($gun_id == $bugun)
                                                    <span class="badge bg-success me-2">Bugün</span>
                                                @endif
                                                {{ $gunVerisi['gun_adi'] }}
                                            </span>
                                        </div>
                                        <div class="card-body">
                                            @if (count($gunVerisi['ilaclar']) > 0)
                                                <div class="row">
                                                    @foreach ($gunVerisi['ilaclar'] as $ilac)
                                                        <div class="col-md-6 mb-3">
                                                            <div class="card shadow-sm"
                                                                 style="background-color: #5e5e5e; border-radius: 15px; transition: all 0.3s ease;"
                                                                 onmouseover="this.style.transform='scale(1.05)'"
                                                                 onmouseout="this.style.transform='scale(1)'">
                                                                <div class="card-body" style="color: #ffffff;">
                                                                    <div class="d-flex justify-content-start align-items-center mb-3">
                                                                        <i class="bi bi-pills" style="font-size: 24px; color: #28a745;"></i>
                                                                        <span class="h5 ml-3"
                                                                              style="color: white; font-weight: bold; text-transform: uppercase;">{{ $ilac->ad }}</span>
                                                                    </div>

                                                                    <p class="mb-1" style="color: white;"><strong>Saat:</strong> {{ $ilac->saat->format('H:i') }}</p>
                                                                    <p class="mb-1" style="color: white;"><strong>Dozaj:</strong> {{ $ilac->dozaj }} </p>
                                                                    <p class="mb-1" style="color: white;"><strong>Kutu:</strong> {{ $ilac->kutu }}</p>

                                                                    <div class="d-flex justify-content-between align-items-center">
                                                                        <div>
                                                                            @if (!$ilac->alindi)
                                                                                <form action="{{ route('ilaclar.alindi', $ilac->id) }}" method="POST" class="d-inline">
                                                                                    @csrf
                                                                                    @method('PATCH')
                                                                                    <button type="submit" class="btn btn-success btn-sm"
                                                                                            style="border-radius: 30px; font-weight: 500; transition: all 0.3s ease;"
                                                                                            onmouseover="this.style.transform='scale(1.05)'"
                                                                                            onmouseout="this.style.transform='scale(1)'"
                                                                                            onclick="return confirm('Bu ilacı alındı olarak işaretlemek istiyor musunuz?')">
                                                                                        <i class="bi bi-check-circle"></i> Alındı
                                                                                    </button>
                                                                                </form>
                                                                            @else
                                                                                <span class="text-success font-weight-bold">✅ Alındı</span>
                                                                            @endif
                                                                        </div>

                                                                        <div>
                                                                            <form action="{{ route('ilaclar.destroy', $ilac->id) }}" method="POST" class="d-inline">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" class="btn btn-danger btn-sm"
                                                                                        style="border-radius: 30px; font-weight: 500; transition: all 0.3s ease;"
                                                                                        onmouseover="this.style.transform='scale(1.05)'"
                                                                                        onmouseout="this.style.transform='scale(1)'"
                                                                                        onclick="return confirm('Bu ilacı silmek istediğinize emin misiniz?')">
                                                                                    <i class="bi bi-trash"></i> Sil
                                                                                </button>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <p class="text-center text-white">Bu gün için kayıtlı ilaç bulunmamaktadır.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
