@extends('layouts.app')

@section('content')
    <style>
        /* Sol Üst Bilgi Alanı */
        .info-section {
            display: flex;
            align-items: flex-start;
            gap: 40px;
            margin-top: 10px;
            justify-content: space-between; /* Boşlukları eşitler */
        }

        .info-image {
            width: 300px; /* Kare şekli için genişlik */
            height: 300px; /* Kare şekli için yükseklik */
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            flex-shrink: 0;
        }

        .info-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .info-boxes {
            display: flex;
            align-items: flex-start;
            gap: 40px;
            justify-content: space-between; /* Boşlukları eşitler */
        }

        .info-box {
            background-color: #2f2f2f;
            border-radius: 16px;
            padding: 20px;
            color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s ease;
            height: 300px; /* Kutuları da kare yapmak için yükseklik */
            width: 300px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .info-box:hover {
            transform: translateY(-5px);
        }

        .info-box h4 {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .info-box .icon {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .purple { color: #a259ff; }
        .green { color: #00cc66; }
        .blue  { color: #3399ff; }

    </style>


    <!-- Sol Üstte Bilgi Alanı -->
    <div class="info-section">
        <div class="info-image">
            <img src="{{ asset('images/its_Slider.png') }}" alt="İlaç Görseli">
        </div>

        <div class="info-boxes">
            <div class="info-box">
                <div class="icon purple">🔍</div>
                <h4 class="purple">İzlenebilirlik</h4>
                <p>
                    İlaç takip sistemiyle toplanan veriler krizlere erken müdahale sağlar ve olası riskleri önceden tespit eder.
                </p>
            </div>
            <div class="info-box">
                <div class="icon green">⏰</div>
                <h4 class="green">İlaç Hatırlatma</h4>
                <p>
                    Kullanıcıların ilaç saatlerini kaçırmamasını sağlayarak düzenli ve doğru ilaç kullanımını destekler.
                </p>
            </div>
            <div class="info-box">
                <div class="icon blue">🛡️</div>
                <h4 class="blue">Gözetim ve Denetim</h4>
                <p>
                    Tıbbi ürünlerin raf ömrü boyunca sürekli denetlenmesini sağlayarak hasta güvenliğini artırır.
                </p>
            </div>
        </div>
    </div>
    <!-- About Section -->
    <section id="about" class="container my-5">
        <div class="card" style="background-color: #2f2f2f; border: none;">
            <div class="row">
                <div class="col-md-6 text-white">
                    <div class="card-body">
                        <h2 class="card-title">Hakkımızda</h2>
                        <p class="card-text">
                            İlaç hatırlatma sistemi ile sağlığınızı her zaman ön planda tutmanızı sağlıyoruz. Kullanıcılarımıza, ilaçlarını zamanında almayı unutmamaları için hatırlatmalar gönderiyor, böylece düzenli bir tedavi süreci takip etmelerine yardımcı oluyoruz. Amacımız, kullanıcıların yaşam kalitesini artırmak ve sağlıklarını korumaktır.
                            <br><br>
                            Sağlık, her birey için büyük bir öneme sahiptir ve düzenli ilaç kullanımı, tedavi sürecinin en önemli parçasıdır. Ancak, günlük hayatta birçok farklı sorumluluk arasında ilaç almayı unutmak oldukça yaygın bir durumdur. İlaç hatırlatma sistemimiz sayesinde, kullanıcılarımızın ilaçlarını doğru zamanlarda almasını sağlayarak, tedavi sürecindeki başarılarını artırıyoruz.
                            <br><br>
                            İlaç hatırlatma sistemi, kullanıcı dostu arayüzü ve esnek bildirim seçenekleri ile herkesin ihtiyaçlarına göre uyarlanabilir. Ayrıca, düzenli olarak kullanıcılarımızın ilaç takibini yapabilmesi için gelişmiş raporlama özellikleri sunuyoruz. Sağlıklarını daha iyi bir şekilde yönetebilmeleri için bu sistemi tasarladık.
                        </p>
                        <h3 class="card-title">Bizi Takip Edin</h3>
                        <div>
                            <!-- Social Media Links -->
                            <a href="https://facebook.com" class="text-white me-3">
                                <i class="fab fa-facebook fa-2x"></i>
                            </a>
                            <a href="https://twitter.com" class="text-white me-3">
                                <i class="fab fa-twitter fa-2x"></i>
                            </a>
                            <a href="https://instagram.com" class="text-white">
                                <i class="fab fa-instagram fa-2x"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('images/slider1.png') }}" class="img-fluid" alt="About Us Image" style="max-width: 100%; height: auto;">
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="container my-5">
        <div class="card" style="background-color: #2f2f2f; border: none;">
            <div class="row align-items-center">
                <!-- Icons Left -->
                <div class="col-md-6 text-center text-white">
                    <div class="card-body">
                        <h2 class="card-title mb-4">📞 Bize Ulaşın</h2>
                        <p class="mb-3">📧 E-posta: <a href="mailto:info@ilachatirlatma.com" class="text-white">info@ilachatirlatma.com</a></p>
                        <p class="mb-3">📱 Telefon: <a href="tel:+905551112233" class="text-white">+90 555 111 22 33</a></p>
                        <p class="mb-3">📍 Adres: Çanakkale, Türkiye</p>

                    </div>
                </div>
                <!-- Description Right -->
                <div class="col-md-6 text-white">
                    <div class="card-body">
                        <h2 class="card-title">İletişim</h2>
                        <p class="card-text">
                            İlaç Hatırlatma Sistemi ekibi olarak sizlerle her zaman iletişimde kalmak istiyoruz. Geri bildirimleriniz, önerileriniz veya yaşadığınız herhangi bir sorun için bizimle çekinmeden iletişime geçebilirsiniz.
                            <br><br>
                            Destek ekibimiz sizlere en kısa sürede yardımcı olmak için burada. Gerek teknik konular, gerekse sistemin kullanımıyla ilgili aklınıza takılan her konuda bize ulaşabilirsiniz.
                            <br><br>
                            Ayrıca sosyal medya hesaplarımız üzerinden de bizi takip edebilir, güncel haber ve duyurularımıza ulaşabilirsiniz. Sağlığınız bizim önceliğimiz! 💙
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
