CREATE TABLE conversations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  conv_id INT UNIQUE,
  customer_id INT,
  message TEXT,
  reminder_date DATE,
  status ENUM('active', 'closed') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
