## 12. Hafta – Yapay Zekâ ile İletişim Formu Oluşturma

Bu hafta FitMYO web sitesine HTML, CSS ve JavaScript kullanılarak bir iletişim formu eklenmiştir. Formda ad soyad, e-posta, telefon numarası, mesaj konusu ve mesaj alanları bulunmaktadır.

### Hata ve Düzeltme Tablosu

| Tespit edilen hata / eksiklik | Yapılan düzeltme |
|---|---|
| İletişim bölümü ilk entegrasyonda boş bir section olarak kalmıştı. | İyi prompt ile oluşturulan iletişim formunun HTML kodları bölüme eklendi. |
| Üst menüde iletişim bölümüne yönlendiren bağlantı bulunmuyordu. | Menüye `#iletisim` bağlantısı eklendi. |
| Form alanlarında boş bırakma ve hatalı veri kontrolü gerekiyordu. | JavaScript ile zorunlu alan, e-posta ve telefon numarası doğrulamaları eklendi. |
| Formun gönderim işlemi için sunucu tarafı bağlantısı bulunmuyor. | Bu aşamada formun yalnızca ön yüz doğrulaması yaptığı belirlendi. Gerçek e-posta gönderimi veya veritabanına kayıt işlemi henüz yapılmamıştır. |

### Yapılan Çalışmalar

- İletişim formu HTML yapısı oluşturuldu.
- Form tasarımı mevcut FitMYO renk ve yazı tipi düzenine uygun CSS ile biçimlendirildi.
- Mobil ekranlar için duyarlı tasarım kuralları eklendi.
- JavaScript ile Türkçe hata ve doğrulama mesajları oluşturuldu.
- Formun gönderim öncesi kontrolü için gerekli işlemler eklendi.

### Test Durumu

Formun boş alan, hatalı e-posta ve telefon numarası kontrolleri tarayıcıda test edilmelidir. Başarılı doğrulama mesajı, formun gerçekten gönderildiği anlamına gelmez.
### İstem Karşılaştırması

**Görev: İçerik Yöneticisi**

#### Kötü İstem

FitMYO web sitesi için iletişim formu oluştur.

#### İyi İstem

FitMYO spor salonu web sitesi için HTML, CSS ve JavaScript kullanarak modern, mobil uyumlu ve kullanıcı dostu bir iletişim formu oluştur. Formda ad soyad, e-posta, telefon numarası, mesaj konusu ve mesaj alanları bulunsun. Zorunlu alanlar kontrol edilsin. E-posta ve telefon numarası doğrulaması yapılsın. Hatalı girişlerde Türkçe uyarı mesajları gösterilsin. Tasarım mevcut web sitesiyle uyumlu olsun.

### İstem Karşılaştırma ve Puanlama Tablosu

| Denetim Kriteri | Kötü İstem | İyi İstem |
|---|---|---|
| İçerik yeterliliği | 8/10 | 9/10 |
| Tasarım uyumluluğu | 8/10 | 9/10 |
| Mobil uyumluluk | 7/10 | 10/10 |
| Kullanıcı deneyimi | 6/10 | 9/10 |
| Form doğrulaması | 4/10 | 9/10 |
| Kod düzeni | 7/10 | 9/10 |
| **Toplam** | **40/60** | **55/60** |
| Başarı oranı | %66,67 | %91,67 |

### Karşılaştırma Sonucu

Kötü istem 60 üzerinden 40 puan, iyi istem ise 60 üzerinden 55 puan almıştır. İyi istemin daha açık ve ayrıntılı olması sayesinde mobil uyumluluk, kullanıcı deneyimi ve form doğrulaması açısından daha başarılı sonuçlar elde edilmiştir.

Puanlama kaynak kod incelemesine dayanmaktadır. Tarayıcı testleri henüz tamamlanmamıştır.

