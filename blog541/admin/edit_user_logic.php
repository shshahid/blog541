<?php
require 'config/database.php';

// submit button pressed
if(isset($_POST['submit'])) {
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $prev_avatar_name = filter_var($_POST['prev_avatar_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $fname = filter_var($_POST['fname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lname = filter_var($_POST['lname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_admin = filter_var($_POST['is_admin'], FILTER_SANITIZE_NUMBER_INT);
    $avatar = $_FILES['avatar'];

    if(!$fname || !$lname) {
        $_SESSION['edit_user'] = "Invalid input";
    }
    else {
        // if new avatar, delete old
        if($avatar['name']) {
            $prev_avatar_path = "../images/" . $prev_avatar_name;
            if($prev_avatar_path) {
                unlink($prev_avatar_path);
            }

            // avatar
            $time = time();
            $avatar_name = $time . $avatar['name'];
            $avatar_tmp_name = $avatar['tmp_name'];
            $avatar_dest_path = '../images/' . $avatar_name;

            // make sure file is image
            $allowed_files = ['png', 'jpg', 'jpeg'];
            $extension = explode('.', $avatar_name);
            $extension = end($extension);
            // check file extension
            if(in_array($extension, $allowed_files)) {
                // check file size (1 MB)
                if($avatar['size'] < 1000000) {
                    move_uploaded_file($avatar_tmp_name, $avatar_dest_path);
                }
                else {
                    $_SESSION['edit_user'] = "File too large, should be less than 2 MB";
                }
            }
            else {
                $_SESSION['edit_user'] = "File should be .png, .jpg, or .jpeg";
            }
        }
    }

    // check any errors
    if(isset($_SESSION['edit_user'])) {
        $_SESSION['edit_user_data'] = $_POST;
        header('location: ' .ROOT_URL. 'admin/edit_user.php');
        die();
    }
    // update new user info to database
    else { 
        $avatar_to_insert = $avatar_name ?? $prev_avatar_name;

        $query = "UPDATE users SET fname='$fname', lname='$lname', avatar='$avatar_to_insert', is_admin=$is_admin WHERE id=$id LIMIT 1";
        $result = mysqli_query($connection, $query);

        if(mysqli_errno($connection)) {
            $_SESSION['edit_user'] = "Failed to update user";
        }
        else {
            $_SESSION['edit_user_success'] = "User $fname $lname updated successfully";
        }
    }
}

header('location: ' . ROOT_URL . 'admin/manage_users.php');
die();
