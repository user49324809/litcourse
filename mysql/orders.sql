CREATE DATABASE IF NOT EXISTS course_platform;
USE course_platform;

DROP TABLE IF EXISTS orders;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    quantity INT NOT NULL,              
    price DECIMAL(10,2) NOT NULL,  
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id)
);
ALTER TABLE orders ADD COLUMN user_id INT NOT NULL AFTER course_id;