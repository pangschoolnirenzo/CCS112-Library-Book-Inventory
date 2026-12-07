CREATE DATABASE library_book_inventory;
USE library_book_inventory;

CREATE TABLE book (
	id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    title VARCHAR(250) NOT NULL,
    author VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    genre VARCHAR(255) NOT NULL
);

-- Use only if root@localhost is denied access
-- ALTER USER 'root'@'localhost' IDENTIFIED BY '';
-- FLUSH PRIVILEGES;
