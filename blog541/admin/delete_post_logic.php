<?php
require 'config/database.php';

if(isset($_GET['id'])) {
    // fetch post from db
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM posts WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $post = mysqli_fetch_assoc($result);

    // only one post
    // delete thumbnail image
    if(mysqli_num_rows($result) == 1) {
        $thumbnail_name = $post['thumbnail'];
        $thumbnail_path = '../images/' . $thumbnail_name;

        if($thumbnail_path) {
            unlink($thumbnail_path);

            // delete post
            $delete_post_query = "DELETE FROM posts WHERE id=$id LIMIT 1";
            $delete_post_result = mysqli_query($connection, $delete_post_query);
        }
    }

    if(mysqli_errno($connection)) {
        $_SESSION['delete_post'] = "Could not delete '{$post['title']}'";
    }
    else {
        $_SESSION['delete_post_success'] = "'{$post['title']}' deleted successfully";
    }
}

header('location: ' . ROOT_URL . 'admin/index.php');
die();