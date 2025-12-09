CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    description TEXT,
    address VARCHAR(255),
    phone VARCHAR(20),
    email VARCHAR(100),
    logo VARCHAR(255),
    terms TEXT,
    privacy TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE about_us_contents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slogan VARCHAR(255),
    journey TEXT,
    mission TEXT,
    vision TEXT,
    setting_id INT,
    FOREIGN KEY (setting_id) REFERENCES settings (id)
);

CREATE TABLE social_networks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    url VARCHAR(255),
    icon VARCHAR(50),
    setting_id INT,
    FOREIGN KEY (setting_id) REFERENCES settings (id)
);