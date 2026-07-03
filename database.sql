DROP DATABASE IF EXISTS mini_image_upload;
CREATE DATABASE mini_image_upload CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_image_upload;

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    cover_image VARCHAR(255)
);
