# Timetable Management System

A collaborative coursework project using Laravel to organise student timetable entries, subjects, lecture halls and student records. The project is not represented as solely authored by one contributor.

## Stack
- Laravel 10 / PHP 8.1+
- MySQL or MariaDB
- Blade, Bootstrap and AdminLTE
- Vite / npm for frontend compilation

## Local setup
1. Install the PHP and Node.js dependencies with composer install and npm install.
2. Copy .env.example to .env and set DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME and DB_PASSWORD to a new development database.
3. php artisan key:generate
4. php artisan migrate --seed
5. npm run build
6. php artisan serve --host=127.0.0.1

The supplied seeders initialise days only. Use invented names, classes and rooms when exploring the application. Original environment configuration, actual student records, sessions, logs and database files are not included.

## Status and ownership
This is a development prototype; no production security or deployment claims are made. AdminLTE is distributed under its bundled MIT licence (public/admin/LICENSE). Other dependencies retain their own respective licences. The original collaborators' contributions remain their own; do not make this repository public or redistribute its coursework source without appropriate permission.
