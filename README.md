# PHP + MySQL CRUD (PDO) — Simple Admin

This is a small example CRUD app implemented with PHP (PDO) and MySQL, using a Bootstrap frontend and vanilla ES module JavaScript.

## Languages and tools

- PHP (7.x / 8.x)
- MySQL / MariaDB
- PDO (PHP Data Objects)
- JavaScript (ES modules)
- Bootstrap 5

## Quick start

1. Place the project in your webroot.
2. Start Apache and MySQL (e.g., via XAMPP).
3. Import the database schema (creates `dashboard` database and `contacts` table):

```powershell
mysql -u root < path/to/schema.sql
