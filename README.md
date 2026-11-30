# E-Raport 2026

E-Raport 2026 is a full-stack academic report card and grading management web application built with **Laravel 13 (PHP 8.3)**, **PostgreSQL (Supabase)**, **Bootstrap 5.3**, and **Chart.js**, deployed serverlessly on **Vercel**.

---

## Live Demo

- **Production URL:** [https://e-raport-2026.vercel.app](https://e-raport-2026.vercel.app)
- **Demo Accounts** *(available as 1-click login buttons on the login page)*:

| Role | Username / NIS | Password | Dummy 2FA OTP |
| :--- | :--- | :--- | :--- |
| **Admin** | `demo.admin` | `demo123` | `123456` |
| **Teacher (Guru)** | `demo.guru` | `demo123` | `123456` |
| **Student (Siswa)** | `2026001` | `demo123` | `123456` |

*(Demo accounts are protected from password changes and deletion so the live showcase remains intact.)*

---

## Key Features

- **Role-Based Dashboards (`Admin`, `Guru`, `Student`):**
  - **Admin:** Per-grade student distribution doughnut charts (Grades 10, 11, 12), Academic Summary metrics, Top 10 Students leaderboard, course average scores with predicate badges, user/teacher & student management, course assignment, Excel bulk student import, class promotion/migration, and individual/bulk PDF report card export.
  - **Teacher (Guru):** Overview of assigned courses by semester/major and interactive score + *Capaian Pembelajaran* input.
  - **Student (Siswa):** Academic year & semester grade filter, final score & predicate breakdown, and personal PDF report card download.
- **UI/UX & Personalization:**
  - Dedicated **Web Settings** page with **Display Mode** (`Light`, `Dark`, `System Default`) and **Language** (`Bahasa Indonesia`, `English`).
  - Sticky transparent glassmorphism navbar, Material Design Icons (`@mdi/font`), and card-style dropdowns.
- **Account Security:**
  - Dedicated **Account Settings** page and a 2-step **Microsoft Authenticator (Dummy 2FA)** verification flow for development/portfolio demonstration.

---

## Tech Stack

- **Backend:** PHP 8.3, Laravel 13
- **Database:** PostgreSQL (Supabase Session Pooler) / SQLite for local testing
- **Frontend:** Blade, Bootstrap 5.3, Material Design Icons (`@mdi/font`), Chart.js, DataTables, Vite
- **Packages:** `barryvdh/laravel-dompdf` (PDF export), `maatwebsite/excel` (Excel import)
- **Deployment:** Vercel (`vercel-php@0.7.3`)

---

## Local Setup

```bash
git clone https://github.com/kkevinsm/E-Raport-2026.git
cd E-Raport-2026

composer install
cp .env.example .env
php artisan key:generate

php artisan migrate --seed
npm install && npm run build
php artisan serve
```

### Run Tests

```bash
php artisan test
```
