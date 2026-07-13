<?php

// resources/data/services.php
// Har bir sug'urta turi uchun to'liq ma'lumot. Kalitlar (slug) services.blade.php
// dagi kartalarning href="/services/{slug}" qismiga mos kelishi kerak.

return [

    'kasko' => [
        'title' => 'KASKO',
        'tagline' => 'Avtomobilingizni YTH, o‘g‘irlik, yong‘in va tabiiy ofatlardan ixtiyoriy sug‘urtalash',
        'icon' => 'fa-car',
        'intro' => "KASKO — avtomobil egalari uchun eng keng qamrovli ixtiyoriy sug‘urta turi. U qonun talab qilmaydi, ammo YTH, o‘g‘irlik, uchinchi shaxslarning noqonuniy harakatlari va tabiiy ofatlar natijasida yetkazilgan zararni to‘liq yoki qisman qoplaydi.\n\nTo‘liq va qisman KASKO variantlari mavjud — avtomobilingiz yoshi, qiymati va ishlatilish tarziga qarab eng mos dastur tanlanadi.",
        'included' => [
            'Yo‘l-transport hodisasi natijasidagi zarar',
            'O‘g‘irlik va talon-taroj',
            'Yong‘in va portlash',
            'Tabiiy ofatlar (do‘l, sel, ko‘chki)',
            'Uchinchi shaxslarning noqonuniy harakatlari',
        ],
        'excluded' => [
            'Tabiiy eskirish va texnik nosozlik',
            'Haydovchi mast holatda bo‘lgan hodisalar',
            'Sug‘urta shartnomasida ko‘rsatilmagan haydovchi aybi bilan',
            'Harbiy harakatlar va ommaviy tartibsizliklar',
        ],
        'documents' => [
            'Pasport yoki shaxsni tasdiqlovchi hujjat',
            'Avtomobil texnik pasporti',
            'Avtomobilni ko‘rikdan o‘tkazish dalolatnomasi',
            'Haydovchilik guvohnomasi (agar cheklangan doira bo‘lsa)',
        ],
        'price_note' => 'Narx avtomobil qiymati, yoshi va tanlangan dastur (to‘liq/qisman)ga qarab individual hisoblanadi.',
        'faqs' => [
            ['q' => 'KASKO OSAGO’dan nimasi bilan farq qiladi?', 'a' => 'OSAGO — uchinchi shaxslar oldidagi majburiy javobgarlik sug‘urtasi, KASKO esa sizning shaxsiy avtomobilingizni ixtiyoriy ravishda himoya qiladi.'],
            ['q' => 'Eski avtomobilga KASKO rasmiylashtirsa bo‘ladimi?', 'a' => 'Ha, biroq ko‘pchilik dasturlarda avtomobil yoshi va holatiga oid cheklovlar bo‘lishi mumkin — mutaxassisimiz aniq shartlarni tushuntiradi.'],
            ['q' => 'To‘lov necha kunda amalga oshiriladi?', 'a' => 'Hujjatlar to‘liq va ekspertiza yakunlangach, odatda bir necha ish kuni ichida to‘lov amalga oshiriladi.'],
        ],
    ],

    'osago' => [
        'title' => 'OSAGO',
        'tagline' => 'Avtotransport egalarining fuqarolik javobgarligini majburiy sug‘urtalash',
        'icon' => 'fa-file-shield',
        'intro' => "OSAGO (TVEJMSQ) — O‘zbekiston qonunchiligiga ko‘ra barcha avtotransport egalari uchun majburiy sug‘urta turi. U sizning aybingiz bilan yuz bergan YTH natijasida uchinchi shaxslarning mol-mulki, hayoti yoki sog‘lig‘iga yetkazilgan zararni qoplaydi.\n\nPolis butun O‘zbekiston hududida amal qiladi va onlayn tarzda bir necha daqiqada rasmiylashtiriladi.",
        'included' => [
            'Uchinchi shaxs avtomobiliga yetkazilgan zarar',
            'Uchinchi shaxs hayoti va sog‘lig‘iga yetkazilgan zarar',
            'Yo‘lovchilarga yetkazilgan zarar',
            'Sud tomonidan belgilangan qo‘shimcha xarajatlar',
        ],
        'excluded' => [
            'Sizning shaxsiy avtomobilingizga yetkazilgan zarar (bunga KASKO kerak)',
            'Qasddan sodir etilgan hodisalar',
            'Musobaqa yoki sinov maqsadida haydash paytidagi hodisalar',
            'Polis amal qilish muddati tugagandan keyingi hodisalar',
        ],
        'documents' => [
            'Pasport yoki shaxsni tasdiqlovchi hujjat',
            'Avtomobil texnik pasporti',
            'Haydovchilik guvohnomasi',
        ],
        'price_note' => 'Narx avtomobil turi, dvigatel hajmi va haydovchilar soniga qarab belgilangan tarif bo‘yicha hisoblanadi.',
        'faqs' => [
            ['q' => 'OSAGO bo‘yicha qoplama qancha?', 'a' => 'Amaldagi shartlarga ko‘ra mol-mulkka yetkazilgan zarar uchun 28 000 000 so‘mgacha, hayot yoki sog‘liqqa yetkazilgan zarar uchun 52 000 000 so‘mgacha tovon to‘lanadi.'],
            ['q' => 'OSAGO’siz haydash mumkinmi?', 'a' => 'Yo‘q, amaldagi qonunchilikka ko‘ra OSAGO polisisiz avtomobil haydash taqiqlanadi va javobgarlikka sabab bo‘ladi.'],
            ['q' => 'Polisni onlayn rasmiylashtirish mumkinmi?', 'a' => 'Ha, elektron polis (E-POLICY) tizimi orqali bir necha daqiqada onlayn rasmiylashtirish mumkin.'],
        ],
    ],

    'mulk' => [
        'title' => 'Mol-mulk sug‘urtasi',
        'tagline' => 'Uy-joy, ofis va yuk tashish jarayonidagi mol-mulkni xavflardan himoya qiling',
        'icon' => 'fa-house-chimney',
        'intro' => "Mol-mulk sug‘urtasi — uy, kvartira, ofis binosi va ulardagi jihozlarni yong‘in, suv toshqini, o‘g‘irlik va boshqa kutilmagan xavflardan himoya qiladi. Jismoniy shaxslar uchun ham, tadbirkorlar uchun ham moslashtirilgan dasturlar mavjud.",
        'included' => [
            'Yong‘in va portlash',
            'Suv toshqini va kommunal avariya',
            'Tabiiy ofatlar (zilzila, do‘l, kuchli shamol)',
            'O‘g‘irlik va qaroqchilik',
            'Uchinchi shaxslar oldidagi javobgarlik',
        ],
        'excluded' => [
            'Bino konstruksiyasining tabiiy eskirishi',
            'Mulk egasining o‘zi tomonidan qasddan yetkazilgan zarar',
            'Sug‘urta shartnomasida qayd etilmagan qo‘shimcha inshootlar',
        ],
        'documents' => [
            'Mulkka bo‘lgan huquqni tasdiqlovchi hujjat',
            'Pasport yoki shaxsni tasdiqlovchi hujjat',
            'Mulk qiymatini tasdiqlovchi baholash hujjati (talab etilsa)',
        ],
        'price_note' => 'Narx mulk qiymati, joylashuvi va tanlangan qoplama darajasiga qarab hisoblanadi.',
        'faqs' => [
            ['q' => 'Ijaraga berilgan mulkni sug‘urtalash mumkinmi?', 'a' => 'Ha, ijaraga berilgan mulk ham sug‘urta qilinishi mumkin, shartnomada ijarachi va mulk egasining javobgarligi alohida ko‘rsatiladi.'],
            ['q' => 'Ichki jihozlar ham qoplanadimi?', 'a' => 'Ha, mebel, maishiy texnika va boshqa ichki jihozlar alohida band sifatida qamrovga kiritilishi mumkin.'],
        ],
    ],

    'javobgarlik' => [
        'title' => 'Fuqarolik javobgarligi',
        'tagline' => 'Uchinchi shaxslar oldidagi moliyaviy javobgarlikni sug‘urta bilan qoplang',
        'icon' => 'fa-scale-balanced',
        'intro' => "Fuqarolik javobgarligi sug‘urtasi — sizning harakatlaringiz yoki faoliyatingiz natijasida uchinchi shaxslarga yetkazilgan zarar uchun javobgarlikni qoplaydi. Bu jismoniy shaxslar, tadbirkorlar va korxonalar uchun keng qo‘llaniladigan himoya turi.",
        'included' => [
            'Uchinchi shaxs mol-mulkiga yetkazilgan zarar',
            'Uchinchi shaxs hayoti va sog‘lig‘iga yetkazilgan zarar',
            'Sud xarajatlari va advokatlik xizmati qoplamasi',
            'Ekspertiza va baholash xarajatlari',
        ],
        'excluded' => [
            'Qasddan sodir etilgan huquqbuzarliklar',
            'Shartnomaviy javobgarlikdan tashqari majburiyatlar',
            'Jarima va ma’muriy sanksiyalar',
        ],
        'documents' => [
            'Pasport yoki yuridik shaxs guvohnomasi',
            'Faoliyat litsenziyasi (agar tadbirkorlik faoliyati bo‘lsa)',
        ],
        'price_note' => 'Narx faoliyat turi va tanlangan javobgarlik limitiga qarab individual belgilanadi.',
        'faqs' => [
            ['q' => 'Bu sug‘urta kimlar uchun zarur?', 'a' => 'Ayniqsa xizmat ko‘rsatish, qurilish va ishlab chiqarish sohasidagi tadbirkorlar uchun tavsiya etiladi, biroq jismoniy shaxslar ham foydalanishi mumkin.'],
            ['q' => 'Javobgarlik limiti nima?', 'a' => 'Bu — sug‘urta kompaniyasi to‘lay oladigan maksimal summa. Limit qancha yuqori bo‘lsa, himoya shuncha kengroq bo‘ladi.'],
        ],
    ],

    'ish-beruvchi' => [
        'title' => 'Ish beruvchi javobgarligi',
        'tagline' => 'Xodim mehnat vazifasini bajarish jarayonida baxtsiz hodisadan himoyalanadi',
        'icon' => 'fa-user-shield',
        'intro' => "Ish beruvchining fuqarolik javobgarligi majburiy sug‘urtasi — xodim mehnat vazifasini bajarish paytida baxtsiz hodisa yuz berib, sog‘lig‘i yoki hayotiga zarar yetkazilgan taqdirda, ish beruvchining moliyaviy javobgarligini qoplaydi. Ko‘pgina faoliyat turlari uchun bu sug‘urta qonun bo‘yicha majburiydir.",
        'included' => [
            'Ishlab chiqarish jarohati natijasidagi davolash xarajatlari',
            'Vaqtinchalik mehnat qobiliyatini yo‘qotish davridagi kompensatsiya',
            'Nogironlik yuzaga kelgan taqdirdagi to‘lov',
            'Halokat holatida oila a’zolariga tovon',
        ],
        'excluded' => [
            'Xodimning o‘zi mast holatda bo‘lgan hodisalar',
            'Mehnat vazifasidan tashqari yuz bergan hodisalar',
            'Xavfsizlik qoidalarini qasddan buzish natijasidagi hodisalar',
        ],
        'documents' => [
            'Korxona ro‘yxatdan o‘tganligi haqidagi guvohnoma',
            'Xodimlar ro‘yxati va shtat jadvali',
            'Mehnat sharoitlari bo‘yicha ma’lumotnoma',
        ],
        'price_note' => 'Narx xodimlar soni, faoliyat sohasi va mehnat sharoitlari xavflilik darajasiga qarab hisoblanadi.',
        'faqs' => [
            ['q' => 'Bu sug‘urta barcha korxonalar uchun majburiymi?', 'a' => 'Zararli yoki xavfli ishlab chiqarish sharoitlariga ega korxonalar uchun qonun bo‘yicha majburiy hisoblanadi.'],
            ['q' => 'Sug‘urta summasi qanday belgilanadi?', 'a' => 'Xodimlar soni, lavozimi va ish sharoitining xavflilik darajasiga qarab individual tarzda hisoblanadi.'],
        ],
    ],

    'notarial' => [
        'title' => 'Professional javobgarlik',
        'tagline' => 'Notarial va boshqa professional faoliyatdagi xato yoki e’tiborsizliklardan himoya',
        'icon' => 'fa-stamp',
        'intro' => "Professional javobgarlik sug‘urtasi — notarius, auditor, baholovchi va boshqa litsenziyalangan mutaxassislarning kasbiy faoliyati jarayonida yo‘l qo‘yilishi mumkin bo‘lgan xato yoki e’tiborsizlik natijasida mijozga yetkazilgan zararni qoplaydi.",
        'included' => [
            'Professional xato natijasidagi moliyaviy zarar',
            'Hujjatlarni rasmiylashtirishdagi e’tiborsizlik',
            'Mijozga yetkazilgan to‘g‘ridan-to‘g‘ri zarar',
            'Sud jarayoni xarajatlari',
        ],
        'excluded' => [
            'Qasddan yoki noqonuniy harakat natijasidagi zarar',
            'Litsenziyasiz amalga oshirilgan faoliyat',
            'Jinoiy javobgarlikka olib keluvchi holatlar',
        ],
        'documents' => [
            'Faoliyat litsenziyasi',
            'Pasport yoki shaxsni tasdiqlovchi hujjat',
            'Faoliyat yuritish joyi haqidagi ma’lumot',
        ],
        'price_note' => 'Narx faoliyat turi, tajriba va tanlangan javobgarlik limitiga qarab belgilanadi.',
        'faqs' => [
            ['q' => 'Bu sug‘urta faqat notariuslar uchunmi?', 'a' => 'Yo‘q, auditor, baholovchi va boshqa litsenziyalangan mutaxassislar ham ushbu sug‘urtadan foydalanishi mumkin.'],
        ],
    ],

    'tender' => [
        'title' => 'Tender ijrosi sug‘urtasi',
        'tagline' => 'Qurilish tenderlarida ishtirok etuvchilar uchun kompleks moliyaviy himoya',
        'icon' => 'fa-briefcase',
        'intro' => "Tender ijrosi sug‘urtasi — davlat xaridlari yoki qurilish tenderlarida g‘olib bo‘lgan pudratchining shartnoma majburiyatlarini bajarmasligi natijasida buyurtmachiga yetkazilishi mumkin bo‘lgan zararni qoplaydi. Bu tender ishtirokchilari uchun ishonchlilik kafolati hisoblanadi.",
        'included' => [
            'Shartnoma muddatini buzish natijasidagi zarar',
            'Ishlarning sifatsiz bajarilishi natijasidagi zarar',
            'Shartnomadan bosh tortish holatlari',
            'Buyurtmachi xarajatlarini qoplash',
        ],
        'excluded' => [
            'Buyurtmachining o‘z aybi bilan yuzaga kelgan kechikish',
            'Force-major holatlar (agar shartnomada alohida kelishilmagan bo‘lsa)',
        ],
        'documents' => [
            'Tender hujjatlari va shartnoma nusxasi',
            'Yuridik shaxs guvohnomasi',
            'Moliyaviy holat haqidagi ma’lumotnoma',
        ],
        'price_note' => 'Narx shartnoma summasi va loyiha muddatiga qarab individual hisoblanadi.',
        'faqs' => [
            ['q' => 'Bu sug‘urta kimga foydali?', 'a' => 'Ham pudratchi, ham buyurtmachi uchun — pudratchi ishonchlilikni tasdiqlaydi, buyurtmachi esa risklardan himoyalanadi.'],
        ],
    ],

    'yuk' => [
        'title' => 'Yo‘ldagi mol-mulk sug‘urtasi',
        'tagline' => 'Yuklaringizni tashish jarayonidagi kutilmagan xavflardan sug‘urtalang',
        'icon' => 'fa-truck',
        'intro' => "Yuk tashish sug‘urtasi — yuklarni avtomobil, temir yo‘l, dengiz yoki havo transportida tashish jarayonida yuzaga kelishi mumkin bo‘lgan yo‘qotish yoki shikastlanishlardan himoya qiladi. Ichki va xalqaro tashishlar uchun mos dasturlar mavjud.",
        'included' => [
            'Yong‘in va portlash',
            'Yuk ortish-tushirish jarayonidagi zarar',
            'Tabiiy ofatlar',
            'O‘g‘irlik va qaroqchilik',
            'Transport vositasi avariyasi natijasidagi zarar',
        ],
        'excluded' => [
            'Yukning noto‘g‘ri qadoqlanishi natijasidagi zarar',
            'Tabiiy xususiyatlardan kelib chiqqan buzilish (masalan chirish)',
            'Tashuvchining qasddan qilgan harakati',
        ],
        'documents' => [
            'Yuk hujjatlari (invoys, TTN va h.k.)',
            'Tashish shartnomasi',
            'Yuk qiymatini tasdiqlovchi hujjat',
        ],
        'price_note' => 'Narx yuk qiymati, tashish masofasi va transport turiga qarab hisoblanadi.',
        'faqs' => [
            ['q' => 'Xalqaro tashishlar ham sug‘urtalanadimi?', 'a' => 'Ha, ichki va xalqaro yuk tashish uchun alohida shartlar bilan sug‘urta dasturlari mavjud.'],
        ],
    ],

];