-- NeuroBit Labs Database Schema
-- Database: neurodata

-- Create database
CREATE DATABASE IF NOT EXISTS neurodata CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE neurodata;

-- ============================================
-- USERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) DEFAULT NULL,
    last_name VARCHAR(100) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    postal_code VARCHAR(20) DEFAULT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- PRODUCTS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    stock INT DEFAULT 0,
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- CART TABLE (Database-persisted cart)
-- ============================================
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- ============================================
-- ORDERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT NULL,
    shipping_address TEXT NOT NULL,
    shipping_city VARCHAR(100) NOT NULL,
    shipping_postal_code VARCHAR(20) NOT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- ORDER ITEMS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ============================================
-- NEWSLETTER SUBSCRIBERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- INSERT SAMPLE PRODUCTS
-- ============================================
INSERT INTO products (name, description, price, category, image, stock, featured) VALUES
-- Microcontrollers
('ESP32 Dev Kit', 'Powerful WiFi and Bluetooth-enabled microcontroller with dual-core processor. Perfect for IoT projects, smart home devices, and wireless applications. Features 34 GPIO pins, 520KB SRAM, and support for Arduino IDE.', 450.00, 'Microcontrollers', 'esp32.jpg', 50, 1),
('Arduino UNO R3', 'The classic open-source microcontroller board based on ATmega328P. Ideal for beginners and professionals alike. Features 14 digital I/O pins, 6 analog inputs, and a USB connection for easy programming.', 699.00, 'Microcontrollers', 'arduino_uno.jpg', 75, 1),
('Raspberry Pi 4 Model B (8GB)', 'Compact single-board computer with quad-core Cortex-A72 processor. Supports dual 4K displays, USB 3.0, Gigabit Ethernet, and WiFi. Perfect for DIY projects, media centers, and learning programming.', 3500.00, 'Microcontrollers', 'raspberry_pi4.jpg', 30, 1),
('STM32F411 Black Pill', 'High-performance ARM Cortex-M4 microcontroller running at 100MHz. Features 512KB Flash, 128KB SRAM, and rich peripheral set. Great for advanced embedded applications requiring processing power.', 1200.00, 'Microcontrollers', 'stm32.jpg', 40, 0),
('Arduino Mega 2560', 'Extended version of Arduino UNO with 54 digital I/O pins and 16 analog inputs. Based on ATmega2560, perfect for complex projects requiring many sensors and actuators.', 1499.00, 'Microcontrollers', 'arduino_mega.jpg', 25, 0),
('NodeMCU ESP8266', 'WiFi-enabled development board based on ESP-12E module. Cost-effective solution for IoT projects with built-in WiFi, 4MB Flash memory, and Arduino IDE support.', 299.00, 'Microcontrollers', 'nodemcu.jpg', 60, 0),

-- Sensors
('HC-SR04 Ultrasonic Sensor', 'Non-contact distance measurement module with range from 2cm to 400cm. Perfect for obstacle avoidance robots, liquid level detection, and proximity sensing applications.', 120.00, 'Sensors', 'ultrasonic.jpg', 100, 1),
('DHT22 Temperature & Humidity Sensor', 'High-precision digital sensor for measuring temperature (-40 to 80°C) and humidity (0-100% RH). Ideal for weather stations, greenhouse monitoring, and home automation.', 250.00, 'Sensors', 'dht22.jpg', 80, 1),
('MPU6050 6-Axis Accelerometer & Gyroscope', 'Combined 3-axis accelerometer and 3-axis gyroscope sensor. Perfect for motion tracking, balancing robots, gesture control, and orientation detection.', 180.00, 'Sensors', 'mpu6050.jpg', 70, 0),
('PIR Motion Sensor HC-SR501', 'Passive infrared motion detector with adjustable sensitivity and delay. Great for security systems, automatic lighting, and occupancy detection.', 95.00, 'Sensors', 'pir_sensor.jpg', 90, 0),
('BMP280 Barometric Pressure Sensor', 'High-precision sensor for measuring barometric pressure and temperature. Perfect for weather forecasting, altitude measurement, and indoor navigation.', 220.00, 'Sensors', 'bmp280.jpg', 65, 0),

-- Power Supply
('5V 2A Power Supply Adapter', 'Reliable switching power supply with 5V DC output and 2A current capacity. Features short-circuit protection and stable output for powering microcontrollers and sensors.', 300.00, 'Power', 'power_supply_5v.jpg', 50, 1),
('MB102 Breadboard Power Module', 'Dual-output power supply module for breadboards. Provides 3.3V and 5V outputs with ON/OFF switch and LED indicators. Essential for prototyping.', 150.00, 'Power', 'breadboard_power.jpg', 100, 0),
('18650 Li-ion Battery Holder', 'Dual 18650 battery holder with built-in protection circuit and USB charging. Provides portable power solution for mobile projects with 7.4V output.', 280.00, 'Power', 'battery_holder.jpg', 40, 0),
('LM2596 DC-DC Buck Converter', 'Adjustable step-down voltage regulator with high efficiency. Input 4-35V, output 1.25-30V, max 3A. Essential for voltage conversion in projects.', 180.00, 'Power', 'buck_converter.jpg', 55, 0),

-- Tools
('Soldering Iron Kit 60W', 'Professional temperature-controlled soldering iron with adjustable heat (200-450°C). Includes 5 soldering tips, stand, solder wire, and cleaning sponge.', 899.00, 'Tools', 'soldering_kit.jpg', 30, 1),
('Digital Multimeter DT-830B', 'Compact digital multimeter for measuring DC/AC voltage, current, resistance, and diode testing. Essential tool for electronics troubleshooting.', 350.00, 'Tools', 'multimeter.jpg', 45, 0),
('830-Tie Point Breadboard', 'High-quality solderless breadboard with 830 connection points. Perfect for prototyping circuits without soldering. Includes adhesive backing.', 180.00, 'Tools', 'breadboard.jpg', 80, 0),
('Jumper Wire Kit (140pcs)', 'Assorted male-to-male, male-to-female, and female-to-female jumper wires in various lengths. Essential for breadboard connections and prototyping.', 250.00, 'Tools', 'jumper_wires.jpg', 100, 0),
('Precision Screwdriver Set (25in1)', 'Complete screwdriver set with various bits for electronics repair. Includes Torx, Phillips, Flathead, and specialty bits for mobile and computer repair.', 450.00, 'Tools', 'screwdriver_set.jpg', 35, 0);

-- ============================================
-- CREATE ADMIN USER (password: admin123)
-- ============================================
INSERT INTO users (email, password, first_name, last_name, is_admin) VALUES
('admin@neurobit.labs', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', 1);
-- Default admin password: password

-- ============================================
-- CREATE REGULAR USER (password: user123)
-- ============================================
INSERT INTO users (email, password, first_name, last_name, phone, address, city, postal_code, is_admin) VALUES
('user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John', 'Doe', '09123456789', '123 Main Street', 'Manila', '1000', 0);
-- Default user password: password