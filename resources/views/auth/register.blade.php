@extends('layouts.home')

@section('title', 'Register - RoomBooking')

@section('content')
<style>
    .register-section {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    
    .register-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        max-width: 500px;
        width: 100%;
    }
    
    .register-header {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        padding: 30px;
        text-align: center;
        color: white;
    }
    
    .register-logo {
        width: 80px;
        height: 80px;
        background: white;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }
    
    .register-body {
        padding: 40px;
    }
    
    .form-group {
        margin-bottom: 25px;
    }
    
    .form-label {
        display: block;
        font-weight: 600;
        color: #1e3a8a;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .input-wrapper {
        position: relative;
    }
    
    .form-input {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s;
        background: #f8fafc;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #3b82f6;
        background: white;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-input.error {
        border-color: #ef4444;
    }
    
    .form-input.success {
        border-color: #10b981;
    }
    
    /* Password toggle button */
    .password-toggle {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: #9ca3af;
        font-size: 18px;
        transition: color 0.3s;
        z-index: 10;
    }
    
    .password-toggle:hover {
        color: #1e40af;
    }
    
    /* Auto username badge */
    .auto-username-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #e0e7ff;
        color: #1e40af;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin-top: 8px;
        font-weight: 500;
    }
    
    .auto-username-badge i {
        font-size: 12px;
    }
    
    .error-message {
        color: #ef4444;
        font-size: 13px;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .success-message {
        color: #10b981;
        font-size: 13px;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .register-btn {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    
    .register-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(30, 58, 138, 0.3);
    }
    
    .register-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    .login-link {
        text-align: center;
        margin-top: 25px;
        padding-top: 25px;
        border-top: 1px solid #e2e8f0;
    }
    
    .login-link a {
        color: #1e40af;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .login-link a:hover {
        color: #1e3a8a;
        text-decoration: underline;
    }
    
    .security-info {
        margin-top: 25px;
        padding: 20px;
        background: #f0f9ff;
        border-radius: 12px;
        border-left: 4px solid #3b82f6;
    }
    
    .security-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #1e3a8a;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .security-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .security-list li {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #4b5563;
        font-size: 14px;
        margin-bottom: 8px;
    }
    
    .security-list li:last-child {
        margin-bottom: 0;
    }
    
    .check-icon {
        color: #10b981;
        font-size: 14px;
    }
    
    .info-box {
        background: #fef3c7;
        border-left: 4px solid #f59e0b;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        color: #92400e;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    /* Suggestion badge */
    .suggestion-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #e0e7ff;
        color: #1e40af;
        padding: 4px 10px;
        border-radius: 16px;
        font-size: 11px;
        margin-left: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .suggestion-badge:hover {
        background: #c7d2fe;
        transform: scale(1.02);
    }
    
    .username-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .username-suggestions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 8px;
    }
</style>

<section class="register-section">
    <div class="register-card">
        <!-- Header -->
        <div class="register-header">
            <div class="register-logo">
                <i class="fas fa-building text-3xl text-blue-700"></i>
            </div>
            <h1 class="text-2xl font-bold">RoomBooking</h1>
            <p class="text-blue-200 mt-2">Sistem Peminjaman Ruangan Digital</p>
            <p class="mt-4 text-lg font-semibold">Daftar Akun Baru</p>
        </div>
        
        <!-- Form -->
        <div class="register-body">
            <!-- Info Box -->
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <span><strong>Username</strong> akan dibuat otomatis dari nama lengkap Anda (bisa diubah)</span>
            </div>
            
            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf
                
                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-user mr-2"></i>Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               class="form-input @error('name') error @enderror"
                               placeholder="Masukkan nama lengkap Anda"
                               autocomplete="off"
                               required>
                    </div>
                    @error('name')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                
                <!-- Username (OTOMATIS) -->
                <div class="form-group">
                    <label for="username" class="form-label">
                        <i class="fas fa-at mr-2"></i>Username <span class="text-red-500">*</span>
                        <span class="suggestion-badge" id="refreshUsernameBtn">
                            <i class="fas fa-sync-alt"></i> Buat Ulang
                        </span>
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               id="username" 
                               name="username" 
                               value="{{ old('username') }}" 
                               class="form-input @error('username') error @enderror"
                               placeholder="Username akan dibuat otomatis"
                               required>
                    </div>
                    <div class="username-suggestions" id="usernameSuggestions"></div>
                    <div id="username-error" class="error-message" style="display: none;">
                        <i class="fas fa-exclamation-circle"></i>
                        <span id="username-error-text"></span>
                    </div>
                    <div id="username-success" class="success-message" style="display: none;">
                        <i class="fas fa-check-circle"></i>
                        <span>Username tersedia</span>
                    </div>
                    @error('username')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                
                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope mr-2"></i>Email <span class="text-red-500">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               class="form-input @error('email') error @enderror"
                               placeholder="contoh@email.com"
                               required>
                    </div>
                    <div id="email-error" class="error-message" style="display: none;">
                        <i class="fas fa-exclamation-circle"></i>
                        <span id="email-error-text"></span>
                    </div>
                    <div id="email-success" class="success-message" style="display: none;">
                        <i class="fas fa-check-circle"></i>
                        <span>Email tersedia</span>
                    </div>
                    @error('email')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                
                <!-- Nomor Telepon -->
                <div class="form-group">
                    <label for="no_telepon" class="form-label">
                        <i class="fas fa-phone mr-2"></i>Nomor Telepon
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               id="no_telepon" 
                               name="no_telepon" 
                               value="{{ old('no_telepon') }}" 
                               class="form-input @error('no_telepon') error @enderror"
                               placeholder="0812 3456 7890">
                    </div>
                    <div id="phone-error" class="error-message" style="display: none;">
                        <i class="fas fa-exclamation-circle"></i>
                        <span id="phone-error-text"></span>
                    </div>
                    <div id="phone-success" class="success-message" style="display: none;">
                        <i class="fas fa-check-circle"></i>
                        <span>Nomor telepon tersedia</span>
                    </div>
                    @error('no_telepon')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                
                <!-- Password dengan Toggle -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock mr-2"></i>Password <span class="text-red-500">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-input @error('password') error @enderror"
                               placeholder="Buat password yang kuat (minimal 6 karakter)"
                               required>
                        <button type="button" class="password-toggle" data-target="password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div id="password-strength" class="error-message" style="display: none;">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>Password minimal 6 karakter</span>
                    </div>
                    <div id="password-strong" class="success-message" style="display: none;">
                        <i class="fas fa-check-circle"></i>
                        <span>Password kuat</span>
                    </div>
                    @error('password')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                </div>
                
                <!-- Konfirmasi Password dengan Toggle -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-lock mr-2"></i>Konfirmasi Password <span class="text-red-500">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               class="form-input"
                               placeholder="Ulangi password Anda"
                               required>
                        <button type="button" class="password-toggle" data-target="password_confirmation">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div id="password-match" class="error-message" style="display: none;">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>Password tidak cocok</span>
                    </div>
                    <div id="password-match-success" class="success-message" style="display: none;">
                        <i class="fas fa-check-circle"></i>
                        <span>Password cocok</span>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="register-btn" id="registerBtn">
                    <i class="fas fa-user-plus"></i>
                    Daftar Akun Baru
                </button>
            </form>
            
            <!-- Login Link -->
            <div class="login-link">
                <p class="text-gray-600">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}">Login di sini</a>
                </p>
            </div>
            
            <!-- Security Info -->
            <div class="security-info">
                <div class="security-title">
                    <i class="fas fa-shield-alt"></i>
                    <span>Keamanan Akun</span>
                </div>
                <ul class="security-list">
                    <li>
                        <i class="fas fa-check check-icon"></i>
                        Username dibuat otomatis dari nama lengkap (bisa diubah)
                    </li>
                    <li>
                        <i class="fas fa-check check-icon"></i>
                        Email harus unik (tidak boleh sama dengan pengguna lain)
                    </li>
                    <li>
                        <i class="fas fa-check check-icon"></i>
                        Password minimal 6 karakter
                    </li>
                    <li>
                        <i class="fas fa-check check-icon"></i>
                        Klik icon 👁️ untuk melihat password
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const usernameInput = document.getElementById('username');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('no_telepon');
    const passwordInput = document.getElementById('password');
    const passwordConfirmInput = document.getElementById('password_confirmation');
    const registerForm = document.getElementById('registerForm');
    const registerBtn = document.getElementById('registerBtn');
    const refreshUsernameBtn = document.getElementById('refreshUsernameBtn');
    const usernameSuggestions = document.getElementById('usernameSuggestions');
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    
    // ==================== FUNGSI GENERATE USERNAME OTOMATIS ====================
    function generateUsernameFromName(fullName) {
        if (!fullName || fullName.trim() === '') return '';
        
        // Hilangkan spasi berlebih, ubah ke lowercase
        let name = fullName.trim().toLowerCase();
        
        // Pisahkan berdasarkan spasi
        let parts = name.split(/\s+/);
        
        let username = '';
        
        if (parts.length === 1) {
            // Hanya 1 kata: ambil 8 karakter pertama
            username = parts[0].substring(0, 8);
        } else if (parts.length === 2) {
            // 2 kata: ambil kata pertama (3 karakter) + kata kedua (3 karakter)
            let first = parts[0].substring(0, 3);
            let last = parts[1].substring(0, 3);
            username = first + last;
        } else {
            // Lebih dari 2 kata: ambil kata pertama (2 karakter) + kata terakhir (3 karakter)
            let first = parts[0].substring(0, 2);
            let last = parts[parts.length - 1].substring(0, 3);
            username = first + last;
        }
        
        // Tambahkan angka random 2 digit
        const randomNum = Math.floor(Math.random() * 90 + 10);
        username = username + randomNum;
        
        // Hanya huruf dan angka
        username = username.replace(/[^a-z0-9]/g, '');
        
        return username;
    }
    
    function generateAlternativeUsernames(fullName) {
        if (!fullName || fullName.trim() === '') return [];
        
        let name = fullName.trim().toLowerCase();
        let parts = name.split(/\s+/);
        let suggestions = [];
        
        // Saran 1: nama depan + angka acak
        if (parts[0]) {
            suggestions.push(parts[0].substring(0, 6) + Math.floor(Math.random() * 90 + 10));
        }
        
        // Saran 2: nama depan + nama belakang
        if (parts.length >= 2) {
            let first = parts[0].substring(0, 3);
            let last = parts[parts.length - 1].substring(0, 3);
            suggestions.push(first + last + Math.floor(Math.random() * 90 + 10));
        }
        
        // Saran 3: inisial + angka
        let initials = parts.map(p => p[0]).join('');
        suggestions.push(initials.substring(0, 4) + Math.floor(Math.random() * 900 + 100));
        
        return suggestions;
    }
    
    async function checkAndSetUsername(username, showSuggestions = true) {
        if (!username) return false;
        
        try {
            const response = await fetch('/check-username', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ username: username })
            });
            
            const data = await response.json();
            
            if (data.exists) {
                // Username sudah terpakai, tampilkan saran
                document.getElementById('username-error').style.display = 'flex';
                document.getElementById('username-error-text').textContent = 'Username sudah digunakan';
                document.getElementById('username-success').style.display = 'none';
                usernameInput.classList.add('error');
                usernameInput.classList.remove('success');
                
                if (showSuggestions && nameInput.value) {
                    const suggestions = generateAlternativeUsernames(nameInput.value);
                    usernameSuggestions.innerHTML = suggestions.map(sug => 
                        `<span class="suggestion-badge" onclick="setUsername('${sug}')">${sug}</span>`
                    ).join('');
                }
                return false;
            } else {
                document.getElementById('username-error').style.display = 'none';
                document.getElementById('username-success').style.display = 'flex';
                usernameInput.classList.remove('error');
                usernameInput.classList.add('success');
                usernameSuggestions.innerHTML = '';
                return true;
            }
        } catch (error) {
            return true;
        }
    }
    
    // Set username dari saran
    window.setUsername = function(username) {
        usernameInput.value = username;
        checkAndSetUsername(username, false);
    };
    
    // Auto generate username saat nama berubah
    let nameTimeout;
    nameInput.addEventListener('input', function() {
        clearTimeout(nameTimeout);
        nameTimeout = setTimeout(async () => {
            const fullName = this.value;
            if (fullName && fullName.trim() !== '') {
                const generatedUsername = generateUsernameFromName(fullName);
                usernameInput.value = generatedUsername;
                await checkAndSetUsername(generatedUsername, true);
            }
        }, 500);
    });
    
    // Refresh username manual
    refreshUsernameBtn.addEventListener('click', async function() {
        if (nameInput.value && nameInput.value.trim() !== '') {
            const newUsername = generateUsernameFromName(nameInput.value);
            usernameInput.value = newUsername;
            await checkAndSetUsername(newUsername, true);
        } else {
            alert('Masukkan nama lengkap terlebih dahulu');
            nameInput.focus();
        }
    });
    
    // Manual username change
    let usernameTimeout;
    usernameInput.addEventListener('input', function() {
        clearTimeout(usernameTimeout);
        usernameTimeout = setTimeout(() => {
            if (this.value.length >= 3) {
                checkAndSetUsername(this.value, true);
            }
        }, 500);
    });
    
    // ==================== PASSWORD TOGGLE ====================
    document.querySelectorAll('.password-toggle').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
    
    // ==================== CEK EMAIL ====================
    async function checkEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            document.getElementById('email-error').style.display = 'flex';
            document.getElementById('email-error-text').textContent = 'Format email tidak valid';
            document.getElementById('email-success').style.display = 'none';
            emailInput.classList.add('error');
            emailInput.classList.remove('success');
            return false;
        }
        
        try {
            const response = await fetch('/check-email', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email: email })
            });
            const data = await response.json();
            
            if (data.exists) {
                document.getElementById('email-error').style.display = 'flex';
                document.getElementById('email-error-text').textContent = 'Email sudah terdaftar';
                document.getElementById('email-success').style.display = 'none';
                emailInput.classList.add('error');
                emailInput.classList.remove('success');
                return false;
            } else {
                document.getElementById('email-error').style.display = 'none';
                document.getElementById('email-success').style.display = 'flex';
                emailInput.classList.remove('error');
                emailInput.classList.add('success');
                return true;
            }
        } catch {
            return true;
        }
    }
    
    let emailTimeout;
    emailInput.addEventListener('input', function() {
        clearTimeout(emailTimeout);
        emailTimeout = setTimeout(() => {
            checkEmail(this.value);
        }, 500);
    });
    
    // ==================== CEK TELEPON ====================
    async function checkPhone(phone) {
        if (phone.length > 0 && phone.length < 10) {
            document.getElementById('phone-error').style.display = 'flex';
            document.getElementById('phone-error-text').textContent = 'Nomor telepon minimal 10 digit';
            document.getElementById('phone-success').style.display = 'none';
            phoneInput.classList.add('error');
            phoneInput.classList.remove('success');
            return false;
        }
        
        if (phone.length === 0) {
            document.getElementById('phone-error').style.display = 'none';
            document.getElementById('phone-success').style.display = 'none';
            phoneInput.classList.remove('error', 'success');
            return true;
        }
        
        try {
            const response = await fetch('/check-phone', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ no_telepon: phone })
            });
            const data = await response.json();
            
            if (data.exists) {
                document.getElementById('phone-error').style.display = 'flex';
                document.getElementById('phone-error-text').textContent = 'Nomor telepon sudah terdaftar';
                document.getElementById('phone-success').style.display = 'none';
                phoneInput.classList.add('error');
                phoneInput.classList.remove('success');
                return false;
            } else {
                document.getElementById('phone-error').style.display = 'none';
                document.getElementById('phone-success').style.display = 'flex';
                phoneInput.classList.remove('error');
                phoneInput.classList.add('success');
                return true;
            }
        } catch {
            return true;
        }
    }
    
    let phoneTimeout;
    phoneInput.addEventListener('input', function() {
        clearTimeout(phoneTimeout);
        phoneTimeout = setTimeout(() => {
            checkPhone(this.value);
        }, 500);
    });
    
    // ==================== VALIDASI PASSWORD ====================
    function validatePassword() {
        const password = passwordInput.value;
        const isValid = password.length >= 6;
        
        if (!isValid && password.length > 0) {
            document.getElementById('password-strength').style.display = 'flex';
            document.getElementById('password-strong').style.display = 'none';
            passwordInput.classList.add('error');
        } else if (isValid && password.length > 0) {
            document.getElementById('password-strength').style.display = 'none';
            document.getElementById('password-strong').style.display = 'flex';
            passwordInput.classList.remove('error');
            passwordInput.classList.add('success');
        } else {
            document.getElementById('password-strength').style.display = 'none';
            document.getElementById('password-strong').style.display = 'none';
            passwordInput.classList.remove('error', 'success');
        }
        
        return isValid;
    }
    
    function validatePasswordMatch() {
        const password = passwordInput.value;
        const confirm = passwordConfirmInput.value;
        const isValid = password === confirm && password.length > 0;
        
        if (confirm.length > 0) {
            if (isValid) {
                document.getElementById('password-match').style.display = 'none';
                document.getElementById('password-match-success').style.display = 'flex';
                passwordConfirmInput.classList.remove('error');
                passwordConfirmInput.classList.add('success');
            } else {
                document.getElementById('password-match').style.display = 'flex';
                document.getElementById('password-match-success').style.display = 'none';
                passwordConfirmInput.classList.add('error');
                passwordConfirmInput.classList.remove('success');
            }
        } else {
            document.getElementById('password-match').style.display = 'none';
            document.getElementById('password-match-success').style.display = 'none';
            passwordConfirmInput.classList.remove('error', 'success');
        }
        
        return isValid;
    }
    
    passwordInput.addEventListener('input', function() {
        validatePassword();
        validatePasswordMatch();
    });
    
    passwordConfirmInput.addEventListener('input', validatePasswordMatch);
    
    // ==================== FORM SUBMIT ====================
    registerForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const isNameValid = nameInput.value.trim() !== '';
        const isUsernameValid = await checkAndSetUsername(usernameInput.value, false);
        const isEmailValid = await checkEmail(emailInput.value);
        const isPhoneValid = await checkPhone(phoneInput.value);
        const isPasswordValid = validatePassword();
        const isPasswordMatchValid = validatePasswordMatch();
        
        if (!isNameValid) {
            nameInput.classList.add('error');
            setTimeout(() => nameInput.classList.remove('error'), 3000);
            return;
        }
        
        if (!isUsernameValid || !isEmailValid || !isPhoneValid || !isPasswordValid || !isPasswordMatchValid) {
            const existingError = document.querySelector('.global-error');
            if (existingError) existingError.remove();
            
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message global-error mt-3 text-center';
            errorDiv.style.marginTop = '15px';
            errorDiv.style.padding = '10px';
            errorDiv.style.backgroundColor = '#fee2e2';
            errorDiv.style.borderRadius = '8px';
            errorDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Mohon periksa kembali data Anda. Pastikan semua field terisi dengan benar.';
            registerForm.insertBefore(errorDiv, registerForm.querySelector('.register-btn'));
            
            setTimeout(() => {
                if (errorDiv.parentNode) errorDiv.remove();
            }, 5000);
            return;
        }
        
        registerBtn.disabled = true;
        registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        registerForm.submit();
    });
    
    // Clear error on focus
    document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('focus', function() {
            this.classList.remove('error');
            const errorDiv = document.querySelector('.global-error');
            if (errorDiv) errorDiv.remove();
        });
    });
});
</script>
@endsection