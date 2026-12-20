<?php
require 'config/database.php';

// fetch current user
if(isset($_SESSION['user_id'])) {
    $id = filter_var($_SESSION['user_id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT id, fname, lname, username, email, avatar FROM users WHERE id='$id'";
    $result = mysqli_query($connection, $query);
    $user = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog541</title>
    <link rel="stylesheet" href="<?= ROOT_URL ?>css/style.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>

    <nav>
        <div class="container nav_container">
            <a href="<?= ROOT_URL ?>" class="nav_logo">Blog541</a>
            <ul class="nav_items">
                <li><a href="<?= ROOT_URL ?>blog.php">Blog</a></li>
                <li><a href="<?= ROOT_URL ?>about.php">About</a></li>

                <?php if(isset($_SESSION['user_id'])): ?>
                <li class="nav_profile">
                    <div class="avatar">
                        <img src="<?= ROOT_URL . 'images/' . $user['avatar'] ?>" alt="avatar">
                    </div>
                    <ul>
                        <li class="nav_profile_user">
                            <div class="edit_profile">
                                <img src="<?= ROOT_URL . 'images/' . $user['avatar'] ?>" alt="avatar">
                                <a href="<?= ROOT_URL ?>admin/edit_user.php?id=<?= $user['id'] ?>">
                                    <i class="uil uil-pen"></i>
                                </a>
                            </div>    
                        
                            <div class="nav_profile_user_details">
                                <p class="topname"><?= $user['fname'] ?> <?= $user['lname'] ?></p>
                                <p class="bottomname"><?= $user['username'] ?> (<?= $user['email'] ?>)</p>
                            </div>
                        </li>

                        <li><a href="<?= ROOT_URL ?>admin/index.php">Dashboard</a></li>
                        <li><a href="<?= ROOT_URL ?>logout.php">Log Out</a></li>
                    </ul>
                </li>
                
                <?php else: ?>
                <li><a href="<?= ROOT_URL ?>login.php">Log In</a></li>
                
                <?php endif ?>
            </ul>
        </div>
    </nav>