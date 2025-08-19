# ⚡ Energy Dashboard

A web-based energy monitoring dashboard built with **Laravel**, **Inertia.js**, **Vue.js**, and **MySQL**.  
This project collects voltage, current, and energy readings and visualizes them with interactive charts.

---

## 🚀 Features

- Live energy readings stored in MySQL (`energy_readings` table).
- Multi-metric charts (Voltage, Current, Energy).
- Authentication system (Laravel Breeze/Jetstream if enabled).
- RESTful API endpoints for energy data.
- Responsive UI powered by Vue + Tailwind.

---

## 🛠️ Tech Stack

- **Backend**: Laravel 10+ (PHP 8.1+)
- **Frontend**: Vue 3 + Inertia.js
- **Database**: MySQL (XAMPP for local dev)
- **Charts**: Chart.js
- **Version Control**: Git + GitHub

---

## ⚙️ Installation Guide

### 1. Clone Repository

git clone https://github.com/Nazmy12/energy-dashboard.git
cd energy-dashboard

2. Install Dependencies
composer install
npm install

3. Setup Environment

Copy .env.example to .env:

cp .env.example .env


Update database config in .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=energy_dashboard
DB_USERNAME=root
DB_PASSWORD=

4. Generate App Key
php artisan key:generate

5. Run Migrations
php artisan migrate

6. Run Development Servers

Backend (Laravel):

php artisan serve


Frontend (Vite):

npm run dev
