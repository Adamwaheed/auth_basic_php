<?php
require_once 'database.php';

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    )");

    // Hash the password before storing it
    $password = password_hash('password', PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute(['admin', $password]);

    echo "Database setup complete. A default user 'admin' with password 'password' has been created.";

} catch (\PDOException $e) {
    die("DB ERROR: ". $e->getMessage());
}
?>