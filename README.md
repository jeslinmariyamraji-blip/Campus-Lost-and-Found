# Campus Lost & Found

A PHP and MySQL web application for reporting lost and found items on a campus and managing claims.

## Requirements
- PHP (with MySQLi enabled)
- MySQL or MariaDB
- Apache or another PHP-compatible web server (XAMPP is suitable for local development)

## Local setup
1. Place this project folder in your web server document root (for XAMPP, usually `htdocs`).
2. Create a MySQL database named `campus_lost_found`.
3. Import `database.sql` using phpMyAdmin or the MySQL command line.
4. Copy `includes/config.example.php` to `includes/config.php`.
5. Edit `includes/config.php` with your local database and email settings. Keep this file private; it is ignored by Git.
6. Open the project through your local server, for example `http://localhost/campus_lost_found/`.

## Security note
Do not publish real passwords, API keys, email app passwords, private student data, or local configuration files. The repository intentionally excludes diagnostic and database-reset scripts.

## Project structure
- `admin/` — administrator pages
- `assets/` — CSS and JavaScript assets
- `includes/` — shared PHP files and PHPMailer
- `database.sql` — database schema

## Notes
This repository contains the application source code. It is not hosted online by GitHub; a PHP/MySQL hosting service is required to run it publicly.
