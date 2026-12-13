<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body {
                font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif;
                background: #0f172a;
                color: #f8fafc;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
            }
            .card {
                max-width: 680px;
                width: 100%;
                background: #1e293b;
                border: 1px solid #334155;
                border-radius: 12px;
                padding: 2.5rem;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            }
            h1 {
                font-size: 2rem;
                color: #ff2d20;
                margin-bottom: 0.75rem;
            }
            p {
                color: #cbd5e1;
                line-height: 1.6;
                margin-bottom: 1.5rem;
            }
            .links {
                display: flex;
                gap: 1rem;
                flex-wrap: wrap;
            }
            a {
                color: #f8fafc;
                background: #334155;
                padding: 0.6rem 1.1rem;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 500;
                transition: background 0.2s;
            }
            a:hover {
                background: #ff2d20;
            }
            .meta {
                margin-top: 1.75rem;
                font-size: 0.875rem;
                color: #94a3b8;
            }
        </style>
    </head>
    <body>
        <main class="card">
            <h1>Laravel</h1>
            <p>
                Aplikacja <strong>{{ config('app.name', 'Laravel') }}</strong> została pomyślnie uruchomiona.
                Możesz teraz rozpocząć pracę nad projektem w katalogu <code>routes/web.php</code> oraz <code>resources/views/</code>.
            </p>
            <div class="links">
                <a href="https://laravel.com/docs" target="_blank" rel="noopener noreferrer">Dokumentacja</a>
                <a href="https://laracasts.com" target="_blank" rel="noopener noreferrer">Laracasts</a>
                <a href="https://laravel-news.com" target="_blank" rel="noopener noreferrer">Laravel News</a>
            </div>
            <div class="meta">
                Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
            </div>
        </main>
    </body>
</html>
