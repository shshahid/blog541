<?php
require 'config/database.php';

// retain form data
$username_email = $_SESSION['login_data']['username_email'] ?? null;
$password = $_SESSION['login_data']['password'] ?? null;

unset($_SESSION['login_data']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog541: Log In</title>
    <link rel="stylesheet" href="<?= ROOT_URL ?>css/style.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>

    <section class="form_section">
        <div class="form_section_container">
            <h2>Log In</h2>
            <?php if(isset($_SESSION['signup_success'])): ?>
                <div class="alert_message success">
                <p>
                    <?= 
                    $_SESSION['signup_success'];
                    unset($_SESSION['signup_success']);
                    ?>

                </p>
            </div>
            <?php elseif(isset($_SESSION['login'])): ?>
                <div class="alert_message error">
                <p>
                    <?= 
                    $_SESSION['login'];
                    unset($_SESSION['login']);
                    ?>

                </p>
            </div>
            <?php endif ?>
            <form action="<?= ROOT_URL ?>login_logic.php" method="post">
                <input type="text" name="username_email" value="<?= $username_email ?>" placeholder="Username or Email">
                <input type="password" name="password" value="<?= $password ?>"placeholder="Password">
                <button type="submit" name="submit" class="btn">Log in</button>
                <small>Don't have an account? <a href="signup.php">Sign up</a></small>
            </form>
        </div>
    </section>

</body>
</html>