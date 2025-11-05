<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quiz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f3f4f6;
        }
        .container {
            text-align: center;
            padding: 2rem;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 90%;
            margin: 0 auto;
        }
        h1 {
            color: #333;
            margin-bottom: 2rem;
        }
        .auth-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            width: 100%;
        }
        .login-box {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            padding: 1rem;
            border-radius: 8px;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 1px 2px rgba(0,0,0,0.04);
            margin: 0 auto;
        }
        form {
            width: 100%;
        }
        .login-box input,
        #register-form input {
            padding: 0.5rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 100%;
            box-sizing: border-box;
        }
        .auth-actions {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin-top: 0.5rem;
        }
        .btn-green {
            background-color: #38c172;
            color: #fff;
            border: none;
            padding: 0.6rem 1rem;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-green:hover { background-color:#2d995b }
        .btn-blue {
            background-color: #3490dc;
            color: #fff;
            border: none;
            padding: 0.6rem 1rem;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-blue:hover { background-color:#2779bd }
        .welcome-text {
            margin-top: 2rem;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Qiz</h1>
        <div class="auth-area">
            {{-- Inline login form with toggle to show registration --}}
            @auth
                <a href="{{ url('/dashboard') }}" class="button dashboard-btn">Dashboard</a>
            @else
                <form id="login-form" method="POST" action="{{ url('/login') }}">
                    @csrf
                    <div class="login-box">
                        <input name="name" type="text" placeholder="Name" required style="margin-bottom:8px;">
                        <input name="password" type="password" placeholder="Password" required>
                        <div class="auth-actions">
                            <button type="submit" class="btn-green">Login</button>
                            <a href="{{ url('/register') }}" class="btn-blue" style="text-decoration:none">Sign Up</a>
                        </div>
                    </div>
                </form>
            @endauth
        </div>
        <p class="welcome-text">
            Join our quiz platform to test your knowledge and learn new things!
        </p>
    </div>
</body>
</html>
