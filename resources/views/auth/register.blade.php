<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SITARIS ESO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            /* Green Color Palette - Background is light green */
            --bg-light-green: #E8F5E8;
            --bg-green: #DCEDDC;
            
            /* Card Greens - Different shades that complement but don't match background */
            --card-green-primary: #4CAF50;      /* Vibrant green */
            --card-green-secondary: #66BB6A;    /* Medium green */
            --card-green-dark: #388E3C;         /* Dark green */
            --card-green-light: #81C784;        /* Light green */
            --card-green-accent: #A5D6A7;       /* Accent green */
            
            /* Neutral Colors */
            --white: #FFFFFF;
            --light-gray: #F5F5F5;
            --text-dark: #1B5E20;
            --text-light: #4CAF50;
            --text-muted: #757575;
            
            /* Accent Colors */
            --accent-orange: #FF9800;
            --accent-orange-light: #FFB74D;
            --accent-orange-dark: #F57C00;
            
            /* Shadows */
            --shadow-sm: 0 2px 12px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 8px 30px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 15px 50px rgba(0, 0, 0, 0.15);
            
            /* Border Radius */
            --radius-sm: 12px;
            --radius-md: 16px;
            --radius-lg: 24px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, var(--bg-light-green) 0%, var(--bg-green) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Nature-inspired Background Elements */
        .background-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
            opacity: 0.6;
        }
        
        .leaf {
            position: absolute;
            background: linear-gradient(135deg, var(--card-green-light) 0%, var(--card-green-secondary) 100%);
            border-radius: 80% 0 80% 0;
            opacity: 0.1;
            animation: leaf-float 8s ease-in-out infinite;
        }
        
        .leaf-1 {
            width: 120px;
            height: 80px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
            transform: rotate(45deg);
        }
        
        .leaf-2 {
            width: 100px;
            height: 60px;
            top: 70%;
            right: 8%;
            animation-delay: 2s;
            transform: rotate(-20deg);
        }
        
        .leaf-3 {
            width: 80px;
            height: 50px;
            bottom: 20%;
            left: 15%;
            animation-delay: 4s;
            transform: rotate(15deg);
        }
        
        .circle {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, var(--card-green-accent) 0%, transparent 70%);
            opacity: 0.05;
            animation: circle-pulse 6s ease-in-out infinite;
        }
        
        .circle-1 {
            width: 200px;
            height: 200px;
            top: -50px;
            right: -50px;
            animation-delay: 1s;
        }
        
        .circle-2 {
            width: 150px;
            height: 150px;
            bottom: -30px;
            left: -30px;
            animation-delay: 3s;
        }
        
        @keyframes leaf-float {
            0%, 100% {
                transform: translateY(0) rotate(45deg);
            }
            50% {
                transform: translateY(-20px) rotate(50deg);
            }
        }
        
        @keyframes circle-pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.05;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.08;
            }
        }
        
        /* Main Register Container */
        .register-container {
            width: 100%;
            max-width: 800px;
            perspective: 1000px;
        }
        
        .register-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 0;
            overflow: hidden;
            transform-style: preserve-3d;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            border: 1px solid rgba(76, 175, 80, 0.1);
        }
        
        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--card-green-primary) 0%, var(--card-green-secondary) 50%, var(--card-green-light) 100%);
        }
        
        .register-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
        }
        
        /* Header Section */
        .register-header {
            background: linear-gradient(135deg, var(--card-green-primary) 0%, var(--card-green-dark) 100%);
            padding: 2.5rem 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .register-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.5) 50%, transparent 100%);
        }
        
        .brand-wrapper {
            position: relative;
            z-index: 2;
        }
        
        .brand-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }
        
        .register-card:hover .brand-icon {
            transform: scale(1.05);
        }
        
        .brand-icon i {
            font-size: 2rem;
            color: var(--white);
        }
        
        .register-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .register-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            margin: 0;
            font-weight: 400;
        }
        
        /* Body Section */
        .register-body {
            padding: 2.5rem;
            background: var(--white);
        }
        
        .welcome-section {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .welcome-section h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--card-green-dark);
            margin-bottom: 0.75rem;
        }
        
        .welcome-section p {
            color: var(--text-muted);
            font-size: 1rem;
            line-height: 1.5;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--card-green-dark);
            margin-bottom: 0.75rem;
            display: block;
            font-size: 0.95rem;
            letter-spacing: -0.2px;
        }
        
        .input-group {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .input-group:focus-within {
            transform: translateY(-2px);
        }
        
        .input-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--card-green-secondary);
            z-index: 3;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .input-group:focus-within .input-icon {
            color: var(--card-green-primary);
            transform: translateY(-50%) scale(1.1);
        }
        
        .form-control {
            border: 2px solid #E8F5E9;
            border-radius: var(--radius-sm);
            padding: 1rem 1rem 1rem 3.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #F1F8E9;
            height: auto;
            color: var(--text-dark);
            font-weight: 400;
        }
        
        .form-control:focus {
            border-color: var(--card-green-primary);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.1);
            transform: translateY(-1px);
        }
        
        .form-control::placeholder {
            color: #81C784;
            font-weight: 400;
        }
        
        /* Button Styles */
        .register-btn {
            background: linear-gradient(135deg, var(--accent-orange) 0%, var(--accent-orange-dark) 100%);
            border: none;
            border-radius: var(--radius-sm);
            padding: 1.125rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            color: var(--white);
            width: 100%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(255, 152, 0, 0.3);
            letter-spacing: 0.5px;
        }
        
        .register-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }
        
        .register-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(255, 152, 0, 0.4);
        }
        
        .register-btn:hover::before {
            left: 100%;
        }
        
        .register-btn:active {
            transform: translateY(-1px);
        }
        
        .btn-content {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
        }
        
        .btn-icon {
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }
        
        /* Alert Styles */
        .alert {
            border-radius: var(--radius-sm);
            border: none;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.75rem;
            font-size: 0.95rem;
            box-shadow: var(--shadow-sm);
            border-left: 4px solid transparent;
        }
        
        .alert-danger {
            background: rgba(229, 62, 62, 0.05);
            color: #E53E3E;
            border-left-color: #E53E3E;
        }
        
        .alert-success {
            background: rgba(72, 187, 120, 0.05);
            color: #48BB78;
            border-left-color: #48BB78;
        }
        
        .alert ul {
            margin-bottom: 0;
            padding-left: 1rem;
        }
        
        .alert li {
            margin-bottom: 0.25rem;
        }
        
        /* Footer Links */
        .register-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #E8F5E9;
        }
        
        .register-footer p {
            color: var(--text-muted);
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }
        
        .login-link {
            color: var(--card-green-primary);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            border: 2px solid var(--card-green-light);
            border-radius: var(--radius-sm);
            background: rgba(76, 175, 80, 0.05);
        }
        
        .login-link:hover {
            color: var(--card-green-dark);
            background: rgba(76, 175, 80, 0.1);
            border-color: var(--card-green-secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.15);
        }
        
        .login-link i {
            margin-left: 0.5rem;
            font-size: 0.9rem;
            transition: transform 0.3s ease;
        }
        
        .login-link:hover i {
            transform: translateX(3px);
        }
        
        /* Additional decorative elements */
        .floating-dots {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }
        
        .dot {
            position: absolute;
            width: 6px;
            height: 6px;
            background: var(--card-green-light);
            border-radius: 50%;
            opacity: 0.3;
            animation: dot-float 8s ease-in-out infinite;
        }
        
        @keyframes dot-float {
            0%, 100% {
                transform: translateY(0) translateX(0);
            }
            50% {
                transform: translateY(-15px) translateX(5px);
            }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .register-body {
                padding: 2rem 1.5rem;
            }
            
            .register-header {
                padding: 2rem 1.5rem;
            }
            
            .brand-icon {
                width: 70px;
                height: 70px;
            }
            
            .brand-icon i {
                font-size: 1.75rem;
            }
            
            .register-header h1 {
                font-size: 1.6rem;
            }
            
            .welcome-section h2 {
                font-size: 1.35rem;
            }
        }
        
        /* Loading Animation */
        .btn-loading .btn-content {
            opacity: 0;
        }
        
        .btn-loading::after {
            content: "";
            position: absolute;
            width: 22px;
            height: 22px;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            margin: auto;
            border: 2px solid transparent;
            border-top-color: var(--white);
            border-radius: 50%;
            animation: button-loading-spinner 0.8s linear infinite;
            z-index: 3;
        }
        
        @keyframes button-loading-spinner {
            from {
                transform: rotate(0turn);
            }
            to {
                transform: rotate(1turn);
            }
        }
    </style>
