# ISP Retail Billing System

Sistem billing untuk ISP retail berbasis Laravel 12, terintegrasi dengan FreeRADIUS untuk autentikasi pelanggan dan siap dihubungkan ke Mikrotik sebagai NAS (Network Access Server). Mirip secara konsep dengan Radboox, Splynx, Powercode, Radius Manager, dan Wispro.

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Requirement](#requirement)
- [Instalasi Laravel](#instalasi-laravel)
- [Instalasi & Konfigurasi MySQL](#instalasi--konfigurasi-mysql)
- [Migration & Seeder](#migration--seeder)
- [Instalasi & Konfigurasi FreeRADIUS](#instalasi--konfigurasi-freeradius)
- [Integrasi Laravel ke FreeRADIUS](#integrasi-laravel-ke-freeradius)
- [Testing Autentikasi RADIUS](#testing-autentikasi-radius)
- [Simulasi Tanpa Mikrotik](#simulasi-tanpa-mikrotik)
- [Integrasi Mikrotik (Produksi)](#integrasi-mikrotik-produksi)
- [Struktur Database](#struktur-database)
- [Struktur Direktori Project](#struktur-direktori-project)
- [Alur Bisnis](#alur-bisnis)
- [Payment Gateway](#payment-gateway)
- [Cron Job / Scheduler](#cron-job--scheduler)
- [Akun Default Hasil Seeder](#akun-default-hasil-seeder)
- [Roadmap Pengembangan](#roadmap-pengembangan)
- [Troubleshooting](#troubleshooting)

---

## Fitur Utama

- Manajemen pelanggan internet (customer)
- Manajemen paket internet (bandwidth, harga, radius profile)
- Auto-generate akun RADIUS saat pelanggan baru ditambahkan
- Billing bulanan otomatis via cron job
- Invoice otomatis dengan nomor unik per periode
- Integrasi payment gateway (Midtrans, dan bisa dikembangkan ke Xendit/DOKU/Tripay)
- Auto isolir pelanggan yang menunggak (update status di RADIUS)
- Notifikasi pelanggan (WA/Email/SMS)
- Tiket support/keluhan pelanggan
- Dashboard monitoring (total pelanggan, pendapatan, tunggakan, dll)
- Role-based access: Super Admin, Admin, Finance, NOC, Customer

## Arsitektur Sistem

```text
+-------------------+
|   Laravel 12      |
| ISP Billing App   |
+---------+---------+
          |
          v
+-------------------+
|      MySQL        |
| pelanggan, paket,  |
| invoice, radius    |
+---------+---------+
          |
          v
+-------------------+
|    FreeRADIUS      |
| Authentication     |
+---------+---------+
          |
          v
+-------------------+
| Mikrotik NAS       |
| (tahap produksi)   |
+-------------------+
```

Tahap pengembangan awal (tanpa Mikrotik):

```text
Laravel -> MySQL -> FreeRADIUS
```

Mikrotik ditambahkan belakangan tanpa mengubah struktur database maupun business logic yang sudah ada.

## Requirement

- PHP >= 8.2
- Composer
- Laravel 12
- MySQL >= 8.0 (atau MariaDB >= 10.6)
- FreeRADIUS >= 3.0
- Node.js & NPM (untuk asset build, opsional)
- Postman (untuk testing API)

## Instalasi Laravel

```bash
composer create-project laravel/laravel isp-retail-billing
cd isp-retail-billing
cp .env.example .env
php artisan key:generate
```

Konfigurasi koneksi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=isp_billing
DB_USERNAME=root
DB_PASSWORD=
```

## Instalasi & Konfigurasi MySQL

```bash
sudo apt update
sudo apt install mysql-server -y
sudo mysql_secure_installation
```

Buat database:

```sql
CREATE DATABASE isp_billing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'isp_user'@'localhost' IDENTIFIED BY 'password_kuat';
GRANT ALL PRIVILEGES ON isp_billing.* TO 'isp_user'@'localhost';
FLUSH PRIVILEGES;
```

## Migration & Seeder

Salin folder `database/migrations`, `database/seeders`, dan `app/Models` dari paket kode ke root project Laravel kamu, lalu jalankan:

```bash
php artisan migrate
```

Untuk mengisi data dummy (pelanggan, paket, invoice, radius, dsb):

```bash
php artisan db:seed --class=Database\\Seeders\\MockDataSeeder
```

Atau reset database total sambil seed:

```bash
php artisan migrate:fresh --seed
```

> Pastikan `MockDataSeeder::class` sudah dipanggil di `database/seeders/DatabaseSeeder.php` kalau ingin ikut ter-trigger otomatis saat `--seed`.

## Instalasi & Konfigurasi FreeRADIUS

### 1. Install FreeRADIUS beserta modul MySQL

```bash
sudo apt update
sudo apt install freeradius freeradius-mysql freeradius-utils -y
```

Cek versi dan pastikan service berjalan:

```bash
freeradius -v
sudo systemctl status freeradius
```

### 2. Aktifkan modul SQL

```bash
sudo ln -s /etc/freeradius/3.0/mods-available/sql /etc/freeradius/3.0/mods-enabled/sql
```

Edit `/etc/freeradius/3.0/mods-available/sql`:

```conf
sql {
    driver = "rlm_sql_mysql"
    dialect = "mysql"

    server = "127.0.0.1"
    port = 3306
    login = "isp_user"
    password = "password_kuat"
    radius_db = "isp_billing"

    acct_table1 = "radacct"
    acct_table2 = "radacct"
    postauth_table = "radpostauth"
    authcheck_table = "radcheck"
    authreply_table = "radreply"
    groupcheck_table = "radgroupcheck"
    groupreply_table = "radgroupreply"
    usergroup_table = "radusergroup"

    read_clients = yes
    client_table = "nas"
}
```

Karena tabel `radcheck`, `radreply`, `radacct`, `radpostauth` sudah dibuat lewat migration Laravel (bukan schema.sql bawaan FreeRADIUS), pastikan nama kolom yang dipakai FreeRADIUS cocok dengan migration di project ini. Struktur yang sudah dibuat kompatibel dengan skema standar FreeRADIUS.

### 3. Aktifkan modul SQL di site default

Edit `/etc/freeradius/3.0/sites-enabled/default`, pastikan baris berikut ada (biasanya sudah ada, tinggal uncomment) di masing-masing section:

```conf
authorize {
    ...
    sql
}

accounting {
    ...
    sql
}

post-auth {
    ...
    sql
}
```

### 4. Tambahkan Mikrotik/NAS sebagai client

Edit `/etc/freeradius/3.0/clients.conf`:

```conf
client mikrotik_nas {
    ipaddr = 192.168.88.1
    secret = rahasia123
    require_message_authenticator = no
    nas_type = other
}
```

Untuk simulasi tanpa Mikrotik, kamu bisa daftarkan IP laptop testing sebagai client sementara:

```conf
client laptop_simulasi {
    ipaddr = 127.0.0.1
    secret = testing123
}
```

### 5. Restart FreeRADIUS

```bash
sudo systemctl restart freeradius
```

Jalankan mode debug untuk melihat log real-time saat development:

```bash
sudo freeradius -X
```

## Integrasi Laravel ke FreeRADIUS

Alur saat admin menambah pelanggan baru:

```text
Admin -> Tambah Pelanggan -> Pilih Paket
   -> Laravel: insert customers
   -> Laravel: insert customer_services (username & password)
   -> Laravel: insert radcheck (Cleartext-Password)
   -> Laravel: insert radreply (Mikrotik-Rate-Limit sesuai paket)
```

Ini sudah otomatis dilakukan lewat model `CustomerService`, `Radcheck`, dan `Radreply` — tinggal panggil lewat Controller/Service saat proses create pelanggan, contoh pola sederhana:

```php
$service = CustomerService::create([...]);

Radcheck::create([
    'username' => $service->username,
    'attribute' => 'Cleartext-Password',
    'op' => '==',
    'value' => $service->password,
]);

Radreply::create([
    'username' => $service->username,
    'attribute' => 'Mikrotik-Rate-Limit',
    'op' => '=',
    'value' => "{$package->download_speed}M/{$package->upload_speed}M",
]);
```

Saat auto isolir (cron harian mengecek invoice overdue), Laravel tinggal update/mengubah `radcheck` atau menghapus baris user agar FreeRADIUS menolak autentikasi (`Access-Reject`), atau menambahkan atribut `Auth-Type := Reject` di `radcheck`.

## Testing Autentikasi RADIUS

Gunakan `radtest` bawaan `freeradius-utils`:

```bash
radtest ISP0001 123456 localhost 0 testing123
```

Format:

```text
radtest <username> <password> <radius_server> <nas_port> <secret>
```

Jika berhasil akan muncul respons `Access-Accept`, jika gagal `Access-Reject`. Untuk melihat log detail proses autentikasi, jalankan FreeRADIUS dalam mode debug (`freeradius -X`) di terminal terpisah sebelum menjalankan `radtest`.

## Simulasi Tanpa Mikrotik

Kalau belum punya perangkat Mikrotik, sistem tetap bisa disimulasikan penuh dengan 2 laptop + 1 HP:

| Perangkat | Peran |
|---|---|
| Laptop Linux (Celeron, dsb) | Server: Ubuntu Server, MySQL, FreeRADIUS, PHP, Laravel |
| Laptop Windows (ThinkPad, dsb) | Client: Browser Admin, Browser Customer, Postman, development |
| HP Samsung | Hotspot agar kedua laptop satu jaringan |

Dengan setup ini kamu sudah bisa menjalankan seluruh alur: tambah pelanggan → generate akun RADIUS → billing → pembayaran → isolir otomatis — tanpa perlu perangkat jaringan fisik sama sekali.

## Integrasi Mikrotik (Produksi)

Saat perangkat Mikrotik sudah tersedia:

1. Tambahkan Mikrotik sebagai NAS client di `clients.conf` FreeRADIUS.
2. Di Mikrotik, aktifkan RADIUS client (`/radius add service=ppp,hotspot address=<ip_radius_server> secret=<secret>`).
3. Set PPPoE/Hotspot profile Mikrotik agar menggunakan RADIUS untuk autentikasi dan accounting.
4. Karena struktur database dan business process sudah siap sejak awal, tidak perlu perubahan besar di sisi Laravel — cukup pastikan `radius_profile` di setiap paket sesuai dengan profile yang dikonfigurasi di Mikrotik.

## Struktur Database

### Tabel Aplikasi (Laravel)

| Tabel | Fungsi |
|---|---|
| `users` | Akun internal (admin, finance, noc, dst) |
| `customers` | Data pelanggan |
| `internet_packages` | Paket internet (speed, harga) |
| `customer_services` | Relasi pelanggan ↔ paket + kredensial RADIUS |
| `invoices` | Tagihan bulanan |
| `invoice_items` | Rincian item tagihan |
| `payments` | Transaksi pembayaran |
| `payment_gateway_logs` | Log request/response payment gateway |
| `customer_notifications` | Notifikasi WA/Email/SMS ke pelanggan |
| `ticket_supports` | Tiket keluhan/support pelanggan |

### Tabel FreeRADIUS

| Tabel | Fungsi |
|---|---|
| `radcheck` | Kredensial autentikasi user (username/password) |
| `radreply` | Atribut balasan RADIUS (misal rate limit) |
| `radacct` | Log accounting sesi (waktu login, traffic in/out) |
| `radpostauth` | Log hasil autentikasi (accept/reject) |

## Struktur Direktori Project

```text
database/
  migrations/
    2024_01_01_000001_add_role_to_users_table.php
    2024_01_01_000002_create_customers_table.php
    2024_01_01_000003_create_internet_packages_table.php
    2024_01_01_000004_create_customer_services_table.php
    2024_01_01_000005_create_invoices_table.php
    2024_01_01_000006_create_invoice_items_table.php
    2024_01_01_000007_create_payments_table.php
    2024_01_01_000008_create_payment_gateway_logs_table.php
    2024_01_01_000009_create_customer_notifications_table.php
    2024_01_01_000010_create_ticket_supports_table.php
    2024_01_01_000011_create_radcheck_table.php
    2024_01_01_000012_create_radreply_table.php
    2024_01_01_000013_create_radacct_table.php
    2024_01_01_000014_create_radpostauth_table.php
  seeders/
    MockDataSeeder.php
app/
  Models/
    User.php
    Customer.php
    InternetPackage.php
    CustomerService.php
    Invoice.php
    InvoiceItem.php
    Payment.php
    PaymentGatewayLog.php
    CustomerNotification.php
    TicketSupport.php
    Radcheck.php
    Radreply.php
    Radacct.php
    Radpostauth.php
```

## Alur Bisnis

### Tambah Pelanggan

```text
Admin -> Tambah Pelanggan -> Pilih Paket -> Laravel
  -> insert customer
  -> insert customer_service
  -> insert radcheck
  -> insert radreply
```

### Generate Billing (Cron Bulanan)

```text
Cron -> cari pelanggan aktif -> generate invoice -> kirim notifikasi WA/Email
```

### Pembayaran

```text
Customer -> klik bayar -> Payment Gateway -> Webhook Laravel
  -> invoice jadi paid -> due date diperpanjang -> service diaktifkan
```

### Isolir Otomatis (Cron Harian)

```text
Cron -> cek invoice overdue -> suspend service -> update radcheck/radreply -> internet terputus
```

## Payment Gateway

Tahap awal disarankan pakai **Midtrans** karena dokumentasinya paling mudah untuk integrasi webhook. Struktur `payments` dan `payment_gateway_logs` sudah dibuat generik sehingga gateway lain (Xendit, DOKU, Tripay) bisa ditambahkan cukup dengan menambah handler webhook baru tanpa mengubah skema database.

## Cron Job / Scheduler

Contoh registrasi scheduler di `routes/console.php` (Laravel 12):

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('billing:generate-invoice')->monthlyOn(1, '00:00');
Schedule::command('billing:auto-suspend')->dailyAt('01:00');
```

Pastikan cron server sudah mengarah ke Laravel scheduler:

```bash
* * * * * php /path-to-project/artisan schedule:run >> /dev/null 2>&1
```

## Akun Default Hasil Seeder

| Role | Email | Password |
|---|---|---|
| Super Admin | superadmin@ispbilling.test | password |
| Admin | admin@ispbilling.test | password |
| Finance | finance@ispbilling.test | password |
| NOC | noc@ispbilling.test | password |
| Customer | customer@ispbilling.test | password |

> Ganti semua password default ini sebelum deploy ke production.

## Roadmap Pengembangan

| Level | Fokus |
|---|---|
| 1 | Laravel + MySQL: login, customer, paket, invoice |
| 2 | FreeRADIUS: radcheck, radreply, radacct |
| 3 | Integrasi Laravel → RADIUS (auto create akun radius) |
| 4 | Payment Gateway (mulai dari Midtrans) |
| 5 | WA Gateway (Fonnte / Wablas / WAHA) |
| 6 | Integrasi Mikrotik sebagai NAS produksi |

## Troubleshooting

**`radtest` selalu `Access-Reject`**
- Cek apakah baris `sql` sudah di-uncomment di section `authorize` pada `sites-enabled/default`.
- Cek koneksi FreeRADIUS ke MySQL lewat kredensial di `mods-available/sql`.
- Jalankan `freeradius -X` dan lihat error detail di log.

**`BadMethodCallException: Call to undefined method Model::factory()`**
- Pastikan model terkait menggunakan trait `use Illuminate\Database\Eloquent\Factories\HasFactory;`.

**Migration gagal karena foreign key**
- Pastikan urutan migration dijalankan sesuai urutan file (timestamp), jangan jalankan migration anak sebelum migration induk (`customers`, `internet_packages`) selesai.

**FreeRADIUS tidak baca perubahan konfigurasi**
- Selalu `sudo systemctl restart freeradius` setelah mengubah file di `/etc/freeradius/3.0/`.