# UniDesk — Online Faculty Staff Directory

PHP 8+, Neon PostgreSQL, PDO, Bootstrap 5 MVC application for the Faculty of Computers and Information Systems.

## Setup
1. Create a Neon PostgreSQL project and set its `DATABASE_URL` environment variable.
2. Run `database/schema.sql` against the Neon database.
3. Run `php database/seed_users.php` to create demo users with `password_hash()`.
4. Run `php -S localhost:8000` from the project root and visit `http://localhost:8000`.

Vercel uses the `vercel-php@0.9.0` community runtime and requires `DATABASE_URL` to be configured in Project Settings.

The demo credentials are `admin / Admin@123`, `student / Student@123`, and `faculty.lina / Faculty@123`. Change them for any deployed environment. Passwords are hashed at seed time and never stored in source code or plain text.

## Architecture
Presentation views/controllers delegate business rules to services, which delegate persistence to DAOs. `DatabaseConnection` implements Singleton, `StaffDirectoryModel` provides Observer notification, and controller-to-service-to-DAO flow provides Delegation. Forms use CSRF tokens, PDO prepared statements, output escaping, and server-side authorization.
