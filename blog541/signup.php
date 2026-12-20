<?php
require 'config/constants.php';

// retain form data
$fname = $_SESSION['signup_data']['fname'] ?? null;
$lname = $_SESSION['signup_data']['lname'] ?? null;
$username = $_SESSION['signup_data']['username'] ?? null;
$email = $_SESSION['signup_data']['email'] ?? null;
$createpass = $_SESSION['signup_data']['createpass'] ?? null;
$confirmpass = $_SESSION['signup_data']['confirmpass'] ?? null;

unset($_SESSION['signup_data']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog541: Sign Up</title>
    <link rel="stylesheet" href="<?= ROOT_URL ?>css/style.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>

    <section class="form_section">
        <div class="form_section_container">
            <h2>Sign Up</h2>
            <?php if(isset($_SESSION['signup'])): ?>
                <div class="alert_message error">
                    <p>
                        <?= 
                            $_SESSION['signup']; 
                            unset($_SESSION['signup']);
                        ?>
                    </p>
                </div>
            <?php endif ?>
            <form action="<?= ROOT_URL ?>signup_logic.php" enctype="multipart/form-data" method="post">
                <input type="text" name="fname" value="<?= $fname ?>" placeholder="First Name">
                <input type="text" name="lname" value="<?= $lname ?>" placeholder="Last Name">
                <input type="text" name="username" value="<?= $username ?>"placeholder="Username">
                <input type="email" name="email" value="<?= $email ?>"placeholder="Email">
                <input type="password" name="createpass" value="<?= $createpass ?>"placeholder="Create Password">
                <input type="password" name="confirmpass" value="<?= $confirmpass ?>"placeholder="Confirm Password">
                <div class="form_control">
                    <label for="avatar">User Avatar</label>
                    <input type="file" name="avatar" id="avatar">
                </div>
                <button type="submit" name="submit" class="btn">Sign up</button>
                <small>Already have an account? <a href="login.php">Log in</a></small>
            </form>
        </div>
    </section>

</body>
</html>