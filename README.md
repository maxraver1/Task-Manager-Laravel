# Mevolut Task Manager

A task manager built with Laravel 11 and Tailwind CSS. I got tired of using ugly to-do apps, so I built this one with the Eisenhower Matrix built in and a design that doesn't hurt to look at.

## What it does

This is a personal task manager with priority-based organization. The main thing that sets it apart is the Eisenhower Matrix integration - when you create a task, you pick which quadrant it belongs to (urgent/important, important/not urgent, etc). The UI reflects this with different colored badges.

It's got user authentication so everyone gets their own workspace. Tasks can have deadlines, and you can filter by status or priority. The design uses a dark theme with electric lime accents and glassmorphism effects.

## The Eisenhower Matrix thing

The app uses the Eisenhower Matrix for prioritization:

- **Do First** - Urgent and important (gets an electric lime badge)
- **Schedule** - Important but not urgent (blue badge)
- **Delegate** - Urgent but not important (amber badge)  
- **Eliminate** - Neither urgent nor important (gray badge)

When you create a task, you just click on the quadrant in a 2x2 grid. Way easier than trying to remember what each priority level means.

## Features

- User authentication (Laravel Breeze)
- Create/edit/delete tasks
- Eisenhower Matrix prioritization
- Due dates with overdue highlighting
- Filter by status (all/pending/completed) or priority
- One-click task completion
- Responsive design
- Dark theme with glassmorphism


## Installation

Requirements:
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL, PostgreSQL, or SQLite

Steps:

```bash
# Clone the repo
git clone https://github.com/maxraver1/Task-Manager-Laravel.git
cd Task-Manager-Laravel

# Install dependencies
composer install
npm install

# Set up environment
cp .env.example .env
php artisan key:generate

# Configure database in .env
# DB_CONNECTION=mysql
# DB_DATABASE=task_manager
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Build assets
npm run build

# Start the server
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

## Usage

Register for an account, then you can start creating tasks. When you create a task, you'll see a 2x2 grid representing the Eisenhower Matrix - just click the quadrant that fits your task. 

Use the sidebar to filter tasks by status or priority. Click the checkbox on any task to mark it complete.

## Tech Stack

**Backend:**
- Laravel 11
- MySQL/PostgreSQL/SQLite
- Laravel Breeze for auth

**Frontend:**
- Blade templates
- Tailwind CSS
- Vite
- Inter font

## Design

The color scheme is based on electric lime (#A8C71B) with an ultra-dark background (#0A0A0A). Cards use glassmorphism with backdrop blur. Priority badges are color-coded:

- Electric lime for "Do First"
- Blue for "Schedule"
- Amber for "Delegate"
- Gray for "Eliminate"

## Contributing

If you want to contribute:

1. Fork it
2. Create a feature branch
3. Make your changes
4. Submit a pull request

Try to follow PSR-12 for PHP code.

## License

MIT License. See LICENSE.md for details.

## Contact

Built by Mostapha Mchichi  
GitHub: [@maxraver1](https://github.com/maxraver1)

