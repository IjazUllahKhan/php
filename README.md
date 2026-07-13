# 🐘 PHP Practice Repository

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=flat&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=flat&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat&logo=javascript&logoColor=black)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?style=flat&logo=jquery&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=flat&logo=xampp&logoColor=white)

A hands-on collection of PHP learning exercises, mini-projects, and practical implementations built while learning back-end web development. This repository documents a progression from core PHP syntax to session/cookie-based authentication, MySQLi & PDO database work, AJAX-driven CRUD applications, and a full mini social-network clone.

> 💡 Every project here was written to _practice a specific concept_ — some are single-file experiments, others are complete mini-applications with their own database schema.

---

## 📑 Table of Contents

- [Features](#-features)
- [Technologies Used](#-technologies-used)
- [Repository Structure](#-repository-structure)
- [Projects Overview](#-projects-overview)
- [PHP Concepts Covered](#-php-concepts-covered)
- [Learning Outcomes](#-learning-outcomes)
- [How to Run](#-how-to-run)
- [Notes](#-notes)
- [Future Improvements](#-future-improvements)
- [Author](#-author)

---

## ✨ Features

- ✅ **CRUD Operations** — implemented three different ways (plain PHP/MySQLi, AJAX + jQuery, and a PDO-based REST-style API)
- 🔐 **Authentication Systems** — both cookie-based and session-based login/registration flows
- 🍪 **Cookie Handling** — setting, reading, and expiring cookies (`setcookie`, `$_COOKIE`)
- 🗂️ **Session Management** — `session_start()`, storing/retrieving/destroying session data
- 📝 **Form Handling & Validation** — text, email, password, radio, checkbox, select, and textarea inputs with server-side sanitization (`htmlspecialchars`, `trim`)
- 📤 **File Upload Practice** — multipart form handling with `$_FILES`
- 🗄️ **Database Connectivity** — both procedural (`mysqli_connect`) and object-oriented (`new mysqli(...)`) styles, plus PDO with prepared statements
- 🔍 **Search & Pagination** — implemented in the AJAX CRUD and Bootstrap CRUD projects
- ⚡ **AJAX-Driven Interfaces** — dynamic table updates without page reloads using jQuery `$.post` and the native `fetch()` API
- 🔗 **JSON REST-style APIs** — `schoolapi`, `boostrapcrud/api.php`, and `social_network_php/api.php` all return JSON responses
- 🧱 **OOP-Style Database Access** — MySQLi objects and PDO objects with prepared statements
- 🔁 **Recursive Functions & Algorithms** — factorial calculation, min/max search, multi-parameter functions
- 💬 **Full Mini Social Network** — posts, likes, comments, friend requests, private messaging, and notifications built on a PDO + JSON API backend

---

## 🛠️ Technologies Used

| Technology                    | Purpose                                                                         |
| ----------------------------- | ------------------------------------------------------------------------------- |
| **PHP**                       | Core server-side logic (procedural & OOP)                                       |
| **MySQL / MariaDB**           | Relational database for all CRUD & auth projects                                |
| **MySQLi** (procedural & OOP) | Database access in most CRUD/auth projects                                      |
| **PDO**                       | Prepared-statement based database access (`boostrapcrud`, `social_network_php`) |
| **HTML5**                     | Page structure and forms                                                        |
| **CSS3**                      | Custom styling (`style.css` files, gradients, cards)                            |
| **Bootstrap 5**               | Responsive UI components, modals, navbars                                       |
| **JavaScript (Vanilla)**      | DOM manipulation, `fetch()` calls, form interactivity                           |
| **jQuery**                    | AJAX requests and DOM events in `ajax_crud`                                     |
| **AJAX**                      | Asynchronous data loading (search, pagination, CRUD without reloads)            |
| **JSON**                      | Data interchange for all API-style endpoints                                    |
| **SweetAlert2**               | Polished confirmation/alert dialogs                                             |
| **Font Awesome**              | Icons across the Bootstrap-based UIs                                            |
| **XAMPP / Apache**            | Local development server environment                                            |

---

## 📁 Repository Structure

```
practice/
├── ajax_crud/                # AJAX + jQuery CRUD with live search & pagination
├── boostrapcrud/              # Modern Bootstrap 5 CRUD backed by a PDO REST API
├── cookie_login_system/       # Cookie-based authentication system
│   ├── assets/                 # Stylesheet
│   ├── includes/                # DB connection
│   └── pages/                   # auth, login, dashboard, logout
├── session_login_system/      # Session-based authentication system
│   ├── assets/
│   ├── includes/
│   └── pages/
├── schoolapi/                 # JSON API for staff management (CRUD + login)
├── social_network_php/        # Full-featured social network clone (PDO + JSON API)
├── p12_form/                  # Multi-field registration form + result page
├── p13_form/                  # File upload form (early/incomplete experiment)
├── p14_db/                    # First MySQLi database + static CRUD UI
├── p15_crud/                  # Complete CRUD app with search
├── p17_form_handling/         # Cookies, sessions, $_SERVER, file uploads, recursion
├── p18_db/                    # Session-based signup/login UI + SQL schema
└── p1.php – p16.php            # Root-level PHP fundamentals scripts
```

---

## 📊 Projects Overview

| Folder                                                      | Description                                                                                                                                                                                                                                                                                     | Key Concepts                                                                                                         |
| ----------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| **p1–p9, p16 (root files)**                                 | Individual scripts practicing PHP fundamentals: variables, echo, arithmetic, if/elseif/else, do-while loops, `foreach`, indexed & associative arrays, multi-dimensional arrays, and custom functions                                                                                            | Variables, control structures, loops, arrays, functions                                                              |
| **p10_function.php / p11_function.php / p11_factorial.php** | Function practice with default parameter values, finding min/max in an array, and an iterative factorial calculator                                                                                                                                                                             | Default parameters, functions, iteration                                                                             |
| **p12_form**                                                | A styled registration form (username, email, password, gender, hobbies, country, message) that posts to `process.php`, which sanitizes input with `htmlspecialchars()`/`trim()` and displays a formatted summary                                                                                | Form handling, `$_POST`, input sanitization, XSS prevention                                                          |
| **p13_form**                                                | A minimal, unfinished file-upload form experiment                                                                                                                                                                                                                                               | File upload basics (`enctype="multipart/form-data"`)                                                                 |
| **p14_db**                                                  | First database-connected project: a MySQLi connection file and a static "User Management" table UI styled for Bootstrap                                                                                                                                                                         | MySQLi OOP connection, static CRUD scaffold                                                                          |
| **p15_crud**                                                | A complete CRUD application — add, edit, delete, and search users stored in MySQL, with a JS-based client-side validation hook                                                                                                                                                                  | MySQLi OOP, `mysqli_real_escape_string`, GET-based search, form validation                                           |
| **p17_form_handling**                                       | A set of numbered practice scripts covering cookies (`setcookie`, `$_COOKIE`), sessions (`$_SESSION`), file uploads (`$_FILES`), inspecting `$_SERVER`, exception-based MySQLi connections, and a recursive factorial function                                                                  | Cookies, sessions, superglobals, exception handling, recursion                                                       |
| **p18_db**                                                  | A Bootstrap-styled "Create Account / Login" UI with a matching SQL schema (`MYDATABASE.sql`) for a small social app                                                                                                                                                                             | `session_start()`, DB schema design, Bootstrap forms                                                                 |
| **ajax_crud**                                               | A jQuery + AJAX-powered CRUD app with modal-based Add/Edit forms, live search, and server-side pagination rendered via `fetch.php`                                                                                                                                                              | AJAX (`$.post`), dynamic HTML injection, pagination logic                                                            |
| **boostrapcrud**                                            | A polished, modern CRUD dashboard using the Fetch API and a PDO-backed `api.php` REST-style endpoint (`fetch`, `add`, `update`, `delete`, `get` actions), with SweetAlert2 confirmations                                                                                                        | PDO prepared statements, REST-style routing, JSON responses                                                          |
| **cookie_login_system**                                     | A complete authentication flow (register/login/logout/dashboard) that identifies logged-in users via a `user_email` cookie                                                                                                                                                                      | `setcookie()`, cookie expiration, guarded dashboard access                                                           |
| **session_login_system**                                    | The session-based counterpart to the cookie login system, using `$_SESSION['user_email']` to track the logged-in user                                                                                                                                                                           | `session_start()`, `session_destroy()`, session-guarded routes                                                       |
| **schoolapi**                                               | A small JSON API for managing school staff records (register, list, update, delete) plus an admin login endpoint                                                                                                                                                                                | MySQLi OOP, `json_encode()`, simple API design                                                                       |
| **social_network_php**                                      | The most advanced project — a mini Facebook-style app with a single `api.php` action-router backend (PDO + prepared statements), covering registration with hashed passwords, posts, likes, comments, friend requests, private messaging, and notifications, all driven by a JS/Fetch front end | PDO, `password_hash()`/`password_verify()`, relational schema design, action-based REST API, real-time-style polling |

---

## 🧠 PHP Concepts Covered

**Language Fundamentals**

- Variables, string interpolation, arithmetic operators
- `if / elseif / else`, `switch` statements
- `while`, `do-while`, and `foreach` loops
- Indexed, associative, and multi-dimensional arrays
- User-defined functions, default parameter values, recursion

**Forms & User Input**

- `$_POST`, `$_GET`, and `$_SERVER` superglobals
- Input sanitization with `htmlspecialchars()` and `trim()`
- Radio buttons, checkboxes (`name[]` arrays), select dropdowns, textareas
- File uploads via `$_FILES` and `multipart/form-data`

**State Management**

- Cookies: `setcookie()`, reading `$_COOKIE`, expiring cookies for logout
- Sessions: `session_start()`, `$_SESSION`, `session_destroy()`

**Database Access**

- Procedural MySQLi (`mysqli_connect`, `mysqli_query`)
- Object-oriented MySQLi (`new mysqli(...)`, `->query()`, `->prepare()`)
- PDO with prepared statements and bound parameters
- Basic SQL injection mitigation (`mysqli_real_escape_string`, `intval`, parameter binding)
- Exception-based error handling (`mysqli_report`, `try/catch`)

**APIs & AJAX**

- Building JSON endpoints with `json_encode()` / `json_decode()`
- Action-based routing in a single `api.php` file
- Consuming APIs from JavaScript via jQuery (`$.post`) and the Fetch API
- Client-side search and server-side pagination

**Security Basics**

- Password hashing with `password_hash()` / `password_verify()`
- XSS mitigation with `htmlspecialchars()`
- Authorization guards on protected pages (session/cookie checks)

---

## 🎯 Learning Outcomes

Working through this repository has built practical, project-based experience in:

- Writing clean procedural and object-oriented PHP for real-world use cases
- Designing and connecting to relational MySQL databases using both MySQLi and PDO
- Building complete CRUD workflows — from raw SQL queries to AJAX-driven, no-reload interfaces
- Implementing two distinct authentication strategies (cookies vs. sessions) and understanding their trade-offs
- Structuring a small JSON REST API and consuming it from the front end with JavaScript
- Applying fundamental security practices: input sanitization, password hashing, and basic SQL-injection prevention
- Progressing from single-file scripts to a multi-table, feature-rich mini application (`social_network_php`)

---

## 🚀 How to Run

1. **Install [XAMPP](https://www.apachefriends.org/)** (includes Apache & MySQL).
2. **Clone this repository:**
   ```bash
   git clone <your-repo-url>
   ```
3. **Copy the project folder** into your XAMPP `htdocs` directory:
   ```
   C:\xampp\htdocs\practice
   ```
4. **Start Apache and MySQL** from the XAMPP Control Panel.
5. **Import the required databases** via phpMyAdmin (`http://localhost/phpmyadmin`) for any project that uses one:
   - `ajax_crud`, `p14_db`, `p15_crud` → create a `crud_db` database with a `users` table (name, email, phone, position)
   - `boostrapcrud` → import `boostrapcrud/database.sql` (creates `crud_db`)
   - `social_network_php` → import `social_network_php/database.sql` (creates `social_db`)
   - `p18_db` → import `p18_db/MYDATABASE.sql` (creates `social_network_v3`)
   - `cookie_login_system` → create a `cookie_login_system` database with a `users` table (name, email, password)
   - `session_login_system` → create a `session_login_system` database with a `users` table (name, email, password)
   - `schoolapi` → create a `school` database with `staff` and `admin` tables
6. **Open the project in your browser**, for example:
   ```
   http://localhost/practice/ajax_crud/
   http://localhost/practice/social_network_php/
   http://localhost/practice/session_login_system/pages/auth.php
   ```

> ⚠️ Default MySQL credentials used throughout: host `localhost`, user `root`, password _(empty)_ — matching a standard local XAMPP setup.

---

## 📝 Notes

- Many of the root-level `p*.php` files (e.g. `p1.php`–`p16.php`) are **independent, single-file practice exercises** meant to isolate one PHP concept at a time — they are not part of a larger application.
- `p13_form` is an intentionally incomplete file-upload experiment.
- Some early CRUD scripts (e.g. `ajax_crud`, `p14_db/add.php`) build SQL queries via direct string interpolation rather than prepared statements — these reflect an earlier stage of learning, while later projects (`boostrapcrud`, `social_network_php`) use PDO prepared statements throughout.

---

## 👤 Author

**ijazullah**
