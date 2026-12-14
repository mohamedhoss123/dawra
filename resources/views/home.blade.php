<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B2B23">
    <title>{{ __('ui.app.name') }} — {{ __('ui.app.tagline') }}</title>
    <meta name="description" content="{{ __('ui.app.description') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('vendor/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset(app()->getLocale() === 'ar' ? 'vendor/bootstrap/bootstrap.rtl.min.css' : 'vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dawra.css') }}">
</head>
<body class="dawra-landing">

<nav class="landing-nav">
    <div class="landing-nav-inner">
        <a href="{{ route('home') }}" class="fw-800 text-ink text-decoration-none" style="font-size:1.5rem;letter-spacing:-.04em;">
            {{ __('ui.app.name') }}<span class="text-green">.</span>
        </a>

        <div class="landing-links">
            <a href="#features">{{ __('ui.home.nav_features') }}</a>
            <a href="#how">{{ __('ui.home.nav_how') }}</a>
            <a href="#score">{{ __('ui.home.nav_score') }}</a>
            <a href="#trust">{{ __('ui.home.nav_trust') }}</a>
        </div>

        <div class="landing-nav-actions">
            <div class="lang-switch" role="group" aria-label="{{ __('ui.common.language') }}">
                <a href="{{ route('locale', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                <a href="{{ route('locale', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">ع</a>
            </div>

            <a href="{{ route('login') }}" class="btn btn-dawra-outline btn-sm">{{ __('ui.home.cta_login') }}</a>
            <a href="{{ route('register') }}" class="btn btn-dawra btn-sm">{{ __('ui.home.cta_register') }}</a>
        </div>
    </div>
</nav>

<header class="landing-section hero">
    <div class="hero-grid">
        <div class="hero-copy">
            <div class="eyebrow">{{ __('ui.home.eyebrow') }}</div>
            <h1>
                {{ __('ui.home.hero_title_1') }}<br>
                <span class="accent">{{ __('ui.home.hero_title_2') }}</span>
            </h1>
            <p class="lead">{{ __('ui.home.hero_lead') }}</p>

            <div class="hero-actions">
                @if (config('dawra.demo_enabled'))
                    <form method="POST" action="{{ route('demo.login') }}">
                        @csrf
                        <button type="submit" class="btn btn-dawra btn-lg">
                            <i class="bi bi-play-circle me-1"></i>
                            {{ __('ui.home.cta_demo') }}
                        </button>
                    </form>
                @endif
                <a href="{{ route('register') }}" class="btn btn-dawra-outline btn-lg">{{ __('ui.home.cta_register') }}</a>
            </div>

            <div class="hero-trust">
                <span><i class="bi bi-check2-circle"></i> {{ __('ui.home.trust_free') }}</span>
                <span><i class="bi bi-translate"></i> {{ __('ui.home.trust_arabic') }}</span>
                <span><i class="bi bi-shield-lock"></i> {{ __('ui.home.trust_private') }}</span>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-mock">
                <div class="mock-top">
                    <div class="mock-dots"><span></span><span></span><span></span></div>
                    <span class="mock-pill">{{ __('ui.dashboard.safe_to_spend') }}</span>
                </div>

                <div class="mock-balance">
                    <div class="label">{{ __('ui.dashboard.money_left') }}</div>
                    <div class="value">2,410 <small>{{ __('ui.common.egp') }}</small></div>
                    <div class="sub">{{ __('ui.dashboard.of_income', ['income' => '6,000']) }}</div>
                    <div class="mock-bar"><span></span></div>
                </div>

                <div class="mock-stats">
                    <div class="mock-stat">
                        <div class="l">{{ __('ui.dashboard.spent') }}</div>
                        <div class="v">3,590 {{ __('ui.common.egp') }}</div>
                    </div>
                    <div class="mock-stat">
                        <div class="l">{{ __('ui.dashboard.saved') }}</div>
                        <div class="v">1,000 {{ __('ui.common.egp') }}</div>
                    </div>
                </div>

                <div class="mock-chart" aria-hidden="true">
                    <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                </div>
            </div>

            <div class="mock-float f1">
                <div class="ico"><i class="bi bi-wallet2"></i></div>
                <div>
                    <div class="t">{{ __('ui.dashboard.safe_to_spend') }}</div>
                    <div class="v">80 {{ __('ui.common.egp') }}</div>
                </div>
            </div>

            <div class="mock-float f2">
                <div class="ico"><i class="bi bi-bullseye"></i></div>
                <div>
                    <div class="t">{{ __('ui.goals.monthly_needed', ['amount' => '1,500']) }}</div>
                    <div class="v">MacBook</div>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="problem-band">
    <div class="problem-band-inner">
        <div class="eyebrow">{{ __('ui.home.problem_eyebrow') }}</div>
        <blockquote>{{ __('ui.home.problem_quote') }}</blockquote>
        <div class="source">{{ __('ui.home.problem_source') }}</div>
    </div>
</section>

<section class="landing-section" id="features">
    <div class="section-head">
        <div class="eyebrow">{{ __('ui.home.features_eyebrow') }}</div>
        <h2>{{ __('ui.home.features_title') }}</h2>
        <p>{{ __('ui.home.features_sub') }}</p>
    </div>

    <div class="feature-grid">
        <article class="feature-card">
            <span class="icon-chip"><i class="bi bi-arrow-left-right"></i></span>
            <h3>{{ __('ui.home.feature_track_title') }}</h3>
            <p>{{ __('ui.home.feature_track_body') }}</p>
        </article>

        <article class="feature-card">
            <span class="icon-chip blue"><i class="bi bi-pie-chart"></i></span>
            <h3>{{ __('ui.home.feature_plan_title') }}</h3>
            <p>{{ __('ui.home.feature_plan_body') }}</p>
        </article>

        <article class="feature-card">
            <span class="icon-chip amber"><i class="bi bi-bullseye"></i></span>
            <h3>{{ __('ui.home.feature_save_title') }}</h3>
            <p>{{ __('ui.home.feature_save_body') }}</p>
        </article>
    </div>

    <div class="dawra-card green mt-4 p-4 p-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="eyebrow" style="color:var(--dawra-lime);">{{ __('ui.home.feature_coach_title') }}</div>
                <h3 class="text-white mt-2" style="font-size:1.5rem;">{{ __('ui.assistant.title') }}</h3>
                <p class="mb-0">{{ __('ui.home.feature_coach_body') }}</p>
            </div>
            <div class="col-lg-5">
                <div class="bg-white rounded-dawra-sm p-3 shadow-dawra">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="avatar avatar-sm">{{ __('ui.app.name') }}</span>
                        <span class="fs-13 fw-700 text-ink">{{ __('ui.assistant.title') }}</span>
                    </div>
                    <div class="fs-13 text-soft mb-2">{{ __('ui.assistant.quick_afford') }}</div>
                    <div class="fs-13 fw-700 text-ink bg-green-soft rounded-3 p-2">
                        {{ __('ui.assistant.answers.afford_tight', ['amount' => '250 '.__('ui.common.egp'), 'safe' => '80 '.__('ui.common.egp'), 'remaining' => '2,410 '.__('ui.common.egp'), 'after' => '72 '.__('ui.common.egp')]) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="landing-section" id="how">
    <div class="section-head">
        <div class="eyebrow">{{ __('ui.home.how_eyebrow') }}</div>
        <h2>{{ __('ui.home.how_title') }}</h2>
    </div>

    <div class="how-grid">
        <article class="how-step">
            <h3>{{ __('ui.home.how_1_title') }}</h3>
            <p>{{ __('ui.home.how_1_body') }}</p>
        </article>
        <article class="how-step">
            <h3>{{ __('ui.home.how_2_title') }}</h3>
            <p>{{ __('ui.home.how_2_body') }}</p>
        </article>
        <article class="how-step">
            <h3>{{ __('ui.home.how_3_title') }}</h3>
            <p>{{ __('ui.home.how_3_body') }}</p>
        </article>
    </div>
</section>

<section class="landing-section" id="score">
    <div class="score-section">
        <div class="score-demo-card">
            <div class="score-ring" style="--score: 74;">
                <div class="score-ring-inner">
                    <div class="value">74</div>
                    <span class="total">{{ __('ui.score.out_of') }}</span>
                </div>
            </div>
            <div class="text-center">
                <span class="dawra-badge dawra-badge-success">{{ __('ui.score.grades.good') }}</span>
            </div>

            <div class="score-parts">
                <div class="score-part">
                    <span class="part-label"><i class="bi bi-pie-chart"></i> {{ __('ui.score.parts.budgets') }}</span>
                    <span class="part-value">82</span>
                    <div class="dawra-progress"><div class="bar" style="width:82%"></div></div>
                </div>
                <div class="score-part">
                    <span class="part-label"><i class="bi bi-piggy-bank"></i> {{ __('ui.score.parts.savings') }}</span>
                    <span class="part-value">65</span>
                    <div class="dawra-progress"><div class="bar amber" style="width:65%"></div></div>
                </div>
                <div class="score-part">
                    <span class="part-label"><i class="bi bi-receipt"></i> {{ __('ui.score.parts.bills') }}</span>
                    <span class="part-value">75</span>
                    <div class="dawra-progress"><div class="bar blue" style="width:75%"></div></div>
                </div>
                <div class="score-part">
                    <span class="part-label"><i class="bi bi-fire"></i> {{ __('ui.score.parts.habit') }}</span>
                    <span class="part-value">60</span>
                    <div class="dawra-progress"><div class="bar purple" style="width:60%"></div></div>
                </div>
            </div>
        </div>

        <div>
            <div class="eyebrow">{{ __('ui.home.score_eyebrow') }}</div>
            <h2 class="mt-2">{{ __('ui.home.score_title') }}</h2>
            <p class="mb-4">{{ __('ui.home.score_body') }}</p>

            <div class="score-list">
                <div class="score-list-item">
                    <span class="num">40</span>
                    <div>
                        <h3>{{ __('ui.home.score_1_title') }}</h3>
                        <p>{{ __('ui.home.score_1_body') }}</p>
                    </div>
                </div>
                <div class="score-list-item">
                    <span class="num">30</span>
                    <div>
                        <h3>{{ __('ui.home.score_2_title') }}</h3>
                        <p>{{ __('ui.home.score_2_body') }}</p>
                    </div>
                </div>
                <div class="score-list-item">
                    <span class="num">20</span>
                    <div>
                        <h3>{{ __('ui.home.score_3_title') }}</h3>
                        <p>{{ __('ui.home.score_3_body') }}</p>
                    </div>
                </div>
                <div class="score-list-item">
                    <span class="num">10</span>
                    <div>
                        <h3>{{ __('ui.home.score_4_title') }}</h3>
                        <p>{{ __('ui.home.score_4_body') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="landing-section">
    <div class="section-head">
        <div class="eyebrow">{{ __('ui.home.persona_eyebrow') }}</div>
        <h2>{{ __('ui.home.persona_title') }}</h2>
    </div>

    <div class="persona-grid">
        <article class="persona-card">
            <div class="persona-avatar">👩‍🎓</div>
            <h3>{{ __('ui.home.persona_nour_name') }}</h3>
            <div class="meta">{{ __('ui.home.persona_nour_meta') }}</div>
            <p>{{ __('ui.home.persona_nour_body') }}</p>
        </article>

        <article class="persona-card">
            <div class="persona-avatar">🧑‍💻</div>
            <h3>{{ __('ui.home.persona_omar_name') }}</h3>
            <div class="meta">{{ __('ui.home.persona_omar_meta') }}</div>
            <p>{{ __('ui.home.persona_omar_body') }}</p>
        </article>

        <article class="persona-card">
            <div class="persona-avatar">👩‍💼</div>
            <h3>{{ __('ui.home.persona_sara_name') }}</h3>
            <div class="meta">{{ __('ui.home.persona_sara_meta') }}</div>
            <p>{{ __('ui.home.persona_sara_body') }}</p>
        </article>
    </div>
</section>

<section class="landing-section" id="trust">
    <div class="trust-section">
        <div>
            <div class="eyebrow">{{ __('ui.home.trust_eyebrow') }}</div>
            <h2>{{ __('ui.home.trust_title') }}</h2>
            <p>{{ __('ui.home.trust_body') }}</p>
        </div>

        <div class="trust-list">
            <div class="trust-item">
                <i class="bi bi-eye"></i>
                <div>
                    <strong>{{ __('ui.home.trust_1_title') }}</strong>
                    <span>{{ __('ui.home.trust_1_body') }}</span>
                </div>
            </div>
            <div class="trust-item">
                <i class="bi bi-calculator"></i>
                <div>
                    <strong>{{ __('ui.home.trust_2_title') }}</strong>
                    <span>{{ __('ui.home.trust_2_body') }}</span>
                </div>
            </div>
            <div class="trust-item">
                <i class="bi bi-translate"></i>
                <div>
                    <strong>{{ __('ui.home.trust_3_title') }}</strong>
                    <span>{{ __('ui.home.trust_3_body') }}</span>
                </div>
            </div>
            <div class="trust-item">
                <i class="bi bi-lock"></i>
                <div>
                    <strong>{{ __('ui.home.trust_4_title') }}</strong>
                    <span>{{ __('ui.home.trust_4_body') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="landing-section">
    <div class="cta-band">
        <div>
            <h2>{{ __('ui.home.cta_title') }}</h2>
            <p>{{ __('ui.home.cta_body') }}</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('register') }}" class="btn btn-lime btn-lg">{{ __('ui.home.cta_register') }}</a>
            @if (config('dawra.demo_enabled'))
                <form method="POST" action="{{ route('demo.login') }}">
                    @csrf
                    <button type="submit" class="btn btn-dawra-outline btn-lg text-white border-white">{{ __('ui.home.cta_demo') }}</button>
                </form>
            @endif
        </div>
    </div>
</section>

<footer class="landing-footer">
    <div>
        <div class="fw-800 text-ink" style="font-size:1.15rem;">{{ __('ui.app.name') }}.</div>
        <div class="fs-13 text-muted-dawra">{{ __('ui.home.footer_tagline') }}</div>
    </div>

    <div class="foot-links">
        <a href="https://fintech-egypt.com/problem-statement-consumer-facing.php" target="_blank" rel="noopener">{{ __('ui.home.footer_problem') }}</a>
        <a href="https://fintech-egypt.com/FinTech-Egypt-Problem-Statements/" target="_blank" rel="noopener">{{ __('ui.home.footer_source') }}</a>
    </div>
</footer>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
