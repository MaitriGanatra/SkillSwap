# 🔄 SkillSwap

A full-stack web application where users can list their skills and request to swap them with others — built with **Laravel 12**, **Blade**, and **Tailwind CSS**.

---

## ✨ Features

### 👤 Users
- Register, log in, and manage their profile
- List skills they can offer
- Browse other users' skills
- Send and manage skill-swap requests
- Message other users in conversations
- Earn certificates upon completing a skill swap
- View a leaderboard of top swappers

### 🛡️ Admin Panel
- Dashboard with platform statistics
- Manage users (view, edit, ban)
- Manage skills and swap requests
- Issue and view certificates
- Export data to Excel (filter by keyword, date range, and section)

---

## 🛠️ Tech Stack

| Layer       | Technology                          |
|-------------|-------------------------------------|
| Backend     | Laravel 12 (PHP 8.2+)               |
| Frontend    | Blade templates, Tailwind CSS       |
| Auth        | Laravel Breeze                      |
| Database    | MySQL (SQLite for local dev)        |
| Excel Export| PhpSpreadsheet                      |
| Mail        | SMTP (Gmail)                        |

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL (or use SQLite for local dev)

### Installation

```bash
# 1. Clone the repo
git clone https://github.com/YOUR_USERNAME/skillswap.git
cd skillswap

# 2. Install PHP dependencies
composer install

# 3. Install JS dependencies
npm install

# 4. Set up environment
cp .env.example .env
php artisan key:generate

# 5. Configure your database in .env, then run migrations
php artisan migrate

# 6. Build frontend assets
npm run build

# 7. Start the development server
php artisan serve
```

Visit `http://localhost:8000`

### Quick Setup (single command)
```bash
composer run setup
```

---

## ⚙️ Environment Variables

Copy `.env.example` to `.env` and fill in:

```env
APP_NAME=SkillSwap
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=skillswap
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_FROM_ADDRESS=your@gmail.com
MAIL_FROM_NAME="SkillSwap"
```

> Never commit your `.env` file. It is already excluded by `.gitignore`.

---

## 📁 Project Structure

```
app/
├── Http/Controllers/
│   ├── admin/        # Admin panel controllers
│   ├── User/         # User-facing controllers
│   └── Auth/         # Authentication
├── Models/           # Eloquent models (User, Skill, SkillRequest, etc.)
resources/views/
├── admin/            # Admin Blade templates
├── user/             # User Blade templates
├── auth/             # Login / register pages
database/
├── migrations/       # All database schema migrations
```

---

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).
