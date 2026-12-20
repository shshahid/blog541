<?php 
include 'partials/header.php';

// fetch users from db except current
$current_admin_id = $_SESSION['user_id'];

$query = "SELECT * FROM users WHERE NOT id=$current_admin_id";
$users = mysqli_query($connection, $query);
?>

    <section class="dashboard">
        
        <?php if(isset($_SESSION['add_user_success'])): ?>
            <div class="alert_message success container">
                <p>
                    <?= 
                    $_SESSION['add_user_success'];
                    unset($_SESSION['add_user_success']);
                    ?>
                </p>
            </div>
        <?php elseif(isset($_SESSION['edit_user_success'])): ?>
            <div class="alert_message success container">
                <p>
                    <?= 
                    $_SESSION['edit_user_success'];
                    unset($_SESSION['edit_user_success']);
                    ?>
                </p>
            </div>
        <?php elseif(isset($_SESSION['edit_user'])): ?>
            <div class="alert_message error container">
                <p>
                    <?= 
                    $_SESSION['edit_user'];
                    unset($_SESSION['edit_user']);
                    ?>
                </p>
            </div>
        <?php elseif(isset($_SESSION['delete_user_success'])): ?>
            <div class="alert_message success container">
                <p>
                    <?= 
                    $_SESSION['delete_user_success'];
                    unset($_SESSION['delete_user_success']);
                    ?>
                </p>
            </div>
        <?php elseif(isset($_SESSION['delete_user'])): ?>
            <div class="alert_message error container">
                <p>
                    <?= 
                    $_SESSION['delete_user'];
                    unset($_SESSION['delete_user']);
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
                        <a href="index.php">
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
                        <a href="manage_users.php" class="active">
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
                <h2>Manage Users</h2>
                <?php if(mysqli_num_rows($users) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Avatar</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Edit</th>
                            <th>Delete</th>
                            <th>Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = mysqli_fetch_assoc($users)): ?>
                            <tr>
                                <td><img src="<?= ROOT_URL . 'images/' . $user['avatar'] ?>" alt="avatar" class="avatar"></td>
                                <td><?= "{$user['fname']} {$user['lname']}" ?></td>
                                <td><?= $user['username'] ?></td>
                                <td><a href="<?= ROOT_URL ?>admin/edit_user.php?id=<?= $user['id'] ?>" class="btn sm">Edit</a></td>
                                <td><a href="<?= ROOT_URL ?>admin/delete_user_logic.php?id=<?= $user['id'] ?>" class="btn sm danger">Delete</a></td>
                                <td><?= $user['is_admin'] ? 'Yes' : 'No' ?></td>
                            </tr>
                        <?php endwhile ?>
                    </tbody>
                </table>

                <?php else: ?>
                    <div class="alert_message error">
                        <?= "No users found" ?>
                    </div>
                <?php endif ?>
            </main>
        </div>
    </section>

<?php 
include '../partials/footer.php'

?>