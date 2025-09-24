<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - TokoKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-container">
        <div class="auth-image">
            <div class="auth-image-content">
                <div class="logo">
                    <i class="fas fa-store"></i> TokoKu
                </div>
                <h1>Selamat Datang di TokoKu</h1>
                <p>Masuk atau daftar sekarang untuk menikmati berbagai penawaran menarik dan pengalaman berbelanja yang menyenangkan.</p>
            </div>
        </div>
        
        <div class="auth-forms">
            <!-- Login Form -->
            <div class="auth-form active" id="login-form">
                <div class="form-header">
                    <h2>Masuk ke Akun Anda</h2>
                    <p>Masukkan email dan password untuk melanjutkan</p>
                </div>
                
                <div class="alert alert-success" id="login-success">
                    <i class="fas fa-check-circle"></i> Login berhasil! Anda akan diarahkan ke halaman utama.
                </div>
                
                <div class="alert alert-error" id="login-error">
                    <i class="fas fa-exclamation-circle"></i> Email atau password salah. Silakan coba lagi.
                </div>
                
                <form id="login-form-element" action="/login" method="POST">
                    @csrf
                    <!-- Email -->
                    <div class="form-group">
                        <label for="login-email">Email</label>
                        <input name="email" type="email" id="login-email" class="form-control" placeholder="nama@email.com" required>
                        <div class="required-field" id="login-email-error" >Email harus diisi</div>
                    </div>
                    <!-- Password -->
                    <div class="form-group password">
                        <label for="login-password">Password</label>
                        <input name="password" type="password" id="login-password" class="form-control" placeholder="Password Anda" required>
                        <i class="fas fa-eye password-toggle" id="login-password-toggle"></i>
                        <div class="required-field" id="login-password-error">Password harus diisi</div>
                    </div>
                    <!-- Confirm Password -->
                    <div class="form-check">
                        <input type="checkbox" id="remember-me" class="form-check-input">
                        <label for="remember-me" class="form-check-label">Ingat saya</label>
                        <a href="#" id="forgot-password">Lupa password?</a>
                    </div>
                    
                    <button type="submit" class="btn-primary">Masuk</button>
                </form>
                
                <div class="form-footer">
                    <p>Belum punya akun? <a href="#" id="show-register">Daftar sekarang</a></p>
                </div>
            </div>
            
            <!-- Register Form -->
            <div class="auth-form" id="register-form">
                <div class="form-header">
                    <h2>Buat Akun Baru</h2>
                    <p>Isi data di bawah ini untuk membuat akun</p>
                </div>
                
                <div class="alert alert-success" id="register-success">
                    <i class="fas fa-check-circle"></i> Pendaftaran berhasil! Silakan cek email untuk verifikasi.
                </div>
                
                <div class="alert alert-error" id="register-error">
                    <i class="fas fa-exclamation-circle"></i> Pendaftaran gagal. Silakan coba lagi.
                </div>
                
                <form id="register-form-element" method="POST" action="/register">
                    @csrf
                    <!-- Name -->
                    <div class="form-group">
                        <label for="register-name">Nama Lengkap</label>
                        <input name="name" type="text" id="register-name" class="form-control" placeholder="Nama Lengkap" required>
                        <div class="required-field" id="register-name-error">Nama lengkap harus diisi</div>
                    </div>
                    <!-- Email -->
                    <div class="form-group">
                        <label for="register-email">Email</label>
                        <input name="email" type="email" id="register-email" class="form-control" placeholder="nama@email.com" required>
                        <div class="required-field" id="register-email-error">Email harus diisi</div>
                    </div>
                    <!-- Password -->    
                    <div class="form-group password">
                        <label for="register-password">Password</label>
                        <input name="password" type="password" id="register-password" class="form-control" placeholder="Password Anda" required>
                        <i class="fas fa-eye password-toggle" id="register-password-toggle"></i>
                        <div class="required-field" id="register-password-error">Password harus diisi</div>
                    </div>
                    <!-- Confirm Password -->
                    <div class="form-group password">
                        <label for="register-confirm-password">Konfirmasi Password</label>
                        <input name="password_confirmation" type="password" id="register-confirm-password" class="form-control" placeholder="Konfirmasi Password" required>
                        <i class="fas fa-eye password-toggle" id="register-confirm-password-toggle"></i>
                        <div class="required-field" id="register-confirm-password-error">Konfirmasi password harus diisi</div>
                    </div>

                    <button type="submit" class="btn-primary">Daftar</button>
                </form>
                
                <div class="divider">
                    <span>Atau daftar dengan</span>
                </div>
                
                <div class="social-login">
                    <button class="btn-google" id="register-google">
                        <i class="fab fa-google"></i> Daftar dengan Google
                    </button>
                </div>
                
                <div class="form-footer">
                    <p>Sudah punya akun? <a href="#" id="show-login">Masuk sekarang</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>