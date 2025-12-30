# 🚀 Mevolut Task Manager

> **Stop drowning in sticky notes.** This isn't just another boring to-do app. It's a premium, fintech-inspired task manager that actually makes you *want* to be productive.

Built with ❤️ using Laravel 11, Tailwind CSS, and a whole lot of Electric Lime.

---

## 🎯 Why This Exists

Let's be honest - most task managers are either:
- Too complicated (looking at you, enterprise project management tools)
- Too ugly (we won't name names)
- Too expensive (seriously, $30/month for a checkbox?)

**Mevolut Task Manager** is different. It's:
- ✨ **Beautiful** - Premium fintech design that doesn't look like it's from 2010
- 🎯 **Smart** - Eisenhower Matrix built-in (because not all tasks are created equal)
- 🚀 **Fast** - Laravel 11 + Vite = blazing fast
- 💰 **Free** - Open source, baby!

---

## 🌟 What Makes It Special

### The Design 🎨
Forget boring blue buttons. We're talking:
- **Electric Lime accents** (#D9FF2E) that pop
- **Ultra-dark mode** (#0A0A0A) that's easy on the eyes
- **Glassmorphism** everywhere (because frosted glass is cool)
- **Smooth animations** that make you feel like you're using a $100/month SaaS

### The Eisenhower Matrix 🧠
Not all tasks are equal. Some are urgent AND important (🔥 **Do First**), others are just... not (📋 **Eliminate**).

We built the Eisenhower Matrix right into the app:
- **🔥 Do First** - Urgent & Important (Electric Lime badge)
- **📅 Schedule** - Important but not urgent (Blue badge)
- **⚡ Delegate** - Urgent but not important (Amber badge)
- **📋 Eliminate** - Neither urgent nor important (Gray badge)

Just pick a quadrant when creating a task. No PhD required.

### The Features ⚡
- **Authentication** - Your tasks are yours. Period.
- **Smart Filters** - All, Pending, Completed, or by priority
- **Due Dates** - Set deadlines and get visual alerts when they're approaching
- **One-Click Completion** - Check that box and feel the dopamine
- **Responsive Design** - Looks amazing on your phone, tablet, or 4K monitor
- **Status Pills** - See at a glance: Pending, Completed, or Overdue

---

## 🚀 Quick Start

### Prerequisites
You'll need:
- PHP 8.2+ (because we're not living in 2015)
- Composer (for PHP packages)
- Node.js & npm (for the fancy UI stuff)
- A database (MySQL, PostgreSQL, or SQLite - we're not picky)

### Installation (5 minutes, tops)

**1. Clone this bad boy:**
```bash
git clone https://github.com/maxraver1/Task-Manager-Laravel.git
cd Task-Manager-Laravel
```

**2. Install the dependencies:**
```bash
composer install
npm install
```

**3. Set up your environment:**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Configure your database:**
Open `.env` and update these lines:
```env
DB_CONNECTION=mysql
DB_DATABASE=task_manager
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

**5. Run the migrations:**
```bash
php artisan migrate
```

**6. Build the assets:**
```bash
npm run build
```

**7. Fire it up:**
```bash
php artisan serve
```

**8. Open your browser:**
Go to `http://127.0.0.1:8000` and prepare to be amazed.

---

## 🎮 How to Use

### First Time?
1. **Register** - Create your account (it's free, no credit card BS)
2. **Create a task** - Click "New Task" in the sidebar
3. **Pick a priority** - Choose your Eisenhower quadrant (the 2x2 grid)
4. **Set a deadline** - Optional, but helpful
5. **Watch it appear** - With a beautiful priority badge

### Daily Workflow
1. **Check your "Do First" tasks** - These are your 🔥 priorities
2. **Complete tasks** - Click the checkbox, feel accomplished
3. **Filter as needed** - Use the sidebar to focus
4. **Add new tasks** - Keep your brain empty, let the app remember

---

## 🎨 Design System

We didn't just slap some colors together. This is a **premium fintech design system** called Mevolut.

### Colors
- **Electric Lime** - `#A8C71B` (main), `#D9FF2E` (accents)
- **Ultra Dark** - `#0A0A0A` (background), `#141414` (cards)
- **Charcoal** - `#2A2A2A` (borders)

### Typography
- **Font Family** - Inter (300-900 weights)
- **Hierarchy** - Clear, readable, professional

### Components
- **Glass Cards** - Frosted glass effect with backdrop blur
- **Status Pills** - Rounded badges with animated dots
- **Priority Badges** - Color-coded with icons
- **Buttons** - Electric Lime primary, subtle secondary
- **Inputs** - Premium styling with focus states

---

## 🛠️ Tech Stack

**Backend:**
- Laravel 11 (PHP 8.2+)
- MySQL/PostgreSQL/SQLite
- Laravel Breeze (authentication)

**Frontend:**
- Blade Templates
- Tailwind CSS (custom config)
- Vite (for fast builds)
- Inter Font Family

**Features:**
- Eisenhower Matrix prioritization
- Real-time status updates
- Responsive design
- Glassmorphism UI
- Custom animations

---

## 📸 Screenshots

### Task List
Beautiful glassmorphic cards with priority badges and status pills.

### Create Task
Visual 2x2 Eisenhower Matrix selector - no confusing dropdowns.

### Priority Badges
Color-coded badges that actually make sense:
- 🔥 Electric Lime = Do it NOW
- 📅 Blue = Schedule it
- ⚡ Amber = Delegate it
- 📋 Gray = Maybe don't do it

---

## 🚧 Roadmap

What's coming next? (Vote with ⭐ stars!)

- [ ] **Team Collaboration** - Share tasks with your team
- [ ] **Mobile App** - Native iOS/Android or PWA
- [ ] **Calendar View** - See your tasks on a calendar
- [ ] **Recurring Tasks** - Set it and forget it
- [ ] **File Attachments** - Attach files to tasks
- [ ] **Subtasks** - Break down complex tasks
- [ ] **Time Tracking** - See how long tasks take
- [ ] **Analytics** - Productivity insights
- [ ] **Integrations** - Slack, Google Calendar, etc.
- [ ] **AI Suggestions** - Smart task prioritization

---

## 💡 Pro Tips

1. **Use the Eisenhower Matrix** - It's there for a reason. Not everything is urgent.
2. **Set realistic deadlines** - Overdue tasks turn red. Don't let your whole list be red.
3. **Review weekly** - Spend 10 minutes every Sunday planning your week.
4. **Eliminate ruthlessly** - If it's not urgent AND not important, why are you doing it?
5. **One thing at a time** - Focus on your "Do First" tasks before anything else.

---

## 🤝 Contributing

Found a bug? Have an idea? Want to make it even better?

1. Fork the repo
2. Create a branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

**Coding Standards:**
- Follow PSR-12 for PHP
- Use conventional commits (`feat:`, `fix:`, `docs:`, etc.)
- Keep it clean, keep it simple

---

## 📝 License

MIT License - do whatever you want with it. Build a SaaS, sell it, modify it, just don't blame us if something breaks.

See [LICENSE](LICENSE.md) for details.

---

## 🙏 Acknowledgments

- **Laravel** - For making PHP enjoyable
- **Tailwind CSS** - For making CSS bearable
- **Eisenhower** - For the matrix (the productivity one, not the movie)
- **You** - For actually reading this README

---

## 📧 Contact

Built by **Mostapha Mchichi**

- GitHub: [@maxraver1](https://github.com/maxraver1)
- Project: [Task Manager Laravel](https://github.com/maxraver1/Task-Manager-Laravel)

---

## ⭐ Star This Repo

If this saved you from sticky note hell, give it a star! It helps others find it too.

---

**Now stop reading and start doing.** 🚀

Your tasks aren't going to complete themselves.

*(Unless you delegate them. That's what the ⚡ Delegate quadrant is for.)*
