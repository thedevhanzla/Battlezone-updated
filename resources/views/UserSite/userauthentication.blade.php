<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BattleZone - Free Fire Tournaments</title>
    <link rel="icon" type="image/png" href="img/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            cursor: default;
        }
        
        body {
            background-color: #0A0E13;
            color: #FFFFFF;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        /* Pointer cursor only for clickable elements */
        a, button, .btn-auth, .password-toggle {
            cursor: pointer;
        }
        
        /* Text cursor only for input fields */
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            cursor: text;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
        }
        
        .auth-container {
            background-color: #1A222C;
            border-radius: 10px;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .auth-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid #334155;
        }
        
        .auth-header h2 {
            color: #FF6B00;
            margin-bottom: 0.5rem;
        }
        
        .auth-content {
            padding: 1.5rem;
        }
        
        /* Form Styles */
        .auth-form {
            display: none;
        }
        
        .auth-form.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #FFFFFF;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            background-color: #0A0E13;
            border: 1px solid #334155;
            border-radius: 5px;
            color: #FFFFFF;
            padding-right: 40px;
        }
        
        .form-control::placeholder {
            color: #AAAAAA;
            opacity: 1;
        }
        
        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover, 
        .form-control:-webkit-autofill:focus {
            -webkit-text-fill-color: #FFFFFF;
            -webkit-box-shadow: 0 0 0px 1000px #0A0E13 inset;
            transition: background-color 5000s ease-in-out 0s;
        }
        
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #FFFFFF;
            padding: 5px;
        }
        
        .btn-auth {
            width: 100%;
            padding: 0.75rem;
            background-color: #FF6B00;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            transition: 0.3s;
            margin-top: 1rem;
        }
        
        .btn-auth:hover {
            background-color: #E05A00;
        }
        
        .form-footer {
            margin-top: 1rem;
            text-align: center;
            color: #AAAAAA;
        }
        
        .form-footer a {
            color: #FF6B00;
            text-decoration: none;
            font-weight: 500;
        }
        
        .form-footer a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            color: #EF4444;
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }
        /* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Firefox */
input[type=number] {
    -moz-appearance: textfield;
}

    </style>
</head>
<body class="user-authentication-body">
    <!-- Auth Container -->
    <div class="container" id="parent-authContainer">
        <div class="auth-container">
            <div class="auth-header">
                <h2 id="welcomeTitle">Welcome Back!</h2>
                <p id="welcomeSubtitle">Please enter your details to login</p>
            </div>
            
            <div class="auth-content">
                <!-- Login Form -->
                <form id="loginForm" class="auth-form active" method="POST" action="{{ route('login') }}">
    @csrf
    <input type="hidden" name="action" value="login">
    
    <div class="form-group">
        <label for="loginEmail">Email</label>
        <div class="input-wrapper">
            <input type="email" id="loginEmail" name="email" class="form-control" placeholder="Enter your email" required>
        </div>
        @error('email')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <label for="loginPassword">Password</label>
        <div class="input-wrapper">
            <input type="password" id="loginPassword" name="password" class="form-control" placeholder="Enter your password" required>
            <button type="button" class="password-toggle" id="loginPasswordToggle">
                <i class="fas fa-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <!-- Remember Me -->
    <div class="form-group">
        <label>
            <input type="checkbox" name="remember"> Remember Me
        </label>
    </div>
    
    <button type="submit" class="btn-auth">Login</button>
    
    <div class="form-footer">
        <a href="#">Forgot password?</a>
    </div>
    <div class="form-footer">
        Not a member? <a href="#" id="showRegister">Sign up now</a>
    </div>
</form>


                <!-- Register Form -->
                <form id="registerForm" class="auth-form" method="POST" action="{{ route('register') }}">
                    @csrf
                    <input type="hidden" name="action" value="register">
                    
                    <div class="form-group">
                        <label for="registerName">Full In-Game Name</label>
                        <div class="input-wrapper">
                            <input type="text" id="registerName" name="in_game_name" class="form-control" placeholder="Enter your in-game name" required>
                        </div>
                        @error('in_game_name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="registerUID">In-Game UID</label>
                        <div class="input-wrapper">
                            <input type="number"id="registerUID"  pattern="[0-9]*" inputmode="numeric" name="in_game_uid" class="form-control" placeholder="Enter your in-game uid" required>
                        </div>
                        @error('in_game_uid')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="registerEmail">Email</label>
                        <div class="input-wrapper">
                            <input type="email" id="registerEmail" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="registerPassword">Create Password</label>
                        <div class="input-wrapper">
                            <input type="password" id="registerPassword" name="password" class="form-control" placeholder="Create a password" required>
                            <button type="button" class="password-toggle" id="registerPasswordToggle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="registerPasswordConfirmation">Confirm Password</label>
                        <div class="input-wrapper">
                            <input type="password" id="registerPasswordConfirmation" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-auth">Create Account</button>
                    
                    <div class="form-footer">
                        Already have an account? <a href="#" id="showLogin">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        const showRegister = document.getElementById('showRegister');
        const showLogin = document.getElementById('showLogin');
        const welcomeTitle = document.getElementById('welcomeTitle');
        const welcomeSubtitle = document.getElementById('welcomeSubtitle');

        // Toggle between forms
        showRegister.addEventListener('click', function(e) {
            e.preventDefault();
            loginForm.classList.remove('active');
            registerForm.classList.add('active');
            welcomeTitle.textContent = 'Join BattleZone!';
            welcomeSubtitle.textContent = 'Create your account to get started';
        });

        showLogin.addEventListener('click', function(e) {
            e.preventDefault();
            registerForm.classList.remove('active');
            loginForm.classList.add('active');
            welcomeTitle.textContent = 'Welcome Back!';
            welcomeSubtitle.textContent = 'Please enter your details to login';
        });

        // Password toggle functionality
        function setupPasswordToggle(toggleId, inputId) {
            const toggle = document.getElementById(toggleId);
            const input = document.getElementById(inputId);
            const icon = toggle.querySelector('i');
            
            toggle.addEventListener('click', function() {
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });
        }

        // Initialize password toggles
        setupPasswordToggle('loginPasswordToggle', 'loginPassword');
        setupPasswordToggle('registerPasswordToggle', 'registerPassword');
    });
    </script>
</body>
</html>