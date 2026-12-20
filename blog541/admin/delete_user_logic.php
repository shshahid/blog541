<?php
require 'config/database.php';

if(isset($_GET['id'])) {
    // fetch user from db
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM users WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $user = mysqli_fetch_assoc($result);

    // only one user
    // delete profile image
    if(mysqli_num_rows($result) == 1) {
        $avatar_name = $user['avatar'];
        $avatar_path = '../images/' . $avatar_name;

        if($avatar_path) {
            unlink($avatar_path);
        }
    }

    // fetch all user's posts thumbnails and also delete
    $thumbnail_query = "SELECT thumbnail FROM posts WHERE author_id=$id";
    $thumbnail_result = mysqli_query($connection, $thumbnail_query);
    if(mysqli_num_rows($thumbnail_result) > 0) {
        while($thumbnail = mysqli_fetch_assoc($thumbnail_result)) {
            $thumbnail_path = '../images/' . $thumbnail['thumbnail'];
            if($thumbnail_path) {
                unlink($thumbnail_path);
            }
        }
    }

    // delete user
    $delete_user_query = "DELETE FROM users WHERE id=$id";
    $delete_user_result = mysqli_query($connection, $delete_user_query);

    if(mysqli_errno($connection)) {
        $_SESSION['delete_user'] = "Could not delete {$user['fname']} {$user['lname']}";
    }
    else {
        $_SESSION['delete_user_success'] = "{$user['fname']} {$user['lname']} deleted successfully";
    }
}

header('location: ' . ROOT_URL . 'admin/manage_users.php');
die();