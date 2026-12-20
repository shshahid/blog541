<?php
require 'config/database.php';

// submit button pressed
if(isset($_POST['submit'])) {
    $fname = filter_var($_POST['fname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lname = filter_var($_POST['lname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $username = filter_var($_POST['username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $createpass = filter_var($_POST['createpass'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $confirmpass = filter_var($_POST['confirmpass'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_admin = filter_var($_POST['is_admin'], FILTER_SANITIZE_NUMBER_INT);
    $avatar = $_FILES['avatar'];


    if(!$fname) {
        $_SESSION['add_user'] = "Please enter a first name";
    }
    elseif(!$lname) {
        $_SESSION['add_user'] = "Please enter a last name";
    }
    elseif(!$username) {
        $_SESSION['add_user'] = "Please enter a username";
    }
    elseif(!$email) {
        $_SESSION['add_user'] = "Please enter a valid email";
    }
    elseif(strlen($createpass) < 8 || strlen($confirmpass) < 8) {
        $_SESSION['add_user'] = "Password should be 8+ characters";
    }
    elseif(!$avatar['name']) {
        $_SESSION['add_user'] = "Please add a profile image";
    }
    else {
        // check passwords match
        if($createpass !== $confirmpass) {
            $_SESSION['add_user'] = "Passwords do not match";
        }
        else {
            //hash password
            $hashed_pass = password_hash($createpass, PASSWORD_DEFAULT);
            
            // check if username/email already exists
            $user_check_query = "SELECT * FROM users WHERE username='$username' OR email='$email'";
            $user_check_result = mysqli_query($connection, $user_check_query);
            if(mysqli_num_rows($user_check_result) > 0) {
                $_SESSION['add_user'] = "Account with this username or email already exists";
            }
            else {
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
                        $_SESSION['add_user'] = "File too large, should be less than 1 MB";
                    }
                }
                else {
                    $_SESSION['add_user'] = "File should be .png, .jpg, or .jpeg";
                }
            }
        }
    }
    
    // check any errors
    if(isset($_SESSION['add_user'])) {
        $_SESSION['add_user_data'] = $_POST;
        header('location: ' .ROOT_URL. 'admin/add_user.php');
        die();
    }
    // insert new user info to database
    else {
        $insert_user_query = "INSERT INTO users SET fname='$fname', lname='$lname', username='$username', 
            email='$email', password='$hashed_pass', avatar='$avatar_name', is_admin=$is_admin";
        $insert_user_result = mysqli_query($connection, $insert_user_query);
        
        // on success, redirect back
        if(!mysqli_errno($connection)) {
            $_SESSION['add_user_success'] = "New user $fname $lname added successfully";
            header('location: ' .ROOT_URL. 'admin/manage_users.php');
            die();
        }
    }
}
// bounce back
else {
    header('location: ' . ROOT_URL . 'admin/add_user.php');
    die();
}