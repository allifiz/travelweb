<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password - WOB</title>
    <link rel="stylesheet" href="{{ asset('admin/css/change-password.css') }}">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Ubah Password</h1>
            <p>Masukkan password lama dan password baru Anda</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('change-password.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="current_password">Password Lama</label>
                <input type="password" id="current_password" name="current_password" placeholder="Masukkan password lama" required>
            </div>

            <div class="form-group">
                <label for="new_password">Password Baru</label>
                <input type="password" id="new_password" name="new_password" placeholder="Masukkan password baru" required>
                <div class="password-requirements">Minimal 6 karakter</div>
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" id="new_password_confirmation" name="new_password_confirmation" placeholder="Konfirmasi password baru" required>
            </div>

            <button type="submit" class="btn-submit">Ubah Password</button>
        </form>

        <a href="{{ route('dashboard') }}" class="btn-back">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
