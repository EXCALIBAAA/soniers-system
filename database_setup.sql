-- Create Database
CREATE DATABASE IF NOT EXISTS soniers_fitness_gym;
USE soniers_fitness_gym;

-- 1. Users Table (Main user accounts)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    user_type ENUM('member', 'admin') DEFAULT 'member',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Members Table (Gym member details)
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    member_id VARCHAR(20) UNIQUE NOT NULL,
    emergency_contact VARCHAR(255),
    start_date DATE NOT NULL,
    status ENUM('active', 'expiring', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Membership Plans Table
CREATE TABLE membership_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plan_name VARCHAR(100) NOT NULL,
    duration_days INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Member Subscriptions Table
CREATE TABLE member_subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    plan_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('active', 'expired', 'cancelled') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES membership_plans(id)
);

-- 5. Attendance Table
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NULL,
    guest_name VARCHAR(100) NULL,
    check_in_date DATE NOT NULL,
    check_in_time TIME NOT NULL,
    type ENUM('member', 'walkin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

-- 6. Admins Table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    role VARCHAR(50) DEFAULT 'staff',
    permissions JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert Default Membership Plan
INSERT INTO membership_plans (plan_name, duration_days, price) VALUES
('Monthly Unlimited', 30, 1200.00);

-- Insert Sample Admin User
INSERT INTO users (full_name, email, phone, password, user_type) VALUES
('Admin User', 'admin@soniers.com', '09123456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO admins (user_id, role) VALUES
(1, 'super_admin');

-- Insert Sample Members (matching your admin panel data)
INSERT INTO users (full_name, email, phone, password, user_type) VALUES
('Juan Dela Cruz', 'juan@email.com', '09171234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('Anna Lopez', 'anna@email.com', '09181234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('Mika Reyes', 'mika@email.com', '09191234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('Ramon Torres', 'ramon@email.com', '09201234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('Kim Santos', 'kim@email.com', '09211234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('Paolo Garcia', 'paolo@email.com', '09221234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('Kevin Uy', 'kevin@email.com', '09231234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('Bea Villanueva', 'bea@email.com', '09241234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member');

INSERT INTO members (user_id, member_id, start_date, status) VALUES
(2, 'SFG-00142', '2026-07-14', 'active'),
(3, 'SFG-00098', '2026-06-28', 'expiring'),
(4, 'SFG-00103', '2026-07-03', 'active'),
(5, 'SFG-00071', '2026-06-26', 'inactive'),
(6, 'SFG-00156', '2026-06-29', 'expiring'),
(7, 'SFG-00189', '2026-07-05', 'active'),
(8, 'SFG-00061', '2026-07-01', 'active'),
(9, 'SFG-00204', '2026-07-09', 'active');

INSERT INTO member_subscriptions (member_id, plan_id, start_date, end_date, status) VALUES
(1, 1, '2026-07-14', '2026-08-14', 'active'),
(2, 1, '2026-06-28', '2026-07-28', 'active'),
(3, 1, '2026-07-03', '2026-08-03', 'active'),
(4, 1, '2026-06-26', '2026-07-26', 'expired'),
(5, 1, '2026-06-29', '2026-07-29', 'active'),
(6, 1, '2026-07-05', '2026-08-05', 'active'),
(7, 1, '2026-07-01', '2026-08-01', 'active'),
(8, 1, '2026-07-09', '2026-08-09', 'active');