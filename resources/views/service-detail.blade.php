<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $service['title'] }} — Kafil Sug'urta</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('template/css/insurance-theme.css') }}" rel="stylesheet">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="/" class="brand">
            <span class="brand-logo-badge"><img src="https://kafil.uz/public/assets/foto/logo.svg" alt="Kafil Sug'urta" class="brand-logo"></span>
            <div class="brand-text">
                <div class="brand-name">KAFIL <span>SUG'URTA</span></div>
                <div class="brand-tag">Har ehtimolga qarshi</div>
            </div>
        </a>
        <nav class="main-nav">
            <a href="/">Bosh sahifa</a>
            <a href="/services" class="active">Sug'urta turlari</a>
            <a href="/about">Biz haqimizda</a>
            <a href="/news">Yangiliklar</a>
            <a href="/faq">Savol-javob</a>
            <a href="/contact">Aloqa</a>
            <a href="/claims" class="btn btn-primary nav-cta">Da'vo topshirish</a>
        </nav>
        <button class="nav-toggle" type="button" aria-label="Menyu">☰</button>
    </div>
</header>

<section class="page-header">
    <div class="container">
        <div class="breadcrumb-row">
            <a href="/">Bosh sahifa</a> / <a href="/services">Sug'urta turlari</a> / {{ $service['title'] }}
        </div>
        <div class="detail-hero-icon"><i class="fas {{ $service['icon'] }}"></i></div>
        <h1>{{ $service['title'] }}</h1>
        <p style="color:#C7D0DE;max-width:640px;">{{ $service['tagline'] }}</p>
    </div>
</section>

