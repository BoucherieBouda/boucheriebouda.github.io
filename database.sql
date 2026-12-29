CREATE TABLE IF NOT EXISTS admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(60) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
 id VARCHAR(20) PRIMARY KEY,
 category VARCHAR(30) NOT NULL,
 name_ar VARCHAR(150) NOT NULL,
 price_dzd INT UNSIGNED NULL,
 updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS shop_settings (
 setting_key VARCHAR(60) PRIMARY KEY,
 setting_value VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO products (id, category, name_ar, price_dzd) VALUES
('l2', 'lamb', 'فخذ الخروف', 3200),
('l6', 'lamb', 'فيلي الخروف', 3200),
('l1', 'lamb', 'كتف الخروف', 3200),
('l3', 'lamb', 'أضلاع الخروف', 3200),
('l4', 'lamb', 'رقبة الخروف', NULL),
('l5', 'lamb', 'كبدة الخروف', NULL),
('v1', 'veal', 'شريحة العجل', 3300),
('v2', 'veal', 'لحمة الورك', 2900),
('v3', 'veal', 'فيلي العجل', 3700),
('v4', 'veal', 'أضلاع العجل', 3000),
('v5', 'veal', 'رقبة العجل', NULL),
('v6', 'veal', 'لحم دون عظم (مفروم)', 2800),
('v7', 'veal', 'صدر العجل', 2300),
('v8', 'veal', 'كبدة العجل', 5000),
('v9', 'veal', 'قلب العجل', 3500),
('v10', 'veal', 'لسان العجل', 2000),
('v12', 'veal', 'لحم بالعظم', NULL),
('p1', 'poultry', 'دجاج كامل', NULL),
('p2', 'poultry', 'شرائح صدر الدجاج', NULL),
('p3', 'poultry', 'أفخاذ الدجاج', NULL),
('p5', 'poultry', 'هيكل الدجاج', NULL),
('p6', 'poultry', 'كبد الدجاج', NULL),
('p7', 'poultry', 'حواصل الدجاج', NULL),
('t1', 'poultry', 'صدر الديك الرومي', NULL),
('t2', 'poultry', 'أضلاع الديك الرومي', NULL),
('g1', 'grill', 'مرقاز', 2000)
ON DUPLICATE KEY UPDATE category=VALUES(category), name_ar=VALUES(name_ar);

INSERT INTO shop_settings (setting_key, setting_value) VALUES ('lamb_available','0')
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
