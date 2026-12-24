@extends('front.layout.front-master')
@php
    $nyTitle = $card->name . ' wishes you a Happy New Year ' . $card->year;
    $nyDesc =
        $card->greeting ?:
        'Happy New Year ' . $card->year . ' from the Emerging Voices for Global Health (EV4GH) community.';
    if ($card->designation) {
        $nyDesc = $card->designation . ' · ' . $nyDesc;
    }
    $nyUrl = route('new-year-card.show', $card);
    $nyImg = asset($card->image);
    $nyMake = route('index') . '?nycard=1';
    $nyCaption = $card->caption();
    $nyTweet = \Illuminate\Support\Str::limit($nyCaption, 250, '…');
@endphp

@section('title', $nyTitle . ' | EV4GH')

@section('meta')
    {{-- each card has its own page; keep it out of search results, it is reached by link only --}}
    <meta name="robots" content="noindex, nofollow">
    <link rel="canonical" href="{{ $nyUrl }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Emerging Voices for Global Health">
    <meta property="og:url" content="{{ $nyUrl }}">
    <meta property="og:title" content="{{ $nyTitle }}">
    <meta property="og:description" content="{{ $nyDesc }}">
    <meta property="og:image" content="{{ $nyImg }}">
    <meta property="og:image:secure_url" content="{{ $nyImg }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1080">
    <meta property="og:image:height" content="1350">
    <meta property="og:image:alt" content="New Year card from {{ $card->name }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $nyTitle }}">
    <meta name="twitter:description" content="{{ $nyDesc }}">
    <meta name="twitter:image" content="{{ $nyImg }}">
@endsection

@section('styles')
    <style>
        .nyshow {
            --ny-red: var(--color-default, #a62527);
            --ny-dark: var(--color-dark, #1e293b);
            padding: clamp(28px, 6vw, 70px) 0;
            background:
                radial-gradient(700px 380px at 5% 0%, rgba(255, 161, 161, .28), transparent 60%),
                radial-gradient(640px 360px at 100% 20%, rgba(255, 200, 87, .25), transparent 60%),
                #fffaf3;
        }

        .nyshow-wrap {
            display: grid;
            grid-template-columns: minmax(0, 440px) minmax(0, 1fr);
            gap: clamp(24px, 5vw, 60px);
            align-items: center;
            max-width: 1040px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .nyshow-card img {
            display: block;
            width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(30, 41, 59, .25);
        }

        .nyshow-eyebrow {
            margin: 0 0 6px;
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--ny-red);
        }

        .nyshow-name {
            margin: 0;
            font-size: clamp(1.8rem, 4vw, 2.6rem);
            font-weight: 800;
            line-height: 1.15;
            color: var(--ny-dark);
        }

        .nyshow-role {
            margin: 6px 0 0;
            font-weight: 700;
            color: var(--ny-red);
        }

        .nyshow-msg {
            margin: 18px 0 0;
            padding-left: 16px;
            font-size: 1.1rem;
            font-style: italic;
            line-height: 1.65;
            color: #475569;
            border-left: 4px solid #ffc857;
        }

        .nyshow-tags {
            margin: 14px 0 0;
            font-weight: 700;
            color: #126466;
        }

        .nyshow-label {
            margin: 26px 0 8px;
            font-size: .85rem;
            font-weight: 700;
            color: var(--ny-dark);
        }

        .nyshow-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .nyshow-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            font-size: .9rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            border: 0;
            border-radius: 999px;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .nyshow-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(30, 41, 59, .2);
        }

        .nyshow-btn svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }

        .nyshow-btn--fb {
            background: #1877f2;
        }

        .nyshow-btn--x {
            background: #000;
        }

        .nyshow-btn--in {
            background: #0a66c2;
        }

        .nyshow-btn--red {
            background: var(--ny-red);
        }

        .nyshow-btn--outline {
            color: var(--ny-red);
            background: #fff;
            border: 2px solid var(--ny-red);
        }

        .nyshow-btn--outline:hover {
            color: var(--ny-red);
        }

        .nyshow-note {
            min-height: 1.2em;
            margin: 10px 0 0;
            font-size: .82rem;
            color: #15803d;
        }

        @media (max-width: 760px) {
            .nyshow-wrap {
                grid-template-columns: 1fr;
            }

            .nyshow-card {
                max-width: 380px;
                margin: 0 auto;
            }
        }
    </style>
@endsection

@section('content')
    <section class="nyshow">
        <div class="nyshow-wrap">
            <div class="nyshow-card">
                <img src="{{ $nyImg }}" width="1080" height="1350"
                    alt="New Year card from {{ $card->name }}">
            </div>

            <div class="nyshow-text">
                <p class="nyshow-eyebrow">Happy New Year {{ $card->year }}</p>
                <h1 class="nyshow-name">{{ $card->name }}</h1>
                @if ($card->designation)
                    <p class="nyshow-role">{{ $card->designation }}</p>
                @endif
                @if ($card->greeting)
                    <p class="nyshow-msg">{{ $card->greeting }}</p>
                @endif
                <p class="nyshow-tags">#EV4GH #HappyNewYear{{ $card->year }}</p>

                <p class="nyshow-label">Share this card</p>
                <div class="nyshow-row">
                    <a class="nyshow-btn nyshow-btn--fb" data-copy target="_blank" rel="noopener"
                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($nyUrl) }}&hashtag={{ urlencode('#EV4GH') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                        Facebook
                    </a>
                    <a class="nyshow-btn nyshow-btn--x" target="_blank" rel="noopener"
                        href="https://twitter.com/intent/tweet?text={{ rawurlencode($nyTweet) }}&url={{ urlencode($nyUrl) }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z" />
                        </svg>
                        X
                    </a>
                    <a class="nyshow-btn nyshow-btn--in" data-copy target="_blank" rel="noopener"
                        href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($nyUrl) }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 4.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                        </svg>
                        LinkedIn
                    </a>
                </div>
                <p class="nyshow-note" id="nyshowNote" role="status"></p>

                <div class="nyshow-row" style="margin-top: 18px;">
                    <a class="nyshow-btn nyshow-btn--red" href="{{ $nyImg }}"
                        download="EV4GH-New-Year-{{ $card->year }}-{{ \Illuminate\Support\Str::slug($card->name) ?: 'card' }}.png">Download
                        card</a>
                    <a class="nyshow-btn nyshow-btn--outline" href="{{ $nyMake }}">Make your own
                        card</a>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')

    <script>
        (function() {
            // Facebook and LinkedIn do not let websites fill in the post text, so copy the caption for pasting.
            var caption = @json($nyCaption),
                note = document.getElementById('nyshowNote');
            document.querySelectorAll('[data-copy]').forEach(function(a) {
                a.addEventListener('click', function() {
                    if (!navigator.clipboard || !navigator.clipboard.writeText) return;
                    navigator.clipboard.writeText(caption).then(function() {
                        note.textContent = 'Caption copied. Paste it into your post.';
                    }, function() {});
                });
            });
        })();
    </script>
@endsection
