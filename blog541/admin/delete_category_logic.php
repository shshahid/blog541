<?php
require 'config/database.php';

if(isset($_GET['id'])) {
    // fetch category from db
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM categories WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $category = mysqli_fetch_assoc($result);

    // fetch id of uncategorized
    $uncategorized_id_query = "SELECT id FROM categories WHERE title='Uncategorized' LIMIT 1";
    $uncategorized_id_result = mysqli_query($connection, $uncategorized_id_query);
    $uncategorized_category = mysqli_fetch_assoc($uncategorized_id_result);
    $uncategorized_id = $uncategorized_category['id'];
    // update category_id of posts with this category to uncategorized
    $update_query = "UPDATE posts SET category_id=$uncategorized_id WHERE category_id=$id";
    $update_result = mysqli_query($connection, $update_query);
    if(mysqli_errno($connection)) {
        $_SESSION['delete_category'] = "Could not delete {$category['title']} category";
    }
    else {
        // delete category
        $delete_category_query = "DELETE FROM categories WHERE id=$id LIMIT 1";
        $delete_category_result = mysqli_query($connection, $delete_category_query);
        $_SESSION['delete_category_success'] = "{$category['title']} category deleted successfully";
    }
}

header('location: ' . ROOT_URL . 'admin/manage_categories.php');
die();