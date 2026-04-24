-- ============================================
--  Car Rental System — Full Database v2
-- ============================================


CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    image VARCHAR(500) NOT NULL,
    price_per_day DECIMAL(10,2) NOT NULL,
    seats INT DEFAULT 5,
    transmission VARCHAR(20) DEFAULT 'Automatic',
    fuel_type VARCHAR(20) DEFAULT 'Petrol',
    category VARCHAR(50) DEFAULT 'Sedan',
    origin VARCHAR(20) DEFAULT 'International'
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    payment_method VARCHAR(30) DEFAULT NULL,
    payment_status VARCHAR(20) DEFAULT 'pending',
    txn_id VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
);

INSERT INTO cars (name, brand, image, price_per_day, seats, transmission, fuel_type, category, origin) VALUES
('Model S', 'Tesla', 'https://images.unsplash.com/photo-1617788138017-80ad40651399?w=800&q=80', 120.00, 5, 'Automatic', 'Electric', 'Luxury', 'International'),
('Mustang GT', 'Ford', 'https://images.unsplash.com/photo-1584345604476-8ec5f82d718e?w=800&q=80', 95.00, 4, 'Manual', 'Petrol', 'Sports', 'International'),
('X5', 'BMW', 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800&q=80', 110.00, 7, 'Automatic', 'Diesel', 'SUV', 'International'),
('Civic', 'Honda', 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=800&q=80', 55.00, 5, 'Automatic', 'Petrol', 'Sedan', 'International'),
('GLE 350', 'Mercedes', 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&q=80', 135.00, 5, 'Automatic', 'Diesel', 'SUV', 'International'),
('Camry', 'Toyota', 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=800&q=80', 65.00, 5, 'Automatic', 'Hybrid', 'Sedan', 'International'),
('A4', 'Audi', 'https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?w=800&q=80', 100.00, 5, 'Automatic', 'Petrol', 'Luxury', 'International'),
('911 Carrera', 'Porsche', 'https://images.unsplash.com/photo-1580274455191-1c62238fa333?w=800&q=80', 200.00, 2, 'Manual', 'Petrol', 'Sports', 'International'),
('Fortuner', 'Toyota', 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800&q=80', 70.00, 7, 'Automatic', 'Diesel', 'SUV', 'Indian'),
('Creta', 'Hyundai', 'https://images.unsplash.com/photo-1625047509248-ec889cbff17f?w=800&q=80', 45.00, 5, 'Automatic', 'Petrol', 'SUV', 'Indian'),
('Thar', 'Mahindra', 'https://auto.hindustantimes.com/new-cars/mahindra/thar-roxx/images', 50.00, 4, 'Manual', 'Diesel', 'Off-Road', 'Indian'),
('Nexon EV', 'Tata', 'https://images.unsplash.com/photo-1593941707882-a5bba14938c7?w=800&q=80', 42.00, 5, 'Automatic', 'Electric', 'SUV', 'Indian'),
('City', 'Honda', 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800&q=80', 38.00, 5, 'Automatic', 'Petrol', 'Sedan', 'Indian'),
('Baleno', 'Maruti Suzuki', 'https://images.unsplash.com/photo-1502877338535-766e1452684a?w=800&q=80', 30.00, 5, 'Manual', 'Petrol', 'Hatchback', 'Indian'),
('XUV700', 'Mahindra', 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&q=80', 60.00, 7, 'Automatic', 'Diesel', 'SUV', 'Indian');
