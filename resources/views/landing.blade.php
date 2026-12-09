<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ne les abandonnez pas — Stop à l'abandon des animaux</title>
    <meta name="description" content="Chaque année, des dizaines de milliers d'animaux sont abandonnés. Découvrez comment agir : adopter, stériliser, identifier, signaler.">
    <style>
        :root {
            --bg: #fffaf3;
            --ink: #2b2118;
            --muted: #6b5d50;
            --accent: #e0703b;
            --accent-dark: #b9541f;
            --soft: #f6e7d6;
            --card: #ffffff;
            --green: #3f7d5c;
            --radius: 18px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.6;
        }
        a { color: inherit; }
        .container { width: min(1100px, 92%); margin: 0 auto; }

        /* Header */
        header {
            position: sticky; top: 0; z-index: 10;
            background: rgba(255, 250, 243, .92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--soft);
        }
        .nav { display: flex; align-items: center; justify-content: space-between; padding: 14px 0; }
        .logo { font-weight: 800; font-size: 1.2rem; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .logo span { color: var(--accent); }
        .nav-links { display: flex; gap: 24px; list-style: none; }
        .nav-links a { text-decoration: none; color: var(--muted); font-weight: 500; }
        .nav-links a:hover { color: var(--accent); }

        /* Buttons */
        .btn {
            display: inline-block; padding: 14px 26px; border-radius: 999px;
            font-weight: 700; text-decoration: none; transition: transform .15s, background .15s;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: var(--accent-dark); }
        .btn-ghost { border: 2px solid var(--ink); color: var(--ink); }

        /* Hero */
        .hero { padding: 90px 0 70px; }
        .hero-grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: 48px; align-items: center; }
        .eyebrow {
            display: inline-block; background: var(--soft); color: var(--accent-dark);
            padding: 6px 14px; border-radius: 999px; font-size: .85rem; font-weight: 700; margin-bottom: 18px;
        }
        h1 { font-size: clamp(2.2rem, 5vw, 3.6rem); line-height: 1.1; margin-bottom: 20px; }
        h1 em { font-style: normal; color: var(--accent); }
        .lead { font-size: 1.15rem; color: var(--muted); margin-bottom: 32px; max-width: 540px; }
        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }
        .hero-visual {
            aspect-ratio: 1; border-radius: 40% 60% 55% 45% / 50% 40% 60% 50%;
            background: linear-gradient(135deg, #f3b98f, var(--accent));
            display: grid; place-items: center; font-size: clamp(6rem, 14vw, 10rem);
            box-shadow: 0 30px 60px -25px rgba(224, 112, 59, .55);
        }

        /* Sections */
        section { padding: 80px 0; }
        .section-title { text-align: center; max-width: 680px; margin: 0 auto 48px; }
        .section-title h2 { font-size: clamp(1.8rem, 3.5vw, 2.5rem); margin-bottom: 12px; }
        .section-title p { color: var(--muted); }

        /* Stats */
        .stats { background: var(--ink); color: #fff; }
        .stats .section-title p { color: #cbbfb3; }
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .stat { text-align: center; padding: 32px 20px; border-radius: var(--radius); background: rgba(255,255,255,.06); }
        .stat strong { display: block; font-size: 2.8rem; color: #f3b98f; line-height: 1; margin-bottom: 10px; }
        .stat span { color: #e5dbd1; }
        .note { text-align: center; color: #a89a8c; font-size: .85rem; margin-top: 24px; }

        /* Cards */
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 22px; }
        .card {
            background: var(--card); border-radius: var(--radius); padding: 28px;
            border: 1px solid var(--soft); transition: transform .2s, box-shadow .2s;
        }
        .card:hover { transform: translateY(-4px); box-shadow: 0 18px 40px -22px rgba(43,33,24,.35); }
        .card .icon { font-size: 2rem; margin-bottom: 12px; }
        .card h3 { margin-bottom: 8px; }
        .card p { color: var(--muted); font-size: .97rem; }

        .alt { background: var(--soft); }

        /* Alternatives list */
        .alt-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .alt-item { display: flex; gap: 16px; background: var(--card); padding: 22px; border-radius: var(--radius); }
        .alt-item b { flex: 0 0 38px; height: 38px; border-radius: 50%; background: var(--green); color: #fff; display: grid; place-items: center; }
        .alt-item p { color: var(--muted); font-size: .95rem; }

        /* CTA */
        .cta {
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: #fff; border-radius: 28px; padding: 60px 40px; text-align: center;
        }
        .cta h2 { font-size: clamp(1.8rem, 3.5vw, 2.4rem); margin-bottom: 14px; }
        .cta p { max-width: 560px; margin: 0 auto 28px; opacity: .92; }
        .cta .btn { background: #fff; color: var(--accent-dark); }

        footer { padding: 40px 0; text-align: center; color: var(--muted); font-size: .9rem; }

        @media (max-width: 820px) {
            .hero-grid, .alt-grid { grid-template-columns: 1fr; }
            .hero-visual { max-width: 320px; margin: 0 auto; }
            .stats-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; }
        }
    </style>
</head>
<body>

<header>
    <div class="container nav">
        <a href="#" class="logo">🐾 Ne les <span>abandonnez</span> pas</a>
        <ul class="nav-links">
            <li><a href="#chiffres">Chiffres</a></li>
            <li><a href="#causes">Causes</a></li>
            <li><a href="#agir">Agir</a></li>
            <li><a href="#solutions">Solutions</a></li>
        </ul>
    </div>
</header>

<main>
    <!-- Hero -->
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">Campagne de sensibilisation</span>
                <h1>Un animal, c'est <em>pour la vie</em>, pas pour les vacances.</h1>
                <p class="lead">
                    Chaque année, des dizaines de milliers de chiens et de chats sont abandonnés,
                    souvent au moment des départs en vacances. Ensemble, on peut inverser la tendance.
                </p>
                <div class="hero-actions">
                    <a href="#agir" class="btn btn-primary">Je veux agir</a>
                    <a href="#chiffres" class="btn btn-ghost">Comprendre le problème</a>
                </div>
            </div>
            <div class="hero-visual" aria-hidden="true">🐶</div>
        </div>
    </section>

    <!-- Chiffres -->
    <section id="chiffres" class="stats">
        <div class="container">
            <div class="section-title">
                <h2>Une réalité qui fait mal</h2>
                <p>La France compte parmi les pays européens où l'on abandonne le plus d'animaux de compagnie.</p>
            </div>
            <div class="stats-grid">
                <div class="stat"><strong>~100 000</strong><span>animaux abandonnés chaque année</span></div>
                <div class="stat"><strong>~60 %</strong><span>des abandons ont lieu pendant l'été</span></div>
                <div class="stat"><strong>1 sur 2</strong><span>animaux non identifiés retrouvés errants</span></div>
            </div>
            <p class="note">Ordres de grandeur couramment cités par les associations de protection animale ; à vérifier et sourcer avant publication.</p>
        </div>
    </section>

    <!-- Causes -->
    <section id="causes">
        <div class="container">
            <div class="section-title">
                <h2>Pourquoi abandonne-t-on un animal ?</h2>
                <p>Comprendre les causes, c'est déjà prévenir les abandons de demain.</p>
            </div>
            <div class="cards">
                <div class="card"><div class="icon">🧳</div><h3>Les vacances</h3><p>Pas de solution de garde trouvée, et l'animal devient « encombrant » au moment du départ.</p></div>
                <div class="card"><div class="icon">🎁</div><h3>L'achat impulsif</h3><p>Un chiot offert à Noël, adorable… jusqu'à ce qu'il grandisse et demande du temps.</p></div>
                <div class="card"><div class="icon">💶</div><h3>Le coût</h3><p>Nourriture, vétérinaire, assurance : un budget souvent sous-estimé au départ.</p></div>
                <div class="card"><div class="icon">🏠</div><h3>Un changement de vie</h3><p>Déménagement, naissance, séparation… l'animal est le premier sacrifié.</p></div>
            </div>
        </div>
    </section>

    <!-- Agir -->
    <section id="agir" class="alt">
        <div class="container">
            <div class="section-title">
                <h2>Comment agir, à votre échelle</h2>
                <p>Quatre gestes simples qui changent tout.</p>
            </div>
            <div class="cards">
                <div class="card"><div class="icon">❤️</div><h3>Adopter</h3><p>Plutôt qu'acheter, adoptez dans un refuge : des milliers d'animaux attendent une famille.</p></div>
                <div class="card"><div class="icon">✂️</div><h3>Stériliser</h3><p>Limiter les portées non désirées, c'est réduire mécaniquement le nombre d'abandons.</p></div>
                <div class="card"><div class="icon">🔖</div><h3>Identifier</h3><p>La puce électronique est obligatoire et permet de retrouver rapidement un animal perdu.</p></div>
                <div class="card"><div class="icon">📣</div><h3>Signaler</h3><p>Un animal errant ou maltraité ? Prévenez la mairie, la police ou une association locale.</p></div>
            </div>
        </div>
    </section>

    <!-- Solutions -->
    <section id="solutions">
        <div class="container">
            <div class="section-title">
                <h2>Avant d'abandonner, il existe toujours une solution</h2>
                <p>Vous traversez une période difficile ? Voici des alternatives.</p>
            </div>
            <div class="alt-grid">
                <div class="alt-item"><b>1</b><div><h3>Pension ou pet-sitter</h3><p>Pour les vacances, de nombreuses solutions de garde existent, parfois entre particuliers.</p></div></div>
                <div class="alt-item"><b>2</b><div><h3>Partir avec lui</h3><p>De plus en plus d'hébergements et de transports acceptent les animaux.</p></div></div>
                <div class="alt-item"><b>3</b><div><h3>Demander de l'aide</h3><p>Associations et vétérinaires peuvent conseiller en cas de problème de comportement ou de budget.</p></div></div>
                <div class="alt-item"><b>4</b><div><h3>Confier à un refuge</h3><p>Si vous ne pouvez vraiment plus le garder, confiez-le à une structure qui lui trouvera une famille.</p></div></div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section>
        <div class="container">
            <div class="cta">
                <h2>Ils comptent sur nous.</h2>
                <p>Partagez cette page, parlez-en autour de vous, et pensez à l'adoption responsable.</p>
                <a href="#agir" class="btn">Je m'engage</a>
            </div>
        </div>
    </section>
</main>

<footer>
    <div class="container">
        <p>🐾 Ne les abandonnez pas — {{ date('Y') }}. Projet de sensibilisation.</p>
    </div>
</footer>

</body>
</html>
