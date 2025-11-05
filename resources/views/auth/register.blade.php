<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Quiz</title>
    <style>
        body{font-family:Arial, sans-serif;background:#f3f4f6;display:flex;align-items:center;justify-content:center;height:100vh;margin:0}
        .card{background:#fff;padding:1.5rem;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.08);width:360px}
        input{width:100%;padding:0.5rem;margin-bottom:0.75rem;border:1px solid #ccc;border-radius:4px}
        .btn{background:#3490dc;color:#fff;padding:0.6rem;border:none;border-radius:6px;width:100%}
        .error{color:#b91c1c;margin-bottom:0.5rem}
    </style>
</head>
<body>
    <div class="card">
        <h2>Create account</h2>
        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ url('/register') }}">
            @csrf
            <input type="text" name="name" placeholder="Full name" value="{{ old('name') }}" required>
            <input type="password" name="password" placeholder="Password" required>
            <button class="btn" type="submit">Sign Up</button>
        </form>
    </div>
</body>
</html>
