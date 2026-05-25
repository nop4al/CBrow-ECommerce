# ChipsBrow E-Commerce Platform

ChipsBrow adalah platform e-commerce modern yang menyediakan solusi lengkap untuk menjual produk makanan/snack secara online. Platform ini dilengkapi dengan sistem pembayaran terintegrasi, manajemen inventori, dan dashboard admin yang komprehensif.

## 🎯 Fitur Utama

### Untuk Customer
- **Katalog Produk**: Jelajahi berbagai produk dengan filter dan pencarian
- **Shopping Cart**: Tambahkan produk ke keranjang belanja dengan mudah
- **Checkout**: Proses pembelian yang sederhana dan aman
- **Integrasi Pembayaran**: Pembayaran menggunakan Midtrans (support berbagai metode)
- **Order History**: Lihat riwayat pesanan dan status pengiriman
- **User Authentication**: Sistem login/register yang aman

### Untuk Admin
- **Dashboard Admin**: Monitoring penjualan dan inventori secara real-time
- **Manajemen Produk**: Tambah, edit, dan hapus produk
- **Manajemen Order**: Kelola pesanan dari customer
- **Manajemen User**: Kelola data customer dan admin
- **Laporan Penjualan**: Analisis penjualan dan performa

## 🛠️ Tech Stack

- **Backend**: Laravel 11
- **Frontend**: Blade Templates + Vite + Vanilla JS
- **Database**: MySQL/PostgreSQL (configurable)
- **Payment Gateway**: Midtrans
- **Styling**: CSS + Bootstrap/Tailwind

## 📋 Prasyarat

- PHP 8.2+
- Composer
- Node.js & npm
- MySQL/PostgreSQL
- Git

## 🚀 Instalasi & Setup

### 1. Clone Repository
```bash
git clone https://github.com/nop4al/CBrow-ECommerce.git
cd CBrow-ECommerce
```

### 2. Install Dependencies
```bash
# Backend dependencies
composer install

# Frontend dependencies
npm install
```

### 3. Setup Environment
```bash
# Copy file .env
cp .env.example .env

# Generate app key
php artisan key:generate
```

### 4. Database Setup
```bash
# Run migrations
php artisan migrate

# Run seeders (optional)
php artisan db:seed
```

### 5. Build Assets
```bash
# Development
npm run dev

# Production
npm run build
```

### 6. Jalankan Server
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 📁 Struktur Folder

```
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Controller aplikasi
│   │   └── Middleware/       # Middleware (admin auth, dll)
│   └── Models/               # Eloquent Models
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── resources/
│   ├── views/                # Blade templates
│   ├── css/                  # CSS files
│   └── js/                   # JavaScript files
├── routes/
│   ├── web.php              # Web routes
│   └── api.php              # API routes
├── public/                   # Public assets
└── config/                   # Configuration files
```

## 👥 Admin Credentials

Login ke admin dashboard dengan credentials default (jika sudah di-seed):
- **Email**: admin@cbrow.com
- **Password**: password

*Disarankan untuk mengubah password setelah login pertama*

## 🔑 Environment Variables

Konfigurasi penting di `.env`:

```env
APP_NAME=CBrow
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cbrow_ecommerce
DB_USERNAME=root
DB_PASSWORD=

MIDTRANS_SERVER_KEY=your_midtrans_server_key
MIDTRANS_CLIENT_KEY=your_midtrans_client_key
MIDTRANS_IS_PRODUCTION=false
```

## 📦 Fitur Pembayaran

Aplikasi mengintegrasikan **Midtrans** sebagai payment gateway dengan dukungan:
- Transfer Bank
- E-Wallet (GoPay, OVO, Dana)
- Kartu Kredit
- QRIS

## 🧪 Testing

```bash
# Run unit tests
php artisan test

# Run dengan coverage
php artisan test --coverage
```

## 📝 API Endpoints

### Customer
- `GET /` - Halaman utama
- `GET /store` - Katalog produk
- `GET /store/{id}` - Detail produk
- `POST /cart/add` - Tambah ke keranjang
- `GET /cart` - Lihat keranjang
- `POST /checkout` - Proses checkout
- `GET /order/history` - Riwayat pesanan

### Admin
- `GET /admin/dashboard` - Dashboard
- `GET /admin/products` - Manajemen produk
- `GET /admin/orders` - Manajemen order
- `GET /admin/users` - Manajemen user

## 🤝 Kontribusi

Silakan fork repository ini dan buat pull request untuk kontribusi Anda.

## 📄 Lisensi

Project ini dilisensikan di bawah MIT License. Lihat file LICENSE untuk detail lebih lanjut.

## 📞 Kontak & Support

Jika ada pertanyaan atau masalah, silakan buat issue di repository ini.

---

**Built with ❤️ for Entrepreneurship Course Final Project**

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
