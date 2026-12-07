CREATE DATABASE library_book_inventory;
USE library_book_inventory;

CREATE TABLE book (
	id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    title VARCHAR(250) NOT NULL,
    author VARCHAR(255) NOT NULL,
    quantity INT NOT NULL CHECK (quantity >= 0),
    genre VARCHAR(255) NOT NULL
);

-- Use only if root@localhost is denied access
-- ALTER USER 'root'@'localhost' IDENTIFIED BY '';
-- FLUSH PRIVILEGES;

INSERT INTO book (title, author, quantity, genre)
VALUES
    ('Effective Java', 'Joshua Bloch', 8, 'Programming'),
    ('Head First Design Patterns', 'Eric Freeman', 5, 'Software Engineering'),
    ('Clean Code', 'Robert C. Martin', 12, 'Software Engineering'),
    ('Design Patterns: Elements of Reusable Object-Oriented Software', 'Erich Gamma', 4, 'Computer Science'),
    ('Designing Data-Intensive Applications', 'Martin Kleppmann', 6, 'Database Systems');