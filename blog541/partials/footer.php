
    <footer>
        <div class="container footer_container">
            <article>
                <h4>Categories</h4>
                <ul>
                    <?php
                        $all_categories_query = "SELECT * FROM categories ORDER BY title";
                        $all_categories_result = mysqli_query($connection, $all_categories_query);
                    ?>
                    <?php while($category = mysqli_fetch_assoc($all_categories_result)): ?>
                        <li><a href="<?= ROOT_URL ?>category_posts.php?id=<?= $category['id'] ?>"><?= $category['title'] ?></a></li>
                    <?php endwhile ?>
                </ul>
            </article>
            <article>
                <h4>Pages</h4>
                <ul>
                    <li><a href="<?= ROOT_URL ?>">Home</a></li>
                    <li><a href="<?= ROOT_URL ?>blog.php">Blog</a></li>
                    <li><a href="<?= ROOT_URL ?>about.php">About</a></li>
                    <li><a href="<?= ROOT_URL ?>login.php">Log In</a></li>
                    <li><a href="<?= ROOT_URL ?>signup.php">Sign Up</a></li>
                </ul>
            </article>
        </div>
        <div class="footer_copyright">
            <small>SUNY Polytechnic Institute, CS 541, &copy; 2026</small>
        </div>
    </footer>

</body>
</html>