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

## Docker ile çalıştırma

Docker kullanarak Laravel uygulamasını SQLite veritabanı ile çalıştırabilirsiniz.

### Gereksinimler

- Docker Engine veya Docker Desktop
- Docker Compose

### Uygulamayı başlatma

PowerShell'de uygulama anahtarı oluşturup tek seferlik bir ortam değişkeni olarak tanımlayın:

```powershell
$env:APP_KEY = docker run --rm php:8.3-cli php -r 'echo "base64:" . base64_encode(random_bytes(32));'
docker compose up --build -d
```

Linux veya macOS'ta:

```bash
export APP_KEY="base64:$(openssl rand -base64 32)"
docker compose up --build -d
```

Uygulama başladıktan sonra http://localhost:8000 adresini açın.

Container başlatılırken giriş noktası betiği:

- SQLite dosyasını oluşturur.
- Veritabanı migrasyonlarını çalıştırır.
- Laravel cache yapılandırmasını derler.

Docker Compose, veritabanını ve yüklenen dosyaları kalıcı volume'larda saklar:

- `sqlite_data`: `/var/www/html/database/database.sqlite`
- `app_storage`: `/var/www/html/storage/app`
- `app_logs`: `/var/www/html/storage/logs`

### Logları ve container durumunu izleme

```bash
docker compose ps
docker compose logs -f app
```

### Uygulamayı durdurma

Containerları durdurmak ancak verileri korumak için:

```bash
docker compose down
```

SQLite veritabanı dahil Docker'daki tüm uygulama verilerini silmek için:

```bash
docker compose down -v
```

### Docker image'ını yalnızca build etme

```bash
docker build -t b2b-laravel .
```

## Back End

- laravel --v 12.65.0
- Monolithic Design
- MVP
- SQLite (Docker varsayılanı) / diğer Laravel veritabanı bağlantıları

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


### NOT

_*.htaccess*_ dosyası

```apacheconf
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

* htmlrootfolder/public deployda apache2 kullandığım için bunu eklemeniz ve app key oluşturmanız gerekiyor
* nginx kullanacaksanız tryfiles bu işi yapıyor o sebeple isteğe bağlı bıraktım
* son repo versiyonunda projeye dahil edilmiştir
```bash
php artisan key:generate
```

__*.env*__
```dotenv
APP_NAME="Kapali B2B"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8080

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=sqlite
DB_DATABASE=/var/www/html/database/database.sqlite

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

* laravel için giriş ayar dosyasıdır bu dosyada güncel repo versiyonunda eklenmiştir fakat app key hatası verirse sistme tanımassa
```bash
php artisan key:generate # bu işlem yeni bir app key oluşturup .env dosyasına ekler web root dosyasında olduğunuzdan emin olun laravel in root folder daki `artisan` dosyasını çalıştırır
```