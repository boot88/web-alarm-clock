<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Программы — вход</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <meta name="theme-color" content="#007aff">
    <style>
        :root{color-scheme:light;--bg:#f5f5f7;--card:#fff;--line:#e5e5ea;--text:#111;--muted:#6e6e73;--blue:#007aff;--red:#c62828}
        *{box-sizing:border-box}
        html{background:var(--bg)}
        body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;margin:0;background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
        .card{width:min(420px,100%);background:var(--card);border:1px solid var(--line);border-radius:18px;padding:22px;box-shadow:0 2px 12px rgba(0,0,0,.025)}
        h1{margin:0 0 6px;font-size:26px}
        p{margin:0 0 18px;color:var(--muted);line-height:1.4}
        label{display:block;font-size:13px;font-weight:650;margin-bottom:6px;color:#3c3c43}
        input{width:100%;padding:11px 12px;border-radius:11px;border:1px solid #c7c7cc;background:#fff;color:#111;min-height:44px;font:inherit}
        input:focus{outline:3px solid rgba(0,122,255,.15);border-color:var(--blue)}
        button{display:inline-flex;align-items:center;justify-content:center;width:100%;min-height:44px;border:1px solid var(--blue);background:var(--blue);color:#fff;padding:9px 14px;border-radius:11px;cursor:pointer;font:inherit;font-weight:600;margin-top:14px}
        .error{font-size:13px;color:var(--red);margin-top:7px}
        a{display:block;text-align:center;margin-top:16px;color:var(--blue);text-decoration:none;font-size:14px}
    </style>
</head>
<body>
    <main class="card">
        <h1>Программы</h1>
        <p>Введите пароль, чтобы открыть раздел.</p>
        <form method="POST" action="{{ route('programs.unlock.submit') }}">
            @csrf
            <label for="password">Пароль</label>
            <input id="password" name="password" type="password" required autofocus autocomplete="current-password">
            @error('password')<div class="error">{{ $message }}</div>@enderror
            <button type="submit">Открыть</button>
        </form>
        <a href="{{ route('alarms.index') }}">← Вернуться к будильникам</a>
    </main>
</body>
</html>
