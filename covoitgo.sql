
CREATE DATABASE IF NOT EXISTS covoitgo;

USE covoitgo;

-- 1. Table users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255)
);

-- 2. Table trips
CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    driver_id INT,
    departure_city VARCHAR(100),
    arrival_city VARCHAR(100),
    departure_datetime DATETIME,
    price DECIMAL(10,2),
    seats_total INT,

    FOREIGN KEY (driver_id) REFERENCES users(id)
);

-- 3. Table reservations
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    trip_id INT,
    seats INT,
    status VARCHAR(50),

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (trip_id) REFERENCES trips(id)
);

-- 4. Table reviews
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    trip_id INT,
    rating INT,
    comment TEXT,

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (trip_id) REFERENCES trips(id)
);
