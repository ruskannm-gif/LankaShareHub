-- ============================================================
--  LankaShare Hub — Rental System Database
--  Database: lankashare_hub
-- ============================================================
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS lankashare_hub;
CREATE DATABASE lankashare_hub CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE lankashare_hub;

CREATE TABLE users (
  id            INT(11) AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(120) NOT NULL,
  email         VARCHAR(180) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  phone         VARCHAR(20)  DEFAULT NULL,
  address       TEXT         DEFAULT NULL,
  nic           VARCHAR(20)  DEFAULT NULL,
  role          VARCHAR(10)  NOT NULL DEFAULT 'user',
  created_at    DATETIME     DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
  id          INT(11) AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(80)  NOT NULL,
  slug        VARCHAR(80)  NOT NULL,
  description TEXT,
  icon        VARCHAR(40)  DEFAULT 'box',
  created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE items (
  id            INT(11) AUTO_INCREMENT PRIMARY KEY,
  category_id   INT(11)       NOT NULL,
  name          VARCHAR(120)  NOT NULL,
  description   TEXT,
  price_per_day DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  deposit       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  image_path    VARCHAR(255)  DEFAULT NULL,
  status        VARCHAR(20)   NOT NULL DEFAULT 'available',
  created_at    DATETIME      DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE bookings (
  id            INT(11) AUTO_INCREMENT PRIMARY KEY,
  user_id       INT(11)       NOT NULL,
  item_id       INT(11)       NOT NULL,
  start_date    DATE          NOT NULL,
  end_date      DATE          NOT NULL,
  total_days    INT(11)       NOT NULL DEFAULT 1,
  total_price   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status        VARCHAR(20)   NOT NULL DEFAULT 'Pending',
  late_penalty  DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  notes         TEXT,
  agreed_terms  TINYINT(1)    NOT NULL DEFAULT 0,
  created_at    DATETIME      DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE payments (
  id          INT(11) AUTO_INCREMENT PRIMARY KEY,
  booking_id  INT(11)       NOT NULL,
  amount      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  method      VARCHAR(20)   NOT NULL DEFAULT 'cash',
  status      VARCHAR(20)   NOT NULL DEFAULT 'unpaid',
  paid_at     DATETIME      DEFAULT NULL,
  created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE notifications (
  id         INT(11) AUTO_INCREMENT PRIMARY KEY,
  user_id    INT(11)    NOT NULL,
  message    TEXT       NOT NULL,
  is_read    TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME   DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin (password: Admin@1234)
INSERT INTO users (full_name, email, password_hash, role) VALUES
('Administrator', 'admin@lankashare.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO categories (name, slug, description, icon) VALUES
('Bicycles',        'bicycles',        'City, mountain and electric bikes for every terrain.',  'bicycle'),
('Cameras',         'cameras',         'DSLRs, mirrorless, drones and accessories.',             'camera'),
('Power Tools',     'power-tools',     'Drills, saws, grinders and more for your project.',      'tool'),
('Party Dresses',   'party-dresses',   'Designer gowns, tuxedos and occasion wear.',             'dress'),
('Event Equipment', 'event-equipment', 'PA systems, tents, tables and lighting rigs.',           'speaker');

INSERT INTO items (category_id, name, description, price_per_day, deposit) VALUES
(1, 'Trek Mountain Bike',   'Full-suspension 29 inch mountain bike. Helmets included.',    1500.00,  5000.00),
(1, 'City Cruiser E-Bike',  'Electric city bike with 60 km range per charge.',             2200.00,  8000.00),
(2, 'Canon EOS R5',         'Full-frame mirrorless with 8K RAW video capability.',         8500.00, 15000.00),
(2, 'DJI Mavic 3 Drone',    'Professional aerial drone with Hasselblad camera.',          12000.00, 20000.00),
(3, 'Bosch Rotary Hammer',  '1500W SDS-max drill with vibration control.',                   950.00,  3000.00),
(3, 'Makita Circular Saw',  '7 inch blade 5000 RPM. Safety guard included.',                750.00,  2500.00),
(4, 'Evening Gown',         'Silk chiffon ball gown, sizes 6 to 16.',                      4500.00,  8000.00),
(4, 'Classic Black Tuxedo', 'Slim-fit tuxedo with bow-tie. Sizes 36 to 52.',              3500.00,  6000.00),
(5, 'PA System 2000W',      'Dual 15 inch mains subwoofer and 12-channel mixer.',          9500.00, 15000.00),
(5, 'Marquee Tent 6x12m',   'Weatherproof tent includes flooring and side panels.',       14000.00, 25000.00);
