<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jamoamiz — Kafil Sug'urta</title>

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
        <div class="breadcrumb-row"><a href="/">Bosh sahifa</a> / Jamoa</div>
        <h1>Jamoamiz bilan tanishing</h1>
        <p style="color:#C7D0DE;max-width:560px;">Har bir yo'nalish bo'yicha tajribali mutaxassislarimiz sizga yordam berishga tayyor.</p>
    </div>
</section>

<section class="block">
    <div class="container">
        <div class="grid grid-4">
            @forelse ($members as $m)
                <div class="team-card card reveal">
                    @if ($m->photo)
                        <img src="{{ $m->photo }}" alt="{{ $m->name }}" class="avatar" style="object-fit:cover;">
                    @else
                        <div class="avatar">{{ $m->initials }}</div>
                    @endif
                    <h3>{{ $m->name }}</h3>
                    <div class="team-role">{{ $m->role }}</div>
                    <div class="team-contact">
                        <div><i class="fas fa-envelope"></i> {{ $m->email }}</div>
                    </div>
                </div>
            @empty
                <p style="color:var(--text-soft);">Hozircha jamoa a'zolari qo'shilmagan.</p>
            @endforelse
        </div>
</section>

<section class="block bg-steel">
    <div class="container">
        <div class="cta-banner" style="background:var(--ink);">
            <div>
                <h2 style="color:#fff;">Jamoamizga qo'shilmoqchimisiz?</h2>
                <p style="color:#C7D0DE;">Doimiy ravishda iqtidorli mutaxassislarni ishga taklif qilamiz.</p>
            </div>
            <a href="/karyera" class="btn btn-primary">Rezyume yuborish</a>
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
                <li><a href="/services">OSAGO</a></li>
                <li><a href="/services">KASKO</a></li>
                <li><a href="/services">Mol-mulk sug'urtasi</a></li>
                <li><a href="/services">Fuqarolik javobgarligi</a></li>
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