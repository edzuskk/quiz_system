<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tests</title>
    <style>body{font-family:Arial, sans-serif;padding:2rem;background:#f3f4f6}a.card{display:block;background:#fff;padding:1rem;border-radius:8px;margin-bottom:1rem;text-decoration:none;color:#111;box-shadow:0 1px 3px rgba(0,0,0,0.06)}</style>
</head>
<body>
    <h1>Available tests</h1>
    @foreach($tests as $test)
        <a class="card" href="{{ route('tests.show', $test) }}">
            <h2>{{ $test->title }}</h2>
            <p>{{ $test->description }}</p>
        </a>
    @endforeach
</body>
</html>
