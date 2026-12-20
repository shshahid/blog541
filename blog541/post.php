<?php
include 'partials/header.php';

// fetch post from db
if(isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM posts WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $post = mysqli_fetch_assoc($result);
}
else {
    header('location: ' . ROOT_URL . 'blog.php');
    die();
}
?>

    <section class="singlepost">
        <div class="container singlepost_container">
            <h2><?= $post ['title'] ?></h2>
            <div class="post_author">
                <?php 
                    $author_id = $post['author_id'];
                    $author_query = "SELECT * FROM users WHERE id='$author_id'";
                    $author_result = mysqli_query($connection, $author_query);
                    $author = mysqli_fetch_assoc($author_result);
                ?>
                <div class="post_author_avatar">
                    <img src="./images/<?= $author['avatar'] ?>" alt="author img">
                </div>
                <div class="post_author_info">
                    <h5>By: <?= "{$author['fname']} {$author['lname']}" ?></h5>
                    <small><?= date("M d, Y - H:i", strtotime($post['date_time'])) ?></small>
                </div>
            </div>
            <div class="singlepost_thumbnail">
                <img src="./images/<?= $post['thumbnail'] ?>" alt="thumbnail">
            </div>
            <p class="post_body"><?= nl2br(htmlspecialchars(html_entity_decode($post['body'], ENT_QUOTES | ENT_HTML5, 'UTF-8'))) ?></p>
        </div>
    </section>

<?php
include 'partials/footer.php'

?>