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
        .scores-section {
            margin-bottom: 2rem;
        }
        .scores-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        .score-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .score-card h2 {
            margin: 0 0 1rem;
            font-size: 1.25rem;
            color: #1f2937;
        }
        .test-high-scores {
            margin-bottom: 1.5rem;
        }
        .test-high-scores h3 {
            margin: 0 0 0.5rem;
            font-size: 1rem;
            color: #374151;
        }
        .score-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .score-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem;
            background: #f9fafb;
            border-radius: 4px;
            transition: all 0.2s ease;
        }
        .score-item.current-user {
            background: #e0f2fe;
            border-left: 3px solid #0284c7;
        }
        .player-name, .test-name {
            color: #4b5563;
            font-size: 0.875rem;
        }
        .score {
            font-weight: bold;
            color: #059669;
        }
        .no-scores {
            color: #6b7280;
            text-align: center;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 4px;
        }
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 6px;
        }
        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #34d399;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #f87171;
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
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">Admin Panel</a>
                @endif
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

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="scores-section">
                <div class="scores-grid">
                    <!-- Personal Best Scores -->
                    <div class="score-card">
                        <h2>Your Best Scores</h2>
                        @if($userBestScores->count() > 0)
                            <div class="score-list">
                                @foreach($userBestScores as $score)
                                    <div class="score-item">
                                        <span class="test-name">{{ $score->test->title }}</span>
                                        <span class="score">{{ round($score->best_score) }}%</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="no-scores">You haven't completed any tests yet.</p>
                        @endif
                    </div>

                    <!-- Global High Scores -->
                    <div class="score-card">
                        <h2>Global High Scores</h2>
                        @foreach($testHighScores as $test)
                            @if($test->topScores->count() > 0)
                                <div class="test-high-scores">
                                    <h3>{{ $test->title }}</h3>
                                    <div class="score-list">
                                        @foreach($test->topScores as $attempt)
                                            <div class="score-item {{ $attempt->user_id === auth()->id() ? 'current-user' : '' }}">
                                                <span class="player-name">{{ $attempt->user->name }}</span>
                                                <span class="score">{{ round($attempt->score) }}%</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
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
