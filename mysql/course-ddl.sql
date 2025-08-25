CREATE DATABASE IF NOT EXISTS course_platform;
USE course_platform;

DROP TABLE IF EXISTS courses;

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    author VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    date_added DATETIME DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO courses (title, description, author, price) VALUES
('Война и мир', 'Подробный разбор романа Льва Толстого', 'Толстой', 50.00),
('Преступление и наказание', 'Анализ персонажей и философии Достоевского', 'Достоевский', 40.00),
('Мастер и Маргарита', 'Интерпретация романа Булгакова', 'Булгаков', 45.00);
('Чучело', 'Рзабор', 'Железняков', 23.00),
('Война миров', 'Анализ произведения', 'Уэллс', 40.00),
('Над пропастью во ржи', 'Анализ темы', 'Сэлинджер', 43.00);