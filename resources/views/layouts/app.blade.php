<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LSU')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: #fff;
            min-height: 100vh;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #1f1f1f;
            line-height: 1.5;
        }
        a { color: inherit; }

        /* Navbar */
        .navbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 32px; border-bottom: 1px solid #eee;
        }
        .navbar-brand { font-size: 1.25rem; font-weight: 700; text-decoration: none; }
        .navbar-actions { display: flex; align-items: center; gap: 12px; }
        .navbar-user { color: #666; font-size: .95rem; text-decoration: none; }
        .navbar-actions form { display: inline; }

        /* Boutons */
        .btn {
            display: inline-block; padding: 10px 20px; border-radius: 8px; border: 2px solid #1f1f1f;
            background: #1f1f1f; color: #fff; text-decoration: none; font-weight: 600;
            font-size: .95rem; cursor: pointer; font-family: inherit;
        }
        .btn:hover { background: #3a3a3a; border-color: #3a3a3a; }
        .btn-outline { background: #fff; color: #1f1f1f; }
        .btn-outline:hover { background: #f4f4f4; border-color: #1f1f1f; }
        .btn-block { width: 100%; padding: 12px; }

        /* Formulaires */
        .page { max-width: 560px; margin: 48px auto; padding: 0 20px; }
        .page h1 { font-size: 1.8rem; margin-bottom: 6px; }
        .page .subtitle { color: #666; margin-bottom: 28px; }
        .card { border: 1px solid #eee; border-radius: 12px; padding: 28px; }
        fieldset { border: none; margin-bottom: 22px; }
        legend { font-weight: 700; margin-bottom: 12px; font-size: 1.05rem; }
        .field { margin-bottom: 14px; }
        .field label { display: block; font-weight: 600; font-size: .9rem; margin-bottom: 5px; }
        .field .optional { color: #999; font-weight: 400; }
        .field input[type=text], .field input[type=email], .field input[type=password],
        .field input[type=tel], .field input[type=number], .field select {
            width: 100%; padding: 10px 12px; border: 1px solid #d6d6d6; border-radius: 8px;
            font-size: 1rem; font-family: inherit; background: #fff;
        }
        .field input:focus, .field select:focus { outline: 2px solid #1f1f1f; outline-offset: -1px; border-color: transparent; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .row-3 { display: grid; grid-template-columns: 100px 1fr; gap: 12px; }
        .check { display: flex; align-items: center; gap: 10px; font-weight: 500; cursor: pointer; }
        .check input { width: 18px; height: 18px; }
        .error { color: #c0392b; font-size: .85rem; margin-top: 4px; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-error { background: #fdecea; color: #a93226; }
        .alert-success { background: #e8f6ee; color: #1e7a46; }
        .muted { color: #666; font-size: .95rem; text-align: center; margin-top: 18px; }

        /* Choix du type de compte */
        .choices { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .choice input { position: absolute; opacity: 0; pointer-events: none; }
        .choice span {
            display: block; padding: 16px; border: 2px solid #e2e2e2; border-radius: 10px;
            cursor: pointer; text-align: center; font-weight: 600;
        }
        .choice span small { display: block; font-weight: 400; color: #777; margin-top: 4px; }
        .choice input:checked + span { border-color: #1f1f1f; background: #f7f7f7; }
        .choice input:focus-visible + span { outline: 2px solid #1f1f1f; outline-offset: 2px; }

        [hidden] { display: none !important; }

        @media (max-width: 560px) {
            .navbar { padding: 14px 18px; }
            .row, .choices { grid-template-columns: 1fr; }
            .navbar-user { display: none; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('landing') }}" class="navbar-brand">LSU</a>
        <div class="navbar-actions">
            @auth
                <a href="{{ route('compte') }}" class="navbar-user">{{ auth()->user()->name ?? auth()->user()->email }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline">Déconnexion</button>
                </form>
            @else
                <a href="{{ route('register') }}" class="btn btn-outline">Inscription</a>
                <a href="{{ route('login') }}" class="btn">Connexion</a>
            @endauth
        </div>
    </nav>

    @yield('content')

    @stack('scripts')
</body>
</html>
