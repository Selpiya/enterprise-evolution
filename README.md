# Enterprise Evolution
### Integrasi Sistem dan Komputasi Awan
**Studi Kasus: Bintang Agency / Kranjang Community**

## 1. Deskripsi Proyek

Enterprise Evolution merupakan proyek integrasi sistem yang dikembangkan untuk mendukung pengelolaan creator, brand, produk, campaign, affiliate link, pencatatan transaksi, pencairan dana (payout), dan monitoring performa pada Bintang Agency.

Sistem dikembangkan menggunakan arsitektur berbasis service dengan dua aplikasi utama, yaitu Affiliate Service dan Monitoring Service. Integrasi antarlayanan memanfaatkan REST API, autentikasi Keycloak berbasis JWT, serta komunikasi asynchronous menggunakan RabbitMQ.

## 2. Anggota Kelompok

| NIM | Nama |
|---|---|
| 3224007 | Selpiya |
| 3224008 | Nayara Zakhira Kurnia Putri |
| 3224014 | Muhammad Mukhlis Rifdulloh |
| 3224019 | Risma Marisa |

## 3. Arsitektur Sistem

Sistem terdiri dari dua service utama yang memiliki tanggung jawab berbeda.

```text
              ADMIN / CREATOR
                     |
                     v
                KEYCLOAK
              (JWT / OIDC)
                     |
                     v
             AFFILIATE SERVICE
          (Laravel + Laravel Sail)
                     |
          +----------+-----------+
          |          |           |
          v          v           v
       MySQL      RabbitMQ    Affiliate Link
                              Tracking
                     |
                     v
               MONITORING SERVICE
               (Laravel + Sail)
                     |
                     v
                   MySQL
```

RabbitMQ menjadi penghubung komunikasi asynchronous antara Affiliate Service dan Monitoring Service.

## 4. Affiliate Service

Affiliate Service merupakan layanan utama untuk pengelolaan aktivitas affiliate.

Fitur yang dikembangkan:

- Manajemen creator.
- Manajemen brand dan produk (halaman `/brands`).
- Manajemen campaign.
- Pengelolaan keikutsertaan creator dalam campaign (assign creator aktif dan ubah status melalui modal **Kelola Creator** di `/campaigns`).
- Pembuatan dan pengelolaan affiliate link.
- Redirect affiliate link menggunakan kode unik.
- Pencatatan aktivitas klik affiliate link.
- Pencatatan transaksi affiliate dan pemantauan detail transaksi melalui modal pada `/dashboard`.
- Pencatatan dan pengelolaan pencairan dana (payout) di `/payouts` dengan batas nominal Rp 10.000 – Rp 10.000.000 per transaksi serta status `pending`, `paid` (`paid_at` terisi otomatis), dan `rejected`.
- Halaman self-service **Creator** di `/dashboard` untuk melihat ringkasan, riwayat transaksi, campaign yang diikuti, affiliate link, riwayat klik, serta riwayat pencairan dana (*read-only*, termasuk total dicairkan dan jumlah payout pending).
- Autentikasi dan pembatasan akses berdasarkan role.

Admin memiliki akses pengelolaan sistem, sedangkan creator memiliki akses terhadap data yang berkaitan dengan akun dan aktivitasnya sendiri.

**Halaman Web Utama (`http://localhost`):**

| Path | Akses | Fungsi |
|---|---|---|
| `/login` | Publik | Halaman autentikasi Keycloak |
| `/dashboard` | Admin & Creator | Ringkasan performa, transaksi, modal detail transaksi (Admin), dan riwayat self-service (Creator) |
| `/brands` | Admin | Manajemen katalog brand dan daftar produknya |
| `/campaigns` | Admin | Manajemen campaign dan modal kelola creator campaign |
| `/creators` | Admin | Manajemen data creator |
| `/affiliate-links` | Admin | Pembuatan dan pengelolaan affiliate link |
| `/payouts` | Admin | Pencatatan dan pembaruan status pencairan dana creator |

**Teknologi:**
- Laravel
- Laravel Sail
- MySQL
- PHP
- JavaScript
- Vite

## 5. Monitoring Service

Monitoring Service bertanggung jawab menerima, menyimpan, dan menyajikan data aktivitas affiliate yang dikirimkan melalui RabbitMQ.

Fitur yang dikembangkan:

- Monitoring aktivitas klik affiliate link.
- Sinkronisasi identitas creator.
- Monitoring transaksi affiliate beserta endpoint detail satu transaksi (`GET /api/v1/monitoring/transaksi-affiliate/{transaction_id}`).
- Penyimpanan data monitoring pada database tersendiri.
- Ringkasan aktivitas Admin dan creator.
- Riwayat klik dan transaksi berdasarkan creator.
- Pembatasan akses berdasarkan autentikasi dan role.

Service ini menggunakan mekanisme consumer untuk menerima event dari RabbitMQ.

## 6. Integrasi Antarservice

Sistem menerapkan dua pola integrasi.

### 6.1 Synchronous Integration

Komunikasi synchronous menggunakan REST API untuk pertukaran data dan permintaan layanan secara langsung (termasuk pengambilan ringkasan, daftar transaksi, dan detail transaksi dari Monitoring Service pada Dashboard Admin).

### 6.2 Asynchronous Integration

Komunikasi asynchronous menggunakan RabbitMQ dengan exchange:

`affiliate.events`

Tipe exchange: `topic`

Event yang digunakan:

| Event | Routing Key | Queue |
|---|---|---|
| Transaksi Affiliate | affiliate.transaksi.tercatat | monitoring.transaksi-affiliate |
| Affiliate Link Clicked | affiliate.link.diklik | monitoring.affiliate-link-clicks |
| Creator Identity | affiliate.creator.identity.registered | monitoring.creator-identities |

