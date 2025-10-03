create database tenders ;
USE tenders;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    role ENUM('admin', 'bidder', 'official') NOT NULL DEFAULT 'bidder',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE organizations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tenders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    category ENUM('Goods', 'Services', 'Works') NOT NULL,
    product_category VARCHAR(255) NOT NULL,
    organization_id INT,
    closing_date DATE NOT NULL,
    document VARCHAR(255),
    status ENUM('Open', 'Closed') DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
);

CREATE TABLE bids (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    tender_id INT,
    bid_amount DECIMAL(10,2) NOT NULL,
    bid_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tender_id) REFERENCES tenders(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@example.com', 'password_hash', 'admin'),
('Bidder User', 'bidder@example.com', 'password_hash', 'bidder');

INSERT INTO organizations (name) VALUES
('Tamil Nadu Highways'),
('PWD'),
('Chennai Metro Rail');

INSERT INTO tenders (title, description, category, product_category, organization_id, closing_date, status) VALUES
('Road Construction', 'Building new highways', 'Works', 'Civil Works', 1, '2025-04-10', 'Open'),
('Metro Rail Signaling', 'Upgrading metro rail signals', 'Services', 'Electronics', 3, '2025-04-20', 'Open');

INSERT INTO bids (user_id, tender_id, bid_amount) VALUES
(2, 1, 500000);

ALTER TABLE bids ADD COLUMN approved_by_admin BOOLEAN DEFAULT FALSE;
SHOW DATABASES;
CREATE DATABASE IF NOT EXISTS tenders;

CREATE TABLE allotted_tenders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tender_id INT NOT NULL,
    bidder_id INT NOT NULL,
    bid_amount DECIMAL(10,2) NOT NULL,
    allotted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tender_id) REFERENCES tenders(id) ON DELETE CASCADE,
    FOREIGN KEY (bidder_id) REFERENCES users(id) ON DELETE CASCADE
);
ALTER TABLE users ADD COLUMN phone VARCHAR(15) NOT NULL AFTER email;

CREATE TABLE password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN reset_token_expiry DATETIME NULL;

CREATE TABLE password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE otp_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    otp_code VARCHAR(6) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
ALTER TABLE users ADD COLUMN backup_codes TEXT;
CREATE TABLE login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    status ENUM('success', 'failed') NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE users ADD COLUMN backup_codes TEXT NULL;
ALTER TABLE users ADD COLUMN is_locked BOOLEAN DEFAULT FALSE;
ALTER TABLE login_attempts ADD COLUMN ip_address VARCHAR(45) NOT NULL;
SELECT * FROM login_attempts ORDER BY timestamp DESC;
ALTER TABLE login_attempts ADD COLUMN location VARCHAR(255) NULL;
ALTER TABLE tenders ADD COLUMN file_path VARCHAR(255) NULL;
SHOW TABLES;
DESCRIBE tenders;
CREATE TABLE tenders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    closing_date DATE NOT NULL,
    file_path VARCHAR(255) NULL, -- Stores uploaded document path
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE tenders ADD COLUMN file_path VARCHAR(255) NULL;

CREATE TABLE IF NOT EXISTS tenders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    closing_date DATE NOT NULL,
    file_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
SELECT id, title, file_path FROM tenders WHERE id = 1;
DESCRIBE tenders;
ALTER TABLE tenders ADD COLUMN file_path VARCHAR(255) NULL;
show databases ;
SHOW DATABASES;
SHOW TABLES FROM tenders;
ALTER TABLE tenders ADD COLUMN file_path VARCHAR(255) NULL AFTER closing_date;
SHOW COLUMNS FROM tenders;
SELECT id, title, closing_date, file_path FROM tenders LIMIT 5;
SELECT DATABASE();
SHOW COLUMNS FROM tenders;
SELECT id, title, closing_date, file_path FROM tenders LIMIT 5;
SELECT id, title, closing_date, file_path FROM tenders;
FLUSH TABLES;
CREATE TABLE tenders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    closing_date DATE NOT NULL,
    file_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
