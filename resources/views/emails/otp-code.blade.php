<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Verification Code</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 480px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #0E6BA8 0%, #07C4A8 100%);
            padding: 30px 40px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            font-size: 22px;
            margin: 0;
            font-weight: 700;
        }
        .header p {
            color: rgba(255,255,255,0.85);
            margin: 6px 0 0;
            font-size: 13px;
        }
        .body {
            padding: 35px 40px;
            color: #333333;
        }
        .greeting {
            font-size: 15px;
            margin-bottom: 16px;
        }
        .message {
            font-size: 14px;
            color: #555;
            margin-bottom: 28px;
            line-height: 1.6;
        }
        .code-box {
            background: #f0f9ff;
            border: 2px dashed #0E6BA8;
            border-radius: 10px;
            text-align: center;
            padding: 20px;
            margin-bottom: 28px;
        }
        .code-label {
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        .code {
            font-size: 42px;
            font-weight: 700;
            color: #0E6BA8;
            letter-spacing: 8px;
        }
        .expiry {
            font-size: 12px;
            color: #E74C3C;
            margin-top: 10px;
        }
        .warning {
            background: #fff8e1;
            border-left: 4px solid #f39c12;
            padding: 12px 16px;
            border-radius: 4px;
            font-size: 13px;
            color: #7d6608;
            margin-bottom: 20px;
        }
        .footer {
            background: #f9f9f9;
            padding: 20px 40px;
            text-align: center;
            font-size: 12px;
            color: #aaa;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Kostal Beach</h1>
            <p>Management System</p>
        </div>
        <div class="body">
            <p class="greeting">Hello, <strong>{{ $userName }}</strong>!</p>
            <p class="message">
                @if($context === 'password_change')
                    You requested to change an account password in the Kostal Beach Management System.
                    Enter the verification code below to confirm the password change.
                @else
                    You requested to log in to the Kostal Beach Management System.
                    Use the verification code below to complete your login.
                @endif
            </p>
            <div class="code-box">
                <div class="code-label">Your Verification Code</div>
                <div class="code">{{ $code }}</div>
                <div class="expiry">⏳ Expires in 10 minutes</div>
            </div>
            <div class="warning">
                @if($context === 'password_change')
                    🔒 If you did not request a password change, please ignore this email. No changes have been made.
                @else
                    🔒 If you did not attempt to log in, please ignore this email and your account remains secure.
                @endif
            </div>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Kostal Beach Management System &mdash; Internal Use Only
        </div>
    </div>
</body>
</html>
