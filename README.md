# 🚀 DevTrack Pro — PHP Edition

> A complete rebuild of the original React/Node.js DevTrack Pro using **Pure PHP, HTML5, CSS3, Vanilla JavaScript, and MySQL**.
> Color Theme: **Teal Lightning** 🌊⚡

---

## 📁 Project Structure

```
Devtrack-Pro-PHP/
├── assets/
│   ├── css/style.css          # Global styles (Teal Lightning theme)
│   └── js/app.js              # Sidebar toggle, modal helpers, filter logic
├── config/
│   ├── db.php                 # PDO database connection
│   └── auth.php               # Session & login helpers
├── database/
│   └── devtrack_pro.sql       # Full SQL schema + sample data
├── includes/
│   ├── head.php               # HTML <head> + open tags
│   ├── sidebar.php            # Left sidebar navigation
│   ├── navbar.php             # Top navbar
│   └── footer.php             # Closes tags + Chart.js + app.js
├── pages/
│   ├── projects.php           # Projects list with CRUD
│   ├── project_detail.php     # Single project (tasks, milestones)
│   ├── payments.php           # Payments CRUD
│   ├── meetings.php           # Meetings CRUD
│   └── analytics.php          # Charts & analytics
├── index.php                  # Dashboard
├── login.php                  # Login form
├── logout.php                 # Session destroy
├── .htaccess                  # Apache config
└── README.md
```

---

## ⚙️ Setup in XAMPP

### 1. Place the project

```
C:\xampp\htdocs\Devtrack-Pro-PHP\
```

### 2. Start XAMPP → Apache + MySQL

### 3. Import the Database

1. Open http://localhost/phpmyadmin
2. Click **Import** → choose `database/devtrack_pro.sql` → **Go**

### 4. Configure DB (if needed)

Edit `config/db.php`:

```php
define('DB_USER', 'root');
define('DB_PASS', '');   // empty by default in XAMPP
```

### 5. Open in Browser

http://localhost/Devtrack-Pro-PHP/

---

## 🔐 Demo Login

| Email | admin@devtrack.com |
| Password | password123 |

---

## 🌐 Pages

| Page           | URL                                             |
| -------------- | ----------------------------------------------- |
| Dashboard      | /Devtrack-Pro-PHP/                              |
| Projects       | /Devtrack-Pro-PHP/pages/projects.php            |
| Project Detail | /Devtrack-Pro-PHP/pages/project_detail.php?id=1 |
| Payments       | /Devtrack-Pro-PHP/pages/payments.php            |
| Meetings       | /Devtrack-Pro-PHP/pages/meetings.php            |
| Analytics      | /Devtrack-Pro-PHP/pages/analytics.php           |

---

## 🛠️ Tech Stack

PHP 8 · MySQL · HTML5 · CSS3 · Vanilla JS · Chart.js 4 · Apache/XAMPP

## 🎨 Color Palette — Teal Lightning

`#041421` Deep Navy · `#042630` Dark Teal · `#4c7273` Teal · `#86b9b0` Light Teal · `#d0d6d6` Soft Gray