<section class="block">
    <div class="container grid grid-2" style="gap:56px;align-items:flex-start;grid-template-columns:2fr 1fr;">

        <div>
            <div class="eyebrow">Umumiy ma'lumot</div>
            <h2 style="margin-bottom:20px;">{{ $service['title'] }} haqida</h2>
            @foreach (explode("\n\n", $service['intro']) as $paragraph)
                <p style="color:var(--text-soft);">{{ $paragraph }}</p>
            @endforeach

            <div class="ikat-divider" style="margin:40px 0;"></div>

            <div class="eyebrow">Qamrov</div>
            <h2 style="margin-bottom:24px;">Nima qoplanadi, nima qoplanmaydi</h2>
            <div class="coverage-grid">
                <div class="coverage-col included">
                    <h3><span class="badge-dot"><i class="fas fa-check"></i></span> Qoplanadi</h3>
                    <ul>
                        @foreach ($service['included'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="coverage-col excluded">
                    <h3><span class="badge-dot"><i class="fas fa-xmark"></i></span> Qoplanmaydi</h3>
                    <ul>
                        @foreach ($service['excluded'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="ikat-divider" style="margin:40px 0;"></div>

            <div class="eyebrow">Hujjatlar</div>
            <h2 style="margin-bottom:20px;">Kerakli hujjatlar</h2>
            <ol class="doc-list">
                @foreach ($service['documents'] as $doc)
                    <li>{{ $doc }}</li>
                @endforeach
            </ol>

            @if (!empty($service['faqs']))
                <div class="ikat-divider" style="margin:40px 0;"></div>
                <div class="eyebrow">Savol-javob</div>
                <h2 style="margin-bottom:20px;">{{ $service['title'] }} bo'yicha ko'p so'raladigan savollar</h2>
                @foreach ($service['faqs'] as $i => $faq)
                    <div class="faq-item">
                        <button class="faq-q" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="sfaq-{{ $i }}">
                            <span>{{ $faq['q'] }}</span><span class="plus">+</span>
                        </button>
                        <div class="faq-a" id="sfaq-{{ $i }}" @if ($i === 0) style="max-height:200px;" @endif>
                            <div class="faq-a-inner">{{ $faq['a'] }}</div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="detail-sidebar">
            <div class="card" style="margin-bottom:24px;">
                <h4>Narx haqida</h4>
                <p style="color:var(--text-soft);font-size:0.9rem;margin-bottom:20px;">{{ $service['price_note'] }}</p>
                <a href="/contact" class="btn btn-primary btn-block">Narxni hisoblash</a>
            </div>

            <div class="card" style="margin-bottom:24px;">
                <h4>Sug'urta hodisasi yuz berdimi?</h4>
                <p style="color:var(--text-soft);font-size:0.9rem;margin-bottom:20px;">Da'vo topshirish uchun quyidagi tugmani bosing.</p>
                <a href="/claims" class="btn btn-outline-dark btn-block">Da'vo topshirish</a>
            </div>

            <div class="card">
                <h4>Boshqa sug'urta turlari</h4>
                <ul class="related-list">
                    @foreach ($allServices as $key => $s)
                        @if ($key !== $slug)
                            <li><a href="/services/{{ $key }}">{{ $s['title'] }} <i class="fas fa-arrow-right"></i></a></li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>

    </div>
</section>

<section class="block bg-steel">
    <div class="container">
        <div class="cta-banner" style="background:var(--ink);">
            <div>
                <h2 style="color:#fff;">Savolingiz bormi?</h2>
                <p style="color:#C7D0DE;">Mutaxassisimiz {{ $service['title'] }} bo'yicha barcha savollaringizga bepul javob beradi.</p>
            </div>
            <a href="/contact" class="btn btn-primary">Biz bilan bog'lanish</a>
        </div>
    </div>
</section>

<footer class="site-footer">
    <div class="container footer-top">
        <div>
            <div class="brand" style="margin-bottom:16px;">
                <span class="brand-logo-badge"><img src="https://kafil.uz/public/assets/foto/logo.svg" alt="Kafil Sug'urta" class="brand-logo"></span>
                <div class="brand-text"><div class="brand-name">KAFIL <span>SUG'URTA</span></div><div class="brand-tag">Har ehtimolga qarshi</div></div>
            </div>
            <p style="max-width:280px;font-size:0.9rem;">Kafil Sug'urta — fuqarolar va tadbirkorlarni turli xavflardan himoya qiluvchi litsenziyalangan sug'urta kompaniyasi.</p>
            <div class="social-row">
                <a href="https://t.me/kafiluz" target="_blank" rel="noopener"><i class="fab fa-telegram-plane"></i></a>
                <a href="https://www.facebook.com/KAFILSUGURTAUZ" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                <a href="https://instagram.com/kafil_sugurta.uz" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
                <a href="https://www.youtube.com/@KAFILSUGURTA" target="_blank" rel="noopener"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
        <div>
            <h4>Sahifalar</h4>
            <ul>
                <li><a href="/about">Biz haqimizda</a></li>
                <li><a href="/services">Sug'urta turlari</a></li>
                <li><a href="/news">Yangiliklar</a></li>
                <li><a href="/claims">Da'vo topshirish</a></li>
                <li><a href="/team">Jamoa</a></li>
                <li><a href="/faq">Savol-javob</a></li>
            </ul>
        </div>
        <div>
            <h4>Sug'urta turlari</h4>
            <ul>
                <li><a href="/services/osago">OSAGO</a></li>
                <li><a href="/services/kasko">KASKO</a></li>
                <li><a href="/services/mulk">Mol-mulk sug'urtasi</a></li>
                <li><a href="/services/javobgarlik">Fuqarolik javobgarligi</a></li>
            </ul>
        </div>
        <div>
            <h4>Aloqa</h4>
            <ul>
                <li>+998 71 200 04 14</li>
                <li>info@kafil.uz</li>
                <li>Toshkent sh., Mustaqillik shoh ko'chasi, 59</li>
            </ul>
        </div>
    </div>
    <div class="ikat-divider on-dark"></div>
    <div class="container footer-bottom">
        <div>© 2026 "KAFIL SUG'URTA" AJ. Barcha huquqlar himoyalangan.</div>
        <div><a href="#">Maxfiylik siyosati</a> &nbsp;·&nbsp; <a href="#">Foydalanish shartlari</a></div>
    </div>
</footer>

<button class="back-to-top" aria-label="Yuqoriga qaytish"><i class="fas fa-arrow-up"></i></button>

<script src="{{ asset('template/js/insurance-theme.js') }}"></script>
</body>
</html>