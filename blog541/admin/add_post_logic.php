<?php
require 'config/database.php';

// submit button pressed
if(isset($_POST['submit'])) {
    $author_id = $_SESSION['user_id'];
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_id = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $thumbnail = $_FILES['thumbnail'];

    if(!$title) {
        $_SESSION['add_post'] = 'Please enter a post title';
    }
    elseif(!$category_id) {
        $_SESSION['add_post'] = 'Please choose a category';
    }
    elseif(!$body) {
        $_SESSION['add_post'] = 'Please enter a post body';
    }
    elseif(!$thumbnail['name']) {
        $_SESSION['add_post'] = 'Please upload a post thumbnail';
    }
    else {
        // thumbnail
        $time = time();
        $thumbnail_name = $time . $thumbnail['name'];
        $thumbnail_tmp_name = $thumbnail['tmp_name'];
        $thumbnail_dest_path = '../images/' . $thumbnail_name;

        // make sure file is image
        $allowed_files = ['png', 'jpg', 'jpeg'];
        $extension = explode('.', $thumbnail_name);
        $extension = end($extension);
        // check file extension
        if(in_array($extension, $allowed_files)) {
            // check file size (2 MB)
            if($thumbnail['size'] < 2000000) {
                move_uploaded_file($thumbnail_tmp_name, $thumbnail_dest_path);
            }
            else {
                $_SESSION['add_post'] = "File too large, should be less than 2 MB";
            }
        }
        else {
            $_SESSION['add_post'] = "File should be .png, .jpg, or .jpeg";
        }
    }

    // check any errors
    if(isset($_SESSION['add_post'])) {
        $_SESSION['add_post_data'] = $_POST;
        header('location: ' .ROOT_URL. 'admin/add_post.php');
        die();
    }
    // insert new post info to database
    else {
        $insert_post_query = "INSERT INTO posts (title, body, thumbnail, category_id, author_id) VALUES
            ('$title', '$body', '$thumbnail_name', $category_id, $author_id)";
        $insert_post_result = mysqli_query($connection, $insert_post_query);
        
        // on success, redirect back
        if(!mysqli_errno($connection)) {
            $_SESSION['add_post_success'] = "Post '$title' added successfully";
            header('location: ' .ROOT_URL. 'admin/index.php');
            die();
        }
    }
}
// bounce back
else {
    header('location: ' . ROOT_URL . 'admin/add_post.php');
    die();
}