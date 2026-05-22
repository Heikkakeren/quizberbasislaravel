# 📱 QuizLaravel - CRUD Quiz Application

Aplikasi Quiz berbasis Laravel dengan fitur CRUD lengkap untuk admin dan interface user-friendly untuk peserta quiz.

## ✨ Fitur Utama

### 🔐 Admin Panel
- ✅ **CRUD Quiz** - Buat, lihat, edit, dan hapus quiz
- ✅ **CRUD Produk** - Kelola inventory produk
- ✅ **CRUD Kategori** - Organisir quiz dan produk
- ✅ **Dashboard Admin** - Statistik dan monitoring
- 🔒 **Authorization** - Hanya admin yang bisa akses

### 👥 User Dashboard
- 📚 **Lihat Quiz Aktif** - List quiz yang tersedia
- ❓ **Informasi Quiz** - Durasi, tingkat kesulitan, score kelulusan
- 🎯 **Siap Mengerjakan** - Interface siap untuk quiz
- 🏆 **Tracking Hasil** - Monitor hasil quiz (dalam pengembangan)

## 🎯 CRUD Status

| Fitur | Create | Read | Update | Delete |
|-------|--------|------|--------|--------|
| Quiz | ✅ | ✅ | ✅ | ✅ |
| Produk | ✅ | ✅ | ✅ | ✅ |
| Kategori | ✅ | ✅ | ✅ | ✅ |
| Soal | 🔄 | 🔄 | 🔄 | 🔄 |
| Jawaban | 🔄 | 🔄 | 🔄 | 🔄 |

(✅ = Sudah, 🔄 = Dalam Pengembangan)

## 🚀 Setup & Running

### 1. Jalankan Migrations
```bash
php artisan migrate
```

### 2. Seeder Data (Opsional)
```bash
php artisan db:seed
```

### 3. Jika Database Sudah Ada
```bash
php artisan migrate:fresh  # Reset dan migrate
```

## 📋 Database Schema

### Quiz Table
```
- id
- title (string)
- description (text)
- image (string)
- difficulty (easy|medium|hard)
- duration (integer - menit)
- pass_score (integer - %)
- category_id (foreign)
- is_active (boolean)
```

### Question Table
```
- id
- quiz_id (foreign)
- question (text)
- image (string)
- order (integer)
```

### Answer Table
```
- id
- question_id (foreign)
- answer (text)
- is_correct (boolean)
- order (integer)
```

### QuizResult Table
```
- id
- user_id (foreign)
- quiz_id (foreign)
- score (integer)
- correct_answers (integer)
- total_questions (integer)
- is_passed (boolean)
- completed_at (timestamp)
```

## 🔐 Authentication & Authorization

### Role System
- **Admin** - Akses penuh ke admin panel
- **User** - Akses ke dashboard user dan quiz

### Middleware
- `auth` - Pengguna harus login
- `admin` - Hanya admin yang bisa akses `/admin/*`

### Cara Set Role Admin
```php
// Di database atau seeder
$user->role = 'admin';
$user->save();
```

## 🎨 Design Highlight

- 🌈 **Modern UI** - Gradient, shadow, dan hover effects
- 📱 **Responsive** - Bekerja di mobile, tablet, desktop
- ♿ **Accessible** - Semantic HTML dan ARIA labels
- ⚡ **Fast** - Image optimization dan lazy loading

## 📝 Routes

### Public
```
GET  / - Home
GET  /products - Lihat produk
GET  /products/{id} - Detail produk
```

### Authenticated
```
GET  /dashboard - User/Admin Dashboard
GET  /profile - Edit profile
PATCH /profile - Update profile
DELETE /profile - Hapus account
```

### Admin Only
```
GET    /admin - Admin Dashboard
GET    /admin/quizzes - List Quiz
POST   /admin/quizzes - Create Quiz
GET    /admin/quizzes/create - Form Create
GET    /admin/quizzes/{id}/edit - Form Edit
PUT    /admin/quizzes/{id} - Update Quiz
DELETE /admin/quizzes/{id} - Delete Quiz

GET    /admin/products - List Produk
POST   /admin/products - Create Produk
GET    /admin/products/create - Form Create
GET    /admin/products/{id}/edit - Form Edit
PUT    /admin/products/{id} - Update Produk
DELETE /admin/products/{id} - Delete Produk

GET    /admin/categories - List Kategori
POST   /admin/categories - Create Kategori
GET    /admin/categories/create - Form Create
GET    /admin/categories/{id}/edit - Form Edit
PUT    /admin/categories/{id} - Update Kategori
DELETE /admin/categories/{id} - Delete Kategori
```

## 🛠️ Tech Stack

- **Backend** - Laravel 11
- **Frontend** - Blade Templates + Tailwind CSS
- **Database** - MySQL/SQLite
- **Icons** - Emoji + Custom SVG

## 📦 Next Steps

1. ✅ CRUD Quiz - SELESAI
2. ✅ CRUD Produk - SELESAI
3. ✅ Dashboard Terpisah - SELESAI
4. 🔄 CRUD Soal & Jawaban - DALAM PROSES
5. 🔄 Quiz Engine - DALAM PROSES
6. 🔄 Results & Scoring - AKAN DATANG
7. 🔄 Leaderboard - AKAN DATANG

## 📂 File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── QuizController.php
│   │   │   ├── ProductController.php
│   │   │   └── CategoryController.php
│   │   └── ProductController.php (user)
│   └── Middleware/
│       └── IsAdmin.php
├── Models/
│   ├── Quiz.php
│   ├── Question.php
│   ├── Answer.php
│   ├── QuizResult.php
│   ├── Product.php
│   ├── Category.php
│   └── User.php

resources/views/
├── admin/
│   ├── dashboard.blade.php
│   ├── quizzes/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   ├── products/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   └── categories/
│       └── ...
└── dashboard.blade.php (user + admin)

database/migrations/
├── 2026_03_06_000000_create_quizzes_table.php
├── 2026_03_06_000001_create_questions_table.php
├── 2026_03_06_000002_create_answers_table.php
└── 2026_03_06_000003_create_quiz_results_table.php
```

## ❓ FAQ

**Q: Bagaimana cara membuat user menjadi admin?**
A: Update kolom `role` di tabel `users` menjadi 'admin'

**Q: Bisakah saya ubah difficulty atau duration?**
A: Ya, di form edit quiz, ada dropdown untuk difficulty dan input untuk duration

**Q: Apakah soal dan jawaban sudah selesai?**
A: Belum, masih dalam pengembangan di sprint berikutnya

---

✨ **Dibuat dengan ❤️ menggunakan Laravel & Tailwind CSS**
