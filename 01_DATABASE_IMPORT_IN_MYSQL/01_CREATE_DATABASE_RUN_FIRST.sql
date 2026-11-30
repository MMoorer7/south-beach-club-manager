CREATE DATABASE IF NOT EXISTS club_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE club_management;

CREATE TABLE IF NOT EXISTS roles (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS employees (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 role_id INT NOT NULL,
 phone VARCHAR(30) NOT NULL DEFAULT '',
 hourly_rate DECIMAL(8,2) NOT NULL DEFAULT 0 CHECK (hourly_rate >= 0),
 active TINYINT NOT NULL DEFAULT 1 CHECK (active IN (0,1)),
 FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS sections (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(60) NOT NULL UNIQUE,
 capacity INT NOT NULL CHECK (capacity > 0),
 price DECIMAL(10,2) NOT NULL CHECK (price >= 0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS customers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 phone VARCHAR(30) NOT NULL,
 email VARCHAR(150) NOT NULL DEFAULT ''
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS bottles (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE,
 category VARCHAR(40) NOT NULL,
 price DECIMAL(10,2) NOT NULL CHECK (price >= 0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS reservations (
 id INT AUTO_INCREMENT PRIMARY KEY,
 customer_id INT NOT NULL,
 section_id INT NOT NULL,
 employee_id INT NULL,
 event_date DATE NOT NULL,
 guests INT NOT NULL CHECK (guests > 0),
 status ENUM('Booked','Checked in','Cancelled') NOT NULL DEFAULT 'Booked',
 section_price DECIMAL(10,2) NOT NULL CHECK (section_price >= 0),
 notes VARCHAR(500) NOT NULL DEFAULT '',
 FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT,
 FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE RESTRICT,
 FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE RESTRICT,
 INDEX reservation_availability (section_id,event_date,status)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS reservation_bottles (
 id INT AUTO_INCREMENT PRIMARY KEY,
 reservation_id INT NOT NULL,
 bottle_id INT NOT NULL,
 quantity INT NOT NULL CHECK (quantity > 0),
 unit_price DECIMAL(10,2) NOT NULL CHECK (unit_price >= 0),
 UNIQUE (reservation_id,bottle_id),
 FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
 FOREIGN KEY (bottle_id) REFERENCES bottles(id) ON DELETE RESTRICT
) ENGINE=InnoDB;