SHOW COLUMNS FROM tenders LIKE 'file_path';
SHOW COLUMNS FROM tenders;
FLUSH TABLES;
SELECT * FROM tenders WHERE id = 1;
SELECT id, file_path FROM tenders;
SHOW COLUMNS FROM users;
ALTER TABLE users CHANGE password passwd VARCHAR(255);
SELECT id, email, password FROM users;
DESC users;
INSERT INTO users (username, passwd, is_locked) 
VALUES ('admin', '$2y$10$D9bN/Edj1YP.K9t42J9gIuuH1sJ7X76o6xKb8RW0NQ2G3PPW8XyEq', 0);
SELECT * FROM users;
SELECT * FROM users WHERE username IS NULL OR username = '';
UPDATE users SET username = 'default_user' WHERE username IS NULL OR username = '';
ALTER TABLE users ADD CONSTRAINT unique_username UNIQUE (username);
desc users;
UPDATE users 
SET passwd = '$2y$10$4w5xTUzK2BqNhs88uKpp/u5mUj9Lpg9XEjh3OjM3bGTZcEDr.xXj6' 
WHERE username = 'admin';
INSERT INTO users (username, passwd) 
VALUES ('admin', '$2y$10$eImiTXuWVxfM37uY4JANj.OFf6hAvEIjUexXHqnD60Yk7Ix4.8ZGa');
SELECT * FROM users WHERE username = 'admin';
SHOW TABLES;
SHOW COLUMNS FROM users;

use tenders;
SHOW COLUMNS FROM users;

show databases ;
INSERT INTO users (name, email, phone, password, role) 
VALUES ('John Doe', 'john@example.com', '9876543210', PASSWORD('password123'), 'admin');
INSERT INTO users (name, email, phone, password, role) 
VALUES ('Admin User', 'admin@example.com', '9876543210', 
        '$2y$10$wU8Pzvl5v3Ny6/qcpU5XhuoD2nKq5Qu1ULS8Mo.TPAd5.BxVaTz4q', 'admin');
UPDATE users 
SET password = '$2y$10$wU8Pzvl5v3Ny6/qcpU5XhuoD2nKq5Qu1ULS8Mo.TPAd5.BxVaTz4q' 
WHERE email = 'admin@example.com';
INSERT INTO users (name, email, phone, password, role)  
VALUES ('Admin User', 'admin@example.com', '9876543210', 
        '$2y$10$wU8Pzvl5v3Ny6/qcpU5XhuoD2nKq5Qu1ULS8Mo.TPAd5.BxVaTz4q', 'admin');
SELECT id, name, email, password, role FROM users;
UPDATE users 
SET password = '$2y$10$wU8Pzvl5v3Ny6/qcpU5XhuoD2nKq5Qu1ULS8Mo.TPAd5.BxVaTz4q'
WHERE email = 'admin@example.com';
SELECT id, name, email, password, role FROM users WHERE email = 'admin@example.com';
SET @session_id = 'your_session_id';
UPDATE users SET login_attempts = 0 WHERE email = 'admin@example.com';
ALTER TABLE users ADD COLUMN login_attempts INT DEFAULT 0;
ALTER TABLE users ADD COLUMN last_attempt_time TIMESTAMP NULL DEFAULT NULL;
CREATE TABLE tenders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    reference_no VARCHAR(50) NOT NULL,
    closing_date DATE NOT NULL,
    bid_opening_date DATE NOT NULL
);
SHOW TABLES;
DROP TABLE IF EXISTS tenders;

CREATE TABLE tenders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    reference_no VARCHAR(50) NOT NULL,
    closing_date DATE NOT NULL,
    bid_opening_date DATE NOT NULL
);
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS tenders;
SET FOREIGN_KEY_CHECKS = 1;
DROP TABLE IF EXISTS tenders;

CREATE TABLE tenders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    reference_no VARCHAR(50) NOT NULL,
    closing_date DATE NOT NULL,
    bid_opening_date DATE NOT NULL
);
SHOW TABLES;
INSERT INTO tenders (title, reference_no, closing_date, bid_opening_date) 
VALUES 
('Road Construction Project', '123/2025', '2025-03-20', '2025-03-22'),
('Bridge Maintenance Work', '456/2025', '2025-03-25', '2025-03-27');
SELECT * FROM tenders;
SHOW CREATE TABLE bids;
DELETE FROM bids WHERE user_id = some_id OR tender_id = some_id;
DESC tenders;
ALTER TABLE tenders ADD location VARCHAR(255) NOT NULL;



















































