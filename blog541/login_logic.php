<?php
require 'config/database.php';

// submit button pressed
if(isset($_POST['submit'])) {
    $username_email = filter_var($_POST['username_email'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if(!$username_email) {
        $_SESSION['login'] = "Username or email required";
    }
    elseif(!$password) {
        $_SESSION['login'] = "Password required";
    }
    else {
        // check if username/email already exists
        $fetch_user_query = "SELECT * FROM users WHERE username='$username_email' OR email='$username_email'";
        $fetch_user_result = mysqli_query($connection, $fetch_user_query);
        
        if(mysqli_num_rows($fetch_user_result) == 1) {
            // found user, convert into asso
            $user_record = mysqli_fetch_assoc($fetch_user_result);
            $db_pass = $user_record['password'];
            // compare pass with db
            if(password_verify($password, $db_pass)) {
                // user access
                $_SESSION['user_id'] = $user_record['id'];
                
                // if user admin
                if($user_record['is_admin'] == 1) {
                    $_SESSION['user_is_admin'] = true;
                }

                // log user in
                header('location: ' .ROOT_URL. 'admin/');
            }
            else {
                $_SESSION['login'] = "Incorrect password";
            }
        }
        else {
            $_SESSION['login'] = "User not found";
        }
    }
    
    // check any errors
    if(isset($_SESSION['login'])) {
        $_SESSION['login_data'] = $_POST;
        header('location: ' .ROOT_URL. 'login.php');
        die();
    }
    /*else {
        // on success, redirect to blog page
        if(!mysqli_errno($connection)) {
            $_SESSION['login_success'] = "Registration successful, you can now log in";
            header('location: ' .ROOT_URL. 'blog.php');
            die();
        }
    }*/

}
else {
    // bounce back to login
    header('location: ' .ROOT_URL. 'login.php');
    die();
}