-- SQL Entrega - Personalización GRID
CREATE TABLE IF NOT EXISTS user_grid_prefs(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
table_name VARCHAR(100) NOT NULL,
columns_json TEXT NOT NULL,
sort_field VARCHAR(100),
sort_dir ENUM('ASC','DESC') DEFAULT 'ASC',
filter_field VARCHAR(100),
filter_op VARCHAR(10),
filter_value TEXT,
updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
UNIQUE KEY(user_id,table_name)
);
