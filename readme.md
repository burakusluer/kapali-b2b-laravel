# Kapalı b2c kuyumcu

## Proje amacı

> Kapalı çarşı kuyumcu ve kıymetli maden toptancıları için referansla giriş
> B2B talep & teklif üzerinden anlaşma

## Çalışma mantığı

1. Stok/arz duyurusu
2. Talep
3. Teklif
4. Kabul
5. Rezervasyon(ürünün rezerve edilmesi ve ödeme süresine geçilmesi 30dk)
6. Tamamlama(Ticaret yüz yüze özel görüşme ile platform dışında tamamlanır)

## Mimari kararlar

- SPA olmasına karar verdik performans avantajları vs.

## Back End

- laravel --v 12.65.0
- Monolithic Design
- MVP
- PostgreSQL

## Front End

- Inertia(react)
- CSS3/ ekstra css frameworkü kullanmadık

## Authentication

- Laravel web baset auth

## Authorization

- Company based data isolation
- Admin(sadece 1 admin Omer Varlık) / company user ayrımı
- Policy + middleware kullanılacak

## User Approval

- Kayıt olsalar bile Admin onaylamadan işlem login olamazlar

### Neyi Çözüyoruz

> Günlük fiziksel ticareti dijital olarak organize eden, para ve ürün **_tutmayan_**
> kapalı devre B2B rezervasyon ağı

### Ticaret kuralları

- Üyelik: Her firma için tek kullanıcı firma ile user (1 e 1 ilişki bu durumda)
- Ürünler: Sarrafiye, gram altın, banknot ve ileride tanımlanacak ürün grupları
- Pazarlık: Platform içinde pazarlık yok, Teklif tek fiyat.
- Süre: Teklif geçerliliği 1 iş günüdür.
- Anonimlik: Teklif veren firma kabul öncesi anonim
- Teslim: Kabul sonrası en geç 30dk içinde ödeme.
- Ödeme: Platform ödeme almaz dekont/ödeme onayı yok
- Uyuşmazlık: Kurala aykırılık halinde perma ban

### Modüller

- Giriş/Üyelik talebi: Başvuru, firma evrakları, yetki belgeleri, admin onayı, aktif/pasif banlı durumları
- Arz ilanları: Sarrafiye, gram altın, banknot, vb. miktar, fiyat, zaman aralığı ve açıklama
- Talep ilanları: "9950 tl den 100 adet çeyrek alırım" gibi alım talebi oluşturma
- Teklif yönetimi: Anonim teklif, teklif süresi, kısmi karşılama, kabul/ret ve teklif geçmişi
- Rezervasyon: Kabul edilen teklifin rezervasyona dönüşmesi ve teslim/ödeme için 30dk kuralın takibi.
- Sipariş & Geçmil: Aktif, tamamlanan, iptal edilen ve sorunlu işlemlerin izlenmesi
- Admin & Raporlama: Firma, ticaret, ürün, teklif, rezervasyon, ban ve sistem logları yönetimi

### Admin paneli ve denetim

- Firma başvurularını inceleme/onaylama/reddetme
- Aktif, pasif, askıya alınmış ve kalıcı banlı firmalar
- Kullanıcı ve işlem bazlı raporlar
- Uyuşmazlık ve yaptırım geçmişinin saklanması
- Firma evraklarını ve yetkili bilgilerini görüntüleme
- Tüm ilan, teklif, rezervasyon,ve sipariş hareketlerini görme
- Sistem logları: kim ne zaman hangi işlemi yaptı(bu biraz uğraştıracak history lazım)

### MVP de olmayacaklar

> bunların bazılarını ileride ekleyebiliriz ama şimdilik kapsam dışı

- Platform için ödeme sistemi
- Para/bakiye/cüzdan
- Dekont yükleme ve ödeme onayı
- Ürün stok muhasebesi
- Kargo/lojistik modülü
- Platform için mesajlaşma
- Otomatik fiyat borsası/dış veri entegrasyonu

### MVP de olması gerekenler

- ilan -> teklif -> kabul -> rezervasyon
- Firma doğrulama ve onay
- Anonim teklif mekanizması
- 30dk teslim kuralı
- 1 iş günü teklif süresi
- Raporlar ve işlem logları
- Ban / Yaptırım yönetimi
