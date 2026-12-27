# GoCPNS

Platform kuis interaktif, simulasi Tryout CAT BKN 110 soal, rangkuman materi, dan perpustakaan arsip CPNS (TWK, TIU, TKP, dan SKB) bergaya game taktil. Dibangun dengan Laravel 12 (PHP 8.3), Blade SSR modular, Tailwind CSS, Alpine.js, GSAP, MySQL 8.0, dan Docker Compose.

## Prasyarat

- Docker Engine dan Docker Compose V2 (`docker compose`)
- Opsional untuk build frontend di host: Node.js 22+ dan npm

## Menjalankan Secara Lokal (Docker Compose)

1. Salin file konfigurasi lingkungan:

```bash
cp .env.example .env
```

2. Bangun dan jalankan layanan `web` (Nginx), `app` (PHP 8.3 FPM), dan `db` (MySQL 8.0):

```bash
docker compose up -d --build
```

3. Pasang dependensi PHP dan buat `APP_KEY`:

```bash
docker compose exec app composer install
docker compose exec app php artisan key:generate
```

4. Jalankan migrasi dan seeder bank soal, materi, FAQ, dan katalog arsip:

```bash
docker compose exec app php artisan migrate --seed
```

5. Bangun aset frontend (Tailwind CSS + Alpine.js + GSAP) lewat container `node`:

```bash
docker compose --profile tools run --rm node
```

6. Buka aplikasi di browser pada `http://127.0.0.1:8080`.

## Mode Pengembangan Frontend (Vite HMR)

```bash
docker compose --profile dev run --rm --service-ports node sh -c "npm install && npm run dev"
```

Atau langsung di host jika Node.js dan npm terpasang:

```bash
npm install
npm run build
```

## Berpindah ke Cloud MySQL Produksi

Infrastruktur GoCPNS dirancang agar berpindah ke layanan Cloud MySQL (AWS RDS, Google Cloud SQL, PlanetScale, TiDB Cloud, Aiven) cukup dengan mengubah file `.env`:

1. Ubah kredensial database pada `.env`:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://gocpns.id

DB_HOST=your-cloud-mysql-host.example.com
DB_PORT=3306
DB_DATABASE=gocpns_prod
DB_USERNAME=gocpns_app
DB_PASSWORD=strong-secret-password
MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt

SESSION_SECURE_COOKIE=true
```

2. Jalankan layanan aplikasi tanpa menyalakan container `db` lokal:

```bash
docker compose up -d --no-deps --build web app
docker compose exec app php artisan migrate --force
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

## Menjalankan Pengujian (PHPUnit)

```bash
docker compose exec app php artisan test
```

## Mengimpor Bank Soal Tambahan

```bash
docker compose exec app php artisan gocpns:import-questions database/data/questions_curated.json
```

## Catatan Keamanan & Volume Arsip

- Container `app` menjalankan PHP-FPM sebagai user non-root `gocpns`.
- Direktori sumber CPNS `/mnt/D/CPNS` di-mount secara read-only ke `/cpns-source` pada container `app` dan diakses hanya melalui layanan streaming tervalidasi (allowlist MIME, proteksi path traversal, dan rate limit).
- Port Nginx (`127.0.0.1:8080`) dan MySQL lokal (`127.0.0.1:3307`) hanya terikat ke antarmuka loopback host.
