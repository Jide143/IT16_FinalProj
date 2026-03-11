<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Login - Kostal Beach Management System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --ocean-blue: #0E6BA8;
            --aqua-green: #07C4A8;
            --white: #FFFFFF;
            --light-gray: #F4F4F4;
            --dark-gray: #1A1A1A;
        }

        body {
            font-family: 'Poppins', 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--ocean-blue) 0%, var(--aqua-green) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            padding: 40px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-logo {
            margin-bottom: 15px;
            display: flex;
            justify-content: center;
        }

        .login-logo img {
            max-width: 110px;
            max-height: 110px;
            object-fit: contain;
        }

        .login-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--dark-gray);
            margin-bottom: 5px;
        }

        .login-subtitle {
            font-size: 12px;
            color: #999;
        }

        .otp-description {
            background: #f0f9ff;
            border-left: 4px solid var(--ocean-blue);
            padding: 12px 15px;
            border-radius: 6px;
            font-size: 13px;
            color: #444;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .otp-description i {
            color: var(--ocean-blue);
            margin-right: 6px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-gray);
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 26px;
            font-weight: 700;
            text-align: center;
            letter-spacing: 10px;
            font-family: 'Courier New', monospace;
            transition: all 0.3s ease;
            color: var(--ocean-blue);
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--ocean-blue);
            box-shadow: 0 0 0 3px rgba(14, 107, 168, 0.1);
        }

        .form-group input::placeholder {
            color: #ccc;
            letter-spacing: 5px;
            font-size: 20px;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--ocean-blue) 0%, #0a4a7d 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 5px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(14, 107, 168, 0.4);
        }

        .error-message {
            color: #E74C3C;
            font-size: 12px;
            margin-top: 5px;
        }

        .errors {
            background: #FFEBEE;
            color: #E74C3C;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border-left: 4px solid #E74C3C;
        }

        .success-message {
            background: #E8F5E9;
            color: #2E7D32;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border-left: 4px solid #4CAF50;
        }

        .resend-section {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #999;
        }

        .resend-form {
            display: inline;
        }

        .resend-btn {
            background: none;
            border: none;
            color: var(--ocean-blue);
            font-weight: 600;
            cursor: pointer;
            font-size: 13px;
            padding: 0;
            text-decoration: underline;
        }

        .resend-btn:hover {
            color: #0a4a7d;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 14px;
            font-size: 12px;
            color: #aaa;
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--ocean-blue);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="login-logo">
                <img src="{{ asset('images/logo.png') }}" alt="Kostal Beach Logo">
            </div>
            <div class="login-title">Verify Your Identity</div>
            <div class="login-subtitle">Two-Factor Authentication</div>
        </div>

        @if($errors->any())
            <div class="errors">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if(session('resent'))
            <div class="success-message">
                <i class="fas fa-check-circle"></i> {{ session('resent') }}
            </div>
        @endif

        <div class="otp-description">
            <i class="fas fa-envelope"></i>
            A 6-digit verification code has been sent to your email address. Please enter it below to complete your login.
        </div>

        <form action="{{ route('otp.verify') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="form-group">
                <label for="code">Verification Code</label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    placeholder="000000"
                    maxlength="6"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    autocomplete="one-time-code"
                    autofocus
                    required
                >
                @error('code')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="login-btn">
                <i class="fas fa-shield-alt"></i> Verify & Login
            </button>
        </form>

        <div class="resend-section">
            Didn't receive the code?
            <form action="{{ route('otp.resend') }}" method="POST" class="resend-form">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <button type="submit" class="resend-btn">Resend Code</button>
            </form>
        </div>

        <a href="{{ route('login') }}" class="back-link">            <i class="fas fa-arrow-left"></i> Back to Login
        </a>
    </div>

    <script>
        // Auto-format: only allow digits and auto-submit at 6 digits
        const codeInput = document.getElementById('code');
        codeInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
            if (this.value.length === 6) {
                this.closest('form').submit();
            }
        });
    </script>
</body>
</html>
