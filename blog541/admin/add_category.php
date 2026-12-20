<?php
include 'partials/header.php';

// retain form data
$title = $_SESSION['add_category_data']['title'] ?? null;
$desc = $_SESSION['add_category_data']['description'] ?? null;

unset($_SESSION['add_category_data']);
?>

    <section class="form_section">
        <div class="form_section_container">
            <h2>Add Category</h2>
            <?php if(isset($_SESSION['add_category'])): ?>
                <div class="alert_message error">
                    <p>
                        <?= 
                            $_SESSION['add_category'];
                            unset($_SESSION['add_category'])
                        ?>
                    </p>
                </div>
            <?php endif ?>
            <form action="<?= ROOT_URL ?>admin/add_category_logic.php" method="post">
                <input type="text" name="title" value="<?= $title ?>" placeholder="Title">
                <textarea name="description" id="" rows="4" placeholder="Description"><?= $desc ?></textarea>
                <button type="submit" name="submit" class="btn">Add Category</button>
            </form>
        </div>
    </section>

<?php 
include '../partials/footer.php'

?>