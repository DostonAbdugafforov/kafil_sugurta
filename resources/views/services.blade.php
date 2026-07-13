<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sug'urta turlari — Kafil Sug'urta</title>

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
        <div class="breadcrumb-row"><a href="/">Bosh sahifa</a> / Sug'urta turlari</div>
        <h1>Sug'urta turlari</h1>
        <p style="color:#C7D0DE;max-width:560px;">Har bir ehtiyoj uchun aniq, tushunarli shartlarga ega reja. O'zingizga mosini tanlang yoki mutaxassisimiz bilan maslahatlashing.</p>
    </div>
</section>

<section class="block">
    <div class="container">
        <div class="grid grid-4">

            <div id="kasko" class="plan-card card reveal featured">
                <div class="ribbon">Ommabop</div>
                <div class="card-icon"><i class="fas fa-car"></i></div>
                <h3>KASKO</h3>
                <p>Avtomobilingizni YTH, o'g'irlik, yong'in va tabiiy ofatlardan ixtiyoriy sug'urtalash.</p>
                <ul>
                    <li>To'liq va qisman KASKO</li>
                    <li>Yo'l-transport hodisasi</li>
                    <li>O'g'irlik va uchinchi shaxs harakati</li>
                    <li>Tabiiy ofatlar</li>
                </ul>
                <a href="/services/kasko" class="btn btn-primary btn-block">Batafsil</a>
            </div>

            <div id="osago" class="plan-card card reveal">
                <div class="card-icon"><i class="fas fa-file-shield"></i></div>
                <h3>OSAGO</h3>
                <p>Avtotransport egalarining fuqarolik javobgarligini majburiy sug'urtalash.</p>
                <ul>
                    <li>Qonun bo'yicha majburiy</li>
                    <li>Uchinchi shaxs zararini qoplash</li>
                    <li>Butun O'zbekiston hududida amal qiladi</li>
                    <li>Tezkor rasmiylashtirish</li>
                </ul>
                <a href="/services/osago" class="btn btn-outline-dark btn-block">Batafsil</a>
            </div>

            <div id="mulk" class="plan-card card reveal">
                <div class="card-icon"><i class="fas fa-house-chimney"></i></div>
                <h3>Mol-mulk sug'urtasi</h3>
                <p>Uy-joy, ofis va yuk tashish jarayonidagi mol-mulkni xavflardan himoya qiling.</p>
                <ul>
                    <li>Yong'in va portlash</li>
                    <li>Tabiiy ofatlar</li>
                    <li>O'g'irlik va qaroqchilik</li>
                    <li>Yuk ortish-tushirish zarari</li>
                </ul>
                <a href="/services/mulk" class="btn btn-outline-dark btn-block">Batafsil</a>
            </div>

            <div id="javobgarlik" class="plan-card card reveal">
                <div class="card-icon"><i class="fas fa-scale-balanced"></i></div>
                <h3>Fuqarolik javobgarligi</h3>
                <p>Uchinchi shaxslar oldidagi moliyaviy javobgarlikni sug'urta bilan qoplang.</p>
                <ul>
                    <li>Uchinchi shaxs mulkiga zarar</li>
                    <li>Hayot va sog'liqqa zarar</li>
                    <li>Sud xarajatlari qoplamasi</li>
                    <li>Keng qamrovli shartnoma</li>
                </ul>
                <a href="/services/javobgarlik" class="btn btn-outline-dark btn-block">Batafsil</a>
            </div>

            <div id="ish-beruvchi" class="plan-card card reveal">
                <div class="card-icon"><i class="fas fa-user-shield"></i></div>
                <h3>Ish beruvchi javobgarligi</h3>
                <p>Xodim mehnat vazifasini bajarish jarayonida baxtsiz hodisadan himoyalanadi.</p>
                <ul>
                    <li>Majburiy sug'urta turi</li>
                    <li>Baxtsiz hodisa qoplamasi</li>
                    <li>Xodimlar uchun kafolat</li>
                    <li>Ish beruvchi manfaatini himoya</li>
                </ul>
                <a href="/services/ish-beruvchi" class="btn btn-outline-dark btn-block">Batafsil</a>
            </div>

            <div id="notarial" class="plan-card card reveal">
                <div class="card-icon"><i class="fas fa-stamp"></i></div>
                <h3>Professional javobgarlik</h3>
                <p>Notarial va boshqa professional faoliyatdagi xato yoki e'tiborsizliklardan himoya.</p>
                <ul>
                    <li>Professional xatolar qoplamasi</li>
                    <li>Mijozlarga yetkazilgan zarar</li>
                    <li>Moliyaviy yo'qotishlardan himoya</li>
                    <li>Obro' va ishonchni saqlash</li>
                </ul>
                <a href="/services/notarial" class="btn btn-outline-dark btn-block">Batafsil</a>
            </div>

            <div id="tender" class="plan-card card reveal">
                <div class="card-icon"><i class="fas fa-briefcase"></i></div>
                <h3>Tender ijrosi sug'urtasi</h3>
                <p>Qurilish tenderlarida ishtirok etuvchilar uchun kompleks moliyaviy himoya.</p>
                <ul>
                    <li>Tenderdagi xavflardan himoya</li>
                    <li>Shartnoma bekor bo'lish holati</li>
                    <li>Uchinchi tomon zarari qoplamasi</li>
                    <li>Pudratchi va buyurtmachi uchun</li>
                </ul>
                <a href="/services/tender" class="btn btn-outline-dark btn-block">Batafsil</a>
            </div>

            <div id="yuk" class="plan-card card reveal">
                <div class="card-icon"><i class="fas fa-truck"></i></div>
                <h3>Yo'ldagi mol-mulk sug'urtasi</h3>
                <p>Yuklaringizni tashish jarayonidagi kutilmagan xavflardan sug'urtalang.</p>
                <ul>
                    <li>Yong'in va portlash</li>
                    <li>Yuk ortish-tushirish zarari</li>
                    <li>Tabiiy ofatlar</li>
                    <li>O'g'irlik va qaroqchilik</li>
                </ul>
                <a href="/services/yuk" class="btn btn-outline-dark btn-block">Batafsil</a>
            </div>

        </div>
    </div>
</section>

<section class="block bg-steel">
    <div class="container">
        <div class="cta-banner" style="background:var(--ink);">
            <div>
                <h2 style="color:#fff;">Qaysi reja mos kelishini bilmayapsizmi?</h2>
                <p style="color:#C7D0DE;">Mutaxassisimiz 5 daqiqada eng maqbul variantni tanlab beradi — bepul va majburiyatsiz.</p>
            </div>
            <a href="/contact" class="btn btn-primary">Bepul maslahat olish</a>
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