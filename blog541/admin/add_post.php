<?php
include 'partials/header.php';

// fetch categories from db
$query = "SELECT * FROM categories ORDER BY title";
$categories = mysqli_query($connection, $query);

// retain form data
$title = $_SESSION['add_post_data']['title'] ?? null;
$body = $_SESSION['add_post_data']['body'] ?? null;
$cat = $_SESSION['add_post_data']['category'] ?? null;

unset($_SESSION['add_post_data']);
?>

    <section class="form_section">
        <div class="form_section_container">
            <h2>Add Post</h2>
            <?php if(isset($_SESSION['add_post'])): ?> 
                <div class="alert_message error">
                    <p>
                        <?= 
                            $_SESSION['add_post'];
                            unset($_SESSION['add_post']);
                        ?>
                    </p>
                </div>
            <?php endif ?>
            <form action="<?= ROOT_URL ?>admin/add_post_logic.php" enctype="multipart/form-data" method="post">
                <input type="text" name="title" value="<?= $title ?>" placeholder="Title">
                <select name="category" id="">
                    <option value="" disabled <?= (empty($_SESSION['add_post_data']['category'])) ? 'selected' : '' ?>>
                        Choose a category
                    </option>

                    <?php while($category = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $category['id'] ?>" <?= ($cat == $category['id']) ? 'selected' : '' ?>>
                            <?= $category['title'] ?>
                        </option>
                    <?php endwhile ?>
                </select>
                <textarea name="body" id="" rows="10" placeholder="Body"><?= $body ?></textarea>
                <div class="form_control">
                    <label for="thumbnail">Add Thumbnail</label>
                    <input type="file" name="thumbnail" id="thumbnail">
                </div>
                <button type="submit" name="submit" class="btn">Add Post</button>
            </form>
        </div>
    </section>

<?php 
include '../partials/footer.php'

?>