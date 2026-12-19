<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'EventHub' }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f6fb; color: #1f2937; }
        nav { background: #4f46e5; padding: 16px 24px; }
        nav a { color: white; text-decoration: none; font-weight: bold; margin-right: 20px; }
        nav a:hover { text-decoration: underline; }
        .container { max-width: 900px; margin: 32px auto; padding: 0 16px; }
        h1 { color: #312e81; }
        .card { background: white; border-radius: 12px; padding: 20px; margin-bottom: 16px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .card h2 { margin: 0 0 8px; }
        .card a { color: #4f46e5; text-decoration: none; }
        .card a:hover { text-decoration: underline; }
        .meta { color: #6b7280; font-size: 14px; }
        .btn { display: inline-block; background: #4f46e5; color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('home') }}">🏠 Accueil</a>
        <a href="{{ route('events.index') }}">🎟️ Événements</a>
    </nav>

    <main class="container">
        {{ $slot }}
    </main>
</body>
</html>