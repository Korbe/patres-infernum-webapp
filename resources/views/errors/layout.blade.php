{{-- Fehlerseiten kommen ohne Vite und Datenbank aus, damit sie auch bei einer Störung funktionieren. --}}
<!DOCTYPE html>
<html lang="de">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0b0908">
        <meta name="robots" content="noindex">
        <title>@yield('title') - Patres Infernum</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        <style>
            body {
                margin: 0;
                min-height: 100vh;
                min-height: 100svh;
                display: grid;
                place-content: center;
                justify-items: center;
                padding: 1.5rem;
                box-sizing: border-box;
                text-align: center;
                font: 1.125rem/1.6 Barlow, system-ui, sans-serif;
                background: #0b0908;
                color: #d6c6a1;
            }
            img { width: 12rem; height: auto; }
            h1 { margin: 2rem 0 0; font-size: 2rem; line-height: 1.2; color: #f3ead2; }
            p { margin: 0.75rem 0 2rem; max-width: 28rem; }
            nav { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 1rem 1.5rem; }
            a { color: #f3ead2; text-underline-offset: 4px; }
            a.button { padding: 0.75rem 1.5rem; font-weight: 600; text-decoration: none; background: #b3240c; color: #fff; }
            a.button:hover { background: #d13312; }
            a:focus-visible { outline: 2px solid #f2662b; outline-offset: 3px; }
        </style>
    </head>
    <body>
        <img src="/images/emblem.webp" alt="" width="425" height="313">
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <nav aria-label="Weiter">
            <a class="button" href="/">Zur Startseite</a>
            <a href="/termine">Termine</a>
            <a href="/news">News</a>
        </nav>
    </body>
</html>
