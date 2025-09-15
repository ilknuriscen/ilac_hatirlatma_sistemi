@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow border-0 rounded-4" style="background-color: #2f2f2f; color: white;">
                    <div class="card-header bg-dark text-white rounded-top-4 fs-5 fw-bold d-flex align-items-center justify-content-between">
                        <span>💊 Yeni İlaç Ekle</span>
                        <span>📝</span>
                    </div>

                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group mb-4">
                            <label class="form-label fw-semibold">📦 Kutu Seçimi</label>
                            <div class="custom-box-grid">
                                @for ($i = 1; $i <= 4; $i++)
                                    <div class="box-option {{ in_array($i, $doluKutular) ? 'disabled' : '' }}" data-box-id="{{ $i }}">
                                        📦 Kutu {{ $i }}
                                        @if(in_array($i, $doluKutular))
                                            <span class="badge bg-danger mt-1">❌ Dolu</span>
                                        @endif
                                    </div>
                                @endfor

                                <div class="box-option {{ in_array(5, $doluKutular) ? 'disabled' : '' }}" data-box-id="5">
                                    📦 Kutu 5
                                    @if(in_array(5, $doluKutular))
                                        <span class="badge bg-danger mt-1">❌ Dolu</span>
                                    @endif
                                </div>

                                <div class="info-box" style="grid-column: 2 / span 2; grid-row: 2;">
                                    ℹ Bilgilendirme Ekranı
                                </div>

                                <div class="box-option {{ in_array(6, $doluKutular) ? 'disabled' : '' }}" data-box-id="6">
                                    📦 Kutu 6
                                    @if(in_array(6, $doluKutular))
                                        <span class="badge bg-danger mt-1">❌ Dolu</span>
                                    @endif
                                </div>

                                @for ($i = 7; $i <= 10; $i++)
                                    <div class="box-option {{ in_array($i, $doluKutular) ? 'disabled' : '' }}" data-box-id="{{ $i }}">
                                        📦 Kutu {{ $i }}
                                        @if(in_array($i, $doluKutular))
                                            <span class="badge bg-danger mt-1">❌ Dolu</span>
                                        @endif
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="ilacModal" tabindex="-1" aria-labelledby="ilacModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="background-color: #2f2f2f; color: white;">
                <div class="modal-header">
                    <h5 class="modal-title" id="ilacModalLabel">💊 İlaç Bilgilerini Girin</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="ilacForm" method="POST" action="{{ route('ilaclar.store') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label for="ad" class="form-label">🔤 İlaç Adı</label>
                                <select class="form-select" id="ad" name="ad" required>
                                    <option value="" selected disabled>İlaç Seçiniz...</option>
                                    @foreach($ilacAdlari as $ilacAdi)
                                        <option value="{{ $ilacAdi }}">{{ $ilacAdi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="dozaj" class="form-label">💉 Dozaj</label>
                                <div class="d-flex">
                                    <input type="number" class="form-control" id="dozaj" name="dozaj" step="0.1" min="0" required>
                                    <select class="form-select" id="dozaj_birim" name="dozaj_birim" required>
                                        <option value="mg">mg</option>
                                        <option value="tane">tane</option>
                                        <option value="yarım">yarım</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">🕒 Saatler</label>
                            <div id="saat-alanlari-container">
                                <div class="input-group mb-2 saat-alani">
                                    <input type="time" class="form-control" name="saatler[]" required>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-info mt-2" id="saat-ekle-btn">
                                <i class="fas fa-plus"></i> Saat Ekle
                            </button>
                            <div id="saat-secim-hata" class="text-danger mt-2 d-none">
                                Lütfen en az bir saat giriniz.
                            </div>
                            <div id="saat-tekrar-hata" class="text-danger mt-2 d-none">
                                Lütfen farklı saatler giriniz.
                            </div>
                        </div>

                        <input type="hidden" id="secilen_kutu" name="kutu" value="">

                        <div class="mb-3">
                            <label class="form-label">📅 Günler</label>
                            <div class="gun-secim-container">
                                @foreach($gunler as $gun)
                                    <div class="gun-secim-item">
                                        <input type="checkbox" class="btn-check" id="gun_{{ $gun->id }}" name="gunler[]" value="{{ $gun->id }}">
                                        <label class="btn btn-outline-light" for="gun_{{ $gun->id }}">
                                            {{ $gun->gun_adi }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <div id="gun-secim-hata" class="text-danger mt-2 d-none">
                                Lütfen en az bir gün seçiniz.
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">İptal</button>
                            <button type="submit" class="btn btn-success btn-modern">Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        .container {
            padding: 2rem 0;
            border-radius: 10px;
        }
        .card {
            background-color: #2f2f2f;
            color: white;
        }
        .card-header {
            background-color: #1c1c1c;
        }
        .custom-box-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(3, 120px);
            gap: 20px;
            justify-items: center;
            align-items: center;
            margin-top: 1rem;
        }
        .custom-box-grid .box-option {
            color: #ffffff;
            background-color: #4a4a4a;
            transition: all 0.3s ease;
            padding: 1rem;
            width: 130px;
            height: 100px;
            text-align: center;
            border: 1px solid #888;
            border-radius: 1rem;
            user-select: none;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            cursor: pointer;
        }
        .custom-box-grid .box-option:hover:not(.disabled) {
            background-color: #5e5e5e;
            border-color: #aaa;
            transform: scale(1.05);
        }

        .d-flex {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .custom-box-grid .box-option.disabled {
            pointer-events: none;
            opacity: 0.5;
            background-color: #b02a37;
            border-color: #dc3545;
            cursor: not-allowed;
        }
        .info-box {
            background-color: #3c3c3c;
            border: 2px dashed #888;
            border-radius: 1rem;
            color: #ddd;
            font-weight: bold;
            padding: 1rem;
            text-align: center;
            width: 100%;
            height: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            user-select: none;
            pointer-events: none;
            box-shadow: inset 0 0 10px rgba(255,255,255,0.05);
            font-size: 1.1rem;
        }
        .gun-secim-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        .gun-secim-item {
            flex: 1;
            min-width: 100px;
        }
        .gun-secim-item label {
            width: 100%;
            text-align: center;
            padding: 10px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .btn-check:checked + .btn {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
        }
        .modal-content {
            background-color: #2f2f2f;
            color: white;
            border-radius: 1rem;
        }
        .modal-header {
            border-bottom: 1px solid #4a4a4a;
        }
        .modal-footer {
            border-top: 1px solid #4a4a4a;
        }
        .form-control, .form-select {
            background-color: #4a4a4a;
            color: white;
            border: 1px solid #6c757d;
        }
        .form-control:focus, .form-select:focus {
            background-color: #5a5a5a;
            color: white;
            border-color: #80bdff;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        .form-control[type="time"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }
        .form-control::placeholder {
            color: #adb5bd;
        }
        option {
            background-color: #4a4a4a;
            color: white;
        }
        .form-label {
            color: #ced4da;
        }
        .btn-close-white {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        .saat-sil-btn {
            border-radius: 0 0.25rem 0.25rem 0;
        }

    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const boxOptions = document.querySelectorAll('.box-option:not(.disabled)');
            const selectedBoxInput = document.getElementById('secilen_kutu');
            const modalElement = document.getElementById('ilacModal');
            const ilacForm = document.getElementById('ilacForm');
            const gunSecimHata = document.getElementById('gun-secim-hata');
            const saatSecimHata = document.getElementById('saat-secim-hata');
            const saatTekrarHata = document.getElementById('saat-tekrar-hata');
            const ilacSelect = document.getElementById('ad');
            const saatAlanlariContainer = document.getElementById('saat-alanlari-container');
            const saatEkleBtn = document.getElementById('saat-ekle-btn');
            const modal = new bootstrap.Modal(modalElement);

            boxOptions.forEach(box => {
                box.addEventListener('click', function () {
                    const boxId = this.getAttribute('data-box-id');
                    selectedBoxInput.value = boxId;
                    modal.show();
                });
            });

            saatEkleBtn.addEventListener('click', function() {
                const yeniSaatAlani = document.createElement('div');
                yeniSaatAlani.classList.add('input-group', 'mb-2', 'saat-alani');
                yeniSaatAlani.innerHTML = `
                    <input type="time" class="form-control" name="saatler[]" required>
                    <button type="button" class="btn btn-danger saat-sil-btn">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                `;
                saatAlanlariContainer.appendChild(yeniSaatAlani);

                yeniSaatAlani.querySelector('.saat-sil-btn').addEventListener('click', function() {
                    this.closest('.saat-alani').remove();
                });
            });

            saatAlanlariContainer.addEventListener('click', function(e) {
                if (e.target && (e.target.matches('.saat-sil-btn') || e.target.closest('.saat-sil-btn'))) {
                    const button = e.target.closest('.saat-sil-btn');
                    if (button) {
                        button.closest('.saat-alani').remove();
                    }
                }
            });


            modalElement.addEventListener('hidden.bs.modal', function () {
                resetModal();
            });

            function resetModal() {
                ilacForm.reset();
                selectedBoxInput.value = '';
                ilacSelect.value = "";

                document.querySelectorAll('input[name="gunler[]"]').forEach(checkbox => {
                    checkbox.checked = false;
                    const label = document.querySelector(`label[for="${checkbox.id}"]`);
                    if (label) label.classList.remove('active');
                });

                const saatAlanlari = saatAlanlariContainer.querySelectorAll('.saat-alani');
                saatAlanlari.forEach((alan, index) => {
                    if (index > 0) {
                        alan.remove();
                    } else {
                        alan.querySelector('input[type="time"]').value = '';
                    }
                });

                gunSecimHata.classList.add('d-none');
                saatSecimHata.classList.add('d-none');
                saatTekrarHata.classList.add('d-none');
            }


            ilacForm.addEventListener('submit', function (e) {
                let isValid = true;

                gunSecimHata.classList.add('d-none');
                saatSecimHata.classList.add('d-none');
                saatTekrarHata.classList.add('d-none');


                const seciliGunler = document.querySelectorAll('input[name="gunler[]"]:checked');
                if (seciliGunler.length === 0) {
                    gunSecimHata.classList.remove('d-none');
                    isValid = false;
                }

                if (ilacSelect.value === "") {
                    alert('Lütfen bir ilaç seçiniz.');
                    isValid = false;
                }

                const saatInputlari = saatAlanlariContainer.querySelectorAll('input[name="saatler[]"]');
                const girilenSaatler = [];
                let saatBosMu = true;
                let saatTekrariVarMi = false;

                saatInputlari.forEach(input => {
                    const saatDegeri = input.value;
                    if(saatDegeri) {
                        saatBosMu = false;
                        if (girilenSaatler.includes(saatDegeri)) {
                            saatTekrariVarMi = true;
                        }
                        girilenSaatler.push(saatDegeri);
                    } else {
                        input.reportValidity();
                        isValid = false;
                    }
                });

                if (saatBosMu) {
                    saatSecimHata.classList.remove('d-none');
                    isValid = false;
                } else if (saatTekrariVarMi) {
                    saatTekrarHata.classList.remove('d-none');
                    isValid = false;
                }


                if (!isValid) {
                    e.preventDefault();
                }
            });
        });
    </script>
@endsection
