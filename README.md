# Professional Task Manager (Laravel & Tailwind)

A sleek, modern, and highly functional Task Management system built with **Laravel 11**, **Tailwind CSS**, and **Blade**. This application features a premium "Warm Dark Blue" aesthetic with glassmorphism effects, comprehensive CRUD functionality, and integrated user authentication.

---

## ✨ Key Features

- **🔐 Secure User Authentication**: Private workspaces using Laravel Breeze. Each user manages their own tasks.
- **🛠️ Full CRUD Functionality**: Create, Read, Update, and Delete tasks with ease.
- **🕒 Task Scheduling**: Add specific dates and times (`due_at`) to your tasks.
- **🚨 Overdue Alerts**: Tasks are automatically highlighted in red if the deadline has passed.
- **🔘 Instant Status Toggles**: Mark tasks as completed or pending directly from the list with a single click.
- **🔍 Smart Filtering**: Filter tasks by "All", "Pending", or "Completed" status.
- **💎 Premium UI/UX**: 
    - Glassmorphism design system.
    - Responsive layouts for Mobile & Desktop.
    - Smooth transition animations and hover effects.
    - Show/Hide password toggles on login and registration pages.

---

## 🚀 Tech Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Blade Components, Tailwind CSS
- **Database**: MySQL / PostgreSQL / SQLite
- **Auth**: Laravel Breeze
- **Date Handling**: Carbon

---

## 📦 Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/maxraver1/Task-Manager-Laravel.git
   cd Task-Manager-Laravel
   ```

2. **Install dependencies:**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure Database:**
   Update your `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_manager
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

6. **Start the Server:**
   ```bash
   php artisan serve
   ```

---

## 🎨 Design Philosophy

This project prioritizes **Visual Excellence**. Instead of generic system colors, it uses a custom-curated palette:
- **Background**: `#0f172a` (Warm Dark Slate)
- **Cards**: Translucent blue with `backdrop-blur`
- **Typography**: Inter (Modern Geometric Sans-Serif)

---

## 🛠️ Usage

- **Register**: Create an account to get your private task dashboard.
- **Create**: Use the "New Task" button to schedule something.
- **Filter**: Use the status pills at the top to navigate your workload.
- **Toggle**: Click the checkbox on the left of any task card to toggle completion status instantly.

## 📄 License
The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
