<?php 
include 'partials/header.php';

// fetch categories from db
$category_query = "SELECT * FROM categories ORDER BY title";
$categories = mysqli_query($connection, $category_query);

// fetch post data from db if id is set
if(isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM posts WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $post = mysqli_fetch_assoc($result);
}
else {
    header('location: ' . ROOT_URL . 'admin/index.php');
    die();
}
?>

    <section class="form_section">
        <div class="form_section_container">
            <h2>Edit Post</h2>
            <form action="<?= ROOT_URL ?>admin/edit_post_logic.php" enctype="multipart/form-data" method="post">
                <input type="hidden" name="id" value="<?= $post['id'] ?>">
                <input type="hidden" name="prev_thumbnail_name" value="<?= $post['thumbnail'] ?>">
                <input type="text" name="title" value="<?= $post['title'] ?>" placeholder="Title">
                <select name="category" id="">
                    <option value="" disabled>
                        Choose a category
                    </option>
                    <?php while($category = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $category['id'] ?>" <?= ($post['category_id'] == $category['id']) ? 'selected' : '' ?>>
                            <?= $category['title'] ?>
                        </option>
                    <?php endwhile ?>
                </select>
                <textarea name="body" id="" rows="10" placeholder="Body"><?= $post['body'] ?></textarea>
                <div class="form_control">
                    <label for="thumbnail">Edit Thumbnail</label>
                    <input type="file" name="thumbnail" id="thumbnail">
                </div>
                <button type="submit" name="submit" class="btn">Update Post</button>
            </form>
        </div>
    </section>

<?php 
include '../partials/footer.php'

?>