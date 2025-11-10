CREATE TABLE customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(50),
  last_name VARCHAR(50),
  middle_name VARCHAR(50),
  company_id INT,
  email VARCHAR(100) UNIQUE,
  gender VARCHAR(10),
  status ENUM('active', 'conversation', 'action') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
