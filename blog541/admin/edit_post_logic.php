<?php
require 'config/database.php';

// submit button pressed
if(isset($_POST['submit'])) {
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $prev_thumbnail_name = filter_var($_POST['prev_thumbnail_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_id = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
    $thumbnail = $_FILES['thumbnail'];

    if(!$title) {
        $_SESSION['edit_post'] = "Invalid input";
    }
    elseif(!$category_id) {
        $_SESSION['edit_post'] = "Invalid input";
    }
    elseif(!$body) {
        $_SESSION['edit_post'] = "Invalid input";
    }
    else {
        // if new thumbnail, delete old
        if($thumbnail['name']) {
            $prev_thumbnail_path = "../images/" . $prev_thumbnail_name;
            if($prev_thumbnail_path) {
                unlink($prev_thumbnail_path);
            }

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
                    $_SESSION['edit_post'] = "File too large, should be less than 2 MB";
                }
            }
            else {
                $_SESSION['edit_post'] = "File should be .png, .jpg, or .jpeg";
            }
        }
    }

    // check any errors
    if(isset($_SESSION['edit_post'])) {
        $_SESSION['edit_post_data'] = $_POST;
        header('location: ' .ROOT_URL. 'admin/edit_post.php');
        die();
    }
    // update new post info to database
    else {
        $thumbnail_to_insert = $thumbnail_name ?? $prev_thumbnail_name;

        $edit_post_query = "UPDATE posts SET title='$title', body='$body', 
            thumbnail='$thumbnail_to_insert', category_id=$category_id WHERE author_id=$id LIMIT 1";
        $edit_post_result = mysqli_query($connection, $edit_post_query);
        
        // on success, redirect back
        if(mysqli_errno($connection)) {
            $_SESSION['edit_post'] = "Failed to edit post '$title'";
        }
        else {
            $_SESSION['edit_post_success'] = "Post '$title' edited successfully";
        }
    }
}

header('location: ' . ROOT_URL . 'admin/index.php');
die();
