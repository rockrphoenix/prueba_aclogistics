CREATE DATABASE IF NOT EXISTS spacecrafts;
USE spacecrafts;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  token VARCHAR(255),
  verified TINYINT DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE spacecrafts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  nationality VARCHAR(5) NOT NULL,
  build_year INT NOT NULL,
  max_speed INT DEFAULT 0,
  price DECIMAL(12,2) DEFAULT 0,
  image VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE spacecraft_status (
  id INT AUTO_INCREMENT PRIMARY KEY,
  spacecraft_id INT UNIQUE NOT NULL,
  altitude FLOAT DEFAULT 300,
  velocity FLOAT DEFAULT 7,
  cabin_temp FLOAT DEFAULT 22,
  pressure FLOAT DEFAULT 10,
  co2 FLOAT DEFAULT 0.04,
  inclination FLOAT DEFAULT 10,
  fuel FLOAT DEFAULT 80,
  power FLOAT DEFAULT 90,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (spacecraft_id) REFERENCES spacecrafts(id) ON DELETE CASCADE
);

-- Demo user (password: demo123)
INSERT INTO users(name, email, password, verified) VALUES
('Demo User', 'demo@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Demo spacecrafts
INSERT INTO spacecrafts(user_id, name, nationality, build_year, max_speed, price, image) VALUES
(1, 'Mars Pioneer', 'MX', 2024, 28000, 150000000, NULL),
(1, 'Red Falcon', 'US', 2023, 32000, 200000000, NULL),
(1, 'Sakura Voyager', 'JP', 2022, 25000, 180000000, NULL);

-- Demo status for spacecrafts
INSERT INTO spacecraft_status(spacecraft_id, altitude, velocity, cabin_temp, pressure, co2, inclination, fuel, power) VALUES
(1, 350, 7.5, 22, 10.5, 0.03, 15, 85, 92),
(2, 420, 8.2, 21, 10.2, 0.04, 12, 78, 88),
(3, 280, 6.8, 23, 10.8, 0.02, 18, 90, 95);
