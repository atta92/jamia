{{--
    Self-contained error page for 5xx / maintenance.
    No database, no Vite build, no layout partials: it must render even when
    those are the thing that broke. Child views set $code, $heading, $message.
--}}
@php
    $siteName = config('site.name', config('app.name'));
    try {
        // Use the admin-set name when the database is reachable; fall back to config otherwise.
        $siteName = \App\Models\SiteSetting::current()->name ?: $siteName;
    } catch (\Throwable) {
        // Database down — keep the config name.
    }
    $home = url('/');
@endphp
<!DOCTYPE html>
<html lang="ur" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $heading }} - {{ $siteName }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <style>
        @font-face {
            font-family: 'Jameel Noori Nastaleeq';
            src: url('{{ asset('fonts/JameelNooriNastaleeqRegular.ttf') }}') format('truetype');
            font-display: swap;
        }
        @font-face {
            font-family: 'Nafees';
            src: url('{{ asset('fonts/NafeesRegular.ttf') }}') format('truetype');
            font-display: swap;
        }
        :root {
            --teal-800: #0b6b5e;
            --teal-950: #04352f;
            --gold-600: #d8923f;
            --cream-50: #faf8f4;
            --ink: #1c1b19;
            --muted: #6b6860;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background:
                linear-gradient(color-mix(in oklab, var(--teal-800) 7%, transparent) 1px, transparent 1px) 0 0 / 36px 36px,
                linear-gradient(90deg, color-mix(in oklab, var(--teal-800) 7%, transparent) 1px, transparent 1px) 0 0 / 36px 36px,
                var(--cream-50);
            color: var(--ink);
            font-family: 'Jameel Noori Nastaleeq', 'Noto Nastaliq Urdu', serif;
        }
        .bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem max(16px, calc((100vw - 72rem) / 2));
            background: #fff;
            border-bottom: 1px solid color-mix(in oklab, var(--teal-800) 10%, transparent);
        }
        .bar a {
            color: var(--ink);
            font-family: 'Nafees', serif;
            font-size: 1.4rem;
            font-weight: 700;
            text-decoration: none;
        }
        main {
            flex: 1;
            display: grid;
            place-items: center;
            padding: 3rem 16px 4rem;
        }
        .card {
            width: 100%;
            max-width: 40rem;
            border: 1px solid color-mix(in oklab, var(--teal-800) 12%, transparent);
            border-radius: 1.5rem;
            background: #fff;
            padding: 2.5rem 1.5rem 2.25rem;
            text-align: center;
            box-shadow: 0 24px 60px -30px rgba(11, 107, 94, 0.35);
        }
        .code {
            margin: 0;
            font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
            font-size: clamp(4.5rem, 18vw, 7.5rem);
            font-weight: 900;
            line-height: 1;
            letter-spacing: -0.04em;
            color: var(--teal-800);
            background: linear-gradient(135deg, var(--teal-800), var(--teal-950));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .kicker {
            margin: 1rem 0 0;
            color: var(--gold-600);
            font-size: 1rem;
            font-weight: 700;
        }
        h1 {
            margin: 0.4rem 0 0;
            font-family: 'Nafees', serif;
            font-size: clamp(1.6rem, 5vw, 2.1rem);
            line-height: 1.7;
        }
        .message {
            max-width: 30rem;
            margin: 0.6rem auto 0;
            color: var(--muted);
            font-size: 1.1rem;
            line-height: 2.1;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 1.75rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 9rem;
            border: 1.5px solid var(--teal-800);
            border-radius: 0.8rem;
            padding: 0.7rem 1.4rem;
            font: inherit;
            font-size: 1.05rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .btn--solid { background: var(--teal-800); color: #fff; }
        .btn--solid:hover { background: var(--teal-950); border-color: var(--teal-950); }
        .btn--ghost { background: #fff; color: var(--teal-800); }
        .btn--ghost:hover { background: color-mix(in oklab, var(--teal-800) 7%, white); }
        footer {
            padding: 1.25rem 16px;
            text-align: center;
            color: var(--muted);
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <header class="bar">
        <a href="{{ $home }}">{{ $siteName }}</a>
    </header>

    <main>
        <div class="card">
            <p class="code" dir="ltr" aria-hidden="true">{{ $code }}</p>
            <p class="kicker">خرابی {{ $code }}</p>
            <h1>{{ $heading }}</h1>
            <p class="message">{{ $message }}</p>

            <div class="actions">
                <button type="button" class="btn btn--solid" onclick="location.reload()">دوبارہ کوشش کریں</button>
                <a href="{{ $home }}" class="btn btn--ghost">صفحہ اول</a>
            </div>
        </div>
    </main>

    <footer>© {{ date('Y') }} {{ $siteName }}</footer>
</body>
</html>
