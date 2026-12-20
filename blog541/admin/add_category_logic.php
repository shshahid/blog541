<?php
require 'config/database.php';

// submit button pressed
if(isset($_POST['submit'])) {
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if(!$title) {
        $_SESSION['add_category'] = "Enter a title";
    }
    else if(!$description) {
        $_SESSION['add_category'] = "Enter a description";
    }

    // if any errors, bounce back
    if(isset($_SESSION['add_category'])) {
        $_SESSION['add_category_data'] = $_POST;
        header('location: ' . ROOT_URL . 'admin/add_category.php');
        die();
    }
    // insert into db
    else {
        $query = "INSERT INTO categories (title, description) VALUES ('$title', '$description')";
        $result = mysqli_query($connection, $query);

        if(mysqli_errno($connection)) {
            $_SESSION['add_category'] = "Error adding category";
            header('location: ' . ROOT_URL . 'admin/add_category.php');
            die();
        }
        else {
            $_SESSION['add_category_success'] = "$title category added successfully";
            header('location: ' . ROOT_URL . 'admin/manage_categories.php');
            die();
        }
    }
}