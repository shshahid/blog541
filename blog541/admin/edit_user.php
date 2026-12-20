<?php 
include 'partials/header.php';

if(isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM users WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $user = mysqli_fetch_assoc($result);
}
else {
    header('location: ' . ROOT_URL . 'admin/manage_users.php');
    die();
}
?>

    <section class="form_section">
        <div class="form_section_container">
            <h2>Edit User</h2>
            <form action="<?= ROOT_URL ?>admin/edit_user_logic.php" enctype="multipart/form-data" method="post">
                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                <input type="hidden" name="prev_avatar_name" value="<?= $user['avatar'] ?>">
                <input type="text" name="fname" value="<?= $user['fname'] ?>" placeholder="First Name">
                <input type="text" name="lname" value="<?= $user['lname'] ?>"placeholder="Last Name">
                <?php if($user['is_admin'] == 1): ?>
                    <select name="is_admin" id="">
                        <option value="0" <?= ($user['is_admin'] == 0) ? 'selected' : '' ?>>Author</option>
                        <option value="1" <?= ($user['is_admin'] == 1) ? 'selected' : '' ?>>Admin</option>
                    </select>
                <?php endif ?>
                <div class="form_control">
                    <label for="avatar">Edit Profile Image</label>
                    <input type="file" name="avatar" id="avatar">
                </div>
                <button type="submit" name="submit" class="btn">Update User</button>
            </form>
        </div>
    </section>

<?php 
include '../partials/footer.php'

?>