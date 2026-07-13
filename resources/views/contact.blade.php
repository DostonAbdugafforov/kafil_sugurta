<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aloqa — Kafil Sug'urta</title>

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
            <a href="/contact" class="active">Aloqa</a>
            <a href="/claims" class="btn btn-primary nav-cta">Da'vo topshirish</a>
        </nav>
        <button class="nav-toggle" type="button" aria-label="Menyu">☰</button>
    </div>
</header>

<section class="page-header">
    <div class="container">
        <div class="breadcrumb-row"><a href="/">Bosh sahifa</a> / Aloqa</div>
        <h1>Biz bilan bog'laning</h1>
        <p style="color:#C7D0DE;max-width:560px;">Savolingiz bormi yoki narx hisoblashni xohlaysizmi? Quyidagi shakl orqali yozing yoki qo'ng'iroq qiling.</p>
    </div>
</section>

<section class="block">
    <div class="container grid grid-2" style="align-items:flex-start;gap:40px;">

        <form class="form-panel" id="contact-form" action="{{ route('contact.store') }}" method="POST">
            @csrf
            <h2 style="margin-bottom:24px;">Xabar yuborish</h2>

            @if (session('success'))
                <div style="background:#EAF7EE;border:1px solid #B7E4C7;color:#1E7A3B;padding:16px 18px;border-radius:8px;margin-bottom:22px;font-size:0.92rem;">
                    <i class="fas fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="background:var(--signal-tint2);border:1px solid #F3C6C8;color:var(--signal-dark);padding:16px 18px;border-radius:8px;margin-bottom:22px;font-size:0.92rem;">
                    <strong>Formani tekshiring:</strong>
                    <ul style="margin:8px 0 0;padding-left:20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="field-row">
                <div class="field">
                    <label>Ism</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Ismingiz" required>
                </div>
                <div class="field">
                    <label>Telefon</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+998 __ ___ __ __">
                </div>
            </div>

            <div class="field">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="email@misol.uz" required>
            </div>

            <div class="field">
                <label>Qiziqtirgan xizmat</label>
                <select name="topic">
                    <option value="">Tanlang (ixtiyoriy)</option>
                    <option value="Avtomobil sug'urtasi" @selected(old('topic') === "Avtomobil sug'urtasi")>Avtomobil sug'urtasi</option>
                    <option value="Uy-joy sug'urtasi" @selected(old('topic') === "Uy-joy sug'urtasi")>Uy-joy sug'urtasi</option>
                    <option value="Hayot sug'urtasi" @selected(old('topic') === "Hayot sug'urtasi")>Hayot sug'urtasi</option>
                    <option value="Sog'liqni saqlash" @selected(old('topic') === "Sog'liqni saqlash")>Sog'liqni saqlash</option>
                    <option value="Biznes sug'urtasi" @selected(old('topic') === "Biznes sug'urtasi")>Biznes sug'urtasi</option>
                    <option value="Sayohat sug'urtasi" @selected(old('topic') === "Sayohat sug'urtasi")>Sayohat sug'urtasi</option>
                </select>
            </div>

            <div class="field">
                <label>Xabar</label>
                <textarea rows="6" name="message" placeholder="Xabaringizni yozing..." required>{{ old('message') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Yuborish</button>
        </form>

        <div>
            <div class="info-strip" style="grid-template-columns:1fr;gap:22px;margin-bottom:32px;">
                <div class="info-item reveal">
                    <div class="ii-icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <h4>Qo'ng'iroq markazi</h4>
                        <p>+998 71 200 04 14 — 24/7 ishlaydi</p>
                    </div>
                </div>
                <div class="info-item reveal">
                    <div class="ii-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h4>Email</h4>
                        <p>info@kafil.uz</p>
                    </div>
                </div>
                <div class="info-item reveal">
                    <div class="ii-icon"><i class="fas fa-location-dot"></i></div>
                    <div>
                        <h4>Bosh ofis</h4>
                        <p>Toshkent sh., Mirzo Ulug'bek tumani, Mustaqillik shoh ko'chasi, 59</p>
                    </div>
                </div>
            </div>

            <div class="map-box">
                <iframe
                    src="https://www.google.com/maps?q=Tashkent,Mustaqillik%20shoh%20kuchasi%2059&output=embed"
                    width="100%" height="100%" style="border:0;" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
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