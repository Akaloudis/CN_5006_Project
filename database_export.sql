CREATE DATABASE IF NOT EXISTS uni_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE uni_portal;

CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE content (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  body TEXT,
  file_path VARCHAR(255),
  file_name VARCHAR(255),
  teacher_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (teacher_id) REFERENCES users(id)
);

INSERT INTO roles (name) VALUES ('student'), ('teacher');
CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    content_id INT NOT NULL,          -- το μάθημα/ανάρτηση στην οποία υποβλήθηκε η εργασία
    file_path VARCHAR(255),           -- το αρχείο που ανέβασε ο φοιτητής
    file_name VARCHAR(255),
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    grade DECIMAL(5,2) DEFAULT NULL,  -- π.χ. 8.50
    comments TEXT DEFAULT NULL,       -- παρατηρήσεις καθηγητή
    graded_at TIMESTAMP NULL DEFAULT NULL,
    
    FOREIGN KEY (student_id) REFERENCES users(id),
    FOREIGN KEY (content_id) REFERENCES content(id),
    UNIQUE KEY unique_submission (student_id, content_id)  -- ένας φοιτητής μία υποβολή ανά ανάρτηση
);