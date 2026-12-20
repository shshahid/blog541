# Blog541: A Simple Blogging Platform
Shazman Shahid  
CS 541: Database Systems  
SUNY Polytechnic Institute  

## Running the code
To reproduce the results, there is some initial setup needed before being able to run the code.  

First, you must install XAMPP (https://www.apachefriends.org/). During installation, only Apache, MySQL, PHP, phpMyAdmin is required.
When that is done, open the XAMPP Control Panel, and click on "Start" for Apache and MySQL.  

Then, download the code and the .sql file. Take the whole "blog541" folder and go to your installed XAMPP folder (default: C:\xampp\), and place "blog541" in the "htdocs" directory (so you end up with C:\xampp\htdocs\blog541). Now you can open this folder in Visual Studio Code (VSC) to see the code. In VSC, download the following extensions:  
1. PHP Intelephense (for PHP code)
2. Live Server (developmental local server with live reload)
3. PHP Server (serve PHP project)

Open the /blog541/index.php in VSC. First, on the bottom of VSC, press the "Go Live" button. Then right click anywhere in the code and click "PHP Server: Serve Project." This should automatically open the the local host IP which shows up as the "listing directory" which shows that it is working.  

Now you need to set up database access. Open http://localhost/phpmyadmin/, on the top click "User accounts" then under New click "Add User account." Make the User name "blog541admin" and the Password "admin1234" and check "Create database with same name and grant all privileges" and check "Grant all privileges on wildcard name (username\_%)." and check "Check all" for Global privileges.  

Now you need to import the database file (blog541.sql). On the side, click New, and enter blog541 for the Database name and press Create. Then at the top click "Import" then upload the file and click import at the bottom of the page. You should see successful queries.

Now that everything is set up, you can open the website link: http://localhost/blog541/ which should open the blog website! You should be able to click through and use the website as intended. If using the imported database, the login for each user is given below (the passwords are just the first name followed by 1234 i.e. john1234) so you can use them:  
| user | password | admin |
|---|---|---|
| jdoe1 | john1234 | yes |
| janed2 | jane1234 | yes |
| rroe | richard1234 | no |
| beckyb | becky1234 | no |
| mpolo | marco1234 | no |
| pablopc | pablo1234 | no |
| bboni | benito1234 | no |

![Blog page](docs/images/blog_page_1.png)

## Description
A simple blogging platform, which allows viewing posts, log in, creating posts, and admin mode allows managing users and categories. Allows CRUD operations for Posts, Users, and Categories (ADD, EDIT, and DELETE).  

I used HTML, CSS  for frontend, PHP for backend, MySQL/MariaDB for the database which is managed with phpMyAdmin, and I used Apache (XAMPP) with Live Server + PHP Server extensions in VSC for testing. This allowed me to directly test the code, with live reloads, as a locally hosted website.  

__FEATURES__:  
NAVIGATION BAR:  
Home page: A simple title page that is an intro/home to the website  

Blog page: Where all the posts/articles are shown. You can search by title by typing in the search bar. You can also filter by category to only show posts of that type. You can click on the title or image of a post to view the post and read it.  

About page: A simple about page that gives a brief description.  

Login: If not signed in, there is a login button which redirects to the login page.  

Profile: If already signed in, the profile avatar shows as an icon. Clicking your icon gives a dropdown which displays your avatar image, name, username, and email. You can click on your image to EDIT your user. Below this, you can click on Dashboard or Logout. Logout signs you out. Dashboard goes to the manage page.  

Dashboard: Includes the CRUD operations for Posts, Users, and Categories (ADD, EDIT, and DELETE), which depends on if the user is_admin (0 = author, 1 = admin). Authors can only manage their own posts (dashboard only shows 2 sections: Add Post, Manage Posts). Admins can manage all users, and categories (dashboard shows all 6 sections).  

DASHBOARD:  
There are 6 sections in the dashboard:  
- Add Post: Redirects to the add post page, which you can fill in to add a new post.
- Manage Posts: Displays all respective posts' title and category (only yours for author, all for admin). Has edit and delete buttons. Edit redirects to edit page which allows you to update post information (title, category, body text, thumbnail image). Delete removes the post.
- Add User: Redirects to the add user page, which you can fill in to add a new user.
- Manage Users: Displays all users' avatar, name, username, and is_admin (yes/no). Has edit and delete buttons. Edit redirects to edit page which allows you to update user information (only fname, lname, is_admin, and avatar image). Delete removes the user, AND ALSO all their corresponding posts.
- Add Category: Redirects to the add category page, which you can fill in to add a new category.
- Manage Categories: Displays all categories' title. Has edit and delete buttons. Edit redirects to edit page which allows you to update category information (title, description). Delete removes the category, AND ALSO makes all posts under this category "Uncategorized".

All items are dynamically fetched from the MySQL database! There are also success and error messages for each operation, such as signing up, logging in, addding/editing/deleting posts,users, and categories.  

__DATABASE__:  
The database consists of 3 tables:  
- Users: id, fname, lname, username, email, password, avatar, is_admin
- Categories: id, title, description
- Posts: id, title, body, thumbnail, date_time, category_id, author_id
Variable types: int (id), varchar (all text variables, like name, title, etc.), and tinyint (is_admin boolean).  

The posts table also needs to hold the author's user id, and the corresponding category id.  
So, after creating the posts table, it was altered to make category_id and author_id foreign keys to the Categories and Users tables, respectively.  
The queries are shown below:  
ALTER TABLE posts ADD CONSTRAINT FK_blog_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE SET NULL;  
ALTER TABLE posts ADD CONSTRAINT FK_blog_author FOREIGN KEY (author_id) REFERENCES users (id) ON DELETE CASCADE;  
