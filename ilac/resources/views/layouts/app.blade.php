<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İlaç Yönetimi</title>
    <!-- CSS dosyalarınızı buraya ekleyebilirsiniz -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: ghostwhite;
            color: white;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #333;
            color: white;
            padding: 1rem 2rem;
        }

        main {
            flex: 1;
        }

        footer {
            background-color: #333;
            color: white;
            padding: 1rem;
            text-align: center;
            width: 100%;
            margin-top: auto;
        }

        /* Buton hover efektleri */
        a.btn {
            transition: all 0.3s ease;
            border-radius: 30px;
            font-weight: 500;
        }

        a.btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.4);
        }

        footer a {
            text-decoration: none;
        }

        /* Dark Mode Stilleri */
        body.dark-mode {
            background-color: #1e1e2f;
            color: #f0f0f0;
        }

        header.dark-mode,
        footer.dark-mode {
            background-color: #12121c;
            color: #f0f0f0;
        }

        a.btn.dark-mode {
            background-color: #444;
            border-color: #666;
        }

        footer a {
            color: #aaa;
        }

        footer.dark-mode a:hover {
            color: #fff;
        }

        /* Fade-In Efekti */
        .fade-in {
            opacity: 0;
            transform: translateY(-10px);
            transition: opacity 1s ease, transform 1s ease;
        }

        .fade-in.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Buton Renkleri */
        .btn-danger {
            background-color: #e74c3c;
            border-color: #c0392b;
        }

        .btn-danger:hover {
            background-color: #c0392b;
            border-color: #e74c3c;
        }

        .btn-primary {
            background-color: #3498db;
            border-color: #2980b9;
        }

        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #3498db;
        }

        .btn-success {
            background-color: #2ecc71;
            border-color: #27ae60;
        }

        .btn-success:hover {
            background-color: #27ae60;
            border-color: #2ecc71;
        }

        .btn-outline-light {
            color: #fff;
            border-color: #fff;
        }

        .btn-outline-light:hover {
            background-color: #fff;
            color: #333;
            border-color: #fff;
        }
        .btn-info {
            background-color: #3498db; /* Örnek bir renk, isterseniz değiştirebilirsiniz */
            border-color: #2980b9;
            color: white; /* Metin rengi beyaz olsun */
        }

        .btn-info:hover {
            background-color: #2980b9;
            border-color: #3498db;
            color: white;
        }
    </style>
</head>

<body>

<!-- Header Section -->
<header class="d-flex justify-content-between align-items-center">
    <h1 id="headerTitle" class="fw-bold mb-0 fade-in" style="font-size: 1.8rem;">💊 İlaç Yönetimi Sistemi</h1>
    <nav class="d-flex align-items-center">
        <a href="{{ route('home') }}" class="btn btn-danger me-2">
            🏠 Ana Sayfa
        </a>
        <a href="{{ route('ilaclar.index') }}" class="btn btn-primary me-2">
            📦 İlaçlar
        </a>
        <a href="{{ route('ilaclar.create') }}" class="btn btn-success me-2">
            ➕ Yeni İlaç Ekle
        </a>
        <a href="{{ route('logs.index') }}" class="btn btn-info me-2"> 📜 Kayıtlar
        </a>
        <button id="themeToggle" class="btn btn-outline-light ms-3">🌙</button>
    </nav>
</header>

<!-- Main Content Section -->
<main class="container mt-4">
    @yield('content')
</main>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5 class="footer-title">İlaç Yönetimi</h5>
                <p>İlaç takip, doz hatırlatma ve stok yönetimi çözümlerimizle sağlığınızı dijital olarak yönetin.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5 class="footer-title">İletişim</h5>
                <p>E-posta: destek@ilacyonetimi.com</p>
                <p>Telefon: +90 212 123 45 67</p>
                <p>Adres: Barbaros Mahallesi, No:17, Çanakkale</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5 class="footer-title">Sosyal Medya</h5>
                <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook me-2"></i>Facebook</a><br>
                <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter me-2"></i>Twitter</a><br>
                <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram me-2"></i>Instagram</a>
            </div>
        </div>
        <hr class="text-white mt-4">
        <div class="text-center">
            <p class="mb-0">&copy; 2025 İlaç Yönetimi A.Ş. Tüm hakları saklıdır.</p>
        </div>
    </div>
</footer>

<!-- JS dosyalarınızı buraya ekleyebilirsiniz -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Tema Geçiş Scripti -->
<script>
    const themeToggle = document.getElementById('themeToggle');
    const body = document.body;
    const header = document.querySelector('header');
    const footer = document.querySelector('footer');

    // Tema kontrolü - sayfa yüklendiğinde
    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
        header.classList.add('dark-mode');
        footer.classList.add('dark-mode');
        themeToggle.textContent = '☀️';
    }

    // Tıklama ile tema değiştirme
    themeToggle.addEventListener('click', () => {
        body.classList.toggle('dark-mode');
        header.classList.toggle('dark-mode');
        footer.classList.toggle('dark-mode');

        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            themeToggle.textContent = '☀️';
        } else {
            localStorage.setItem('theme', 'light');
            themeToggle.textContent = '🌙';
        }
    });

    // Fade-in efekti sayfa yüklendiğinde
    window.addEventListener('load', () => {
        document.getElementById('headerTitle').classList.add('active');
    });
</script>
</body>

</html>
