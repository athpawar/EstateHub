CREATE DATABASE IF NOT EXISTS estatehub;
USE estatehub;

CREATE TABLE IF NOT EXISTS users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(15),
  role ENUM('admin','customer') DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name,email,password_hash,phone,role) VALUES
('Admin','admin@estate.com','$2y$10$1u8Rjv7pPj3Wc6JbTQfH7ecxFzyXz4C8o9m9e0l1uBv8j3KfYHf2e','', 'admin');

CREATE TABLE IF NOT EXISTS properties (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(200),
  description TEXT,
  address TEXT,
  city VARCHAR(100),
  property_type ENUM('flat','villa','plot','apartment'),
  status ENUM('for_sale','sold','blocked') DEFAULT 'for_sale',
  bedrooms INT,
  bathrooms INT,
  area_sqft INT,
  main_price DECIMAL(12,2),
  token_amount DECIMAL(10,2),
  image_main VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS property_images (
  id INT PRIMARY KEY AUTO_INCREMENT,
  property_id INT,
  image_path VARCHAR(255),
  FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS token_settings (
  id INT PRIMARY KEY AUTO_INCREMENT,
  default_token_amount DECIMAL(10,2) DEFAULT 5000,
  is_percentage TINYINT(1) DEFAULT 0,
  percentage_value DECIMAL(5,2) DEFAULT 5.00,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
);
INSERT INTO token_settings (default_token_amount,is_percentage,percentage_value) VALUES (5000,0,5.00);

CREATE TABLE IF NOT EXISTS token_payments (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT,
  property_id INT,
  token_amount DECIMAL(10,2),
  status ENUM('pending','success','failed') DEFAULT 'pending',
  payment_reference VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS contact_messages (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(15),
  subject VARCHAR(100) NOT NULL,
  message TEXT NOT NULL,
  status ENUM('new','read','replied') DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS property_purchases (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  property_id INT NOT NULL,
  token_payment_id INT NOT NULL,
  purchase_price DECIMAL(12,2) NOT NULL,
  purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  status ENUM('completed','cancelled') DEFAULT 'completed',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
  FOREIGN KEY (token_payment_id) REFERENCES token_payments(id) ON DELETE CASCADE
);

-- Sample properties for testing search functionality
INSERT INTO properties (title, description, address, city, property_type, status, bedrooms, bathrooms, area_sqft, main_price, token_amount, image_main) VALUES
('Luxury Villa in Bandra', 'Beautiful 4BHK villa with modern amenities and garden', '123 Hill Road, Bandra West', 'Mumbai', 'villa', 'for_sale', 4, 3, 2500, 15000000.00, 750000.00, '/EstateHub/uploads/properties/sample1.jpg'),
('Modern Apartment in Andheri', 'Spacious 3BHK apartment with city view', '456 SV Road, Andheri East', 'Mumbai', 'apartment', 'for_sale', 3, 2, 1200, 8500000.00, 425000.00, '/EstateHub/uploads/properties/sample2.jpg'),
('Cozy Flat in Pune', 'Well-designed 2BHK flat in prime location', '789 FC Road, Shivajinagar', 'Pune', 'flat', 'for_sale', 2, 2, 900, 6500000.00, 325000.00, '/EstateHub/uploads/properties/sample3.jpg'),
('Premium Plot in Gurgaon', 'Residential plot in developing area', 'Sector 45, Golf Course Road', 'Gurgaon', 'plot', 'for_sale', 0, 0, 2000, 12000000.00, 600000.00, '/EstateHub/uploads/properties/sample4.jpg'),
('Sea View Apartment in Worli', 'Luxury 3BHK with stunning sea view', 'Worli Sea Face, Worli', 'Mumbai', 'apartment', 'for_sale', 3, 3, 1800, 25000000.00, 1250000.00, '/EstateHub/uploads/properties/sample5.jpg'),
('Budget Flat in Thane', 'Affordable 1BHK for first-time buyers', 'Ghodbunder Road, Thane West', 'Thane', 'flat', 'for_sale', 1, 1, 600, 3500000.00, 175000.00, '/EstateHub/uploads/properties/sample6.jpg');

