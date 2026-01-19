# Sistem Login Kustom - WOB Travel Web

## Cara Menjalankan

### 1. Migrate Database
Jalankan perintah berikut untuk membuat tabel users:
```bash
php artisan migrate
```

### 2. Seed Data Admin
Jalankan perintah berikut untuk membuat user testing:
```bash
php artisan db:seed --class=AdminSeeder
```

### 3. Jalankan Server
```bash
php artisan serve
```

## Akun Testing

### Admin
- Email: admin@wob.com
- Password: password123

### Test User
- Email: test@wob.com
- Password: password123

## Fitur yang Sudah Dibuat

### 1. Authentication System
- ✅ Login dengan validasi
- ✅ Logout
- ✅ Session management
- ✅ Remember token support

### 2. Middleware
- ✅ CheckAuth middleware untuk protect routes
- ✅ Redirect otomatis jika belum login
- ✅ Redirect otomatis ke dashboard jika sudah login

### 3. Change Password
- ✅ Validasi password lama
- ✅ Validasi password baru (min 6 karakter)
- ✅ Konfirmasi password
- ✅ Cek password baru tidak sama dengan password lama

### 4. Views
- ✅ Login page dengan design sesuai gambar
- ✅ Dashboard page
- ✅ Change password page

### 5. Security
- ✅ Password di-hash menggunakan bcrypt
- ✅ CSRF protection
- ✅ Session-based authentication
- ✅ Input validation

## Struktur File

```
app/
├── Http/
│   ├── Controllers/
│   │   └── AuthController.php
│   └── Middleware/
│       └── CheckAuth.php
├── Models/
│   └── User.php
database/
├── migrations/
│   └── 0001_01_01_000000_create_users_table.php
└── seeders/
    └── AdminSeeder.php
resources/
└── views/
    ├── auth/
    │   ├── login.blade.php
    │   └── change-password.blade.php
    └── dashboard.blade.php
routes/
└── web.php
```

## Routes

### Public Routes (Guest)
- `GET /` - Redirect ke login
- `GET /login` - Tampilkan halaman login
- `POST /login` - Proses login

### Protected Routes (Authenticated)
- `GET /dashboard` - Dashboard page
- `GET /change-password` - Halaman ubah password
- `POST /change-password` - Proses ubah password
- `POST /logout` - Logout

## Cara Menggunakan Middleware

Untuk protect route dengan authentication:

```php
Route::middleware(['auth.check'])->group(function () {
    Route::get('/your-route', [YourController::class, 'method']);
});
```

## Cara Akses Data User di Controller

```php
use Illuminate\Support\Facades\Session;
use App\Models\User;

$userId = Session::get('user_id');
$user = User::find($userId);
```

## Cara Akses Data User di Blade

```php
{{ Session::get('user_name') }}
{{ Session::get('user_email') }}
```
