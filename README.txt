LearnHub - Student Learning Hub (Grade 3 Project B)
Student: [YOUR NAME]

HOW TO RUN (XAMPP)
1. Copy the project folder, named G3_Project_[YOUR NAME] (no spaces, e.g. G3_Project_Ahmed), into C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin, click Import, choose database.sql, then click Import/Go.
   (This creates the database learnhub_db with sample data.)
4. Public site:  http://localhost/G3_Project_[YOUR NAME]/index.php
5. Admin (Teacher's Desk):  http://localhost/G3_Project_[YOUR NAME]/admin/index.php

WARNING: The admin section has NO login. It is for LOCAL USE ONLY.
Never put this project on the internet.

TALKING POINTS FOR MY TEACHER
1. Database: I made learnhub_db with two related tables, categories and posts, linked by the foreign key category_id.
2. PHP-MySQL connection: config/database.php uses PDO to connect, and every page uses prepared statements to read or write data safely.
3. Homepage: index.php reads the published lessons from the database and shows them as rows, with the number of lessons per subject on the side.
4. Add: the teacher fills in a form in the Teacher's Desk, PHP checks for empty fields, and then inserts the new lesson into the database.
5. Edit/Delete: edit_post.php shows the saved values and runs an UPDATE, and delete_post.php removes a lesson after the teacher confirms in a Bootstrap modal.
6. Bootstrap: I used the Bootstrap grid, navbar and table-responsive classes so the site works on phones and computers.
