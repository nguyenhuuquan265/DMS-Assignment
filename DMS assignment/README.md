Phone Book Management - PHP + MySQL (Core PHP, MySQLi, prepared statements)

How to use:
1. Create a MySQL database (e.g., phonebook_db).
2. Run the SQL in database.sql to create the table.
3. Edit db.php and set your DB credentials (DB_HOST, DB_USER, DB_PASS, DB_NAME).
4. Put the project files into your web server folder (e.g., htdocs or /var/www/html/phonebook).
5. Open index.php to view and manage contacts.

Files:
- index.php          : Main page, list contacts, link to add/edit/delete
- add_contact.php    : Form + handler to add a contact
- edit_contact.php   : Form + handler to edit a contact
- delete_contact.php : Endpoint to delete a contact (via GET with id) with confirmation
- db.php             : Database connection helper using MySQLi and prepared statements
- database.sql       : SQL to create the contacts table
- styles.css         : Simple styling
