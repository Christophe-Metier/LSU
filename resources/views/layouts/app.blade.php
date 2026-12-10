<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LSU — Parce qu\'adopter c\'est pour la vie')</title>
    <style>
        :root {
            --navy: #2c4a8c;
            --navy-dark: #1f3566;
            --sky: #eef3fc;
            --sky-2: #dfe8f8;
            --ink: #14213d;
            --muted: #5b6478;
            --line: #e3e8f2;
            --radius: 18px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--ink);
            line-height: 1.5;
        }

        body>main {
            flex: 1;
        }

        a {
            color: inherit;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .container {
            width: min(1120px, 92%);
            margin: 0 auto;
        }

        /* Navbar */
        .navbar {
            border-bottom: 1px solid var(--line);
            background: #fff;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 14px 0;
        }

        .navbar-brand {
            font-size: 1.35rem;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: -.02em;
        }

        .navbar-links {
            display: flex;
            gap: 32px;
            list-style: none;
        }

        .navbar-links a {
            text-decoration: none;
            color: var(--muted);
            font-size: .95rem;
            font-weight: 500;
        }

        .navbar-links a:hover {
            color: var(--navy);
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-user {
            color: var(--muted);
            font-size: .95rem;
            text-decoration: none;
        }

        .navbar-actions form {
            display: inline;
        }

        /* Boutons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 10px;
            border: 2px solid var(--navy);
            background: var(--navy);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: .95rem;
            cursor: pointer;
            font-family: inherit;
            transition: background .15s, border-color .15s;
        }

        .btn:hover {
            background: var(--navy-dark);
            border-color: var(--navy-dark);
        }

        .btn-outline {
            background: #fff;
            color: var(--navy);
        }

        .btn-outline:hover {
            background: var(--sky);
            border-color: var(--navy);
        }

        .btn-block {
            width: 100%;
            padding: 12px;
        }

        /* Formulaires */
        .page {
            max-width: 560px;
            margin: 48px auto;
            padding: 0 20px;
            width: 100%;
        }

        .page h1 {
            font-size: 1.8rem;
            margin-bottom: 6px;
        }

        .page .subtitle {
            color: var(--muted);
            margin-bottom: 28px;
        }

        .card {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 28px;
        }

        fieldset {
            border: none;
            margin-bottom: 22px;
        }

        legend {
            font-weight: 700;
            margin-bottom: 12px;
            font-size: 1.05rem;
        }

        .field {
            margin-bottom: 14px;
        }

        .field label {
            display: block;
            font-weight: 600;
            font-size: .9rem;
            margin-bottom: 5px;
        }

        .field .optional {
            color: #999;
            font-weight: 400;
        }

        .field input[type=text],
        .field input[type=email],
        .field input[type=password],
        .field input[type=tel],
        .field input[type=number],
        .field select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d3d9e6;
            border-radius: 8px;
            font-size: 1rem;
            font-family: inherit;
            background: #fff;
        }

        .field input:focus,
        .field select:focus {
            outline: 2px solid var(--navy);
            outline-offset: -1px;
            border-color: transparent;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .row-3 {
            display: grid;
            grid-template-columns: 100px 1fr;
            gap: 12px;
        }

        .check {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            cursor: pointer;
        }

        .check input {
            width: 18px;
            height: 18px;
            accent-color: var(--navy);
        }

        .error {
            color: #c0392b;
            font-size: .85rem;
            margin-top: 4px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fdecea;
            color: #a93226;
        }

        .alert-success {
            background: #e8f6ee;
            color: #1e7a46;
        }

        .muted {
            color: var(--muted);
            font-size: .95rem;
            text-align: center;
            margin-top: 18px;
        }

        /* Choix du type de compte */
        .choices {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .choice input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .choice span {
            display: block;
            padding: 16px;
            border: 2px solid #e2e6ef;
            border-radius: 10px;
            cursor: pointer;
            text-align: center;
            font-weight: 600;
        }

        .choice span small {
            display: block;
            font-weight: 400;
            color: #777;
            margin-top: 4px;
        }

        .choice input:checked+span {
            border-color: var(--navy);
            background: var(--sky);
        }

        .choice input:focus-visible+span {
            outline: 2px solid var(--navy);
            outline-offset: 2px;
        }

        /* Footer */
        .footer {
            background: var(--navy);
            color: #fff;
            margin-top: 72px;
            position: relative;
            padding: 56px 0 28px;
        }

        .footer::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: -40px;
            height: 41px;
            background: var(--navy);
            -webkit-mask: radial-gradient(120% 100% at 50% 100%, #000 70%, transparent 71%);
            mask: radial-gradient(120% 100% at 50% 100%, #000 70%, transparent 71%);
        }

        .socials {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-bottom: 28px;
        }

        .socials a {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #fff;
            color: var(--navy);
            display: grid;
            place-items: center;
            transition: transform .15s;
        }

        .socials a:hover {
            transform: translateY(-2px);
        }

        .socials svg {
            width: 20px;
            height: 20px;
            fill: currentColor;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            list-style: none;
        }

        .footer-links li+li {
            border-left: 1px solid rgba(255, 255, 255, .35);
        }

        .footer-links a {
            display: block;
            padding: 2px 22px;
            text-decoration: none;
            font-size: .95rem;
            opacity: .95;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        .footer-copy {
            text-align: center;
            font-size: .8rem;
            opacity: .6;
            margin-top: 22px;
        }

        [hidden] {
            display: none !important;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0 0 0 0);
            white-space: nowrap;
        }

        @media (max-width: 860px) {
            .navbar-links {
                display: none;
            }
        }

        @media (max-width: 560px) {

            .row,
            .choices {
                grid-template-columns: 1fr;
            }

            .navbar-user {
                display: none;
            }

            .footer-links a {
                padding: 4px 12px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <nav class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('landing') }}" class="navbar-brand">LSU</a>
            <ul class="navbar-links">
                <li><a href="{{ route('landing') }}#especes">Les espèces</a></li>
                <li><a href="{{ route('landing') }}#conseils">Nos conseils</a></li>
                <li><a href="{{ route('landing') }}#partenaires">Nos partenaires</a></li>
            </ul>
            <div class="navbar-actions">
                @auth
                <a href="{{ route('compte') }}" class="navbar-user">{{ auth()->user()->name ?? auth()->user()->email }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline">Déconnexion</button>
                </form>
                @else
                <a href="{{ route('login') }}" class="btn">Se connecter</a>
                @endauth
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="footer">
        <div class="container">
            <div class="socials">
                <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24">
                        <path d="M14 8h3V4h-3c-2.8 0-5 2.2-5 5v2H7v4h2v9h4v-9h3l1-4h-4V9c0-.6.4-1 1-1z" />
                    </svg></a>
                <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24">
                        <path d="M12 7.3A4.7 4.7 0 1 0 12 16.7 4.7 4.7 0 0 0 12 7.3zm0 7.7a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm6-7.9a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0zM21.9 8c-.1-1.5-.4-2.8-1.5-3.9S18 2.7 16.5 2.6C15 2.5 9 2.5 7.5 2.6 6 2.7 4.7 3 3.6 4.1S2.2 6.5 2.1 8C2 9.5 2 15.5 2.1 17c.1 1.5.4 2.8 1.5 3.9s2.4 1.4 3.9 1.5c1.5.1 7.5.1 9 0 1.5-.1 2.8-.4 3.9-1.5s1.4-2.4 1.5-3.9c.1-1.5.1-7.5 0-9zm-2.1 11.2c-.3.8-1 1.5-1.8 1.8-1.3.5-4.3.4-5.9.4s-4.6.1-5.9-.4c-.8-.3-1.5-1-1.8-1.8-.5-1.3-.4-4.3-.4-5.7s-.1-4.4.4-5.7c.3-.8 1-1.5 1.8-1.8 1.3-.5 4.3-.4 5.9-.4s4.6-.1 5.9.4c.8.3 1.5 1 1.8 1.8.5 1.3.4 4.3.4 5.7s.1 4.4-.4 5.7z" />
                    </svg></a>
                <a href="#" aria-label="X (Twitter)"><svg viewBox="0 0 24 24">
                        <path d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.2-8.3L1.9 3h6.4l4.4 5.8L17.8 3zm-1.1 16.2h1.7L7.4 4.7H5.6l11.1 14.5z" />
                    </svg></a>
                <a href="#" aria-label="TikTok"><svg viewBox="0 0 24 24">
                        <path d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.1v12.4a2.6 2.6 0 1 1-2.6-2.6c.3 0 .5 0 .8.1V9.7a5.7 5.7 0 1 0 4.9 5.7V9.1a7.4 7.4 0 0 0 4.3 1.4V7.4a4.3 4.3 0 0 1-3.2-1.6z" />
                    </svg></a>
                <a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24">
                        <path d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12 31 31 0 0 0 1 16.8a3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8zM9.8 15V9l5.8 3-5.8 3z" />
                    </svg></a>
            </div>
            <ul class="footer-links">
                <li><a href="{{ route('landing') }}">Accueil</a></li>
                <li><a href="#">Actualités</a></li>
                <li><a href="#">À propos</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="#">Notre équipe</a></li>
            </ul>
            <p class="footer-copy">© {{ date('Y') }} LSU</p>
        </div>
    </footer>

    @stack('scripts')
</body>

</html>