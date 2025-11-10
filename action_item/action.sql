CREATE TABLE action_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  action_id INT UNIQUE,
  customer_id INT,
  message TEXT,
  action_date DATE,
  status ENUM('active', 'closed') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
