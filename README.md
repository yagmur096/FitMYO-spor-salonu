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
