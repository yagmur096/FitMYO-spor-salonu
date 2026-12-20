# FitMYO – Spor Salonu Web Projesi

FitMYO, öğrencilerin spor programlarını inceleyebileceği, dersleri görüntüleyebileceği ve üyelik işlemlerini gerçekleştirebileceği bir spor salonu web projesidir.

## 1. CSS Stil Rehberi

### Renk Paleti

Projede bütün sayfalarda tutarlı bir görünüm sağlamak amacıyla 5 temel renk belirlenmiştir.

| CSS Değişkeni | Renk Kodu | Kullanım Alanı |
|---|---|---|
| --ana | #171A17 | Ana arka plan |
| --vurgu | #C7F36B | Butonlar ve vurgular |
| --acik-zemin | #F3F4EF | Açık arka planlar |
| --kart-zemin | #202720 | Kart ve içerik alanları |
| --ikincil-metin | #777D75 | Yardımcı metinler |

### Yazı Tipleri

- **Manrope:** Başlıklar ve logolar.
- **DM Sans:** Paragraflar, formlar ve genel metinler.

Yazı tipleri CSS değişkenleri aracılığıyla tanımlanmıştır.

## 2. Erişilebilirlik Çalışmaları

Kullanıcı deneyimini ve erişilebilirliği geliştirmek amacıyla aşağıdaki düzenlemeler yapılmıştır:

1. Bölüm başlıklarında kullanılan `.eyebrow.dark` sınıfının yazı rengi kontrastı iyileştirilmiştir.
2. Başlıklardaki vurgulu metinlerin (`h2 em`) renk kontrastı iyileştirilmiştir.
3. Bölüm açıklamalarındaki (`.section-heading > p`) metin kontrastı iyileştirilmiştir.

Ayrıca klavye kullanıcıları için bağlantı, buton ve form alanlarında görünür odak göstergeleri eklenmiştir.

## 3. Erişilebilirlik Zorlukları

Tasarım hazırlanırken aşağıdaki kullanıcı ihtiyaçları dikkate alınmıştır:

- Renk körü kullanıcılar için renklerin tek başına bilgi taşıyıcısı olmaması.
- Görme güçlüğü yaşayan kullanıcılar için yeterli renk kontrastı ve okunabilir yazılar.
- Yaşlı kullanıcılar için anlaşılır metinler ve kolay kullanılabilir butonlar.
- Klavye kullanıcıları için görünür odak göstergeleri.

## 4. Lighthouse Test Sonuçları

Ana sayfa üzerinde Google Chrome Lighthouse kullanılarak Accessibility testi gerçekleştirilmiştir.

| Test | Accessibility Puanı |
|---|---:|
| İlk test | 94/100 |
| Son test | 97/100 |

**Sonuç:** Erişilebilirlik puanında 3 puanlık artış sağlanmıştır. Üç kontrast düzenlemesi gerçekleştirilmiştir. Son testte bazı erişilebilirlik uyarıları devam etmektedir.

## 5. Kullanılan Teknolojiler

- HTML5
- CSS3
- PHP
- JavaScript

## 6. Proje Bağlantıları

- GitHub: https://github.com/yagmur096/FitMYO-spor-salonu
- Canlı Site: https://fitmyo-spor.infinityfreeapp.com

