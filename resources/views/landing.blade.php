@extends('layouts.app')

@push('styles')
<style>
    /* Photos */
    .photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .photo-placeholder {
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #f6f9ff, var(--sky-2));
    }

    .photo-placeholder span {
        font-size: 3.2rem;
        line-height: 1;
    }

    section {
        padding: 56px 0;
    }

    .section-title {
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 800;
        text-align: center;
        margin-bottom: 32px;
        letter-spacing: -.01em;
    }

    /* Hero */
    .hero {
        padding: 64px 0 40px;
        overflow: hidden;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1.05fr 1fr;
        gap: 40px;
        align-items: center;
    }

    .hero h1 {
        font-size: clamp(2.2rem, 5vw, 3.4rem);
        line-height: 1.05;
        font-weight: 800;
        letter-spacing: -.02em;
        margin-bottom: 18px;
    }

    .hero .lead {
        color: var(--muted);
        max-width: 460px;
        margin-bottom: 30px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        border: 2px solid var(--navy);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 16px 36px -22px rgba(44, 74, 140, .55);
        max-width: 520px;
    }

    .stat {
        padding: 16px 14px;
        text-align: center;
    }

    .stat+.stat {
        border-left: 1px solid var(--line);
    }

    .stat strong {
        display: block;
        font-size: clamp(1.3rem, 2.6vw, 1.75rem);
        color: var(--navy);
        font-weight: 700;
        line-height: 1.1;
        margin-bottom: 4px;
    }

    .stat span {
        font-size: .78rem;
        color: var(--muted);
        line-height: 1.3;
        display: block;
    }

    .hero-visual {
        position: relative;
        aspect-ratio: 1 / 1;
    }

    .hero-visual::before {
        content: "";
        position: absolute;
        inset: 6% -10% 0 8%;
        border-radius: 42% 58% 46% 54% / 50% 40% 60% 50%;
    }

    .hero-visual .photo {
        position: relative;
        border-radius: 36px;
    }

    .hero-visual .photo-placeholder {
        background: transparent;
    }

    .hero-visual .photo-placeholder span {
        font-size: clamp(7rem, 16vw, 11rem);
    }

    /* CTA */
    .cta-wrap {
        display: flex;
        justify-content: center;
        padding: 8px 0 24px;
    }

    .cta {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        background: var(--navy);
        color: #fff;
        text-decoration: none;
        font-weight: 700;
        font-size: clamp(1rem, 2vw, 1.2rem);
        padding: 18px 34px;
        border-radius: 16px;
        box-shadow: 0 0 0 10px var(--sky), 0 0 0 11px var(--sky-2);
        transition: background .15s, transform .15s;
    }

    .cta:hover {
        background: var(--navy-dark);
        transform: translateY(-2px);
    }

    .cta svg {
        width: 20px;
        height: 20px;
    }

    /* Espèces */
    .species {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .specie {
        display: flex;
        grid-template-columns: 1.1fr 1fr;
        align-items: center;
        height: 150px;
        border-radius: var(--radius);
        overflow: hidden;
        text-decoration: none;
        background: var(--sky);
        box-shadow: 0 14px 30px -22px rgba(20, 33, 61, .5);
        transition: transform .2s, box-shadow .2s;
    }

    .specie:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 36px -20px rgba(20, 33, 61, .5);
    }

    .specie .photo {
        height: 150px;
    }

    .specie-label {
        padding: 0 18px;
        font-weight: 700;
        font-size: 1.2rem;
    }

    .specie-label .arrow {
        display: block;
        width: 48px;
        height: 3px;
        background: var(--navy);
        margin-top: 8px;
        position: relative;
    }

    .specie-label .arrow::after {
        content: "";
        position: absolute;
        right: -1px;
        top: -4px;
        border-left: 9px solid var(--navy);
        border-top: 5.5px solid transparent;
        border-bottom: 5.5px solid transparent;
    }

    /* Conseils */
    .advice {
        background: linear-gradient(180deg, #fff, var(--sky) 18%, var(--sky) 82%, #fff);
    }

    .advice .section-title {
        text-align: left;
    }

    .advice-grid {
        display: grid;
        grid-template-columns: 1.2fr 1.2fr 1fr .8fr;
        gap: 18px;
    }

    .advice-card {
        position: relative;
        height: 200px;
        border-radius: var(--radius);
        overflow: hidden;
        text-decoration: none;
        background: #fff;
        display: block;
        box-shadow: 0 14px 30px -22px rgba(20, 33, 61, .55);
        transition: transform .2s;
    }

    .advice-card:hover {
        transform: translateY(-4px);
    }

    .advice-card .photo {
        position: absolute;
        inset: 0;
    }

    .advice-card .advice-text {
        position: absolute;
        inset: 0 auto 0 0;
        width: 55%;
        padding: 18px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        background: linear-gradient(90deg, rgba(255, 255, 255, .96) 70%, rgba(255, 255, 255, 0));
    }

    .advice-card h3 {
        font-size: 1.05rem;
        line-height: 1.2;
    }

    .advice-card p {
        font-size: .8rem;
        color: var(--muted);
    }

    .advice-card.dark {
        background: var(--navy);
        color: #fff;
    }

    .advice-card.dark .advice-text {
        background: linear-gradient(180deg, var(--navy) 55%, rgba(44, 74, 140, 0));
        width: 100%;
        inset: 0 0 auto 0;
        height: 60%;
    }

    .advice-card.dark .photo {
        top: 40%;
    }

    .advice-card.dark .photo-placeholder {
        background: linear-gradient(135deg, #3d5fa6, var(--navy));
    }

    .advice-card.more {
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 14px;
        padding: 18px;
        background: #fff;
    }

    .advice-card.more .round {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--navy);
        color: #fff;
        display: grid;
        place-items: center;
    }

    /* Partenaires */
    .partners {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
    }

    .partners .section-title {
        text-align: left;
        width: 100%;
        margin-bottom: 8px;
    }

    .partner {
        flex: 1 1 0;
        min-width: 150px;
        height: 72px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        color: #9aa3b5;
        font-weight: 800;
        font-size: 1.15rem;
        letter-spacing: .02em;
    }

    .partner+.partner {
        border-left: 1px solid var(--line);
        border-radius: 0;
    }

    @media (max-width: 960px) {
        .advice-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 820px) {
        .hero-grid {
            grid-template-columns: 1fr;
        }

        .hero-visual {
            max-width: 380px;
            margin: 0 auto;
            order: -1;
        }

        .species {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 520px) {
        .stats {
            grid-template-columns: 1fr;
        }

        .stat+.stat {
            border-left: none;
            border-top: 1px solid var(--line);
        }

        .advice-grid {
            grid-template-columns: 1fr;
        }

        .partner+.partner {
            border-left: none;
        }
    }
</style>
@endpush

@section('content')
<main>
    {{-- Hero --}}
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <h1>Parce qu'adopter<br>c'est pour la vie</h1>
                <p class="lead">
                    Un outil de collecte pour accompagner les futurs adoptants dans leur choix
                    et aider les refuges à trouver la famille idéale pour chaque animal.
                </p>
                <div class="stats">
                    {{-- Chiffres repris de la maquette : à vérifier et sourcer avant publication --}}
                    <div class="stat"><strong>335 000</strong><span>chiens et chats abandonnés chaque année</span></div>
                    <div class="stat"><strong>9 000</strong><span>animaux accueillis en refuge</span></div>
                    <div class="stat"><strong>6 mois</strong><span>de séjour moyen avant une adoption</span></div>
                </div>
            </div>
            <div class="hero-visual">
                <x-photo src="images/chien intro.png" alt="Un chien et un chat" emoji="" />
            </div>
        </div>
    </section>

    {{-- Appel à l'action --}}
    <div class="container cta-wrap">
        <a href="#especes" class="cta">
            Découvrir l'espèce qui vous correspond
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
        </a>
    </div>

    {{-- Espèces --}}
    <section id="especes">
        <div class="container">
            <h2 class="section-title">Découvrez les espèces</h2>
            <div class="species">
                <a href="#" class="specie">
                    <x-photo src="images/chien.png" alt="Chien" emoji="" />
                </a>
                <a href="#" class="specie">
                    <x-photo src="images/chats.png" alt="Chat" emoji="" />
                </a>
                <a href="#" class="specie">
                    <x-photo src="images/nac.png" alt="Lapins et cochons d'Inde" emoji="" />
                </a>
            </div>
        </div>
    </section>

    {{-- Conseils --}}
    <section id="conseils" class="advice">
        <div class="container">
            <h2 class="section-title">Les conseils de nos experts</h2>
            <div class="advice-grid">
                <a href="#" class="advice-card">
                    <x-photo src="images/blog1.png" alt="Un chien et un chat" emoji="" />
                </a>
                <a href="#" class="advice-card">
                    <x-photo src="images/blog2.png" alt="Un vétérinaire et un chien" emoji="" />
                </a>
                <a href="#" class="advice-card dark">
                    <x-photo src="images/blog3.png" alt="Un chat" emoji="" />
                </a>
                <a href="#" class="advice-card more">
                    <h3>Découvrir d'autres conseils</h3>
                    <span class="round" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </section>

    {{-- Partenaires --}}
    <section id="partenaires">
        <div class="container partners">
            <h2 class="section-title">Ils nous font confiance</h2>
            {{-- Remplacer par les logos des vrais partenaires (avec leur accord) --}}
            <div class="partner">
                <x-photo src="images/partenaire1.png" alt="Logo partenaire 1" emoji="" />
            </div>
            <div class="partner">
                <x-photo src="images/partenaire2.png" alt="Logo partenaire 2" emoji="" />
            </div>
            <div class="partner">
                <x-photo src="images/partenaire3.png" alt="Logo partenaire 3" emoji="" />
            </div>
            <div class="partner">
                <x-photo src="images/partenaire4.png" alt="Logo partenaire 4" emoji="" />
            </div>
        </div>
    </section>
</main>
@endsection