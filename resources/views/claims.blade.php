<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Da'vo topshirish — Kafil Sug'urta</title>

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
        <div class="breadcrumb-row"><a href="/">Bosh sahifa</a> / Da'vo topshirish</div>
        <h1>Da'vo topshirish</h1>
        <p style="color:#C7D0DE;max-width:560px;">Sug'urta hodisasi yuz berdimi? Quyidagi 4 qadamni bajaring — jarayonni imkon qadar soddalashtirdik.</p>
    </div>
</section>

<section class="block tight">
    <div class="container">
        <div class="steps">
            <div class="step reveal">
                <span class="step-num">01</span>
                <h3>Bizga xabar bering</h3>
                <p>Hodisadan so'ng 24 soat ichida qo'ng'iroq markazi yoki quyidagi shakl orqali xabar bering.</p>
            </div>
            <div class="step reveal">
                <span class="step-num">02</span>
                <h3>Hujjatlarni yuklang</h3>
                <p>Polis nusxasi, guvohnoma va hodisa suratlarini shaklga biriktiring.</p>
            </div>
            <div class="step reveal">
                <span class="step-num">03</span>
                <h3>Ekspertiza</h3>
                <p>Mutaxassisimiz zararni baholaydi va natija haqida sizga xabar beradi.</p>
            </div>
            <div class="step reveal">
                <span class="step-num">04</span>
                <h3>To'lovni oling</h3>
                <p>Tasdiqlangan summa 5 ish kuni ichida hisob raqamingizga o'tkaziladi.</p>
            </div>
        </div>
    </div>
</section>

<section class="block bg-steel">
    <div class="container grid grid-2" style="align-items:flex-start;gap:40px;">

        <form class="form-panel" action="{{ route('claims.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(session('success'))
                <div style="background:#1f9d55;color:white;padding:15px;border-radius:8px;margin-bottom:20px;">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background:#dc2626;color:white;padding:15px;border-radius:8px;margin-bottom:20px;">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <h2 style="margin-bottom:24px;">Da'vo arizasi</h2>

            <div class="field-row">
                <div class="field">
                    <label>F.I.Sh.</label>
                    <input type="text" name="full_name" placeholder="Ism Familiya" required>
                </div>
                <div class="field">
                    <label>Telefon raqam</label>
                    <input type="tel" name="phone" placeholder="+998 __ ___ __ __" required>
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label>Polis raqami</label>
                    <input type="text" name="policy_number" placeholder="UZ-2026-00000" required>
                </div>
                <div class="field">
                    <label>Voqea sanasi</label>
                    <input type="date" name="incident_date" required>
                </div>
            </div>

            <div class="field">
                <label>Sug'urta turi</label>
                <select name="insurance_type" required>
                    <option value="">Tanlang</option>
                    <option value="Avtomobil sug'urtasi">Avtomobil sug'urtasi</option>
                    <option value="Uy-joy sug'urtasi">Uy-joy sug'urtasi</option>
                    <option value="Hayot sug'urtasi">Hayot sug'urtasi</option>
                    <option value="Sog'liqni saqlash">Sog'liqni saqlash</option>
                    <option value="Biznes sug'urtasi">Biznes sug'urtasi</option>
                    <option value="Sayohat sug'urtasi">Sayohat sug'urtasi</option>
                </select>
            </div>

            <div class="field">
                <label>Voqea tavsifi</label>
                <textarea rows="5" name="description" placeholder="Nima sodir bo'lganini qisqacha yozing..." required></textarea>
            </div>

            <div class="field">
                <label>Hujjat / rasm biriktirish</label>
                <input type="file" name="attachments[]" multiple>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Arizani yuborish</button>
        </form>

        <div>
            <div class="info-strip" style="grid-template-columns:1fr;gap:22px;">
                <div class="info-item reveal">
                    <div class="ii-icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <h4>Shoshilinch hodisalar uchun</h4>
                        <p>+998 71 200 04 14 — 24/7 ishlaydigan qo'ng'iroq markazi. Ishonch telefoni: +998 94 808 04 14</p>
                    </div>
                </div>
                <div class="info-item reveal">
                    <div class="ii-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <h4>Ko'rib chiqish muddati</h4>
                        <p>Standart da'volar 3–5 ish kuni ichida, murakkab holatlar 10 kungacha.</p>
                    </div>
                </div>
                <div class="info-item reveal">
                    <div class="ii-icon"><i class="fas fa-folder-open"></i></div>
                    <div>
                        <h4>Kerakli hujjatlar</h4>
                        <p>Polis nusxasi, pasport, hodisa haqidagi ma'lumotnoma (agar mavjud bo'lsa).</p>
                    </div>
                </div>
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