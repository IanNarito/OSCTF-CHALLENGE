CREATE DATABASE IF NOT EXISTS osf_bank;
USE osf_bank;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(64),
  password VARCHAR(255),
  fullname VARCHAR(128)
);

INSERT INTO users (username, password, fullname) VALUES
('student','p@ssw0rd123','CTF Student'),
('alice','alicepass','Alice Tester'),
('bob','bobpass','Bob Tester');
