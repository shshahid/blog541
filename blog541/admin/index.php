<?php 
include 'partials/header.php';

// fetch current user's posts from db
$current_user_id = $_SESSION['user_id'];

$query = "SELECT id, title, category_id FROM posts 
    WHERE author_id=$current_user_id ORDER BY id DESC";
$posts = mysqli_query($connection, $query);
?>

    <section class="dashboard">
        
        <?php if(isset($_SESSION['add_post_success'])): ?>
            <div class="alert_message success container">
                <p>
                    <?= 
                    $_SESSION['add_post_success'];
                    unset($_SESSION['add_post_success']);
                    ?>
                </p>
            </div>
        <?php elseif(isset($_SESSION['edit_post_success'])): ?>
            <div class="alert_message success container">
                <p>
                    <?= 
                    $_SESSION['edit_post_success'];
                    unset($_SESSION['edit_post_success']);
                    ?>
                </p>
            </div>
        <?php elseif(isset($_SESSION['edit_post'])): ?>
            <div class="alert_message error container">
                <p>
                    <?= 
                    $_SESSION['edit_post'];
                    unset($_SESSION['edit_post']);
                    ?>
                </p>
            </div>
        <?php elseif(isset($_SESSION['delete_post_success'])): ?>
            <div class="alert_message success container">
                <p>
                    <?= 
                    $_SESSION['delete_post_success'];
                    unset($_SESSION['delete_post_success']);
                    ?>
                </p>
            </div>
        <?php elseif(isset($_SESSION['delete_post'])): ?>
            <div class="alert_message error container">
                <p>
                    <?= 
                    $_SESSION['delete_post'];
                    unset($_SESSION['delete_post']);
                    ?>
                </p>
            </div>
        <?php endif ?>
        
        <div class="container dashboard_container">
            <aside>
                <ul>
                    <li>
                        <a href="add_post.php">
                            <i class="uil uil-pen"></i>
                            <h5>Add Post</h5>
                        </a>
                    </li>
                    <li>
                        <a href="index.php"  class="active">
                            <i class="uil uil-postcard"></i>
                            <h5>Manage Posts</h5>
                        </a>
                    </li>

                    <?php if(isset($_SESSION['user_is_admin'])): ?>

                    <li>
                        <a href="add_user.php">
                            <i class="uil uil-user-plus"></i>
                            <h5>Add User</h5>
                        </a>
                    </li>
                    <li>
                        <a href="manage_users.php">
                            <i class="uil uil-users-alt"></i>
                            <h5>Manage Users</h5>
                        </a>
                    </li>
                    <li>
                        <a href="add_category.php">
                            <i class="uil uil-edit"></i>
                            <h5>Add Category</h5>
                        </a>
                    </li>
                    <li>
                        <a href="manage_categories.php">
                            <i class="uil uil-list-ul"></i>
                            <h5>Manage Categories</h5>
                        </a>
                    </li>

                    <?php endif ?>
                </ul>
            </aside>

            <main>
                <h2>Manage Posts</h2>
                <?php if(mysqli_num_rows($posts) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($post = mysqli_fetch_assoc($posts)): ?>
                            <?php 
                                // use category_id from "posts" to get category title from "categories"
                                $category_id = $post['category_id'];
                                $category_query = "SELECT title FROM categories WHERE id=$category_id";
                                $category_result = mysqli_query($connection, $category_query);
                                $category = mysqli_fetch_assoc($category_result);
                            ?>

                            <tr>
                                <td><?= $post['title'] ?></td>
                                <td><?= $category['title'] ?></td>
                                <td><a href="<?= ROOT_URL ?>admin/edit_post.php?id=<?= $post['id'] ?>" class="btn sm">Edit</a></td>
                                <td><a href="<?= ROOT_URL ?>admin/delete_post_logic.php?id=<?= $post['id'] ?>" class="btn sm danger">Delete</a></td>
                            </tr>
                        <?php endwhile ?>
                    </tbody>
                </table>

                <?php else: ?>
                    <div class="alert_message error">
                        <?= "No posts found" ?>
                    </div>
                <?php endif ?>
            </main>
        </div>
    </section>

<?php 
include '../partials/footer.php'

?>