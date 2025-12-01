<?php
session_start();

// Jika user sudah login, redirect ke dashboard
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

// Jika form login disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Dalam aplikasi nyata, validasi kredensial dengan database
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']) ? true : false;
    
    // Contoh sederhana (gunakan password hashing di aplikasi nyata)
    if ($username === 'admin' && $password === 'admin123') {
        // Regenerasi ID session untuk mencegah session fixation
        session_regenerate_id(true);
        
        $_SESSION['user_logged_in'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = time();
        
        // Jika "Remember Me" dicentang, set cookie yang berlangsung lebih lama
        if ($remember) {
            setcookie('remember_user', $username, time() + (86400 * 30), "/"); // 30 hari
        }
        
        // Set pesan sukses login
        $_SESSION['login_success'] = true;
        
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Username atau password salah';
    }
}

// Cek apakah ada cookie "remember_user"
 $remembered_user = '';
if (isset($_COOKIE['remember_user'])) {
    $remembered_user = $_COOKIE['remember_user'];
}

// Cek apakah ada pesan logout
 $logout_message = '';
if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
    $logout_message = 'Anda telah berhasil logout dari sistem.';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* CSS Variables dengan tema yang lebih modern */
    :root {
        --primary-color: #4e73df;
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-color: #f8f9fc;
        --text-color: #5a5c69;
        --text-muted: #858796;
        --border-color: #e3e6f0;
        --card-bg: #ffffff;
        --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        --hover-shadow: 0 0.25rem 1.5rem 0 rgba(58, 59, 69, 0.2);
        --body-bg: #f8f9fc;
        --success-color: #1cc88a;
        --success-bg: #d4edda;
        --success-border: #c3e6cb;
        --glass-bg: rgba(255, 255, 255, 0.25);
        --glass-border: rgba(255, 255, 255, 0.18);
    }

    /* Dark Mode Variables */
    [data-theme="dark"] {
        --primary-color: #6f42c1;
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-color: #2c2c34;
        --text-color: #e7e7e8;
        --text-muted: #a0a0a0;
        --border-color: #4a4a52;
        --card-bg: #3a3a40;
        --card-shadow: 0 0.15rem 1.75rem 0 rgba(0, 0, 0, 0.3);
        --hover-shadow: 0 0.25rem 1.5rem 0 rgba(0, 0, 0, 0.4);
        --body-bg: #1a1a1d;
        --success-color: #1cc88a;
        --success-bg: #1a3a32;
        --success-border: #1a6e47;
        --glass-bg: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.1);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
    }

    body {
        background-color: var(--body-bg);
        color: var(--text-color);
        font-size: 14px;
        transition: background-color 0.3s, color 0.3s;
        /* Animated gradient background */
        background: linear-gradient(-45deg, #f8f9fc, #e3e6f0, #f8f9fc);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        overflow-x: hidden;
    }

    @keyframes gradientBG {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    /* Floating shapes for visual interest */
    .bg-shapes {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: -1;
    }

    .shape {
        position: absolute;
        opacity: 0.1;
        animation: float 20s infinite ease-in-out;
    }

    .shape-1 {
        width: 80px;
        height: 80px;
        background: var(--primary-color);
        border-radius: 50%;
        top: 20%;
        left: 10%;
        animation-delay: 0s;
    }

    .shape-2 {
        width: 120px;
        height: 120px;
        background: var(--success-color);
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
        top: 60%;
        right: 10%;
        animation-delay: 2s;
    }

    .shape-3 {
        width: 100px;
        height: 100px;
        background: var(--warning-color);
        clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
        bottom: 20%;
        left: 30%;
        animation-delay: 4s;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0) rotate(0deg);
        }

        33% {
            transform: translateY(-20px) rotate(120deg);
        }

        66% {
            transform: translateY(20px) rotate(240deg);
        }
    }

    .login-container {
        width: 100%;
        max-width: 450px;
        padding: 30px;
        z-index: 1;
    }

    .login-card {
        background-color: var(--card-bg);
        border-radius: 15px;
        box-shadow: var(--card-shadow);
        padding: 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
    }

    .login-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: var(--primary-gradient);
    }

    .logo {
        font-size: 32px;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .logo i {
        margin-right: 12px;
        font-size: 36px;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .form-group {
        margin-bottom: 25px;
        text-align: left;
        position: relative;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--text-color);
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        font-size: 14px;
        transition: border-color 0.3s, box-shadow 0.3s;
        background-color: var(--card-bg);
        color: var(--text-color);
    }

    .form-control:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
    }

    .password-toggle {
        position: absolute;
        right: 15px;
        top: 38px;
        cursor: pointer;
        color: var(--text-muted);
        transition: color 0.3s;
    }

    .password-toggle:hover {
        color: var(--primary-color);
    }

    .form-check {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
    }

    .form-check-input {
        margin-right: 8px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-gradient);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        font-size: 16px;
        position: relative;
        overflow: hidden;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
    }

    .btn:disabled {
        background-color: #a0a0a0;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
        margin-right: 10px;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .alert {
        padding: 12px;
        margin-bottom: 20px;
        border-radius: 10px;
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        animation: slideDown 0.3s ease;
    }

    .success-message {
        padding: 12px;
        margin-bottom: 20px;
        border-radius: 10px;
        background-color: var(--success-bg);
        color: #155724;
        border: 1px solid var(--success-border);
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .demo-info {
        margin-top: 20px;
        font-size: 13px;
        color: var(--text-muted);
        background: var(--glass-bg);
        backdrop-filter: blur(5px);
        border-radius: 10px;
        padding: 15px;
        border: 1px solid var(--glass-border);
    }

    .app-info {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }

    .app-info h3 {
        font-size: 16px;
        margin-bottom: 15px;
        color: var(--text-color);
    }

    .app-features {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }

    .app-feature {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        background: var(--glass-bg);
        backdrop-filter: blur(5px);
        border-radius: 20px;
        font-size: 13px;
        color: var(--primary-color);
        border: 1px solid var(--glass-border);
        transition: all 0.3s ease;
    }

    .app-feature:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.2);
        background-color: var(--card-bg);
    }

    .app-feature i {
        margin-right: 8px;
    }

    .validation-error {
        color: #e74a3b;
        font-size: 12px;
        margin-top: 5px;
        display: none;
        animation: slideDown 0.3s ease;
    }

    /* Dark Mode Toggle */
    .theme-toggle {
        position: absolute;
        top: 20px;
        right: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--glass-bg);
        backdrop-filter: blur(5px);
        border: 1px solid var(--glass-border);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .theme-toggle:hover {
        transform: scale(1.1);
        background-color: var(--card-bg);
    }

    .theme-toggle i {
        color: var(--text-color);
        font-size: 18px;
    }

    /* Welcome Section */
    .welcome-section {
        position: absolute;
        top: -50px;
        left: 0;
        width: 100%;
        height: 50px;
        background: var(--primary-gradient);
        border-radius: 15px 15px 0 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 14px;
        overflow: hidden;
    }

    .welcome-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% {
            transform: translateX(-100%);
        }

        100% {
            transform: translateX(100%);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .login-container {
            max-width: 95%;
            padding: 15px;
        }

        .login-card {
            padding: 30px 20px;
        }

        .logo {
            font-size: 28px;
        }

        .logo i {
            font-size: 32px;
        }
    }
    </style>
