# Restaurant-System
A Restaurant Management System built with Laravel and MySQL, featuring authentication, category management, meal management, and a public homepage to display available meals.

# Restaurant System

A web-based Restaurant Management System built using **Laravel 12**, **PHP**, **MySQL**, and **Bootstrap 5**.

## Features

- User Authentication (Login & Register).
- Category Management (Add, View, Delete).
- Meal Management (Add, View, Delete).
- Assign meals to categories.
- Public homepage displaying available meals.
- Protected admin pages using Authentication Middleware.
- Responsive design using Bootstrap.

## Technologies Used

- PHP
- Laravel 12
- MySQL
- HTML5
- CSS3
- Bootstrap 5
- Blade Templates

## Installation

1. Clone the repository:

   ```bash
   git clone YOUR_REPOSITORY_URL
   ```

2. Navigate to the project folder:

   ```bash
   cd restaurant_system
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your database settings in the `.env` file.

7. Run migrations:

   ```bash
   php artisan migrate
   ```

8. Start the development server:

   ```bash
   php artisan serve
   ```

9. Open the application:

   ```text
   http://127.0.0.1:8000
   ```

## Project Purpose

This project was developed as a practical Laravel application to practice authentication, CRUD operations, database migrations, Eloquent relationships, Blade templates, and middleware protection.
