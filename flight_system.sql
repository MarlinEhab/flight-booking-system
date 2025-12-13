-- MySQL schema for Flight Booking Website (final hardened version)
DROP DATABASE IF EXISTS flight_system;
CREATE DATABASE flight_system CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE flight_system;

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT,
  type ENUM('company','passenger') NOT NULL,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  tel VARCHAR(20) DEFAULT NULL,
  bio TEXT,
  address VARCHAR(255) DEFAULT NULL,
  location VARCHAR(255) DEFAULT NULL,
  logo_img VARCHAR(255) DEFAULT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  passport_img VARCHAR(255) DEFAULT NULL,
  account_balance DECIMAL(10,2) DEFAULT 0.00 CHECK (account_balance >= 0),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uniq_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for flights
-- ----------------------------
DROP TABLE IF EXISTS flights;
CREATE TABLE flights (
  id INT NOT NULL AUTO_INCREMENT,
  company_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  itinerary TEXT NOT NULL,
  fees DECIMAL(10,2) NOT NULL CHECK (fees >= 0),
  passenger_limit INT NOT NULL CHECK (passenger_limit > 0),
  start_time DATETIME NOT NULL,
  end_time DATETIME NOT NULL,
  status ENUM('pending','completed','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_company_id (company_id),
  KEY idx_flights_times (start_time, end_time),
  KEY idx_flights_status (status),
  CONSTRAINT fk_flights_company FOREIGN KEY (company_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for passenger_flights
-- ----------------------------
DROP TABLE IF EXISTS passenger_flights;
CREATE TABLE passenger_flights (
  id INT NOT NULL AUTO_INCREMENT,
  passenger_id INT NOT NULL,
  flight_id INT NOT NULL,
  status ENUM('pending','registered','completed','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_passenger_id (passenger_id),
  KEY idx_flight_id (flight_id),
  KEY idx_pf_status (status),
  CONSTRAINT fk_pf_passenger FOREIGN KEY (passenger_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_pf_flight FOREIGN KEY (flight_id) REFERENCES flights (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for messages
-- ----------------------------
DROP TABLE IF EXISTS messages;
CREATE TABLE messages (
  id INT NOT NULL AUTO_INCREMENT,
  sender_id INT NOT NULL,
  receiver_id INT NOT NULL,
  flight_id INT DEFAULT NULL,
  content TEXT NOT NULL,
  timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sender_id (sender_id),
  KEY idx_receiver_id (receiver_id),
  KEY idx_flight_id (flight_id),
  CONSTRAINT fk_msg_sender FOREIGN KEY (sender_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_msg_receiver FOREIGN KEY (receiver_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_msg_flight FOREIGN KEY (flight_id) REFERENCES flights (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Optional normalization: flight_stops
-- ----------------------------
DROP TABLE IF EXISTS flight_stops;
CREATE TABLE flight_stops (
  id INT NOT NULL AUTO_INCREMENT,
  flight_id INT NOT NULL,
  city VARCHAR(100) NOT NULL,
  seq INT NOT NULL,
  start_time DATETIME,
  end_time DATETIME,
  PRIMARY KEY (id),
  KEY idx_fs_flight (flight_id),
  CONSTRAINT fk_fs_flight FOREIGN KEY (flight_id) REFERENCES flights (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Seed data for testing
-- ----------------------------
-- Both accounts use password 'test123' hashed with password_hash()
INSERT INTO users (type, name, email, password, tel, account_balance)
VALUES 
('company','Air Cairo','air@cairo.com','$2y$12$5aBOVd7vzRNQ09ffK422WO8Fl6cmoaKR5ISQGgIrP3gTYnyqQ00PK','12345',10000.00),
('passenger','Marlin','marlin@test.com','$2y$12$5aBOVd7vzRNQ09ffK422WO8Fl6cmoaKR5ISQGgIrP3gTYnyqQ00PK','67890',500.00);

INSERT INTO flights (company_id, name, itinerary, fees, passenger_limit, start_time, end_time)
VALUES 
(1,'Cairo to Paris','Cairo, Rome, Paris',2000.00,100,'2025-12-20 08:00:00','2025-12-20 14:00:00');

INSERT INTO passenger_flights (passenger_id, flight_id, status)
VALUES 
(2,1,'registered');

INSERT INTO messages (sender_id, receiver_id, flight_id, content)
VALUES 
(2,1,1,'Hello, I would like to confirm my booking.');

INSERT INTO flight_stops (flight_id, city, seq, start_time, end_time)
VALUES 
(1,'Cairo',1,'2025-12-20 08:00:00','2025-12-20 09:00:00'),
(1,'Rome',2,'2025-12-20 10:00:00','2025-12-20 11:00:00'),
(1,'Paris',3,'2025-12-20 13:00:00','2025-12-20 14:00:00');
