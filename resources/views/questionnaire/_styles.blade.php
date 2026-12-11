@once
@push('styles')
<style>
    /* ---------- Questionnaire ---------- */
    .quiz-head { text-align: center; margin-bottom: 24px; }
    .quiz-head h2 { font-size: clamp(1.5rem, 4vw, 2rem); font-weight: 800; letter-spacing: -.01em; margin-bottom: 6px; }
    .quiz-head p { color: var(--muted); }

    .progress { height: 8px; background: var(--sky-2); border-radius: 999px; overflow: hidden; margin-bottom: 8px; }
    .progress-bar { height: 100%; width: 0; background: var(--navy); border-radius: 999px; transition: width .3s; }
    .progress-label { font-size: .85rem; color: var(--muted); text-align: right; margin-bottom: 16px; }

    .question { border: none; background: var(--sky); border-radius: var(--radius); padding: 26px; margin-bottom: 16px; }
    .question legend { font-size: 1.2rem; font-weight: 700; margin-bottom: 4px; float: left; width: 100%; }
    .question .aide { color: var(--muted); font-size: .9rem; clear: both; }
    .options { display: grid; gap: 10px; margin-top: 16px; clear: both; }
    .option input { position: absolute; opacity: 0; pointer-events: none; }
    .option span {
        display: flex; align-items: center; gap: 12px;
        padding: 14px 16px; background: #fff; border: 2px solid transparent; border-radius: 12px;
        cursor: pointer; font-weight: 500; transition: border-color .15s;
        box-shadow: 0 6px 18px -14px rgba(20, 33, 61, .5);
    }
    .option span::before { content: ""; flex: 0 0 18px; height: 18px; border-radius: 50%; border: 2px solid #b8c3da; background: #fff; }
    .option:hover span { border-color: var(--sky-2); }
    .option input:checked + span { border-color: var(--navy); }
    .option input:checked + span::before { border: 5px solid var(--navy); }
    .option input[type=checkbox] + span::before { border-radius: 5px; }
    .option input[type=checkbox]:checked + span::before {
        border: 2px solid var(--navy); background: var(--navy)
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M5 12l5 5L20 7'/%3E%3C/svg%3E") center / 12px no-repeat;
    }
    .option input:focus-visible + span { outline: 2px solid var(--navy); outline-offset: 2px; }

    /* Première question (maquette : titre bleu foncé + 4 tuiles) */
    .question-root { background: transparent; padding: 8px 0 16px; }
    .question-root .root-title {
        float: none; display: block; width: 100%; text-align: center;
        background: var(--navy); color: #fff; font-size: 1.15rem; font-weight: 700;
        padding: 16px 20px; border-radius: 12px; margin-bottom: 22px;
    }
    .root-options { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
    .root-option input { position: absolute; opacity: 0; pointer-events: none; }
    .root-option span {
        display: grid; place-items: center; min-height: 76px; padding: 12px; text-align: center;
        background: var(--sky-2); border: 2px solid transparent; border-radius: 12px;
        font-size: 1.05rem; font-weight: 600; cursor: pointer; transition: border-color .15s, background .15s, transform .15s;
    }
    .root-option:hover span { transform: translateY(-2px); }
    .root-option input:checked + span { border-color: var(--navy); background: #fff; }
    .root-option input:focus-visible + span { outline: 2px solid var(--navy); outline-offset: 2px; }
    .is-stepper .is-out { display: none; }
    @media (max-width: 560px) { .root-options { grid-template-columns: 1fr 1fr; } }

    .quiz-nav { display: flex; justify-content: space-between; gap: 12px; margin-top: 8px; }
    .quiz-nav .btn { min-width: 140px; }
    .quiz-nav .btn:disabled { opacity: .4; cursor: not-allowed; }

    /* Sans JavaScript : toutes les questions s'affichent ; avec : une à la fois */
    .quiz-nav, .progress, .progress-label { display: none; }
    .is-stepper .quiz-nav { display: flex; }
    .is-stepper .progress, .is-stepper .progress-label { display: block; }
    .is-stepper .question:not(.is-active) { display: none; }
    .is-stepper .submit-all { display: none; }

    /* ---------- Résultat ---------- */
    .result-head { text-align: center; margin-bottom: 24px; }
    .result-head p { color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: .08em; font-size: .8rem; margin-bottom: 6px; }
    .result-head h2 { font-size: clamp(1.6rem, 4.5vw, 2.4rem); font-weight: 800; letter-spacing: -.02em; }
    .winner {
        display: grid; grid-template-columns: 240px 1fr; gap: 24px; align-items: center;
        background: var(--sky); border-radius: 24px; padding: 24px; margin-bottom: 22px;
    }
    .winner-photo { aspect-ratio: 1; border-radius: 20px; overflow: hidden; background: #fff; }
    .winner-photo .photo { width: 100%; height: 100%; object-fit: cover; }
    .winner-photo .photo-placeholder { display: grid; place-items: center; height: 100%; background: linear-gradient(135deg, #f6f9ff, var(--sky-2)); }
    .winner-photo .photo-placeholder span { font-size: 6rem; }
    .badge { display: inline-block; background: var(--navy); color: #fff; font-weight: 700; font-size: .85rem; padding: 4px 12px; border-radius: 999px; margin-bottom: 10px; }
    .winner h3 { font-size: 1.6rem; margin-bottom: 8px; }
    .winner p { color: var(--muted); margin-bottom: 12px; }
    .winner ul { padding-left: 18px; display: grid; gap: 4px; }
    .ranking { border: 1px solid var(--line); border-radius: var(--radius); padding: 22px; margin-bottom: 22px; }
    .ranking h4 { margin-bottom: 14px; font-size: 1rem; }
    .rank { display: grid; grid-template-columns: 90px 1fr 48px; gap: 12px; align-items: center; margin-bottom: 10px; }
    .rank-bar { height: 12px; background: var(--sky-2); border-radius: 999px; overflow: hidden; }
    .rank-bar div { height: 100%; background: var(--navy); border-radius: 999px; }
    .rank-value { text-align: right; font-weight: 700; color: var(--navy); }
    .compte-requis { text-align: center; }
    .compte-requis .result-actions { justify-content: center; }
    .compte-requis-texte { max-width: 520px; margin: 0 auto 24px; color: var(--muted); }
    .sensibilisation { display: flex; gap: 14px; align-items: flex-start; background: #fff6e5; border: 1px solid #f3d9a6; border-radius: var(--radius); padding: 18px 20px; margin-bottom: 22px; }
    .sensibilisation-emoji { font-size: 2rem; line-height: 1; }
    .sensibilisation h4 { margin: 0 0 6px; color: #7a4a00; }
    .sensibilisation p { margin: 0; }
    .sensibilisation ul { margin: 10px 0; padding-left: 18px; color: var(--ink); }
    .sensibilisation li { margin: 2px 0; }
    .sensibilisation-note { color: var(--muted); font-size: .9rem; }
    .races-head { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
    .races-head h4 { margin: 0; }
    .races-total { color: var(--muted); font-size: .88rem; }
    .race-grid { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 12px; }
    .race-card { display: flex; flex-direction: column; gap: 6px; background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 14px; transition: box-shadow .15s, transform .15s; }
    .race-card:hover { box-shadow: 0 6px 18px rgba(20, 33, 61, .08); transform: translateY(-2px); }
    .race-card.is-top { background: var(--sky); border-color: var(--sky-2); }
    .race-card-head { display: flex; align-items: center; gap: 8px; }
    .race-card h5 { margin: 4px 0 0; font-size: 1rem; }
    .race-card p { margin: 0; }
    .race-rang { width: 26px; height: 26px; flex: none; border-radius: 50%; background: var(--navy); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: .8rem; }
    .race-top { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: var(--navy); background: #fff; border-radius: 999px; padding: 2px 8px; }
    .race-score { margin-left: auto; font-weight: 700; color: var(--navy); font-size: .9rem; }
    .race-infos { color: var(--muted); font-size: .82rem; }
    .race-desc { font-size: .88rem; line-height: 1.45; }
    .race-criteres { list-style: none; padding: 0; margin: auto 0 0; padding-top: 6px; display: flex; flex-wrap: wrap; gap: 4px; }
    .race-criteres li { font-size: .75rem; padding: 2px 8px; border-radius: 999px; background: var(--sky); }
    .race-card.is-top .race-criteres li { background: #fff; }
    .race-criteres .ok { color: #1f6b3a; }
    .race-criteres .ko { color: #9a5b00; }
    .connaissances-bilan { margin: 0 0 14px; padding: 10px 14px; border-radius: 10px; }
    .connaissances-bilan.ok { background: #e8f6ee; color: #1e7a46; }
    .connaissances-bilan.moyen { background: #fff6e5; color: #7a4a00; }
    .connaissances-bilan.ko { background: #fdecea; color: #a93226; }
    .correction { list-style: none; padding: 0; margin: 0; display: grid; gap: 10px; }
    .correction li { border-left: 4px solid; border-radius: 8px; padding: 10px 14px; background: var(--sky); }
    .correction li.juste { border-color: #1e7a46; }
    .correction li.faux { border-color: #a93226; }
    .correction p { margin: 0 0 4px; }
    .correction-question { font-weight: 600; }
    .correction-explication { color: var(--muted); font-size: .9rem; }
    .recap { display: grid; grid-template-columns: 1fr auto; gap: 8px 16px; }
    .recap dt { color: var(--muted); }
    .recap dd { font-weight: 600; text-align: right; }
    .result-actions { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }
    .result-note { text-align: center; color: var(--muted); font-size: .85rem; margin-top: 16px; }

    @media (max-width: 640px) {
        .winner { grid-template-columns: 1fr; }
        .winner-photo { max-width: 220px; margin: 0 auto; }
    }
</style>
@endpush
@endonce
