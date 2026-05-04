-- Create Database
CREATE DATABASE IF NOT EXISTS library;
USE library;

-- =========================
-- USERS TABLE
-- =========================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL
);

-- =========================
-- BOOKS TABLE
-- =========================
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    available_copies INT NOT NULL DEFAULT 1,
    file_path VARCHAR(255)
);

-- =========================
-- BORROW TABLE
-- =========================
CREATE TABLE borrow (
    borrow_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    book_id INT,
    borrow_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    return_date DATETIME NULL,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE
);

-- =========================
-- INDEX (for search performance)
-- =========================
CREATE INDEX idx_books_title ON books(title);
CREATE INDEX idx_books_author ON books(author);

-- =========================
-- TRIGGER (Security + Logic)
-- =========================
DELIMITER $$

CREATE TRIGGER before_borrow_insert
BEFORE INSERT ON borrow
FOR EACH ROW
BEGIN
    DECLARE copies INT;

    -- Get available copies
    SELECT available_copies INTO copies
    FROM books
    WHERE book_id = NEW.book_id;

    -- Prevent borrowing if no copies
    IF copies <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Book not available';
    END IF;

    -- Reduce available copies
    UPDATE books
    SET available_copies = available_copies - 1
    WHERE book_id = NEW.book_id;

END$$

DELIMITER ;