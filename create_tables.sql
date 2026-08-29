database query 

CREATE TABLE buyer_notifications (
    id INT(11) NOT NULL AUTO_INCREMENT,
    buyer_id INT(11) DEFAULT NULL,
    order_id INT(11) DEFAULT NULL,
    message TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    seen TINYINT(1) DEFAULT 0,
    PRIMARY KEY (id)
);

CREATE TABLE cars (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NULL,
    brand VARCHAR(255) NULL,
    year INT NULL,
    km INT NULL,
    fuel VARCHAR(100) NULL,
    price INT NULL,
    description TEXT NULL,
    faults TEXT NULL,
    colors TEXT NULL,
    images TEXT NULL,
    seller_id INT NULL,
    status ENUM('active','sold','inactive') NULL,
    views INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE car_comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    car_id INT NULL,
    name VARCHAR(255) NULL,
    comment TEXT NULL
);
CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NULL,
    email VARCHAR(255) NULL,
    message TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    buyer_id INT NULL,
    seller_id INT NULL,
    car_id INT NULL,
    name VARCHAR(255) NULL,
    email VARCHAR(255) NULL,
    advance_amount DECIMAL(10,2) DEFAULT 0.00,
    remaining_amount DECIMAL(10,2) DEFAULT 0.00,
    payment_method VARCHAR(50) NULL,
    phone VARCHAR(50) NULL,
    address TEXT NULL,
    price DECIMAL(10,2) NULL,
    payment_reference VARCHAR(255) NULL,
    delivery_date DATE NULL,
    process_date DATE NULL,
    status ENUM('payment_verified','processing','shipped','delivered','cancelled', 'advance_pending', 'refunded') NULL,
    tracking_status VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    order_id INT NULL,
    car_name VARCHAR(255) NULL,
    amount DECIMAL(10,2) NULL,
    method VARCHAR(100) NULL,
    payment_reference VARCHAR(255) NULL,
    refund_reference VARCHAR(255) NULL,
    status VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE refund_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NULL,
    buyer_id INT NULL,
    amount DECIMAL(10,2) NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE seller_details (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NULL,
    seller_name VARCHAR(255) NULL,
    aadhaar VARCHAR(50) NULL,
    city VARCHAR(100) NULL,
    state VARCHAR(100) NULL,
    verification_status ENUM('pending','verified','rejected') NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NULL,
    email VARCHAR(255) UNIQUE NULL,
    password VARCHAR(255) NULL,
    phone VARCHAR(50) NULL,
    gender VARCHAR(20) NULL,
    address TEXT NULL,
    street VARCHAR(255) NULL,
    locality VARCHAR(255) NULL,
    pincode VARCHAR(20) NULL,
    role ENUM('buyer','seller','admin') NULL,
    is_verified TINYINT DEFAULT 0,
    otp VARCHAR(20) NULL,
    otp_expiry DATETIME NULL,
    reset_token VARCHAR(255) NULL,
    reset_otp VARCHAR(20) NULL,
    reset_expiry DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    buyer_id INT NULL,
    car_id INT NULL,
    order_id INT NULL,
    rating INT NULL,
    review TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);