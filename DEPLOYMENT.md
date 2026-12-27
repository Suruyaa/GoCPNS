# Panduan Deployment GoCPNS (Produksi + Cloud MySQL)

Dokumen ini menjelaskan langkah lengkap men-deploy **GoCPNS** (Laravel 12 + MySQL 8 + Vite/Tailwind/GSAP + Docker) ke server produksi, menyambungkannya ke **Cloud MySQL**, mengamankan konfigurasi, hingga mendaftarkannya ke Google Search Console agar siap bersaing di halaman 1 SEO.

---

## 1. Prasyarat Produksi

- **Domain aktif** yang sudah diarahkan (DNS `A` / `CNAME`) ke IP server produksi.
- **Database MySQL 8.0+** (bisa memakai **Cloud MySQL** seperti MySQL Cloud UYM, DigitalOcean Managed MySQL, Aiven, AWS RDS, Railway, atau container `db` bawaan Docker).
- **Untuk Opsi 1 (VPS + Docker, Recommended):** Linux server dengan Docker Engine 24+ dan Docker Compose v2+, RAM minimal 1 GB (disarankan 2 GB agar build Vite dan opcache lega).
- **Untuk Opsi 2 (Hosting PHP / PaaS tanpa Docker):** PHP 8.3+ dengan ekstensi `pdo_mysql`, `mbstring`, `intl`, `bcmath`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, Composer 2+, dan Node.js 20+ (untuk build aset frontend).

---

## 2. Konfigurasi `.env` Produksi & Cloud MySQL

Salin `.env.example` menjadi `.env`, lalu sesuaikan nilai berikut untuk lingkungan produksi:

```dotenv
APP_NAME="GoCPNS"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta
APP_URL=https://domain-kamu.com

LOG_CHANNEL=stack
LOG_LEVEL=warning

# Sambungan ke Cloud MySQL
DB_CONNECTION=mysql
DB_HOST=host-cloud-mysql-kamu.com
DB_PORT=3306
DB_DATABASE=gocpns_prod
DB_USERNAME=user_cloud_mysql
DB_PASSWORD=password_kuat_kamu
# Isi path sertifikat CA jika penyedia Cloud MySQL mewajibkan koneksi SSL:
# MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt

# Keamanan Session & Cookie (wajib true saat HTTPS aktif)
SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax

CACHE_STORE=file
QUEUE_CONNECTION=sync

# Direktori sumber 3.002 berkas perpustakaan /arsip (mount read-only di Docker)
CPNS_SOURCE_DIR=/cpns-source
```

> **Penting:** Jangan pernah menyalakan `APP_DEBUG=true` di server produksi, dan jangan pernah mengunggah berkas `.env` ke repository Git.

---

## 3. Opsi 1: Deploy dengan Docker Compose di VPS (Recommended)

### Langkah 3.1: Clone Repository
```bash
git clone https://github.com/Suruyaa/GoCPNS.git /var/www/gocpns
cd /var/www/gocpns
cp .env.example .env
nano .env
```

### Langkah 3.2: Siapkan Folder Berkas Arsip (`/arsip`)
Di `docker-compose.yml`, container `app` memetakan folder berkas sumber ke `/cpns-source:ro` (read-only).
- Jika ingin seluruh **3.002 berkas PDF/Video/Slide** (8,69 GB) dapat dibaca dan diunduh langsung di produksi, salin koleksi berkas dari lokal ke server (misal `/srv/cpns-source`) lalu sesuaikan volume di `docker-compose.yml` (`- /srv/cpns-source:/cpns-source:ro`):
  ```bash
  rsync -avh --progress --exclude='gocpns/' /mnt/D/CPNS/ user@ip-server:/srv/cpns-source/
  ```
- Jika belum mengunggah 8,69 GB berkas di tahap awal, buat folder kosong `/srv/cpns-source` agar mount Docker tetap valid (halaman daftar & cuplikan teks SEO `/arsip` tetap berjalan penuh dari MySQL).

### Langkah 3.3: Build Container & Dependensi
Jika memakai **Cloud MySQL eksternal**, cukup jalankan layanan `web` dan `app` (tanpa perlu menyalakan container `db` lokal):
```bash
docker compose up -d --build web app
```
*(Jika memakai MySQL bawaan Docker di VPS yang sama, jalankan `docker compose up -d --build`.)*

Install dependensi PHP produksi (tanpa dev packages) dan buat `APP_KEY`:
```bash
docker compose exec app composer install --no-dev --optimize-autoloader
docker compose exec app php artisan key:generate --force
```

Build aset frontend Vite (Tailwind CSS + Alpine.js + GSAP):
```bash
docker compose --profile tools run --rm node sh -c "npm ci && npm run build"
```