</head>

<body>
    <!-- Background Shapes -->
    <div class="bg-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <div class="login-container">
        <div class="login-card">
            <!-- Theme Toggle -->
            <div class="theme-toggle" id="themeToggle">
                <i class="fas fa-moon" id="themeIcon"></i>
            </div>

            <!-- Welcome Section -->
            <div class="welcome-section">
                <span>Selamat Datang di Aplikasi Kasir</span>
            </div>

            <div class="logo">
                <i class="fas fa-cash-register"></i>
                Aplikasi Kasir
            </div>

            <?php if (isset($error)): ?>
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i>
                <?= $error ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($logout_message)): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <?= $logout_message ?>
            </div>
            <?php endif; ?>

            <form method="post" action="" id="loginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                        value="<?= htmlspecialchars($remembered_user) ?>" required>
                    <div class="validation-error" id="usernameError">Username harus diisi</div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                    <i class="fas fa-eye password-toggle" id="passwordToggle"></i>
                    <div class="validation-error" id="passwordError">Password harus diisi</div>
                </div>

                <div class="form-check">
                    <input type="checkbox" id="remember" name="remember" class="form-check-input"
                        <?= !empty($remembered_user) ? 'checked' : '' ?>>
                    <label for="remember" class="form-check-label">Ingat saya</label>
                </div>

                <button type="submit" class="btn" id="loginBtn">
                    <span class="spinner" id="loginSpinner"></span>
                    <span id="btnText">Login</span>
                </button>
            </form>

            <div class="demo-info">
                <p><i class="fas fa-info-circle"></i> Demo: Username: admin, Password: admin123</p>
            </div>

            <div class="app-info">
                <h3>Fitur Aplikasi Kasir</h3>
                <div class="app-features">
                    <div class="app-feature">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </div>
                    <div class="app-feature">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Kasir</span>
                    </div>
                    <div class="app-feature">
                        <i class="fas fa-boxes"></i>
                        <span>Stok Barang</span>
                    </div>
                    <div class="app-feature">
                        <i class="fas fa-users"></i>
                        <span>Pelanggan</span>
                    </div>
                    <div class="app-feature">
                        <i class="fas fa-history"></i>
                        <span>Riwayat</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Dark Mode Toggle
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const currentTheme = localStorage.getItem('theme') || 'light';

    if (currentTheme === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
    }

    themeToggle.addEventListener('click', function() {
        const currentTheme = document.documentElement.getAttribute('data-theme');

        if (currentTheme === 'dark') {
            document.documentElement.removeAttribute('data-theme');
            themeIcon.classList.remove('fa-sun');
            themeIcon.classList.add('fa-moon');
            localStorage.setItem('theme', 'light');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
            localStorage.setItem('theme', 'dark');
        }
    });

    // Form Validation and Submission
    document.addEventListener('DOMContentLoaded', function() {
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const loginSpinner = document.getElementById('loginSpinner');
        const btnText = document.getElementById('btnText');
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');
        const usernameInput = document.getElementById('username');
        const usernameError = document.getElementById('usernameError');
        const passwordError = document.getElementById('passwordError');

        // Toggle password visibility
        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Change icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Form validation
        loginForm.addEventListener('submit', function(e) {
            let isValid = true;

            // Reset error messages
            usernameError.style.display = 'none';
            passwordError.style.display = 'none';

            // Validate username
            if (usernameInput.value.trim() === '') {
                usernameError.style.display = 'block';
                isValid = false;
            }

            // Validate password
            if (passwordInput.value.trim() === '') {
                passwordError.style.display = 'block';
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                return;
            }

            // Show loading state
            loginBtn.disabled = true;
            loginSpinner.style.display = 'inline-block';
            btnText.textContent = 'Memproses...';
        });

        // Real-time validation
        usernameInput.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                usernameError.style.display = 'none';
            }
        });

        passwordInput.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                passwordError.style.display = 'none';
            }
        });
    });
    </script>
</body>

</html>