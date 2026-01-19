<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengaturan - WOB</title>
    <link rel="stylesheet" href="{{ asset('admin/css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/pengaturan.css') }}">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        @include('components.admin.sidebar')
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Navbar -->
            @include('components.admin.navbar')
            
            <!-- Content Area -->
            <div class="content-area">
                <!-- Page Header -->
                <div class="page-header">
                    <h1>Pengaturan</h1>
                    <p>Kelola profil dan pengaturan akun Anda</p>
                </div>

                <!-- Settings Container -->
                <div class="settings-container">
                    <!-- Profile Settings Card -->
                    <div class="settings-card full-width">
                        <div class="card-header">
                            <h2>Profil Saya</h2>
                            <p>Kelola informasi profil dan foto akun Anda</p>
                        </div>

                        <!-- Profile Picture Section -->
                        <div class="profile-picture-section">
                            <div class="avatar-wrapper">
                                @if($user && $user->avatar)
                                    <img src="{{ asset('uploads/avatars/' . $user->avatar) }}" alt="Avatar" class="avatar-image" id="avatarPreview">
                                @else
                                    <div class="avatar-placeholder" id="avatarPreview">
                                        {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                                    </div>
                                @endif
                                <label for="avatarUpload" class="avatar-badge">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </label>
                                <input type="file" id="avatarUpload" accept="image/*">
                            </div>
                            <div class="avatar-info">
                                <h3>Foto Profil</h3>
                                <p>Format: JPG, PNG atau GIF. Maksimal 2MB</p>
                                <div class="avatar-actions">
                                    <button type="button" class="btn-upload" onclick="document.getElementById('avatarUpload').click()">
                                        Upload Foto
                                    </button>
                                    <button type="button" class="btn-remove" id="btnRemoveAvatar">
                                        Hapus Foto
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Profile Form -->
                        <form id="profileForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="fullName">Nama Lengkap <span class="required">*</span></label>
                                    <input type="text" id="fullName" name="name" value="{{ $user->name ?? '' }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email <span class="required">*</span></label>
                                    <input type="email" id="email" name="email" value="{{ $user->email ?? '' }}" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone">Nomor Telepon</label>
                                    <input type="text" id="phone" name="phone" value="{{ $user->phone ?? '' }}" placeholder="08xx xxxx xxxx">
                                </div>
                                <div class="form-group">
                                    <label for="role">Role</label>
                                    <input type="text" id="role" value="Administrator" readonly>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address">Alamat</label>
                                <textarea id="address" name="address" placeholder="Masukkan alamat lengkap">{{ $user->address ?? '' }}</textarea>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn-cancel" onclick="resetProfileForm()">Batal</button>
                                <button type="submit" class="btn-save">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>

                    <!-- Change Password Card -->
                    <div class="settings-card">
                        <div class="card-header">
                            <h2>Ubah Password</h2>
                            <p>Pastikan password Anda kuat dan aman</p>
                        </div>

                        <form id="passwordForm">
                            <div class="form-group">
                                <label for="currentPassword">Password Lama <span class="required">*</span></label>
                                <input type="password" id="currentPassword" required>
                            </div>

                            <div class="form-group">
                                <label for="newPassword">Password Baru <span class="required">*</span></label>
                                <input type="password" id="newPassword" required>
                                <div class="password-strength" id="passwordStrength">
                                    <div class="strength-bar">
                                        <div class="strength-fill" id="strengthFill"></div>
                                    </div>
                                    <div class="strength-text" id="strengthText">Lemah</div>
                                </div>
                                <p class="form-help">Minimal 8 karakter dengan kombinasi huruf dan angka</p>
                            </div>

                            <div class="form-group">
                                <label for="confirmPassword">Konfirmasi Password Baru <span class="required">*</span></label>
                                <input type="password" id="confirmPassword" required>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn-cancel" onclick="resetPasswordForm()">Batal</button>
                                <button type="submit" class="btn-save">Update Password</button>
                            </div>
                        </form>
                    </div>

                    <!-- Account Information Card -->
                    <div class="settings-card">
                        <div class="card-header">
                            <h2>Informasi Akun</h2>
                            <p>Detail akun dan aktivitas Anda</p>
                        </div>

                        <div class="account-info">
                            <div class="info-item">
                                <span class="info-label">User ID</span>
                                <span class="info-value">#{{ Session::get('user_id', '0000') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Status Akun</span>
                                <span class="info-value" style="color: #10b981;">Aktif</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Tanggal Bergabung</span>
                                <span class="info-value">10 Januari 2024</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Login Terakhir</span>
                                <span class="info-value">Hari ini, 10:30 AM</span>
                            </div>
                        </div>

                        <div class="form-actions" style="border-top: none; padding-top: 20px; margin-top: 20px;">
                            <button type="button" class="btn-cancel" style="width: 100%; color: #dc2626; border-color: #fee2e2;" onclick="logoutAccount()">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20" style="margin-right: 8px;">
                                    <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/>
                                </svg>
                                Logout dari Akun
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('admin/js/navbar.js') }}"></script>
    <script src="{{ asset('admin/js/dashboard.js') }}"></script>
    <script src="{{ asset('admin/js/pengaturan.js') }}"></script>
</body>
</html>
