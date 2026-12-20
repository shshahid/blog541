<?php 
include 'partials/header.php';

// retain form data
$fname = $_SESSION['add_user_data']['fname'] ?? null;
$lname = $_SESSION['add_user_data']['lname'] ?? null;
$username = $_SESSION['add_user_data']['username'] ?? null;
$email = $_SESSION['add_user_data']['email'] ?? null;
$createpass = $_SESSION['add_user_data']['createpass'] ?? null;
$confirmpass = $_SESSION['add_user_data']['confirmpass'] ?? null;
$is_admin = $_SESSION['add_user_data']['is_admin'] ?? null;

unset($_SESSION['add_user_data']);
?>

    <section class="form_section">
        <div class="form_section_container">
            <h2>Add User</h2>
            <?php if(isset($_SESSION['add_user'])): ?> 
                <div class="alert_message error">
                    <p>
                        <?= 
                            $_SESSION['add_user'];
                            unset($_SESSION['add_user']);
                        ?>
                    </p>
                </div>
            <?php endif ?>
            <form action="<?= ROOT_URL ?>admin/add_user_logic.php" enctype="multipart/form-data" method="post">
                <input type="text" name="fname" value="<?= $fname ?>" placeholder="First Name">
                <input type="text" name="lname" value="<?= $lname ?>" placeholder="Last Name">
                <input type="text" name="username" value="<?= $username ?>" placeholder="Username">
                <input type="email" name="email" value="<?= $email ?>" placeholder="Email">
                <input type="password" name="createpass" value="<?= $createpass ?>" placeholder="Create Password">
                <input type="password" name="confirmpass" value="<?= $confirmpass ?>" placeholder="Confirm Password">
                <select name="is_admin" id="">
                    <option value="0">Author</option>
                    <option value="1">Admin</option>
                </select>
                <div class="form_control">
                    <label for="avatar">User Avatar</label>
                    <input type="file" name="avatar" id="avatar">
                </div>
                <button type="submit" name="submit" class="btn">Add User</button>
            </form>
        </div>
    </section>

<?php 
include '../partials/footer.php'

?>