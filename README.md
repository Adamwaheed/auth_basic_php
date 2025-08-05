# Simple PHP Authentication System

This is a simple, educational PHP application that demonstrates a basic user authentication system using sessions and a MySQL database.

## Features

*   User login with username and password
*   Password hashing for security
*   Session-based authentication to protect pages
*   A protected admin page accessible only after login
*   A simple and clean user interface

## File Structure

*   `index.php`: This is the main landing page of the application. It greets the user and provides a link to the login page.
*   `login.php`: This page contains the login form. It handles user input, verifies credentials against the database, and creates a session upon successful login.
*   `admin.php`: This is a protected page. It checks if a user is logged in by verifying the session. If the user is not logged in, they are redirected to the `login.php` page.
*   `logout.php`: This script destroys the user's session, effectively logging them out, and redirects them to the login page.
*   `database.php`: This file contains the database connection details (hostname, database name, username, and password) and establishes a connection to the MySQL database using PDO.
*   `setup.php`: This script creates the necessary `users` table in the database and inserts a default admin user. This should be run once during the initial setup.
*   `style.css`: This file contains the CSS styles for the application, making the user interface more visually appealing.

## Setup

1.  **Create a MySQL Database:**
    *   Create a new database in your MySQL server (e.g., using phpMyAdmin) and name it `auth`.

2.  **Configure the Database Connection:**
    *   Open the `database.php` file.
    *   Modify the `$host`, `$db`, `$user`, and `$pass` variables to match your MySQL database credentials.

3.  **Run the Setup Script:**
    *   Open your web browser and navigate to the `setup.php` script (e.g., `http://localhost/auth/setup.php`).
    *   This will create the `users` table and insert a default user.

4.  **Ready to Go!**
    *   You can now access the application by navigating to the `index.php` file (e.g., `http://localhost/auth/`).

## How it Works

### Authentication Flow

1.  The user enters their username and password in the `login.php` form.
2.  The form submits the data to the same page (`login.php`).
3.  The script retrieves the user's data from the `users` table based on the provided username.
4.  It then uses `password_verify()` to compare the provided password with the hashed password stored in the database.
5.  If the credentials are correct, a session variable `$_SESSION['loggedin']` is set to `true`.
6.  The user is then redirected to the `admin.php` page.
7.  The `admin.php` page checks if `$_SESSION['loggedin']` is set and is `true`. If not, the user is redirected back to the `login.php` page.

### Password Hashing

This application uses the `password_hash()` function to securely store user passwords. When a user is created in the `setup.php` script, their password is not stored in plain text. Instead, it is converted into a long, random-looking string (a hash). When the user logs in, the `password_verify()` function is used to compare the entered password with the stored hash. This is a one-way process, meaning the original password cannot be retrieved from the hash, which makes it a very secure method for storing passwords.

## Default Credentials

*   **Username:** admin
*   **Password:** password
