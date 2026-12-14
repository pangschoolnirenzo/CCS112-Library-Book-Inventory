CCS112 – PRELIM LABORATORY 2
Application Development and Emerging Technologies

============================================================
PROJECT TITLE : Library Book Inventory
SELECTED DOMAIN : Library Book Inventory
DATABASE NAME : library_book_inventory
TABLE         : book
============================================================

SETUP INSTRUCTIONS
------------------------------------------------------------
1. Install XAMPP (Apache, MySQL, PHP).

2. Start Apache and MySQL from the XAMPP Control Panel.

3. Copy the project folder to the web root:
   C:\xampp\htdocs\CCS112-Library-Book-Inventory\

4. Create the database:
   a. Open http://localhost/phpmyadmin/ in your browser.
   b. Click New and create a database named: library_book_inventory
   c. Select the database, click the Import tab.
   d. Choose file: database/db.sql from the project folder.
   e. Click Go to import the table structure and sample data.

============================================================
STEPS FOR RUNNING THE APPLICATION
------------------------------------------------------------
1. Open your browser and go to:
   http://localhost/CCS112-Library-Book-Inventory/index.php

2. VIEW (READ): The homepage lists all books in the inventory.

3. CREATE: Click "Add new book", fill in Title, Author, Quantity,
   and Genre, then submit the form.

4. UPDATE: Click "Edit" on any book row. The edit form is
   pre-filled with the book's current values. Change the fields
   and click "Update Book".

5. DELETE: Click "Delete" on any book row. A confirmation page
   shows the book details. Click "Delete" to remove it, or
   "Cancel" to return without deleting.

After every operation you are redirected back to the records
page with a success or error message, and the table reflects
the latest database contents.

============================================================
FILES INCLUDED
------------------------------------------------------------
index.php         READ – display all books
create.php        CREATE – add a new book
edit.php          UPDATE – edit an existing book
delete.php        DELETE – confirm and remove a book
db.php            Database connection (MySQLi)
database/db.sql   SQL export: database and table structure
assets/css/style.css  Custom styles
README.txt        This file

============================================================