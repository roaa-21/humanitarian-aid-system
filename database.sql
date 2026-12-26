CREATE DATABASE IF NOT EXISTS aid_system CHARACTER SET utf8mb4;
USE aid_system;

CREATE TABLE users (
  user_id       INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('Administrator','Aid Worker','Beneficiary') NOT NULL
);

CREATE TABLE beneficiaries (
  beneficiary_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id        INT NULL UNIQUE,            -- the login account of this beneficiary
  name           VARCHAR(100) NOT NULL,
  national_id    VARCHAR(20)  NOT NULL UNIQUE,
  phone          VARCHAR(20)  NOT NULL,
  address        VARCHAR(200) NOT NULL,
  family_size    INT          NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
);

CREATE TABLE aid_items (
  item_id   INT AUTO_INCREMENT PRIMARY KEY,
  item_name VARCHAR(100) NOT NULL,
  item_type VARCHAR(50)  NOT NULL,
  quantity  INT          NOT NULL
);

CREATE TABLE aid_requests (
  request_id     INT AUTO_INCREMENT PRIMARY KEY,
  beneficiary_id INT         NOT NULL,
  aid_type       VARCHAR(50) NOT NULL,
  quantity       INT         NOT NULL,
  notes          TEXT,
  request_date   DATE        NOT NULL,
  status         ENUM('Pending','Approved','Rejected','Delivered') NOT NULL DEFAULT 'Pending',
  FOREIGN KEY (beneficiary_id) REFERENCES beneficiaries(beneficiary_id)
);

-- Test accounts (passwords are stored as hashes only)
INSERT INTO users (username, password_hash, role) VALUES
('admin',  '$2y$10$Q7wE9rT2yU4iO6pA8sD1funMFSbA.N4pr4PlqIWUYkO9ZRHppsokm', 'Administrator'),
('worker', '$2y$10$Zx3cV5bN7mL9kJ2hG4fD6eGLceJFcEEi49p14C3E6hkAj8.zhiE7e', 'Aid Worker'),
('user',   '$2y$10$Mn1bV3cX5zL7kJ9hG2fDsuP.cTfpu7KpxMfK4WcgjOi9SpWl1CjBu', 'Beneficiary');

INSERT INTO beneficiaries (user_id, name, national_id, phone, address, family_size)
VALUES (3, 'Test Beneficiary', '900000000', '0590000000', 'Test address', 5);
