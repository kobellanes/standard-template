# Standard Template

A simple CRUD web application built with native PHP, MySQL, Bootstrap, jQuery, and SweetAlert2. This project demonstrates a clean structure for creating, reading, updating, and deleting records with CSRF protection and reusable components.

---

## Features

- Create Items
- View Items
- Edit Items
- Delete Items
- CSRF Protection
- PDO Prepared Statements
- Bootstrap 5 UI
- jQuery AJAX
- SweetAlert2 Notifications
- Reusable Assets and Helpers

---

## Requirements

### Backend

- PHP 8.1+
- Composer
- MySQL 8+

### Frontend

- Node.js 18+
- npm

---

## Installation

### Clone the Repository

```bash
git clone <repository-url>
cd standard-template
```

---

## Install PHP Dependencies

```bash
composer install
```

---

## Install Frontend Dependencies

```bash
npm install
```

---

## Database Setup

Create a MySQL database.

```sql
CREATE DATABASE standard_template;
```

Update your database configuration.

```php
DB_HOST=localhost
DB_NAME=standard_template
DB_USER=root
DB_PASS=
```

---

## Run Migrations

```bash
composer migrate
```

or

```bash
php migration.php
```

---

## Run Seeders

```bash
composer seed
```

or

```bash
php seed.php
```

---

## Rollback Migrations

```bash
composer rollback
```

or

```bash
php rollback.php
```

---

## Start the Development Server

```bash
php -S localhost:8000
```

Open your browser:

```
http://localhost:8000
```

---

## Project Structure

```text
standard-template/
│
├── Assets/              Global CSS, JavaScript, and vendor assets
├── Helpers/             Authentication, CSRF, and helper functions
├── Views/               Application pages
├── Scripts/             Page-specific JavaScript
├── Migrations/          Database migrations
├── Seeds/               Database seeders
├── conn/                Database connection
├── migration.php        Migration runner
├── rollback.php         Migration rollback
├── seed.php             Seeder runner
├── composer.json
├── package.json
└── README.md
```

---

## Available Commands

Install dependencies

```bash
composer install
npm install
```

Run migrations

```bash
composer migrate
```

Run seeders

```bash
composer seed
```

Rollback migrations

```bash
composer rollback
```

Start the development server

```bash
php -S localhost:8000
```

---

## Technologies Used

### Backend

- PHP 8
- MySQL
- PDO
- Composer

### Frontend

- Bootstrap 5
- jQuery
- SweetAlert2
- Font Awesome

---

## Security

- CSRF token validation
- Prepared statements using PDO
- Output escaping with `htmlspecialchars()`
- Server-side form validation