### Langkah 3.4: Migrasi & Seed Database (1.226 Soal + 3.002 Indeks Arsip + 22 Materi + 40 FAQ)
```bash
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --class=CpnsContentSeeder --force
```
> **Catatan:** `CpnsContentSeeder` bersifat idempoten dan tidak membuat akun demo fiktif (papan peringkat mulai bersih untuk peserta asli).

### Langkah 3.5: Optimasi Cache Produksi Laravel
```bash
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

### Langkah 3.6: Pasang HTTPS (SSL) via Reverse Proxy Host
Container `web` berjalan di `127.0.0.1:8080`. Gunakan **Nginx + Certbot** atau **Caddy** di host server untuk mengakhiri TLS HTTPS dan meneruskan trafik ke `127.0.0.1:8080`:

Contoh ringkas **Caddyfile** (otomatis menerbitkan & memperbarui sertifikat Let's Encrypt):
```caddy
domain-kamu.com, www.domain-kamu.com {
    encode zstd gzip
    reverse_proxy 127.0.0.1:8080
    header Strict-Transport-Security "max-age=31536000; includeSubDomains; preload"
}
```

Contoh **Nginx host** (`/etc/nginx/sites-available/gocpns.conf` + `certbot --nginx -d domain-kamu.com`):
```nginx
server {
    listen 80;
    server_name domain-kamu.com www.domain-kamu.com;

    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_read_timeout 120s;
    }
}
```

---

## 4. Opsi 2: Deploy di Shared Hosting PHP 8.3 / Cloud PaaS (Tanpa Docker)

1. Arahkan **Document Root** web server (Nginx/Apache) ke folder `public/` (bukan root proyek, agar `.env` dan kode sumber tidak bisa diakses publik).
2. Jalankan perintah build:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   cp .env.example .env
   # Edit .env dengan kredensial Cloud MySQL & APP_URL produksi
   php artisan key:generate --force
   php artisan migrate --force
   php artisan db:seed --class=CpnsContentSeeder --force
   php artisan optimize
   ```
3. Pastikan izin tulis hanya diberikan ke `storage/` dan `bootstrap/cache/`:
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

---

## 5. Prosedur Update Kode & Penambahan Bank Soal

### Update Aplikasi dari GitHub
```bash
cd /var/www/gocpns
git pull origin main
docker compose exec app composer install --no-dev --optimize-autoloader
docker compose --profile tools run --rm node sh -c "npm ci && npm run build"
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize:clear
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

### Impor Paket Soal Tambahan (JSON)
GoCPNS menyediakan perintah Artisan tervalidasi untuk menambah bank soal kapan saja tanpa duplikasi:
```bash
# Cek validasi terlebih dahulu (dry-run)
docker compose exec app php artisan gocpns:import-questions database/data/paket-baru.json --dry-run

# Impor ke MySQL
docker compose exec app php artisan gocpns:import-questions database/data/paket-baru.json
```

---

## 6. Checklist Keamanan & SEO Rank 1 Pasca-Deploy

### Verifikasi Keamanan
- [ ] `APP_ENV=production` dan `APP_DEBUG=false` aktif di `.env`.
- [ ] HTTPS aktif penuh dan `SESSION_SECURE_COOKIE=true` terpasang.
- [ ] Uji header keamanan dengan `curl -I https://domain-kamu.com`:
  - `X-Frame-Options: DENY`
  - `X-Content-Type-Options: nosniff`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Content-Security-Policy` hadir
  - Tidak ada header `X-Powered-By: PHP/...` dan versi Nginx tersembunyi.
- [ ] Uji akses `https://domain-kamu.com/.env` dan `https://domain-kamu.com/.git/HEAD` mengembalikan `403` atau `404`.
- [ ] Jadwalkan backup otomatis harian Cloud MySQL (`mysqldump` terenkripsi atau snapshot otomatis penyedia cloud).

### Verifikasi SEO Rank 1
- [ ] Buka `https://domain-kamu.com/robots.txt` dan pastikan `Sitemap:` menunjuk ke `https://domain-kamu.com/sitemap.xml` (bukan `localhost`).
- [ ] Buka `https://domain-kamu.com/sitemap.xml` dan pastikan seluruh kategori (`/twk`, `/tiu`, `/tkp`, `/skb`), 25 topik latihan, 22 materi, dan halaman arsip tercantum valid.
- [ ] Verifikasi domain di **Google Search Console** dan submit URL `https://domain-kamu.com/sitemap.xml`.
- [ ] Uji URL beranda, `/twk`, `/tryout-cat-cpns`, dan salah satu artikel `/materi/...` di **Google Rich Results Test** untuk memastikan skema JSON-LD (`WebSite`, `Quiz`, `LearningResource`, `Article`, `FAQPage`, `BreadcrumbList`) lolos tanpa error.
- [ ] Jalankan **PageSpeed Insights** pada mobile dan desktop untuk memantau Core Web Vitals (LCP, INP, CLS).
