<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quiz Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 0;
            color: #1f2937;
        }
        .navbar {
            background: #1e40af;
            color: white;
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .navbar-brand:hover {
            color: #e5e7eb;
        }
        .navbar-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        .nav-link {
            color: white;
            text-decoration: none;
            padding: 0.5rem;
            border-radius: 4px;
            transition: background-color 0.2s;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
        }
        .btn-logout {
            background: #dc2626;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            transition: background-color 0.2s;
        }
        .btn-logout:hover {
            background: #b91c1c;
        }
        .main-content {
            padding: 2rem;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .welcome {
            margin: 0;
        }
        .btn-logout {
            background: #ef4444;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .quiz-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            padding: 0.5rem;
        }
        .quiz-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            overflow: hidden;
            transition: transform 0.2s;
        }
        .quiz-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .quiz-card a {
            text-decoration: none;
            color: inherit;
            display: block;
            padding: 1.5rem;
        }
        .quiz-icon {
            width: 48px;
            height: 48px;
            background: #f3f4f6;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 24px;
        }
        .quiz-title {
            font-size: 1.25rem;
            font-weight: bold;
            margin: 0 0 0.5rem 0;
        }
        .quiz-description {
            color: #6b7280;
            font-size: 0.875rem;
            margin: 0;
        }
        .quiz-meta {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #f3f4f6;
            color: #6b7280;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="{{ route('dashboard') }}" class="navbar-brand">
                📚 JUATAJUMIM
            </a>
            <div class="navbar-links">
                <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
                <span style="color:#e5e7eb">|</span>
                <span class="nav-link">{{ auth()->user()->name ?? 'User' }}</span>
                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                    @csrf
                    <button class="btn-logout" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="container">
            <div class="header">
                <h1 class="welcome"> Pieejaamiiee jautajuuum angliski tho</h1>
            </div>

        <div class="quiz-grid">
            @foreach(\App\Models\Test::all() as $test)
            <div class="quiz-card">
                <a href="{{ route('tests.show', $test) }}">
                    <div class="quiz-icon">
                        @switch(strtolower($test->title))
                            @case('nba knowledge')
                                🏀
                                @break
                            @case('football (soccer) trivia')
                                ⚽
                                @break
                            @case('mathematics challenge')
                                🔢
                                @break
                            @case('world history')
                                📚
                                @break
                            @case('science and technology')
                                🔬
                                @break
                            @default
                                📝
                        @endswitch
                    </div>
                    <h2 class="quiz-title">{{ $test->title }}</h2>
                    <p class="quiz-description">{{ $test->description }}</p>
                    <div class="quiz-meta">
                        {{ $test->questions()->count() }} questions
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>
