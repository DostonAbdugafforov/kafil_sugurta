<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'slug' => 'yth-zarar-qoplandi',
                'title' => "YTH natijasida yetkazilgan zarar to'liq qoplandi",
                'icon' => 'fa-car-burst',
                'image' => 'https://images.unsplash.com/photo-1713623311317-d3c43a4be4cf?auto=format&fit=crop&w=1200&h=480&q=70',
                'excerpt' => "Yana bir mijozimizning avtomobiliga yetkazilgan zarar qisqa muddatda baholanib, to'lov hisob raqamiga o'tkazildi.",
                'body' => [
                    "Yaqinda mijozlarimizdan biri yo'l-transport hodisasi natijasida avtomobiliga yetkazilgan zarar bo'yicha kompaniyamizga murojaat qildi. Hujjatlar to'liq taqdim etilgach, mutaxassislarimiz zararni qisqa muddat ichida baholab, tasdiqlangan summani mijozning hisob raqamiga o'tkazdi.",
                    "Bu — kompaniyamizning tezkor to'lov tamoyiliga yana bir misol. Hujjatlar to'liq va aniq bo'lgan taqdirda, ko'plab holatlarda to'lov bir necha ish kuni ichida amalga oshiriladi.",
                    "Agar sizda ham shunga o'xshash hodisa yuz bergan bo'lsa, Da'vo topshirish sahifasi orqali ariza qoldirishingiz yoki 24/7 aloqa markazimizga qo'ng'iroq qilishingiz mumkin.",
                ],
                'published_at' => '2026-03-04',
            ],
            [
                'slug' => 'kasko-green-yangilandi',
                'title' => "KASKO-GREEN dasturi shartlari yangilandi",
                'icon' => 'fa-car-side',
                'image' => 'https://images.unsplash.com/photo-1639302610362-4c86747e8680?auto=format&fit=crop&w=1200&h=480&q=70',
                'excerpt' => "Elektr va gibrid avtomobil egalari uchun mo'ljallangan KASKO-GREEN dasturiga qo'shimcha qulayliklar kiritildi.",
                'body' => [
                    "Elektr va gibrid avtomobillar sonining ortishi bilan bog'liq holda, KASKO-GREEN dasturimiz shartlarini yangiladik. Endi dastur nafaqat kuzov va dvigatelni, balki batareya blokini ham kengroq qamrov bilan himoya qiladi.",
                    "Yangilangan dasturga quyidagilar kiritildi: batareya bloki uchun kengaytirilgan qoplama, elektromobil uchun maxsus servis markazlari tarmog'i va zaryadlash stansiyasida yuz bergan hodisalar uchun alohida band.",
                    "KASKO-GREEN dasturi haqida batafsil ma'lumot olish uchun Sug'urta turlari sahifasidagi KASKO bo'limiga tashrif buyuring yoki mutaxassislarimiz bilan bog'laning.",
                ],
                'published_at' => '2026-02-20',
            ],
            [
                'slug' => 'onlayn-ariza-tezlashtirildi',
                'title' => "Onlayn ariza topshirish xizmati tezlashtirildi",
                'icon' => 'fa-laptop',
                'image' => 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=1200&h=480&q=70',
                'excerpt' => "Shaxsiy kabinet orqali sug'urta hodisasi bo'yicha ariza topshirish va holatni kuzatish endi yanada qulay.",
                'body' => [
                    "Mijozlarimiz uchun raqamli xizmatlarni doimiy ravishda takomillashtirib boramiz. Shaxsiy kabinet tizimida ariza topshirish jarayoni endi ancha soddalashtirildi — hujjatlarni yuklash, ariza holatini kuzatish va operator bilan yozishma bir joyda jamlandi.",
                    "Yangi tizim orqali ariza topshirgan mijozlar, hodisa bo'yicha qaror qabul qilingunga qadar bo'lgan har bir bosqichni real vaqt rejimida kuzatib borishlari mumkin.",
                    "Xizmatdan foydalanish uchun shaxsiy kabinetingizga kiring yoki hali ro'yxatdan o'tmagan bo'lsangiz, Da'vo topshirish sahifasidagi ko'rsatmalarga amal qiling.",
                ],
                'published_at' => '2026-02-10',
            ],
            [
                'slug' => 'mulk-qishki-tavsiyalar',
                'title' => "Mulk sug'urtasi bo'yicha qishki tavsiyalar",
                'icon' => 'fa-house-chimney',
                'image' => 'https://images.unsplash.com/photo-1518279997929-eb6e4b3ac738?auto=format&fit=crop&w=1200&h=480&q=70',
                'excerpt' => "Sovuq mavsumda uy-joyni yong'in va muhandislik tizimlari nosozliklaridan qanday himoya qilish haqida maslahatlar.",
                'body' => [
                    "Qish oylarida uy-joy egalari uchun eng ko'p uchraydigan muammolar — isitish tizimidagi nosozliklar, quvurlarning muzlab yorilishi va elektr tarmog'idagi ortiqcha yuklanish natijasida yuzaga keladigan yong'inlardir.",
                    "Tavsiyalarimiz: isitish va elektr tizimlarini mavsum boshlanishidan oldin texnik ko'rikdan o'tkazing, uzoq vaqt uyda bo'lmaydigan bo'lsangiz suv ta'minotini vaqtincha to'xtatib qo'ying, va tutun sensorlarining ishlab turganiga ishonch hosil qiling.",
                    "Mol-mulk sug'urtasi mavjud bo'lsa, yuqoridagi holatlar natijasida yetkazilgan zararning katta qismi qoplanadi. Agar hali polisingiz bo'lmasa, Sug'urta turlari sahifasidagi Mol-mulk sug'urtasi bo'limiga tashrif buyuring.",
                ],
                'published_at' => '2026-01-28',
            ],
            [
                'slug' => 'sayohat-qamrovi-kengaytirildi',
                'title' => "Sayohat sug'urtasi qamrovi kengaytirildi",
                'icon' => 'fa-plane',
                'image' => 'https://images.unsplash.com/photo-1756999600329-99908a13a81a?auto=format&fit=crop&w=1200&h=480&q=70',
                'excerpt' => "Xorijga chiquvchi mijozlar uchun tibbiy yordam xizmatlari ro'yxatiga yangi klinikalar qo'shildi.",
                'body' => [
                    "Sayohat sug'urtasi bo'yicha xorijdagi hamkor tibbiy muassasalar ro'yxatini kengaytirdik. Endi mijozlarimiz Yevropa va Osiyoning bir qator yirik shaharlarida joylashgan qo'shimcha klinikalardan ham xizmat olishlari mumkin.",
                    "Bundan tashqari, dastur qamroviga tish shifokori xizmatlari va sayohat vaqtida yuzaga kelgan surunkali kasallik asoratlari bo'yicha birlamchi yordam ham qo'shildi.",
                    "Xorijga chiqishdan oldin Sug'urta turlari sahifasidagi Sayohat sug'urtasi bo'limi orqali polis rasmiylashtirishni unutmang.",
                ],
                'published_at' => '2026-01-15',
            ],
            [
                'slug' => 'hamkorlik-shartnomalari',
                'title' => "Yangi hamkorlik shartnomalari imzolandi",
                'icon' => 'fa-handshake',
                'image' => 'https://images.unsplash.com/photo-1638262052640-82e94d64664a?auto=format&fit=crop&w=1200&h=480&q=70',
                'excerpt' => "Bir nechta yirik korxona bilan xodimlarni jamoaviy sug'urtalash bo'yicha kelishuvlar imzolandi.",
                'body' => [
                    "Kompaniyamiz bir nechta yirik ishlab chiqarish va xizmat ko'rsatish korxonalari bilan xodimlarni jamoaviy sug'urtalash bo'yicha hamkorlik shartnomalarini imzoladi.",
                    "Ushbu shartnomalar doirasida korxona xodimlari baxtsiz hodisalardan, shuningdek ish beruvchi javobgarligi sug'urtasi orqali qo'shimcha himoya bilan ta'minlanadi.",
                    "Korxonangiz uchun jamoaviy sug'urta shartlari bilan qiziqsangiz, Aloqa sahifasi orqali mutaxassislarimiz bilan bog'laning — sizga individual taklif tayyorlaymiz.",
                ],
                'published_at' => '2025-12-22',
            ],
        ];

        foreach ($items as $item) {
            News::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}