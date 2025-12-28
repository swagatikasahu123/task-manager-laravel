📝 Simple Task Management System (Laravel)

<p align="center"> <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo"> </p>

A single-user Task Management System built using Laravel as part of a Laravel Intern Practical Assessment.
This application allows users to create, view, update, complete, and delete tasks with priority and status management.

🎯 Project Objective

This project evaluates:

Core Laravel fundamentals

MVC architecture usage

Resource routing

Validation & database handling

Code cleanliness and structure

🚀 Features

📋 View all tasks

➕ Add new task

✏️ Edit existing task

✅ Mark task as Pending / Completed

🗑 Delete task

🎨 Clean and user-friendly UI

🧰 Technology Stack

PHP: 8.1+

Framework: Laravel 11+

Database: MySQL

Frontend: Blade, HTML, CSS

Version Control: Git (recommended)

🗂 Task Fields
Field Description
Title Required
Description Optional
Priority Low / Medium / High
Status Pending / Completed
🏗 Project Structure (MVC)

Model: App\Models\Task

Controller: App\Http\Controllers\TaskController

Views: resources/views/tasks

Routes: routes/web.php (resource routes)

⚙️ Installation & Setup
1️⃣ Clone the Repository
git clone <your-repository-url>
cd task-manager

2️⃣ Install Dependencies
composer install

3️⃣ Environment Setup
cp .env.example .env
php artisan key:generate

4️⃣ Database Configuration

Update .env file:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=your_password

Create the database in MySQL:

CREATE DATABASE task_manager;

5️⃣ Run Migrations
php artisan migrate

6️⃣ Start Application
php artisan serve

Open in browser:

http://127.0.0.1:8000

✅ Validation Rules

Title field is required

Priority & Status are restricted to predefined values

Validation handled using Laravel’s request validation

🎨 UI Enhancements (Bonus)

Centered card layout

Consistent UI across pages

Color-coded priorities

Clean, minimal design without external libraries

📌 Notes

This is a single-user system

Authentication is intentionally excluded

AI tools and online resources were used as permitted

Focus was on clarity, correctness, and Laravel best practices

🏁 Conclusion

This project demonstrates:

Strong understanding of Laravel fundamentals

Proper MVC implementation

Clean routing and controller logic

Database integration using Eloquent ORM

Ability to complete an end-to-end Laravel application independently

📄 License

This project is developed for educational and assessment purposes.
