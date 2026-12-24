{{-- =====================================================================================
     EV4GH New Year photo card  (popup + generator, all in one partial)

     Save as:   resources/views/front/partials/new-year-card.blade.php
     Include in the home page, inside @section('content'), e.g. just before @endsection:
                @include('front.partials.new-year-card')

     How it works
       1. A greeting popup opens on the home page (once per visitor; a floating button stays afterwards).
       2. The visitor picks one of 4 designs (Full photo, Framed, Postcard, Side panel), uploads a JPG/PNG
          (it fills the design's whole photo area; drag + zoom to position) and types name, designation, greeting.
       3. The card is drawn live on a <canvas> (1080 x 1350) and downloaded as a PNG.
       To add or change a design, edit the TEMPLATES list and the tpl* functions in the script below.
       Everything happens in the browser: the photo is never uploaded to the server.

     Test any time with  /?nycard=1  (ignores the date window and the "already seen" flag).
     ===================================================================================== --}}
@php
    // year and campaign dates: config/services.php -> 'nycard' (or NYCARD_YEAR / NYCARD_STARTS / NYCARD_ENDS in .env)
    $nyYear = (int) config('services.nycard.year', 2027);
    $nyActive = \App\Models\NewYearCard::campaignActive() || request()->has('nycard');
@endphp

@if ($nyActive)
    <div id="evny" class="evny">

        <!-- floating launcher (shown after the popup is closed) -->
        <button type="button" class="evny-fab" id="evnyFab" hidden>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 2l2.2 6.3L21 10l-5.2 3.9L17.6 21 12 17.2 6.4 21l1.8-7.1L3 10l6.8-1.7z" />
            </svg>
            <span>New Year card</span>
        </button>

        <!-- 1) greeting popup -->
        <div class="evny-overlay" id="evnyPopup" role="dialog" aria-modal="true" aria-labelledby="evnyPopupTitle" hidden>
            <div class="evny-dialog evny-dialog--hero">
                <button type="button" class="evny-close" data-evny-close aria-label="Close">&times;</button>
                <div class="evny-confetti" id="evnyConfetti" aria-hidden="true"></div>

                <img class="evny-hero-logo" src="{{ asset('assets/images/logo/EV4GH-NEW-Logo.png') }}" alt="EV4GH">
                <p class="evny-eyebrow">EV4GH wishes you</p>
                <h2 class="evny-hero-title" id="evnyPopupTitle">Happy <span>New Year</span> {{ $nyYear }}</h2>
                <p class="evny-hero-text">Celebrate with the EV4GH community. Make your own personalised New Year photo
                    card in less than a minute and share it with your friends and colleagues.</p>
                <div class="evny-actions">
                    <button type="button" class="evny-btn evny-btn--gold" id="evnyOpenMaker">Make your photo card</button>
                    <button type="button" class="evny-btn evny-btn--ghost" data-evny-close>Maybe later</button>
                </div>
            </div>
        </div>

        <!-- 2) card maker -->
        <div class="evny-overlay" id="evnyMaker" role="dialog" aria-modal="true" aria-labelledby="evnyMakerTitle" hidden>
            <div class="evny-dialog evny-dialog--maker">
                <button type="button" class="evny-close evny-close--dark" data-evny-close
                    aria-label="Close">&times;</button>
                <h2 class="evny-maker-title" id="evnyMakerTitle">Make your New Year photo card</h2>
                <p class="evny-req-note"><span class="evny-req" aria-hidden="true">*</span> Required: your photo and your name</p>

                <div class="evny-maker">
                    <!-- form -->
                    <form class="evny-form" id="evnyForm" novalidate>
                        <div class="evny-field">
                            <label id="evnyDesignsLabel">1. Choose a design</label>
                            <div class="evny-designs" id="evnyDesigns" role="radiogroup"
                                aria-labelledby="evnyDesignsLabel"></div>
                        </div>

                        <div class="evny-field" id="evnyPhotoField">
                            <label for="evnyPhoto">2. Your photo <span class="evny-req" aria-hidden="true">*</span>
                                <small>(JPG or PNG)</small></label>
                            <input type="file" id="evnyPhoto" accept="image/jpeg,image/png,.jpg,.jpeg,.png" required
                                aria-required="true">
                            <p class="evny-missing" id="evnyPhotoMiss" hidden>Please add your photo.</p>
                            <p class="evny-error" id="evnyError" role="alert"></p>
                        </div>

                        <div class="evny-field">
                            <label for="evnyZoom">Zoom <small>(then drag the photo on the card to position it)</small></label>
                            <input type="range" id="evnyZoom" min="1" max="3" step="0.01" value="1" disabled>
                        </div>

                        <div class="evny-field" id="evnyNameField">
                            <label for="evnyName">3. Your name <span class="evny-req" aria-hidden="true">*</span></label>
                            <input type="text" id="evnyName" maxlength="40" autocomplete="name" required
                                aria-required="true" placeholder="e.g. Ayesha Rahman">
                            <p class="evny-missing" id="evnyNameMiss" hidden>Please add your name.</p>
                        </div>

                        <div class="evny-field">
                            <label for="evnyRole">4. Your designation</label>
                            <input type="text" id="evnyRole" maxlength="60" autocomplete="organization-title"
                                placeholder="e.g. Research Fellow, EV4GH 2026">
                        </div>

                        <div class="evny-field">
                            <label for="evnyMsg">5. Your greeting <small>(short)</small></label>
                            <textarea id="evnyMsg" rows="4" maxlength="220"
                                placeholder="Wishing everyone a healthy, hopeful and inspiring {{ $nyYear }}!"></textarea>
                            <p class="evny-count"><span id="evnyCount">0</span>/220</p>
                        </div>

                        <div class="evny-form-end">
                            <button type="button" class="evny-btn evny-btn--link" id="evnyReset">Reset</button>
                        </div>
                    </form>

                    <!-- live preview -->
                    <div class="evny-preview">
                        <div class="evny-stage">
                            <canvas id="evnyCanvas" aria-label="Preview of your New Year card"></canvas>
                            <div class="evny-drag" id="evnyDrag" title="Drag to reposition your photo"></div>
                        </div>
                        <p class="evny-hint" id="evnyHint">Preview. The card updates as you type.</p>
                    </div>

                    <!-- download + share: under the card on desktop, after the form on phones -->
                    <div class="evny-panel">
                        <p class="evny-need" id="evnyNeed" role="status">Add your photo and name to download or share
                            your card.</p>
                        <div class="evny-buttons">
                            <button type="button" class="evny-btn evny-btn--red" id="evnyDownload">Download
                                card (PNG)</button>
                            <button type="button" class="evny-btn evny-btn--outline" id="evnyShare" hidden>Share image</button>
                        </div>
                        <label class="evny-consent">
                            <input type="checkbox" id="evnyConsent">
                            <span>Save my card on the EV4GH website so I can share it on Facebook, X or LinkedIn.
                                Anyone with the link can see it. Only the finished card is saved, not my original
                                photo.</span>
                        </label>

                        <div class="evny-social">
                            <p class="evny-social-label">Share on</p>
                            <div class="evny-social-row">
                                <button type="button" class="evny-soc evny-soc--fb" data-evny-net="facebook">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                    <span>Facebook</span>
                                </button>
                                <button type="button" class="evny-soc evny-soc--x" data-evny-net="x">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/></svg>
                                    <span>X</span>
                                </button>
                                <button type="button" class="evny-soc evny-soc--in" data-evny-net="linkedin">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 4.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                    <span>LinkedIn</span>
                                </button>
                            </div>
                            <p class="evny-social-note" id="evnySocialNote" role="status" hidden></p>
                        </div>
                        <p class="evny-privacy" id="evnyPrivacy">Your photo stays on your device. Nothing is uploaded to our server.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .evny {
            --ny-red: var(--color-default, #a62527);
            --ny-red-hover: var(--color-default-hover, #831d1f);
            --ny-lite: var(--color-default-lite, #ffa1a1);
            --ny-blue: var(--color-support, #3ba4d7);
            --ny-teal: var(--color-support1, #126466);
            --ny-dark: var(--color-dark, #1e293b);
            --ny-border: var(--color-border, #e2e8f0);
            --ny-gold: #ffc857;
            font-family: inherit;
        }

        .evny *,
        .evny *::before,
        .evny *::after {
            box-sizing: border-box;
        }

        body.evny-lock {
            overflow: hidden;
        }

        .evny [hidden] {
            display: none !important;
        }

        /* ---------- floating launcher ---------- */
        .evny-fab {
            position: fixed;
            left: 18px;
            bottom: 18px;
            z-index: 9990;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 18px 11px 14px;
            font-size: .9rem;
            font-weight: 800;
            color: #3a0a0c;
            background: linear-gradient(90deg, #ffe6a8, var(--ny-gold));
            border: 0;
            border-radius: 999px;
            box-shadow: 0 12px 30px rgba(166, 37, 39, .35);
            cursor: pointer;
            animation: evny-bob 3s ease-in-out infinite;
        }

        .evny-fab svg {
            width: 18px;
            height: 18px;
            fill: var(--ny-red);
        }

        .evny-fab:hover {
            transform: translateY(-2px);
        }

        @keyframes evny-bob {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        /* ---------- overlay / dialog ---------- */
        .evny-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            overflow-y: auto;
            background: rgba(30, 10, 12, .66);
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
            animation: evny-fade .25s ease both;
        }

        @keyframes evny-fade {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .evny-dialog {
            position: relative;
            width: 100%;
            margin: auto;
            border-radius: 26px;
            animation: evny-rise .45s cubic-bezier(.2, .8, .2, 1) both;
        }

        @keyframes evny-rise {
            from {
                opacity: 0;
                transform: translateY(30px) scale(.95);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .evny-close {
            position: absolute;
            top: 12px;
            right: 14px;
            z-index: 5;
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            font-size: 1.6rem;
            line-height: 1;
            color: #fff;
            background: rgba(255, 255, 255, .16);
            border: 0;
            border-radius: 50%;
            cursor: pointer;
            transition: background .2s ease;
        }

        .evny-close:hover {
            background: rgba(255, 255, 255, .3);
        }

        .evny-close--dark {
            color: var(--ny-dark);
            background: #f1f5f9;
        }

        .evny-close--dark:hover {
            background: #e2e8f0;
        }

        /* ---------- hero popup ---------- */
        .evny-dialog--hero {
            position: relative;
            max-width: 520px;
            padding: 40px 30px 30px;
            overflow: hidden;
            text-align: center;
            color: #fff;
            background:
                radial-gradient(500px 280px at 15% -10%, #d1383c 0%, transparent 60%),
                radial-gradient(420px 260px at 100% 110%, #7d1b1d 0%, transparent 60%),
                linear-gradient(160deg, var(--ny-red), #5e1012 60%, #3a0a0c);
            box-shadow: 0 30px 80px rgba(0, 0, 0, .5);
        }

        .evny-hero-logo {
            position: relative;
            z-index: 2;
            display: inline-block;
            height: 58px;
            margin-bottom: 18px;
            padding: 8px 16px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 8px 22px rgba(0, 0, 0, .25);
        }

        .evny-eyebrow {
            position: relative;
            z-index: 2;
            margin: 0 0 4px;
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .22em;
            text-transform: uppercase;
            color: var(--ny-gold);
        }

        .evny-hero-title {
            position: relative;
            z-index: 2;
            margin: 0 0 14px;
            font-size: clamp(1.9rem, 6vw, 2.9rem);
            line-height: 1.1;
            font-weight: 800;
            color: #fff;
        }

        .evny-hero-title span {
            display: inline-block;
            background: linear-gradient(90deg, #ffe6a8, var(--ny-gold), #ff9f6b, #ffe6a8);
            background-size: 250% 100%;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
            animation: evny-shine 5s linear infinite;
        }

        @keyframes evny-shine {
            to {
                background-position: 250% 0;
            }
        }

        .evny-hero-text {
            position: relative;
            z-index: 2;
            margin: 0 auto 24px;
            max-width: 400px;
            font-size: 1rem;
            line-height: 1.65;
            color: rgba(255, 255, 255, .88);
        }

        .evny-actions {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .evny-confetti {
            position: absolute;
            inset: 0;
            z-index: 1;
            overflow: hidden;
            pointer-events: none;
        }

        .evny-piece {
            position: absolute;
            top: -20px;
            border-radius: 2px;
            opacity: .9;
            animation: evny-fall linear infinite;
        }

        @keyframes evny-fall {
            to {
                transform: translateY(560px) rotate(540deg);
                opacity: .2;
            }
        }

        /* ---------- buttons ---------- */
        .evny-btn {
            display: inline-block;
            padding: 12px 26px;
            font-size: .95rem;
            font-weight: 800;
            line-height: 1.2;
            text-decoration: none;
            border: 2px solid transparent;
            border-radius: 999px;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
        }

        .evny-btn:hover:not(:disabled) {
            transform: translateY(-2px);
        }

        .evny-btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .evny-btn--gold {
            color: #3a0a0c;
            background: linear-gradient(90deg, #ffe6a8, var(--ny-gold));
            box-shadow: 0 12px 28px rgba(255, 200, 87, .35);
        }

        .evny-btn--ghost {
            padding: 8px 16px;
            color: rgba(255, 255, 255, .8);
            background: transparent;
        }

        .evny-btn--ghost:hover {
            color: #fff;
        }

        .evny-btn--red {
            color: #fff;
            background: linear-gradient(135deg, var(--ny-red), var(--ny-red-hover));
            box-shadow: 0 12px 28px rgba(166, 37, 39, .32);
        }

        .evny-btn--outline {
            color: var(--ny-red);
            background: #fff;
            border-color: var(--ny-red);
        }

        .evny-btn--link {
            padding: 12px 10px;
            color: #64748b;
            background: transparent;
        }

        /* ---------- maker ---------- */
        .evny-dialog--maker {
            max-width: 1000px;
            padding: 28px 28px 24px;
            color: var(--ny-dark);
            background: #fff;
            box-shadow: 0 30px 80px rgba(0, 0, 0, .45);
        }

        .evny-maker-title {
            margin: 0 40px 18px 0;
            font-size: clamp(1.25rem, 3vw, 1.7rem);
            font-weight: 800;
            color: var(--ny-red);
        }

        .evny-maker {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 400px);
            grid-template-rows: auto 1fr;
            grid-template-areas:
                "form preview"
                "form panel";
            column-gap: 28px;
            row-gap: 4px;
            align-items: start;
        }

        .evny-form {
            grid-area: form;
        }

        .evny-panel {
            grid-area: panel;
        }

        .evny-panel .evny-buttons {
            margin-top: 0;
        }

        .evny-panel .evny-consent {
            margin-top: 14px;
        }

        .evny-form-end {
            margin-top: 6px;
        }

        .evny-field {
            margin-bottom: 14px;
        }

        .evny-field label {
            display: block;
            margin-bottom: 6px;
            font-size: .85rem;
            font-weight: 700;
            color: var(--ny-dark);
        }

        /* required fields */
        .evny-req {
            color: #dc2626;
            font-weight: 800;
        }

        .evny-req-note {
            margin: -10px 0 16px;
            font-size: .8rem;
            color: #64748b;
        }

        .evny-missing {
            margin: 6px 0 0;
            font-size: .82rem;
            font-weight: 700;
            color: #dc2626;
        }

        .evny-field.is-missing input[type="text"],
        .evny-field.is-missing input[type="file"] {
            background: #fef2f2;
            border-color: #dc2626;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, .12);
        }

        .evny-field.is-missing label {
            color: #b91c1c;
        }

        .evny-field.is-missing {
            animation: evny-shake .4s ease;
        }

        @keyframes evny-shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-6px);
            }

            75% {
                transform: translateX(6px);
            }
        }

        .evny-need {
            margin: 0 0 10px;
            padding: 8px 12px;
            font-size: .82rem;
            font-weight: 600;
            color: #92400e;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 10px;
        }

        .evny-need.is-alert {
            color: #b91c1c;
            background: #fef2f2;
            border-color: #fecaca;
        }

        /* not ready yet: still clickable (to point at what is missing), but looks inactive */
        .evny-btn.is-locked,
        .evny-soc.is-locked {
            opacity: .45;
            box-shadow: none;
        }

        .evny-field label small {
            font-weight: 500;
            color: #64748b;
        }

        .evny-field input[type="text"],
        .evny-field textarea,
        .evny-field input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            font: inherit;
            font-size: .95rem;
            color: var(--ny-dark);
            background: #f8fafc;
            border: 1.5px solid var(--ny-border);
            border-radius: 12px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .evny-field textarea {
            resize: vertical;
        }

        .evny-field input:focus,
        .evny-field textarea:focus {
            outline: none;
            background: #fff;
            border-color: var(--ny-red);
            box-shadow: 0 0 0 4px rgba(166, 37, 39, .12);
        }

        .evny-field input[type="range"] {
            width: 100%;
            accent-color: var(--ny-red);
        }

        /* ---------- design picker ---------- */
        .evny-designs {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
        }

        .evny-design {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            padding: 5px 5px 7px;
            font: inherit;
            font-size: .72rem;
            font-weight: 700;
            line-height: 1.2;
            color: #475569;
            background: #fff;
            border: 2px solid var(--ny-border);
            border-radius: 12px;
            cursor: pointer;
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .evny-design canvas {
            display: block;
            width: 100%;
            height: auto;
            border-radius: 8px;
            background: #f1e4e4;
        }

        .evny-design:hover {
            transform: translateY(-2px);
        }

        .evny-design[aria-checked="true"] {
            color: var(--ny-red);
            border-color: var(--ny-red);
            box-shadow: 0 0 0 4px rgba(166, 37, 39, .14);
        }

        .evny-design:focus-visible {
            outline: 3px solid var(--ny-blue);
            outline-offset: 2px;
        }

        .evny-count {
            margin: 4px 0 0;
            text-align: right;
            font-size: .75rem;
            color: #94a3b8;
        }

        .evny-error {
            margin: 6px 0 0;
            min-height: 1em;
            font-size: .82rem;
            font-weight: 600;
            color: #b91c1c;
        }

        .evny-buttons {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 6px;
        }

        /* ---------- social share ---------- */
        .evny-social {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px dashed var(--ny-border);
        }

        .evny-social-label {
            margin: 0 0 8px;
            font-size: .85rem;
            font-weight: 700;
            color: var(--ny-dark);
        }

        .evny-social-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .evny-soc {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            font: inherit;
            font-size: .85rem;
            font-weight: 700;
            color: #fff;
            border: 0;
            border-radius: 999px;
            cursor: pointer;
            transition: transform .2s ease, opacity .2s ease, box-shadow .2s ease;
        }

        .evny-soc svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }

        .evny-soc:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(30, 41, 59, .2);
        }

        .evny-soc:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .evny-soc--fb {
            background: #1877f2;
        }

        .evny-soc--x {
            background: #000;
        }

        .evny-soc--in {
            background: #0a66c2;
        }

        .evny-consent {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin: 16px 0 0;
            padding: 12px 14px;
            font-size: .82rem;
            line-height: 1.5;
            color: #334155;
            background: #fff8ec;
            border: 1px solid #fde3b0;
            border-radius: 12px;
            cursor: pointer;
        }

        .evny-consent input {
            flex: 0 0 auto;
            width: 18px;
            height: 18px;
            margin-top: 2px;
            accent-color: var(--ny-red);
        }

        .evny-soc.is-busy {
            opacity: .6;
            cursor: progress;
        }

        .evny-social-note.is-warn {
            color: #7c2d12;
            background: #fff7ed;
            border-color: #fed7aa;
        }

        .evny-social-note a {
            font-weight: 700;
            color: inherit;
        }

        .evny-social-note {
            margin: 10px 0 0;
            padding: 10px 12px;
            font-size: .8rem;
            line-height: 1.5;
            color: #14532d;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
        }

        .evny-privacy {
            margin: 12px 0 0;
            font-size: .78rem;
            color: #64748b;
        }

        .evny-preview {
            grid-area: preview;
        }

        .evny-stage {
            position: relative;
            width: 100%;
            overflow: hidden;
            border-radius: 18px;
            box-shadow: 0 18px 44px rgba(30, 41, 59, .3);
            background: #3a0a0c;
        }

        .evny-stage canvas {
            display: block;
            width: 100%;
            height: auto;
        }

        /* invisible drag area over the photo; position and size are set by the script for each design */
        .evny-drag {
            position: absolute;
            cursor: grab;
            touch-action: none;
        }

        .evny-drag.is-active {
            cursor: grabbing;
        }

        .evny-hint {
            margin: 10px 0 0;
            text-align: center;
            font-size: .8rem;
            color: #64748b;
        }

        @media (max-width: 860px) {
            .evny-dialog--maker {
                padding: 22px 16px 18px;
            }

            .evny-maker {
                grid-template-columns: 1fr;
                grid-template-rows: none;
                grid-template-areas:
                    "preview"
                    "form"
                    "panel";
                row-gap: 18px;
            }

            .evny-preview {
                width: 100%;
                max-width: 340px;
                margin: 0 auto;
            }

            .evny-panel {
                padding-top: 16px;
                border-top: 1px solid var(--ny-border);
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .evny-fab,
            .evny-piece,
            .evny-field.is-missing,
            .evny-hero-title span,
            .evny-dialog,
            .evny-overlay {
                animation: none !important;
            }
        }
    </style>

    <script>
        (function() {
            'use strict';

            var CFG = {
                year: {{ $nyYear }},
                logo: @json(asset('assets/images/logo/EV4GH-NEW-Logo.png')),
                storeUrl: @json(route('new-year-card.store')),
                trackUrl: @json(route('new-year-card.track', '__SLUG__'))
            };

            var W = 1080,
                H = 1350, // card size in pixels (portrait 4:5)
                CX = W / 2;

            function $(id) {
                return document.getElementById(id);
            }

            var popup = $('evnyPopup'),
                maker = $('evnyMaker'),
                fab = $('evnyFab');
            var canvas = $('evnyCanvas'),
                mainCtx = canvas.getContext('2d'),
                ctx = mainCtx; // drawing target (switched temporarily while drawing the design thumbnails)
            var fPhoto = $('evnyPhoto'),
                fZoom = $('evnyZoom'),
                fName = $('evnyName'),
                fRole = $('evnyRole'),
                fMsg = $('evnyMsg');
            var btnDownload = $('evnyDownload'),
                btnShare = $('evnyShare'),
                btnReset = $('evnyReset');
            var elError = $('evnyError'),
                elCount = $('evnyCount'),
                elHint = $('evnyHint'),
                elDrag = $('evnyDrag'),
                elDesigns = $('evnyDesigns');

            canvas.width = W;
            canvas.height = H;

            var state = {
                img: null,
                url: null,
                zoom: 1,
                ox: 0,
                oy: 0
            };

            /* ======================= storage / flags ======================= */
            var SEEN_KEY = 'ev4gh_ny_' + CFG.year + '_seen';
            var DESIGN_KEY = 'ev4gh_ny_design';
            var forced = /[?&]nycard\b/.test(location.search);

            function store(k, v) {
                try {
                    if (v === undefined) return localStorage.getItem(k);
                    localStorage.setItem(k, v);
                } catch (e) {
                    return null;
                }
            }

            function wasSeen() {
                return !forced && store(SEEN_KEY) === '1';
            }

            function markSeen() {
                store(SEEN_KEY, '1');
            }

            /* ======================= modal handling ======================= */
            var lastFocus = null,
                openEl = null;

            function openModal(el) {
                lastFocus = document.activeElement;
                openEl = el;
                el.hidden = false;
                fab.hidden = true;
                document.body.classList.add('evny-lock');
                var first = el.querySelector('input:not([disabled]), button:not([disabled]), textarea');
                if (first) setTimeout(function() {
                    first.focus();
                }, 60);
            }

            function closeModal(el) {
                el.hidden = true;
                openEl = null;
                document.body.classList.remove('evny-lock');
                fab.hidden = false;
                if (lastFocus && lastFocus.focus) {
                    try {
                        lastFocus.focus();
                    } catch (e) {}
                }
            }

            function openPopup() {
                buildConfetti();
                openModal(popup);
            }

            function openMaker() {
                if (!popup.hidden) popup.hidden = true;
                openModal(maker);
                schedule();
            }

            document.querySelectorAll('[data-evny-close]').forEach(function(b) {
                b.addEventListener('click', function() {
                    var host = b.closest('.evny-overlay');
                    if (host === popup) markSeen();
                    closeModal(host);
                });
            });
            [popup, maker].forEach(function(ov) {
                ov.addEventListener('mousedown', function(e) {
                    if (e.target === ov) {
                        if (ov === popup) markSeen();
                        closeModal(ov);
                    }
                });
            });
            document.addEventListener('keydown', function(e) {
                if (!openEl) return;
                if (e.key === 'Escape') {
                    if (openEl === popup) markSeen();
                    closeModal(openEl);
                    return;
                }
                if (e.key === 'Tab') { // keep focus inside the dialog
                    var f = openEl.querySelectorAll('button:not([disabled]):not([hidden]), input:not([disabled]), textarea');
                    if (!f.length) return;
                    var first = f[0],
                        last = f[f.length - 1];
                    if (e.shiftKey && document.activeElement === first) {
                        e.preventDefault();
                        last.focus();
                    } else if (!e.shiftKey && document.activeElement === last) {
                        e.preventDefault();
                        first.focus();
                    }
                }
            });
            $('evnyOpenMaker').addEventListener('click', function() {
                markSeen();
                openMaker();
            });
            fab.addEventListener('click', openMaker);

            function buildConfetti() {
                var box = $('evnyConfetti');
                if (box.childNodes.length) return;
                var colors = ['#ffc857', '#ffe6a8', '#ffffff', '#3ba4d7', '#ffa1a1'];
                for (var i = 0; i < 34; i++) {
                    var s = document.createElement('span');
                    s.className = 'evny-piece';
                    var size = 6 + Math.random() * 8;
                    s.style.left = (Math.random() * 100) + '%';
                    s.style.width = size + 'px';
                    s.style.height = (size * (Math.random() > .5 ? 1 : 2.2)) + 'px';
                    s.style.background = colors[i % colors.length];
                    s.style.animationDuration = (4 + Math.random() * 5) + 's';
                    s.style.animationDelay = (-Math.random() * 8) + 's';
                    box.appendChild(s);
                }
            }

            /* ======================= drawing helpers ======================= */
            var SANS = '"Segoe UI", "Noto Sans Bengali", "Nirmala UI", system-ui, -apple-system, Arial, sans-serif';
            var SERIF = 'Georgia, "Times New Roman", serif';
            var CONFETTI = ['#ffc857', '#ffe6a8', '#ffffff', '#3ba4d7', '#ffa1a1'];

            function rng(seed) { // small seeded random, so the confetti on the card is stable
                return function() {
                    seed |= 0;
                    seed = seed + 0x6D2B79F5 | 0;
                    var t = Math.imul(seed ^ seed >>> 15, 1 | seed);
                    t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t;
                    return ((t ^ t >>> 14) >>> 0) / 4294967296;
                };
            }

            function clamp(v, a, b) {
                return Math.max(a, Math.min(b, v));
            }

            function roundRect(x, y, w, h, r) {
                ctx.beginPath();
                ctx.moveTo(x + r, y);
                ctx.arcTo(x + w, y, x + w, y + h, r);
                ctx.arcTo(x + w, y + h, x, y + h, r);
                ctx.arcTo(x, y + h, x, y, r);
                ctx.arcTo(x, y, x + w, y, r);
                ctx.closePath();
            }

            function star(x, y, r) {
                ctx.beginPath();
                for (var i = 0; i < 8; i++) {
                    var a = i * Math.PI / 4 - Math.PI / 2;
                    var rad = i % 2 ? r * 0.26 : r;
                    ctx.lineTo(x + Math.cos(a) * rad, y + Math.sin(a) * rad);
                }
                ctx.closePath();
                ctx.fill();
            }

            function setSpacing(px) {
                if ('letterSpacing' in ctx) ctx.letterSpacing = px + 'px';
            }

            function shadow(color, blur, offY) {
                ctx.shadowColor = color;
                ctx.shadowBlur = blur;
                ctx.shadowOffsetX = 0;
                ctx.shadowOffsetY = offY || 0;
            }

            function resetCtx() {
                ctx.globalAlpha = 1;
                shadow('transparent', 0, 0);
                setSpacing(0);
                ctx.textAlign = 'center';
                ctx.textBaseline = 'alphabetic';
            }

            function goldGrad(y0, y1) {
                var g = ctx.createLinearGradient(0, y0, 0, y1);
                g.addColorStop(0, '#fff1c4');
                g.addColorStop(0.5, '#ffc857');
                g.addColorStop(1, '#e59a2f');
                return g;
            }

            function fitText(text, maxW, startSize, minSize, weight, family) {
                var size = startSize;
                do {
                    ctx.font = weight + ' ' + size + 'px ' + family;
                    if (ctx.measureText(text).width <= maxW) break;
                    size -= 2;
                } while (size > minSize);
                return size;
            }

            function wrap(text, maxW, maxLines) {
                var words = text.replace(/\s+/g, ' ').trim().split(' '),
                    lines = [],
                    line = '';
                for (var i = 0; i < words.length; i++) {
                    var test = line ? line + ' ' + words[i] : words[i];
                    if (ctx.measureText(test).width <= maxW) {
                        line = test;
                    } else {
                        if (line) lines.push(line);
                        line = words[i];
                        while (ctx.measureText(line).width > maxW && line.length > 1) { // very long word
                            var cut = line.length;
                            while (cut > 1 && ctx.measureText(line.slice(0, cut)).width > maxW) cut--;
                            lines.push(line.slice(0, cut));
                            line = line.slice(cut);
                        }
                    }
                }
                if (line) lines.push(line);
                if (lines.length > maxLines) {
                    lines = lines.slice(0, maxLines);
                    var last = lines[maxLines - 1];
                    while (last.length > 1 && ctx.measureText(last + '\u2026').width > maxW) last = last.slice(0, -1);
                    lines[maxLines - 1] = last.replace(/\s+$/, '') + '\u2026';
                }
                return lines;
            }

            /* confetti inside a box (x, y, w, h) */
            function confetti(seed, count, x0, y0, w, h, alpha) {
                var r = rng(seed);
                for (var i = 0; i < count; i++) {
                    var x = x0 + r() * w,
                        y = y0 + r() * h,
                        s = 6 + r() * 14;
                    ctx.save();
                    ctx.translate(x, y);
                    ctx.rotate(r() * Math.PI);
                    ctx.globalAlpha = (0.25 + r() * 0.55) * (alpha || 1);
                    ctx.fillStyle = CONFETTI[i % CONFETTI.length];
                    if (i % 3 === 0) {
                        ctx.beginPath();
                        ctx.arc(0, 0, s / 2, 0, Math.PI * 2);
                        ctx.fill();
                    } else {
                        ctx.fillRect(-s / 2, -s / 4, s, s / 2);
                    }
                    ctx.restore();
                }
                ctx.globalAlpha = 1;
            }

            /* white rounded "pill" with the logo; align: 'left' (x = left edge) or 'center' (x = centre) */
            function logoPill(x, y, lh, maxW, align) {
                if (!logo.complete || !logo.naturalWidth) return;
                var lw = logo.naturalWidth / logo.naturalHeight * lh;
                if (lw > maxW) {
                    lw = maxW;
                    lh = lw * logo.naturalHeight / logo.naturalWidth;
                }
                var padX = Math.max(18, lh * 0.35),
                    padY = lh * 0.2,
                    pw = lw + padX * 2,
                    ph = lh + padY * 2,
                    px = align === 'center' ? x - pw / 2 : x;
                ctx.save();
                shadow('rgba(0,0,0,.3)', 24, 8);
                ctx.fillStyle = 'rgba(255,255,255,.97)';
                roundRect(px, y, pw, ph, Math.min(28, ph / 2));
                ctx.fill();
                ctx.restore();
                ctx.drawImage(logo, px + padX, y + padY, lw, lh);
            }

            /* ---------- the photo: cover-fit inside rectangle R, then zoom + drag offset ---------- */
            function photoGeom(R) {
                var iw = state.img.width,
                    ih = state.img.height,
                    s = Math.max(R.w / iw, R.h / ih) * state.zoom,
                    dw = iw * s,
                    dh = ih * s;
                return {
                    dw: dw,
                    dh: dh,
                    maxX: Math.max(0, (dw - R.w) / 2),
                    maxY: Math.max(0, (dh - R.h) / 2)
                };
            }

            function drawPhoto(R, clipPath, forExport) {
                ctx.save();
                if (clipPath) clipPath();
                else {
                    ctx.beginPath();
                    ctx.rect(R.x, R.y, R.w, R.h);
                }
                ctx.clip();
                if (state.img) {
                    var g = photoGeom(R),
                        ox = clamp(state.ox, -g.maxX, g.maxX),
                        oy = clamp(state.oy, -g.maxY, g.maxY);
                    ctx.drawImage(state.img, R.x + R.w / 2 - g.dw / 2 + ox, R.y + R.h / 2 - g.dh / 2 + oy, g.dw, g.dh);
                } else {
                    photoPlaceholder(R, forExport);
                }
                ctx.restore();
            }

            function photoPlaceholder(R, forExport) {
                var bg = ctx.createLinearGradient(R.x, R.y, R.x + R.w, R.y + R.h);
                bg.addColorStop(0, '#f6e6e6');
                bg.addColorStop(1, '#e3c7c8');
                ctx.fillStyle = bg;
                ctx.fillRect(R.x, R.y, R.w, R.h);
                var u = Math.min(R.w, R.h),
                    cx = R.x + R.w / 2,
                    cy = R.y + R.h / 2;
                ctx.fillStyle = '#cfa9aa';
                ctx.beginPath();
                ctx.arc(cx, cy - u * 0.08, u * 0.16, 0, Math.PI * 2);
                ctx.fill();
                ctx.beginPath();
                ctx.ellipse(cx, cy + u * 0.36, u * 0.34, u * 0.24, 0, 0, Math.PI * 2);
                ctx.fill();
                if (!forExport) {
                    ctx.fillStyle = '#a62527';
                    ctx.font = '700 30px ' + SANS;
                    ctx.textAlign = 'center';
                    ctx.fillText('Your photo', cx, cy - u * 0.3);
                }
            }

            /* ---------- name, designation, greeting ---------- */
            function details(o, forExport) {
                var name = fName.value.trim(),
                    role = fRole.value.trim(),
                    msg = fMsg.value.trim();
                ctx.textAlign = o.align;
                ctx.textBaseline = 'alphabetic';
                setSpacing(0);

                var n = name || (forExport ? '' : 'Your Name');
                if (n) {
                    var ns = fitText(n, o.maxW, o.nameSize, o.nameMin || 30, '800', SANS);
                    ctx.font = '800 ' + ns + 'px ' + SANS;
                    ctx.globalAlpha = name ? 1 : 0.5;
                    ctx.fillStyle = o.nameColor;
                    ctx.fillText(n, o.x, o.nameY);
                }

                var r = role || (forExport ? '' : 'Your Designation');
                if (r) {
                    var rs = fitText(r, o.maxW, o.roleSize, o.roleMin || 20, '600', SANS);
                    ctx.font = '600 ' + rs + 'px ' + SANS;
                    ctx.globalAlpha = role ? 1 : 0.5;
                    ctx.fillStyle = o.roleColor;
                    ctx.fillText(r, o.x, o.roleY);
                }

                var m = msg || (forExport ? '' : 'Your New Year greeting will appear here.');
                if (m) {
                    ctx.font = 'italic 400 ' + o.msgSize + 'px ' + SERIF;
                    ctx.globalAlpha = msg ? 1 : 0.5;
                    ctx.fillStyle = o.msgColor;
                    var lines = wrap(m, o.maxW, o.msgLines);
                    for (var i = 0; i < lines.length; i++) ctx.fillText(lines[i], o.x, o.msgY + i * o.msgLH);
                }
                ctx.globalAlpha = 1;
            }

            function footer(lines, x, y, align, color, size, lineH) {
                ctx.textAlign = align;
                ctx.font = '700 ' + size + 'px ' + SANS;
                ctx.fillStyle = color;
                setSpacing(Math.round(size / 4));
                for (var i = 0; i < lines.length; i++) ctx.fillText(lines[i], x, y + i * (lineH || 0));
                setSpacing(0);
            }

            var FOOT = 'EMERGING VOICES FOR GLOBAL HEALTH';

            /* ======================= the 4 designs =======================
               photo: the rectangle the photo fills (card pixels). The drag area on the preview follows it. */

            /* 1. Full photo: the photo covers the whole card; title and text sit low, so the face stays clear */
            function tplFull(fe) {
                var P = this.photo;
                drawPhoto(P, null, fe);

                var top = ctx.createLinearGradient(0, 0, 0, 300);
                top.addColorStop(0, 'rgba(40,6,8,.7)');
                top.addColorStop(1, 'rgba(40,6,8,0)');
                ctx.fillStyle = top;
                ctx.fillRect(0, 0, W, 300);

                var bot = ctx.createLinearGradient(0, 600, 0, H);
                bot.addColorStop(0, 'rgba(58,10,12,0)');
                bot.addColorStop(0.35, 'rgba(58,10,12,.8)');
                bot.addColorStop(1, 'rgba(58,10,12,.97)');
                ctx.fillStyle = bot;
                ctx.fillRect(0, 600, W, H - 600);

                confetti(CFG.year, 26, 0, 0, W, 240, 0.7);
                confetti(CFG.year + 7, 30, 0, 820, W, 140, 0.7);

                logoPill(56, 50, 76, 320, 'left');

                // year badge
                ctx.fillStyle = goldGrad(60, 146);
                roundRect(W - 56 - 210, 62, 210, 86, 43);
                ctx.fill();
                ctx.font = '800 52px ' + SANS;
                ctx.fillStyle = '#5e1012';
                ctx.textAlign = 'center';
                ctx.fillText(String(CFG.year), W - 56 - 105, 124);

                // "Happy New Year" on one line: italic serif + bold gold sans, scaled to fit
                var k = 1,
                    w1, w2, gap = 26;
                do {
                    ctx.font = 'italic 600 ' + Math.round(80 * k) + 'px ' + SERIF;
                    w1 = ctx.measureText('Happy').width;
                    ctx.font = '900 ' + Math.round(118 * k) + 'px ' + SANS;
                    w2 = ctx.measureText('New Year').width;
                    if (w1 + gap + w2 <= 960) break;
                    k -= 0.04;
                } while (k > 0.5);
                var x0 = CX - (w1 + gap + w2) / 2;
                ctx.save();
                shadow('rgba(0,0,0,.45)', 20, 6);
                ctx.textAlign = 'left';
                ctx.font = 'italic 600 ' + Math.round(80 * k) + 'px ' + SERIF;
                ctx.fillStyle = '#ffffff';
                ctx.fillText('Happy', x0, 930);
                ctx.font = '900 ' + Math.round(118 * k) + 'px ' + SANS;
                ctx.fillStyle = goldGrad(840, 935);
                ctx.fillText('New Year', x0 + w1 + gap, 930);
                ctx.restore();

                ctx.save();
                shadow('rgba(0,0,0,.4)', 10, 2);
                details({
                    x: CX, align: 'center', maxW: 940,
                    nameY: 1034, nameSize: 62, nameColor: '#ffffff',
                    roleY: 1080, roleSize: 34, roleColor: '#ffc857',
                    msgY: 1140, msgSize: 30, msgLH: 38, msgLines: 3, msgColor: 'rgba(255,255,255,.95)'
                }, fe);
                ctx.restore();
                footer([FOOT], CX, 1318, 'center', 'rgba(255,200,87,.85)', 19);
            }

            /* 2. Framed: festive red card with a big framed photo */
            function tplFrame(fe) {
                var P = this.photo;
                var g = ctx.createLinearGradient(0, 0, W, H);
                g.addColorStop(0, '#c9363a');
                g.addColorStop(0.45, '#a62527');
                g.addColorStop(1, '#3a0a0c');
                ctx.fillStyle = g;
                ctx.fillRect(0, 0, W, H);
                var glow = ctx.createRadialGradient(CX, 660, 60, CX, 660, 640);
                glow.addColorStop(0, 'rgba(255,200,87,.35)');
                glow.addColorStop(1, 'rgba(255,200,87,0)');
                ctx.fillStyle = glow;
                ctx.fillRect(0, 0, W, H);
                confetti(CFG.year + 1, 70, 0, 0, W, H, 0.8);
                ctx.fillStyle = '#ffe6a8';
                [[52, 330, 20], [1030, 330, 18], [46, 700, 14], [1036, 760, 20], [80, 1240, 16], [1000, 1250, 18]]
                .forEach(function(p) {
                    star(p[0], p[1], p[2]);
                });

                logoPill(CX, 36, 68, 340, 'center');

                ctx.save();
                shadow('rgba(0,0,0,.35)', 18, 6);
                var ts = fitText('Happy New Year', 940, 104, 60, '900', SANS);
                ctx.font = '900 ' + ts + 'px ' + SANS;
                ctx.fillStyle = goldGrad(180, 262);
                ctx.textAlign = 'center';
                ctx.fillText('Happy New Year', CX, 256);
                ctx.restore();
                ctx.font = '800 44px ' + SANS;
                ctx.fillStyle = '#ffffff';
                setSpacing(14);
                ctx.fillText(String(CFG.year), CX + 7, 312);
                setSpacing(0);
                ctx.strokeStyle = 'rgba(255,200,87,.8)';
                ctx.lineWidth = 3;
                [[330, 450], [630, 750]].forEach(function(l) {
                    ctx.beginPath();
                    ctx.moveTo(l[0], 297);
                    ctx.lineTo(l[1], 297);
                    ctx.stroke();
                });

                // frame
                ctx.save();
                shadow('rgba(0,0,0,.45)', 40, 14);
                ctx.fillStyle = goldGrad(P.y, P.y + P.h);
                roundRect(P.x - 16, P.y - 16, P.w + 32, P.h + 32, 50);
                ctx.fill();
                ctx.restore();
                ctx.fillStyle = '#ffffff';
                roundRect(P.x - 7, P.y - 7, P.w + 14, P.h + 14, 42);
                ctx.fill();
                drawPhoto(P, function() {
                    roundRect(P.x, P.y, P.w, P.h, 36);
                }, fe);

                details({
                    x: CX, align: 'center', maxW: 920,
                    nameY: 1066, nameSize: 62, nameColor: '#ffffff',
                    roleY: 1112, roleSize: 34, roleColor: '#ffc857',
                    msgY: 1170, msgSize: 30, msgLH: 39, msgLines: 3, msgColor: 'rgba(255,255,255,.94)'
                }, fe);
                footer([FOOT], CX, 1320, 'center', 'rgba(255,200,87,.85)', 19);
            }

            /* 3. Postcard: photo on top with a slanted edge, light panel with text below */
            function tplPostcard(fe) {
                var P = this.photo;
                ctx.fillStyle = '#fff8ec';
                ctx.fillRect(0, 0, W, H);
                confetti(CFG.year + 2, 40, 0, 900, W, 450, 0.45);

                var edge = function(off) { // slanted bottom edge of the photo
                    ctx.beginPath();
                    ctx.moveTo(0, 0);
                    ctx.lineTo(W, 0);
                    ctx.lineTo(W, 780 + off);
                    ctx.lineTo(0, 880 + off);
                    ctx.closePath();
                };
                ctx.fillStyle = '#a62527';
                edge(26);
                ctx.fill();
                ctx.fillStyle = goldGrad(760, 900);
                edge(14);
                ctx.fill();
                drawPhoto(P, function() {
                    edge(0);
                }, fe);

                logoPill(50, 46, 72, 320, 'left');

                // year badge on the photo
                var bx = W - 140,
                    by = 150;
                ctx.save();
                shadow('rgba(0,0,0,.35)', 24, 8);
                ctx.beginPath();
                ctx.arc(bx, by, 96, 0, Math.PI * 2);
                ctx.fillStyle = '#a62527';
                ctx.fill();
                ctx.restore();
                ctx.beginPath();
                ctx.arc(bx, by, 84, 0, Math.PI * 2);
                ctx.strokeStyle = '#ffc857';
                ctx.lineWidth = 5;
                ctx.stroke();
                ctx.textAlign = 'center';
                ctx.fillStyle = '#ffe6a8';
                star(bx, by - 42, 14);
                ctx.font = '800 54px ' + SANS;
                ctx.fillStyle = '#ffffff';
                ctx.fillText(String(CFG.year), bx, by + 22);
                ctx.font = '700 16px ' + SANS;
                setSpacing(4);
                ctx.fillStyle = '#ffc857';
                ctx.fillText('CHEERS', bx + 2, by + 52);
                setSpacing(0);

                ctx.textAlign = 'left';
                var ts = fitText('Happy New Year', 940, 96, 60, '900', SANS);
                ctx.font = '900 ' + ts + 'px ' + SANS;
                ctx.fillStyle = '#a62527';
                ctx.fillText('Happy New Year', 70, 996);

                details({
                    x: 70, align: 'left', maxW: 940,
                    nameY: 1078, nameSize: 54, nameColor: '#1e293b',
                    roleY: 1120, roleSize: 30, roleColor: '#a62527',
                    msgY: 1174, msgSize: 28, msgLH: 36, msgLines: 3, msgColor: '#475569'
                }, fe);
                footer([FOOT], 70, 1312, 'left', '#126466', 18);
            }

            /* 4. Side panel: tall photo on the right, teal column with stacked title on the left */
            function tplSide(fe) {
                var P = this.photo;
                drawPhoto(P, null, fe);

                var g = ctx.createLinearGradient(0, 0, 0, H);
                g.addColorStop(0, '#16797b');
                g.addColorStop(1, '#0a3a3b');
                ctx.fillStyle = g;
                ctx.fillRect(0, 0, P.x, H);
                confetti(CFG.year + 3, 34, 0, 0, P.x, H, 0.55);
                ctx.fillStyle = goldGrad(0, H);
                ctx.fillRect(P.x - 4, 0, 14, H);

                logoPill(48, 48, 64, 330, 'left');

                var L = 56;
                ctx.textAlign = 'left';
                ctx.save();
                shadow('rgba(0,0,0,.3)', 14, 4);
                ctx.font = 'italic 600 76px ' + SERIF;
                ctx.fillStyle = '#ffffff';
                ctx.fillText('Happy', L, 300);
                var ws = Math.min(fitText('New', 330, 140, 80, '900', SANS), fitText('Year', 330, 140, 80, '900', SANS));
                ctx.font = '900 ' + ws + 'px ' + SANS;
                ctx.fillStyle = goldGrad(330, 580);
                ctx.fillText('New', L - 4, 436);
                ctx.fillText('Year', L - 4, 566);
                ctx.restore();
                ctx.font = '800 74px ' + SANS;
                ctx.fillStyle = '#ffffff';
                setSpacing(12);
                ctx.fillText(String(CFG.year), L, 664);
                setSpacing(0);
                ctx.strokeStyle = '#ffc857';
                ctx.lineWidth = 4;
                ctx.beginPath();
                ctx.moveTo(L, 708);
                ctx.lineTo(L + 140, 708);
                ctx.stroke();

                details({
                    x: L, align: 'left', maxW: P.x - L - 44,
                    nameY: 796, nameSize: 50, nameMin: 26, nameColor: '#ffffff',
                    roleY: 840, roleSize: 28, roleMin: 18, roleColor: '#ffc857',
                    msgY: 906, msgSize: 27, msgLH: 36, msgLines: 7, msgColor: 'rgba(255,255,255,.92)'
                }, fe);
                footer(['EMERGING VOICES', 'FOR GLOBAL HEALTH'], L, 1272, 'left', 'rgba(255,200,87,.9)', 19, 30);
            }

            var TEMPLATES = [{
                id: 'full', name: 'Full photo', draw: tplFull,
                photo: { x: 0, y: 0, w: W, h: H }
            }, {
                id: 'frame', name: 'Framed', draw: tplFrame,
                photo: { x: 100, y: 352, w: 880, h: 628 }
            }, {
                id: 'postcard', name: 'Postcard', draw: tplPostcard,
                photo: { x: 0, y: 0, w: W, h: 880 }
            }, {
                id: 'side', name: 'Side panel', draw: tplSide,
                photo: { x: 440, y: 0, w: W - 440, h: H }
            }];

            var tpl = TEMPLATES[0];
            TEMPLATES.forEach(function(t) {
                if (t.id === store(DESIGN_KEY)) tpl = t;
            });

            function draw(forExport) {
                ctx.setTransform(1, 0, 0, 1, 0, 0);
                ctx.clearRect(0, 0, W, H);
                resetCtx();
                tpl.draw(forExport);
            }

            var pending = false;

            function schedule() {
                scheduleThumbs();
                // the card changed after sharing: the old "Open your card page" link no longer matches it
                if (elNote && !elNote.hidden && saved && cardSig() !== saved.sig) elNote.hidden = true;
                if (pending) return;
                pending = true;
                requestAnimationFrame(function() {
                    pending = false;
                    draw(false);
                });
            }

            var logo = new Image();
            logo.onload = schedule;
            logo.src = CFG.logo;
            if (document.fonts && document.fonts.ready) document.fonts.ready.then(schedule);

            /* ======================= design picker ======================= */
            var thumbs = [];
            TEMPLATES.forEach(function(t, i) {
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'evny-design';
                b.setAttribute('role', 'radio');
                b.setAttribute('aria-label', t.name);
                var c = document.createElement('canvas');
                c.width = 216;
                c.height = 270;
                var s = document.createElement('span');
                s.textContent = t.name;
                b.appendChild(c);
                b.appendChild(s);
                b.addEventListener('click', function() {
                    selectDesign(t);
                });
                elDesigns.appendChild(b);
                thumbs.push(c);
            });

            function markDesign() {
                elDesigns.querySelectorAll('.evny-design').forEach(function(b, i) {
                    b.setAttribute('aria-checked', TEMPLATES[i] === tpl ? 'true' : 'false');
                });
            }

            function placeDrag() { // keep the invisible drag area exactly over the photo of the chosen design
                var R = tpl.photo;
                elDrag.style.left = (R.x / W * 100) + '%';
                elDrag.style.top = (R.y / H * 100) + '%';
                elDrag.style.width = (R.w / W * 100) + '%';
                elDrag.style.height = (R.h / H * 100) + '%';
            }

            function clampOffset() {
                if (!state.img) return;
                var g = photoGeom(tpl.photo);
                state.ox = clamp(state.ox, -g.maxX, g.maxX);
                state.oy = clamp(state.oy, -g.maxY, g.maxY);
            }

            function selectDesign(t) {
                tpl = t;
                store(DESIGN_KEY, t.id);
                clampOffset();
                markDesign();
                placeDrag();
                schedule();
            }

            var thumbTimer = null;

            function scheduleThumbs() {
                clearTimeout(thumbTimer);
                thumbTimer = setTimeout(renderThumbs, 200);
            }

            function renderThumbs() {
                TEMPLATES.forEach(function(t, i) {
                    var c = thumbs[i];
                    ctx = c.getContext('2d');
                    ctx.setTransform(c.width / W, 0, 0, c.width / W, 0, 0);
                    ctx.clearRect(0, 0, W, H);
                    resetCtx();
                    t.draw(false);
                });
                ctx = mainCtx;
            }

            /* ======================= form ======================= */
            function showError(msg) {
                elError.textContent = msg || '';
            }

            /* photo and name are required */
            var elNeed = $('evnyNeed');

            function isReady() {
                return !!(state.img && fName.value.trim());
            }

            function markField(field, miss, on) {
                $(field).classList.toggle('is-missing', on);
                $(miss).hidden = !on;
            }

            /* called by Download / Share: if something is missing, highlight it and jump to it */
            function checkReady() {
                if (isReady()) return true;
                var noPhoto = !state.img,
                    noName = !fName.value.trim();
                // restart the shake animation
                ['evnyPhotoField', 'evnyNameField'].forEach(function(id) {
                    $(id).classList.remove('is-missing');
                });
                void elNeed.offsetWidth;
                markField('evnyPhotoField', 'evnyPhotoMiss', noPhoto);
                markField('evnyNameField', 'evnyNameMiss', noName);
                elNeed.classList.add('is-alert');
                elNeed.textContent = noPhoto && noName ? 'Please add your photo and your name first.' :
                    noPhoto ? 'Please add your photo first.' : 'Please add your name first.';
                var first = noPhoto ? fPhoto : fName;
                first.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                setTimeout(function() {
                    first.focus();
                }, 300);
                return false;
            }

            function refreshState() {
                elCount.textContent = fMsg.value.length;
                var ready = isReady();
                [btnDownload, btnShare].concat(socialBtns).forEach(function(b) {
                    b.classList.toggle('is-locked', !ready);
                    b.setAttribute('aria-disabled', ready ? 'false' : 'true');
                });
                // clear the red marks as soon as each field is filled
                if (state.img) markField('evnyPhotoField', 'evnyPhotoMiss', false);
                if (fName.value.trim()) markField('evnyNameField', 'evnyNameMiss', false);
                elNeed.hidden = ready;
                if (ready) {
                    elNeed.classList.remove('is-alert');
                    elNeed.textContent = 'Add your photo and name to download or share your card.';
                }
                elHint.textContent = state.img ?
                    'Drag the photo on the card to position it. Use the zoom slider to resize.' :
                    'Preview. The card updates as you type.';
            }

            [fName, fRole, fMsg].forEach(function(el) {
                el.addEventListener('input', function() {
                    refreshState();
                    schedule();
                });
            });

            fZoom.addEventListener('input', function() {
                state.zoom = parseFloat(fZoom.value) || 1;
                clampOffset();
                schedule();
            });

            fPhoto.addEventListener('change', function() {
                var f = fPhoto.files && fPhoto.files[0];
                showError('');
                if (!f) return;
                var okType = /^image\/(jpeg|png)$/.test(f.type) || /\.(jpe?g|png)$/i.test(f.name);
                if (!okType) {
                    showError('Please choose a JPG or PNG image.');
                    fPhoto.value = '';
                    return;
                }
                if (f.size > 10 * 1024 * 1024) {
                    showError('This image is too large. Please choose one under 10 MB.');
                    fPhoto.value = '';
                    return;
                }
                var url = URL.createObjectURL(f),
                    im = new Image();
                im.onload = function() {
                    if (state.url) URL.revokeObjectURL(state.url);
                    state.url = url;
                    state.img = im;
                    state.zoom = 1;
                    state.ox = 0;
                    state.oy = 0;
                    fZoom.value = 1;
                    fZoom.disabled = false;
                    refreshState();
                    schedule();
                };
                im.onerror = function() {
                    URL.revokeObjectURL(url);
                    showError('That image could not be read. Please try another JPG or PNG.');
                };
                im.src = url;
            });

            /* drag to reposition the photo */
            var drag = null;
            elDrag.addEventListener('pointerdown', function(e) {
                if (!state.img) return;
                drag = {
                    x: e.clientX,
                    y: e.clientY,
                    ox: state.ox,
                    oy: state.oy
                };
                elDrag.setPointerCapture(e.pointerId);
                elDrag.classList.add('is-active');
            });
            elDrag.addEventListener('pointermove', function(e) {
                if (!drag) return;
                var k = W / canvas.getBoundingClientRect().width;
                state.ox = drag.ox + (e.clientX - drag.x) * k;
                state.oy = drag.oy + (e.clientY - drag.y) * k;
                clampOffset();
                schedule();
            });

            function endDrag() {
                drag = null;
                elDrag.classList.remove('is-active');
            }
            elDrag.addEventListener('pointerup', endDrag);
            elDrag.addEventListener('pointercancel', endDrag);

            /* ======================= export ======================= */
            function fileName() {
                var slug = fName.value.trim().toLowerCase().replace(/[^a-z0-9\u00C0-\uFFFF]+/g, '-').replace(/^-+|-+$/g, '');
                return 'EV4GH-New-Year-' + CFG.year + '-' + (slug || 'card') + '.png';
            }

            function makeBlob(cb) {
                try {
                    draw(true);
                    canvas.toBlob(function(b) {
                        draw(false);
                        cb(b);
                    }, 'image/png');
                } catch (err) {
                    draw(false);
                    cb(null);
                }
            }

            function downloadCard() {
                makeBlob(function(b) {
                    if (!b) {
                        showError('Sorry, the card could not be created.');
                        return;
                    }
                    var a = document.createElement('a');
                    a.href = URL.createObjectURL(b);
                    a.download = fileName();
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    setTimeout(function() {
                        URL.revokeObjectURL(a.href);
                    }, 4000);
                });
            }
            btnDownload.addEventListener('click', function() {
                if (!checkReady()) return;
                downloadCard();
                if (fConsent.checked) saveCard('download').catch(function(e) {
                    showError(e.message);
                });
            });

            /* ======================= save on the website + share =======================
               Only with the visitor's consent: the finished card (never the original photo) is saved on the website
               and gets its own page. That page's Open Graph tags carry the card image, so Facebook, LinkedIn and X
               show the card in the post automatically. (Facebook and LinkedIn do not let websites fill in the post
               text, so the caption is copied for pasting; X takes it directly.) */
            var fConsent = $('evnyConsent'),
                elPrivacy = $('evnyPrivacy'),
                elNote = $('evnySocialNote');
            var CSRF = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
            var saved = null; // { sig, slug, url } of the last saved card, so the same card is not saved twice
            var NETS = {
                facebook: 'Facebook',
                x: 'X',
                linkedin: 'LinkedIn'
            };

            function cardSig() {
                return [tpl.id, state.url, state.zoom, Math.round(state.ox), Math.round(state.oy),
                    fName.value.trim(), fRole.value.trim(), fMsg.value.trim()
                ].join('|');
            }

            function refreshPrivacy() {
                elPrivacy.textContent = fConsent.checked ?
                    'When you download or share, your finished card is saved on our website and anyone with its link can see it. Your original photo is not uploaded.' :
                    'Your photo stays on your device. Nothing is uploaded to our server.';
            }
            fConsent.addEventListener('change', function() {
                refreshPrivacy();
                if (fConsent.checked) elNote.hidden = true;
            });

            function postForm(url, body) {
                return fetch(url, {
                    method: 'POST',
                    body: body,
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }).then(function(r) {
                    return r.json().catch(function() {
                        return {};
                    }).then(function(j) {
                        if (!r.ok) {
                            var m = r.status === 429 ? 'Too many tries. Please wait a minute and try again.' :
                                (j.message || 'The card could not be saved. Please try again.');
                            if (j.errors) {
                                var k = Object.keys(j.errors)[0];
                                if (k) m = j.errors[k][0];
                            }
                            throw new Error(m);
                        }
                        return j;
                    });
                });
            }

            function saveCard(action) {
                var sig = cardSig();
                if (saved && saved.sig === sig) { // same card as last time: just count it
                    var t = new FormData();
                    t.append('action', action);
                    postForm(CFG.trackUrl.replace('__SLUG__', saved.slug), t).catch(function() {});
                    return Promise.resolve(saved);
                }
                return new Promise(function(resolve, reject) {
                    makeBlob(function(b) {
                        if (!b) {
                            reject(new Error('Sorry, the card could not be created in this browser.'));
                            return;
                        }
                        var fd = new FormData();
                        fd.append('card', b, 'card.png');
                        fd.append('year', CFG.year);
                        fd.append('design', tpl.id);
                        fd.append('name', fName.value.trim());
                        fd.append('designation', fRole.value.trim());
                        fd.append('greeting', fMsg.value.trim());
                        fd.append('action', action);
                        fd.append('consent', '1');
                        postForm(CFG.storeUrl, fd).then(function(j) {
                            saved = {
                                sig: sig,
                                slug: j.slug,
                                url: j.url
                            };
                            resolve(saved);
                        }, reject);
                    });
                });
            }

            /* the post text: #hashtags / name / designation / greeting */
            function caption() {
                var msg = fMsg.value.trim();
                return ['#EV4GH #HappyNewYear' + CFG.year, fName.value.trim(), fRole.value.trim()]
                    .filter(Boolean).join('\n') + (msg ? '\n\n' + msg : '');
            }

            function shareLink(net, url) {
                var u = encodeURIComponent(url);
                if (net === 'facebook') return 'https://www.facebook.com/sharer/sharer.php?u=' + u + '&hashtag=' +
                    encodeURIComponent('#EV4GH');
                if (net === 'x') {
                    var txt = caption();
                    if (txt.length > 250) txt = txt.slice(0, 249) + '\u2026'; // X limit is 280 incl. the link
                    return 'https://twitter.com/intent/tweet?text=' + encodeURIComponent(txt) + '&url=' + u;
                }
                return 'https://www.linkedin.com/sharing/share-offsite/?url=' + u;
            }

            function copyText(text) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    return navigator.clipboard.writeText(text).then(function() {
                        return true;
                    }, function() {
                        return false;
                    });
                }
                return Promise.resolve(false);
            }

            function showNote(text, link, warn) {
                elNote.className = 'evny-social-note' + (warn ? ' is-warn' : '');
                elNote.textContent = text;
                if (link) {
                    var a = document.createElement('a');
                    a.href = link;
                    a.target = '_blank';
                    a.rel = 'noopener';
                    a.textContent = 'Open your card page';
                    elNote.appendChild(document.createTextNode(' '));
                    elNote.appendChild(a);
                }
                elNote.hidden = false;
            }

            var socialBtns = Array.prototype.slice.call(document.querySelectorAll('[data-evny-net]'));
            socialBtns.forEach(function(b) {
                b.addEventListener('click', function() {
                    var net = b.getAttribute('data-evny-net'),
                        label = NETS[net];
                    if (b.disabled || !checkReady()) return;
                    showError('');
                    if (!fConsent.checked) {
                        showNote('To share on ' + label + ', please tick the box above. We save your card so it gets a link, and that link shows your card in the post.', null, true);
                        fConsent.focus();
                        return;
                    }
                    // open the window now, while we still have the click (pop-up blockers), and fill it in after saving
                    var w = window.open('', 'evny_share', 'width=640,height=680');
                    if (w) {
                        try {
                            w.document.title = 'Preparing your card…';
                            w.document.body.innerHTML = '<p style="font:16px system-ui,sans-serif;padding:24px;color:#334155">Preparing your card…</p>';
                        } catch (e) {}
                    }
                    var copied = net === 'x' ? Promise.resolve(false) : copyText(caption());
                    b.disabled = true;
                    b.classList.add('is-busy');
                    saveCard(net).then(function(res) {
                        var link = shareLink(net, res.url);
                        if (w && !w.closed) {
                            try {
                                w.opener = null;
                            } catch (e) {}
                            w.location.href = link;
                        } else {
                            w = window.open(link, '_blank');
                        }
                        return copied.then(function(ok) {
                            var msg = (w ? '' : 'Your browser blocked the ' + label + ' window. Please allow pop-ups and try again. ');
                            msg += net === 'x' ?
                                'Your card and caption are ready in the X window.' :
                                'Your card will show in the ' + label + ' post.' +
                                (ok ? ' Your caption (hashtags, name, designation and greeting) is copied: paste it into the post.' : '');
                            showNote(msg, res.url);
                        });
                    }).catch(function(e) {
                        if (w && !w.closed) w.close();
                        showError(e.message);
                    }).then(function() {
                        b.classList.remove('is-busy');
                        b.disabled = false;
                        refreshState();
                    });
                });
            });

            try { // show "Share image" only where the browser can share image files (mostly phones)
                if (navigator.canShare && navigator.canShare({
                        files: [new File([''], 'a.png', {
                            type: 'image/png'
                        })]
                    })) btnShare.hidden = false;
            } catch (e) {}

            btnShare.addEventListener('click', function() {
                if (!checkReady()) return;
                makeBlob(function(b) {
                    if (!b) {
                        showError('Sorry, the card could not be created.');
                        return;
                    }
                    var file = new File([b], fileName(), {
                        type: 'image/png'
                    });
                    navigator.share({
                        files: [file],
                        title: 'Happy New Year from EV4GH',
                        text: caption()
                    }).catch(function() {});
                    if (fConsent.checked) saveCard('share').catch(function() {});
                });
            });

            btnReset.addEventListener('click', function() {
                if (state.url) URL.revokeObjectURL(state.url);
                state.img = null;
                state.url = null;
                state.zoom = 1;
                state.ox = 0;
                state.oy = 0;
                fPhoto.value = '';
                fName.value = '';
                fRole.value = '';
                fMsg.value = '';
                fZoom.value = 1;
                fZoom.disabled = true;
                showError('');
                elNote.hidden = true;
                saved = null;
                refreshState();
                schedule();
            });

            $('evnyForm').addEventListener('submit', function(e) {
                e.preventDefault();
            });

            /* ======================= start ======================= */
            markDesign();
            placeDrag();
            refreshState();
            schedule();

            // header "New Year Card" button (and any [data-evny-open] link): open the maker on this page
            document.addEventListener('click', function(e) {
                var a = e.target.closest && e.target.closest('[data-evny-open]');
                if (!a) return;
                e.preventDefault();
                markSeen();
                openMaker();
            });

            // arriving from another page via /#new-year-card: go straight to the maker
            var fromHeader = location.hash === '#new-year-card';
            setTimeout(function() {
                if (fromHeader) {
                    markSeen();
                    openMaker();
                    try {
                        history.replaceState(null, '', location.pathname + location.search);
                    } catch (e) {}
                } else if (wasSeen()) fab.hidden = false;
                else openPopup();
            }, fromHeader ? 300 : 1200);
        })();
    </script>
@endif
