<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Classroom Substitute Planner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow-x: hidden;
            height: 100vh;
        }

        .login-container {
            display: flex;
            min-height: 100vh;
        }

        /* Left side - Form */
        .login-left {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        
        .login-right {
            flex: 1;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9)),
                        url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .login-right::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .right-content {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 40px;
        }

        .right-content h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .right-content p {
            font-size: 20px;
            opacity: 0.95;
            line-height: 1.6;
        }

        .right-illustration {
            width: 300px;
            height: 300px;
            margin: 0 auto 30px;
            opacity: 0.9;
        }

        /* Login card */
        .login-card {
            width: 100%;
            max-width: 460px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 45px 40px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
        }

        /* Logo icon */
        .login-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .login-icon i {
            font-size: 45px;
            color: white;
        }

        /* Typography */
        .login-title {
            font-weight: 700;
            color: #2d3748;
            font-size: 28px;
        }

        .login-subtitle {
            color: #718096;
            font-size: 15px;
        }

        /* Form inputs */
        .input-group-custom {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            z-index: 10;
        }

        .form-control-custom {
            height: 52px;
            border-radius: 12px;
            padding-left: 45px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .form-control-custom:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.1);
        }

        .form-control-custom::placeholder {
            color: #cbd5e0;
        }

        /* Password toggle */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a0aec0;
            font-size: 18px;
            cursor: pointer;
            z-index: 10;
            padding: 4px;
            line-height: 1;
        }

        .password-toggle:hover {
            color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 4px;
        }

        /* Button */
        .btn-login {
            height: 52px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Error alert */
        .alert-error {
            background: #fff5f5;
            color: #e53e3e;
            border-radius: 10px;
            border-left: 4px solid #e53e3e;
            animation: slideIn 0.3s ease;
            position: relative;
            padding-right: 45px;
        }

        .alert-close {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #e53e3e;
            font-size: 20px;
            cursor: pointer;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .alert-close:hover {
            background: rgba(229, 62, 62, 0.1);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        

        @media (max-width: 992px) {
            .login-container {
                flex-direction: column;
            }

            .login-right {
                min-height: 300px;
                order: -1;
            }

            .right-content h1 {
                font-size: 36px;
            }

            .right-illustration {
                width: 200px;
                height: 200px;
            }
        }

        @media (max-width: 576px) {
            .login-left {
                padding: 20px;
            }

            .login-card {
                padding: 35px 25px;
            }
            
            .login-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        
        <div class="login-left">
            <div class="login-card">
                <!-- Logo Icon -->
                <div class="login-icon d-flex align-items-center justify-content-center mx-auto mb-4">
                    <i class="bi bi-book"></i>
                </div>
                
                <!-- Title -->
                <h4 class="login-title text-center mb-2">Welcome Back!</h4>
                <p class="login-subtitle text-center mb-4">Sign in to continue to your account</p>
                
                <!-- Login Form -->
                <form method="POST" action="../controllers/AuthController.php">
                    <!-- Email Input -->
                    <div class="input-group-custom mb-3">
                        <i class="bi bi-envelope input-icon"></i>
                        <input
                            type="email"
                            name="email"
                            class="form-control form-control-custom"
                            placeholder="Email address"
                            required
                        >
                    </div>
                    
                    <!-- Password Input -->
                    <div class="input-group-custom mb-2">
                        <i class="bi bi-lock input-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control form-control-custom"
                            placeholder="Password"
                            required
                        >
                        <button type="button" id="togglePassword" class="password-toggle bi bi-eye"></button>
                    </div>
                    
                   
                    
                    <!-- Login Button -->
                    <button type="submit" name="login" class="btn btn-login btn-primary w-100">
                        Sign In
                    </button>
                </form>
                
                <!-- Error Message -->
                <?php if (isset($_GET['error'])) { ?>
                    <div class="alert alert-error mt-4 mb-0" id="errorAlert">
                        <strong>⚠️ Error:</strong> Invalid credentials.
                        <button type="button" class="alert-close" onclick="closeAlert()">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                <?php } ?>
            </div>
        </div>

        
        <div class="login-right">
            <div class="right-content">
                
                <svg class="right-illustration" viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg">
                    
                    <circle cx="250" cy="180" r="60" fill="white" opacity="0.9"/>
                    <rect x="220" y="240" width="60" height="100" rx="30" fill="white" opacity="0.9"/>
                    
                    <!-- Blackboard -->
                    <rect x="100" y="100" width="300" height="180" rx="10" fill="rgba(255,255,255,0.2)" stroke="white" stroke-width="4"/>
                    <text x="250" y="150" text-anchor="middle" fill="white" font-size="24" font-weight="bold">ABC</text>
                    <text x="250" y="190" text-anchor="middle" fill="white" font-size="20">123</text>
                    <circle cx="140" cy="230" r="8" fill="white" opacity="0.8"/>
                    <circle cx="360" cy="230" r="8" fill="white" opacity="0.8"/>
                    
                    <!-- Books on desk -->
                    <rect x="150" y="350" width="40" height="60" rx="3" fill="white" opacity="0.85"/>
                    <rect x="195" y="355" width="40" height="55" rx="3" fill="white" opacity="0.85"/>
                    <rect x="240" y="350" width="40" height="60" rx="3" fill="white" opacity="0.85"/>
                    
                    <!-- Apple -->
                    <circle cx="320" cy="375" r="20" fill="white" opacity="0.9"/>
                    <rect x="318" y="355" width="4" height="15" fill="white" opacity="0.8"/>
                    
                    <!-- Desk -->
                    <rect x="120" y="400" width="260" height="15" rx="5" fill="white" opacity="0.7"/>
                    <rect x="130" y="415" width="10" height="80" fill="white" opacity="0.7"/>
                    <rect x="360" y="415" width="10" height="80" fill="white" opacity="0.7"/>
                </svg>
                
                <h1>Classroom Substitute Planner</h1>
                <p>Manage  classroom, substitutes efficiently and effectively</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        
        const togglePassword = document.getElementById("togglePassword");
        const passwordInput = document.getElementById("password");

        togglePassword.addEventListener("click", function () {
            const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
            passwordInput.setAttribute("type", type);

            this.classList.toggle("bi-eye");
            this.classList.toggle("bi-eye-slash");
        });

        
        function closeAlert() {
            const alert = document.getElementById('errorAlert');
            if (alert) {
                alert.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => {
                    alert.style.display = 'none';
                    
                    const url = new URL(window.location);
                    url.searchParams.delete('error');
                    window.history.replaceState({}, '', url);
                }, 300);
            }
        }
        
        
        window.addEventListener('DOMContentLoaded', function() {
            const alert = document.getElementById('errorAlert');
            if (alert) {
                setTimeout(() => {
                    closeAlert();
                }, 5000);
            }
        });

        
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideOut {
                from {
                    opacity: 1;
                    transform: translateY(0);
                }
                to {
                    opacity: 0;
                    transform: translateY(-10px);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
