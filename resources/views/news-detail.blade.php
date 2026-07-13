<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item->title }} — Kafil Sug'urta</title>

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
            <a href="/services">Sug'urta turlari</a>
            <a href="/about">Biz haqimizda</a>
            <a href="/news" class="active">Yangiliklar</a>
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
            <a href="/">Bosh sahifa</a> / <a href="/news">Yangiliklar</a> / {{ $item->title }}
        </div>
        <div class="detail-hero-icon"><i class="fas {{ $item->icon }}"></i></div>
        <div class="news-date" style="color:#FF9DA3;margin-bottom:10px;">{{ $item->published_at->format('d.m.Y') }}</div>
        <h1 style="max-width:760px;">{{ $item->title }}</h1>
    </div>
</section>

<div class="container" style="margin-top:-1px;">
    <img src="{{ $item->image }}" alt="{{ $item->title }}"
         style="width:100%;height:340px;object-fit:cover;border-radius:12px;margin-top:32px;" loading="lazy">
</div>

<section class="block">
    <div class="container grid grid-2" style="gap:56px;align-items:flex-start;grid-template-columns:2fr 1fr;">

        <article>
            @if(is_array($item->body))
                @foreach ($item->body as $paragraph)
                    <p style="color:var(--text-soft);">{{ $paragraph }}</p>
                @endforeach
            @else
                <p style="color:var(--text-soft);">{{ $item->body }}</p>
            @endif

            <div class="ikat-divider" style="margin:40px 0;"></div>

            <a href="/news" class="btn btn-outline-dark"><i class="fas fa-arrow-left"></i> Barcha yangiliklar</a>
        </article>

        <div class="detail-sidebar">
            <div class="card" style="margin-bottom:24px;">
                <h4>Sug'urta hodisasi yuz berdimi?</h4>
                <p style="color:var(--text-soft);font-size:0.9rem;margin-bottom:20px;">Da'vo topshirish uchun quyidagi tugmani bosing.</p>
                <a href="/claims" class="btn btn-primary btn-block">Da'vo topshirish</a>
            </div>

            <div class="card">
                <h4>So'nggi yangiliklar</h4>
                <ul class="related-list">
                    @foreach ($related as $n)
                        <li><a href="{{ route('news.show', $n) }}">{{ $n->title }} <i class="fas fa-arrow-right"></i></a></li>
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
                <h2 style="color:#fff;">Yangiliklardan xabardor bo'ling</h2>
                <p style="color:#C7D0DE;">Telegram kanalimizga obuna bo'ling va birinchilardan bo'lib xabardor bo'ling.</p>
            </div>
            <a href="https://t.me/kafiluz" target="_blank" rel="noopener" class="btn btn-primary">Telegram kanal</a>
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
            <p style="max-width:280px;font-size:0.9rem;">2004-yildan buyon O'zbekistonda 100 dan ortiq sug'urta turi bo'yicha xizmat ko'rsatib kelayotgan ishonchli hamkoringiz.</p>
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
                <li><a href="/claims">Da'vo topshirish</a></li>
                <li><a href="/team">Jamoa</a></li>
                <li><a href="/faq">Savol-javob</a></li>
            </ul>
        </div>
        <div>
            <h4>Sug'urta turlari</h4>
            <ul>
                <li><a href="/services/osago">TVEJMSQ (OSAGO)</a></li>
                <li><a href="/services/kasko">KASKO</a></li>
                <li><a href="/services/mulk">Mulk sug'urtasi</a></li>
                <li><a href="/services">Sayohat sug'urtasi</a></li>
            </ul>
        </div>
        <div>
            <h4>Aloqa</h4>
            <ul>
                <li>24/7: +998 71 200 04 14</li>
                <li>info@kafil.uz</li>
                <li>Toshkent sh., Mustaqillik shoh ko'chasi, 59</li>
            </ul>
        </div>
    </div>
    <div class="ikat-divider on-dark"></div>
    <div class="container footer-bottom">
        <div>© 2026 "KAFIL-SUG'URTA" AJ. Barcha huquqlar himoyalangan. Litsenziya SF-00038.</div>
        <div><a href="#">Maxfiylik siyosati</a> &nbsp;·&nbsp; <a href="#">Foydalanish shartlari</a></div>
    </div>
</footer>

<button class="back-to-top" aria-label="Yuqoriga qaytish"><i class="fas fa-arrow-up"></i></button>

<script src="{{ asset('template/js/insurance-theme.js') }}"></script>
</body>
</html>