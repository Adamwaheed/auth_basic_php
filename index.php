<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="welcome-container">
            <h1>Hello, friend!</h1>
            <p>Welcome to our website. Please <a href="login.php">login</a> to continue.</p>

    

            <p><?php echo $password; ?></p>
        </div>
    </div>
</body>
</html>z