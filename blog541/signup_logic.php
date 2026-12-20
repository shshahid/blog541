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
    $avatar = $_FILES['avatar'];

    if(!$fname) {
        $_SESSION['signup'] = "Please enter your first name";
    }
    elseif(!$lname) {
        $_SESSION['signup'] = "Please enter your last name";
    }
    elseif(!$username) {
        $_SESSION['signup'] = "Please enter a username";
    }
    elseif(!$email) {
        $_SESSION['signup'] = "Please enter a valid email";
    }
    elseif(strlen($createpass) < 8 || strlen($confirmpass) < 8) {
        $_SESSION['signup'] = "Password should be 8+ characters";
    }
    elseif(!$avatar['name']) {
        $_SESSION['signup'] = "Please add a profile image";
    }
    else {
        // check passwords match
        if($createpass !== $confirmpass) {
            $_SESSION['signup'] = "Passwords do not match";
        }
        else {
            //hash password
            $hashed_pass = password_hash($createpass, PASSWORD_DEFAULT);
            
            // check if username/email already exists
            $user_check_query = "SELECT * FROM users WHERE username='$username' OR email='$email'";
            $user_check_result = mysqli_query($connection, $user_check_query);
            if(mysqli_num_rows($user_check_result) > 0) {
                $_SESSION['signup'] = "Account with this username or email already exists";
            }
            else {
                // avatar
                $time = time();
                $avatar_name = $time . $avatar['name'];
                $avatar_tmp_name = $avatar['tmp_name'];
                $avatar_dest_path = 'images/' . $avatar_name;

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
                        $_SESSION['signup'] = "File too large, should be less than 1 MB";
                    }
                }
                else {
                    $_SESSION['signup'] = "File should be .png, .jpg, or .jpeg";
                }
            }
        }
    }
    
    // check any errors
    if(isset($_SESSION['signup'])) {
        $_SESSION['signup_data'] = $_POST;
        header('location: ' .ROOT_URL. 'signup.php');
        die();
    }
    // insert new user info to database
    else {
        $insert_user_query = "INSERT INTO users SET fname='$fname', lname='$lname', username='$username', 
            email='$email', password='$hashed_pass', avatar='$avatar_name', is_admin=0";
        $insert_user_result = mysqli_query($connection, $insert_user_query);
        
        // on success, redirect to log in page
        if(!mysqli_errno($connection)) {
            $_SESSION['signup_success'] = "Registration successful, you can now log in";
            header('location: ' .ROOT_URL. 'login.php');
            die();
        }
    }

}
// bounce back to signup
else {
    header('location: ' .ROOT_URL. 'signup.php');
    die();
}