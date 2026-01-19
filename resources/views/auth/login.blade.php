<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WOB Wisata Offroad Garut</title>
    <link rel="stylesheet" href="{{ asset('admin/css/login.css') }}">
</head>
<body>
    <div class="container">
        <div class="left-section">
            <div class="logo">
                <img src="/images/admin/image-wdg.png" alt="WOB Logo">
            </div>

            <div class="login-form">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email">EMAIL</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                            <input type="email" id="email" name="email" placeholder="Masukkan email Anda" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">KATA SANDI</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                            </svg>
                            <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">MASUK</button>

                    <div class="forgot-password">
                        <a href="#">Lupa Kata Sandi?</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="right-section"></div>
    </div>
</body>
</html>
