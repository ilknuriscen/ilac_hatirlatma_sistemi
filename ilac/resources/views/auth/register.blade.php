@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="form-section">
            <h1>📝 Kayıt Ol</h1>
            <form id="registerForm" action="{{ route('register') }}" method="POST" onsubmit="return validateForm()">
                @csrf
                <div class="input-group">
                    <label for="username">İsim Soyisim<span style="color: red;">*</span></label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="input-group">
                    <label for="email">E-posta <span style="color: red;">*</span></label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="input-group">
                    <label for="password">Şifre <span style="color: red;">*</span></label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="input-group">
                    <label for="password_confirmation">Şifre Tekrar <span style="color: red;">*</span></label>
                    <input type="password" id="password_confirmation" name="passwordConfirm" required>
                </div>
                <div class="btn-container">
                    <button type="submit" class="btn btn-primary">Kayıt Ol</button>
                    <button onclick="window.location='{{ route('login') }}'" class="btn btn-secondary">Giriş Yap 🌟</button>
                </div>
            </form>
        </div>


    </div>
<style>
    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 150px); /* Header ve Footer yüksekliğini hesaba katın */
    }

    .form-section {
        background-color: #fff; /* Form arka planı */
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px; /* Form genişliği */
        color: #333; /* Form içi metin rengi */
        margin-top: 2rem;
        margin-bottom: 2rem;
    }

    .form-section h1 {
        color: #333; /* Başlık rengi */
        text-align: center;
        margin-bottom: 25px;
        font-weight: 500;
    }

    .input-group {
        margin-bottom: 20px;
    }

    .input-group label {
        display: block;
        margin-bottom: 8px;
        color: #555; /* Etiket rengi */
        font-weight: 500;
    }

    .input-group input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box; /* Padding ve border'ı genişliğe dahil et */
        font-size: 1rem;
    }

    .input-group input:focus {
        outline: none;
        border-color: #007bff; /* Bootstrap primary rengi */
        box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
    }

    .btn-container {
        display: flex;
        justify-content: space-between; /* Butonları ayır */
        gap: 15px; /* Butonlar arası boşluk */
        margin-top: 25px;
    }

    .btn-container button {
        flex-grow: 1; /* Butonların eşit genişlemesi */
        padding: 10px 15px;
        font-size: 1rem;
        transition: background-color 0.3s ease; /* Yumuşak geçiş efekti */
    }

    .login-alert {
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid transparent;
        border-radius: 4px;
        color: #721c24; /* Koyu kırmızı metin */
        background-color: #f8d7da; /* Açık kırmızı arka plan */
        border-color: #f5c6cb; /* Kırmızı çerçeve */
        text-align: center;
    }
</style>
@endsection