Melalui mekanisme ini, Affiliate Service dapat menerbitkan event tanpa harus menunggu Monitoring Service menyelesaikan proses penyimpanan data.

Monitoring Service kemudian menerima dan memproses event menggunakan consumer.

## 7. Autentikasi dan Otorisasi

Sistem menggunakan Keycloak sebagai Identity Provider dengan standar OpenID Connect (OIDC).

Autentikasi menggunakan JSON Web Token (JWT).

Implementasi meliputi:

- Verifikasi tanda tangan JWT menggunakan JWKS.
- Validasi issuer dan audience.
- Pemeriksaan masa berlaku token.
- Pembatasan akses berdasarkan role.
- Pemisahan hak akses Admin dan Creator.

Role utama:
- Admin
- Creator

Dengan mekanisme ini, setiap pengguna hanya dapat mengakses layanan sesuai dengan hak aksesnya.

## 8. Teknologi yang Digunakan

| Teknologi | Fungsi |
|---|---|
| Laravel | Backend application |
| Laravel Sail | Lingkungan pengembangan Docker |
| Docker | Containerization |
| MySQL | Database |
| RabbitMQ | Message broker |
| Keycloak | Identity Provider |
| JWT | Autentikasi token |
| REST API | Integrasi synchronous |
| JavaScript | Interaksi antarmuka |
| Vite | Frontend asset bundling |
| OpenAPI 3.1 | Spesifikasi kontrak REST API |
| Spectral | Validasi/linting kontrak OpenAPI |

## 9. Struktur Repository

```text
enterprise-evolution/
│
├── affiliate-service/
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── tests/
│   └── ...
│
├── monitoring-service/
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── tests/
│   └── ...
│
├── docs/
│   ├── event-contract.md
│   ├── openapi.yaml
│   └── image.png
│
├── .github/
├── .gitignore
├── .spectral.yaml
└── README.md
```

## 10. Menjalankan Sistem

Pastikan Docker Desktop sudah aktif.

### Affiliate Service

```bash
cd affiliate-service

composer install

cp .env.example .env

./vendor/bin/sail up -d

./vendor/bin/sail artisan key:generate

./vendor/bin/sail artisan migrate

rm -f public/hot
./vendor/bin/sail npm run build
```

Konfigurasi database, RabbitMQ, dan Keycloak perlu disesuaikan dengan lingkungan pengembangan.

Akses aplikasi:

`http://localhost`

### Monitoring Service

Buka terminal baru:

```bash
cd monitoring-service

composer install

cp .env.example .env

./vendor/bin/sail up -d

./vendor/bin/sail artisan key:generate

./vendor/bin/sail artisan migrate

rm -f public/hot
./vendor/bin/sail npm run build
```

Akses aplikasi:

`http://localhost:8081`

### Menjalankan RabbitMQ Consumer

Jalankan masing-masing command pada terminal terpisah dari folder `monitoring-service`:

Consumer transaksi:

```bash
./vendor/bin/sail artisan monitoring:konsumsi-transaksi-affiliate
```

Consumer klik affiliate:

```bash
./vendor/bin/sail artisan monitoring:konsumsi-affiliate-link-clicks
```

Consumer identitas creator:

```bash
./vendor/bin/sail artisan monitoring:konsumsi-creator-identity
```

Pastikan RabbitMQ dan Keycloak sudah aktif serta konfigurasi `.env` kedua service sudah sesuai.

## 11. Pengujian & Validasi

Pengujian dapat dilakukan menggunakan Laravel Feature Test dan linting kontrak OpenAPI menggunakan Spectral.

Affiliate Service:

```bash
cd affiliate-service

./vendor/bin/sail artisan test
```

Monitoring Service:

```bash
cd monitoring-service

./vendor/bin/sail artisan test
```

Validasi kontrak OpenAPI (dari root repository `enterprise-evolution`):

```bash
./node_modules/.bin/spectral lint docs/openapi.yaml
```

Pengujian mencakup validasi API, autentikasi, otorisasi, pencatatan transaksi, pemrosesan data monitoring, serta kepatuhan kontrak OpenAPI.

## 12. Dokumentasi

Dokumentasi teknis proyek tersedia pada folder `docs/`:

- `openapi.yaml` — kontrak REST API Affiliate Service (OpenAPI `3.1.0`, versi `1.1.0`), mencakup kelompok endpoint **Transaksi Affiliate**, **Brand**, **Produk**, **Creator Campaign**, **Payout** (validasi `minimum: 10000` dan `maximum: 10000000`), serta **Creator Self-Service** (`campaigns`, `affiliate-links`, dan `payouts`).
- `event-contract.md` — kontrak komunikasi event RabbitMQ.
- `image.png` — dokumentasi visual proyek.

## 13. Kesimpulan

Enterprise Evolution mengintegrasikan pengelolaan creator, brand, produk, campaign, affiliate link, transaksi, pencairan dana (payout), dan monitoring ke dalam sistem yang saling terhubung.

Affiliate Service berfungsi sebagai layanan utama pengelolaan aktivitas affiliate, sedangkan Monitoring Service berfungsi mengolah dan menyajikan data aktivitas yang diterima melalui RabbitMQ.

Integrasi Keycloak mendukung autentikasi dan pemisahan hak akses pengguna, sementara REST API dan RabbitMQ mendukung komunikasi synchronous dan asynchronous.

Dengan arsitektur tersebut, sistem Bintang Agency memiliki fondasi integrasi yang terstruktur untuk mendukung pengelolaan dan pemantauan aktivitas affiliate secara terpusat.