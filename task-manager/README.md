# Laravel Task Manager

A complete, working Task Manager CRUD application built with Laravel and Bootstrap.

## Features
- **Create Task:** Add new tasks with title, description, and initial status.
- **View Tasks:** List all tasks with status badges and an empty state when none exist.
- **View Single Task:** Detailed view showing all task information.
- **Edit Task:** Update task details including title, description, and status.
- **Delete Task:** Remove tasks with a confirmation prompt.
- **Toggle Status:** Quick-action button to switch between 'Pending' and 'Completed'.
- **Responsive UI:** Clean, modern interface built with Bootstrap 5.

## Tech Stack
- PHP 8.0+
- Laravel 8 (compatible with your PHP 8.0.30 environment)
- MySQL
- Eloquent ORM
- Blade Templates
- Bootstrap 5

## Installation Steps

1. **Navigate to the project directory:**
   ```bash
   cd task-manager
   ```

2. **Install Dependencies:**
   Since this was generated remotely, you may need to ensure all dependencies are properly built.
   ```bash
   composer install
   ```
   *(If composer hangs on post-autoload, try `composer update`)*

3. **Database Configuration:**
   - Open XAMPP and start the **MySQL** module.
   - Open phpMyAdmin (usually `http://localhost/phpmyadmin`) and create a new database named `task_manager`.
   - The `.env` file is already configured to use `DB_DATABASE=task_manager` with root user and empty password.

4. **Run Migrations & Seeders:**
   Run the following command to create the database tables and insert sample tasks:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Start the Development Server:**
   ```bash
   php artisan serve
   ```

6. **View the Application:**
   Open your browser and navigate to `http://localhost:8000`.

## Project Structure Highlights
- **Model:** `app/Models/Task.php`
- **Controller:** `app/Http/Controllers/TaskController.php`
- **Migration:** `database/migrations/2026_08_14_000000_create_tasks_table.php`
- **Seeder:** `database/seeders/TaskSeeder.php`
- **Routes:** `routes/web.php`
- **Views:** `resources/views/tasks/` & `resources/views/layouts/`
