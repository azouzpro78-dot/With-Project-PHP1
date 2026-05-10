
CREATE DATABASE IF NOT EXISTS car_company;
USE car_company;

CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(50),
email VARCHAR(50),
password VARCHAR(255),
role ENUM('admin','user')
);

CREATE TABLE cars(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(50),
model VARCHAR(50),
price DECIMAL(10,2),
type ENUM('sale','rent'),
status ENUM('available','sold','rented'),
image VARCHAR(255)
);

CREATE TABLE car_images(
id INT AUTO_INCREMENT PRIMARY KEY,
car_id INT,
filename VARCHAR(255),
FOREIGN KEY(car_id) REFERENCES cars(id) ON DELETE CASCADE
);

CREATE TABLE purchases(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
car_id INT,
price DECIMAL(10,2),
purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(user_id) REFERENCES users(id),
FOREIGN KEY(car_id) REFERENCES cars(id)
);

CREATE TABLE rentals(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT,
car_id INT,
rent_start DATE,
rent_end DATE,
total_price DECIMAL(10,2),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(user_id) REFERENCES users(id),
FOREIGN KEY(car_id) REFERENCES cars(id)
);

-- مستخدم Admin افتراضي
INSERT INTO users (name,email,password,role) VALUES
('Admin','admin@company.com','$2y$10$zZ1qC4s5dummyhashforadmin1234567890abc','admin');
