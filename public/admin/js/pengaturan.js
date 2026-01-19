// Pengaturan JavaScript

// Handle avatar upload
document.getElementById('avatarUpload').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Validasi ukuran file (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            showNotification('error', 'Ukuran file terlalu besar. Maksimal 2MB');
            e.target.value = '';
            return;
        }

        // Validasi tipe file
        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            showNotification('error', 'Format file tidak valid. Gunakan JPG, PNG, atau GIF');
            e.target.value = '';
            return;
        }

        // Preview image
        const reader = new FileReader();
        reader.onload = function(event) {
            const avatarPreview = document.getElementById('avatarPreview');
            if (avatarPreview.tagName === 'IMG') {
                avatarPreview.src = event.target.result;
            } else {
                // Replace placeholder with img
                const img = document.createElement('img');
                img.src = event.target.result;
                img.alt = 'Avatar';
                img.className = 'avatar-image';
                img.id = 'avatarPreview';
                avatarPreview.replaceWith(img);
            }
        };
        reader.readAsDataURL(file);

        // Upload avatar
        uploadAvatar(file);
    }
});

// Function to upload avatar
function uploadAvatar(file) {
    const formData = new FormData();
    formData.append('avatar', file);

    fetch('/pengaturan/avatar', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', data.message);
            // Update navbar avatar if exists
            const navbarAvatar = document.querySelector('.user-info .user-avatar');
            if (navbarAvatar) {
                navbarAvatar.src = data.avatar_url;
            }
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Terjadi kesalahan saat upload foto');
    });
}

// Handle remove avatar
document.getElementById('btnRemoveAvatar').addEventListener('click', function() {
    if (!confirm('Apakah Anda yakin ingin menghapus foto profil?')) {
        return;
    }

    fetch('/pengaturan/avatar', {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', data.message);
            // Replace image with placeholder
            const avatarPreview = document.getElementById('avatarPreview');
            const userName = document.getElementById('fullName').value;
            const initial = userName ? userName.charAt(0).toUpperCase() : 'A';
            
            if (avatarPreview.tagName === 'IMG') {
                const placeholder = document.createElement('div');
                placeholder.className = 'avatar-placeholder';
                placeholder.id = 'avatarPreview';
                placeholder.textContent = initial;
                avatarPreview.replaceWith(placeholder);
            }
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Terjadi kesalahan saat menghapus foto');
    });
});

// Handle profile form submit
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = {
        name: document.getElementById('fullName').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        address: document.getElementById('address').value
    };

    fetch('/pengaturan/profile', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', data.message);
            // Update navbar user name
            const userName = document.querySelector('.user-info .user-name');
            if (userName) {
                userName.textContent = data.user.name;
            }
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Terjadi kesalahan saat menyimpan profil');
    });
});

// Handle password form submit
document.getElementById('passwordForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const currentPassword = document.getElementById('currentPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    // Validasi password baru
    if (newPassword.length < 8) {
        showNotification('error', 'Password baru minimal 8 karakter');
        return;
    }

    if (newPassword !== confirmPassword) {
        showNotification('error', 'Konfirmasi password tidak cocok');
        return;
    }

    const formData = {
        current_password: currentPassword,
        new_password: newPassword,
        confirm_password: confirmPassword
    };

    fetch('/pengaturan/password', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', data.message);
            // Reset form
            document.getElementById('passwordForm').reset();
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Terjadi kesalahan saat mengubah password');
    });
});

// Reset profile form
function resetProfileForm() {
    document.getElementById('profileForm').reset();
    // Reload untuk mendapatkan data asli
    location.reload();
}

// Show notification
function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-icon">
                ${type === 'success' ? '✓' : '✕'}
            </span>
            <span class="notification-message">${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => {
        notification.classList.add('show');
    }, 10);
    
    // Hide and remove notification
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}