</head>
<body>
    <!-- Background Elements -->
    <div class="background-elements">
        <div class="leaf leaf-1"></div>
        <div class="leaf leaf-2"></div>
        <div class="leaf leaf-3"></div>
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        
        <!-- Floating Dots -->
        <div class="floating-dots">
            <div class="dot" style="top: 20%; left: 15%; animation-delay: 0s;"></div>
            <div class="dot" style="top: 60%; left: 80%; animation-delay: 1s;"></div>
            <div class="dot" style="top: 80%; left: 25%; animation-delay: 2s;"></div>
            <div class="dot" style="top: 30%; left: 70%; animation-delay: 3s;"></div>
            <div class="dot" style="top: 50%; left: 10%; animation-delay: 4s;"></div>
        </div>
    </div>
    
    <!-- Main Register Container -->
    <div class="register-container">
        <div class="register-card">
            <!-- Header -->
            <div class="register-header">
                <div class="brand-wrapper">
                    <div class="brand-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h1>SITARIS ESO</h1>
                    <p>Sistem Manajemen Inventaris UKM ESO</p>
                </div>
            </div>
            
            <!-- Body -->
            <div class="register-body">
                <div class="welcome-section">
                    <h2>Buat Akun Baru</h2>
                    <p>Isi form berikut untuk mendaftar ke sistem inventaris</p>
                </div>
                
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="npm" class="form-label">NPM</label>
                                <div class="input-group">
                                    <i class="fas fa-id-card input-icon"></i>
                                    <input type="text" class="form-control" id="npm" name="npm" value="{{ old('npm') }}" required placeholder="Masukkan NPM">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-group">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required placeholder="Masukkan email">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone" class="form-label">No. Telepon</label>
                                <div class="input-group">
                                    <i class="fas fa-phone input-icon"></i>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="Masukkan nomor telepon">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="institution" class="form-label">Institusi</label>
                                <div class="input-group">
                                    <i class="fas fa-university input-icon"></i>
                                    <input type="text" class="form-control" id="institution" name="institution" value="{{ old('institution') }}" required placeholder="Masukkan nama institusi">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <div class="input-group">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="Konfirmasi password">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div class="form-group">
                        <label for="role" class="form-label">Jenis Akun</label>
                        <div class="input-group">
                            <i class="fas fa-user-tag input-icon"></i>
                            <select class="form-control" id="role" name="role" required>
                                <option value="">Pilih jenis akun</option>
                                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User Biasa</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                            </select>
                        </div>
                        <small class="text-muted">Pilih "Administrator" jika Anda adalah pengelola sistem</small>
                    </div>
                    
                    <button type="submit" class="register-btn" id="registerButton">
                        <div class="btn-content">
                            <i class="fas fa-user-plus btn-icon"></i>
                            <span>Daftar Akun</span>
                        </div>
                    </button>
                </form>
                
                <div class="register-footer">
                    <p>Sudah memiliki akun?</p>
                    <a href="{{ route('login') }}" class="login-link">
                        Login di sini <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Enhanced form interactions
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const button = document.getElementById('registerButton');
            button.classList.add('btn-loading');
            button.disabled = true;
        });
        
        // Add input focus effects
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Password strength indicator (optional enhancement)
        const passwordInput = document.getElementById('password');
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const strengthIndicator = document.getElementById('password-strength');
                
                if (!strengthIndicator) {
                    const indicator = document.createElement('div');
                    indicator.id = 'password-strength';
                    indicator.className = 'mt-2';
                    this.parentNode.appendChild(indicator);
                }
                
                const indicator = document.getElementById('password-strength');
                let strength = 0;
                let feedback = '';
                
                if (password.length >= 8) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;
                
                switch(strength) {
                    case 0:
                    case 1:
                        feedback = '<small class="text-danger">Password lemah</small>';
                        break;
                    case 2:
                        feedback = '<small class="text-warning">Password cukup</small>';
                        break;
                    case 3:
                        feedback = '<small class="text-info">Password kuat</small>';
                        break;
                    case 4:
                        feedback = '<small class="text-success">Password sangat kuat</small>';
                        break;
                }
                
                indicator.innerHTML = feedback;
            });
        }
    </script>
</body>
</html>