<?php
require 'config/database.php';

// submit button pressed
if(isset($_POST['submit'])) {
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if(!$title || !$description) {
        $_SESSION['add_category'] = "Invalid input";
    }
    else {
        $query = "UPDATE categories SET title='$title', description='$description' WHERE id=$id LIMIT 1";
        $result = mysqli_query($connection, $query);

        if(mysqli_errno($connection)) {
            $_SESSION['edit_category'] = "Failed to update category";
        }
        else {
            $_SESSION['edit_category_success'] = "Category $title updated successfully";
        }
    }
}

header('location: ' . ROOT_URL . 'admin/manage_categories.php');
die();
