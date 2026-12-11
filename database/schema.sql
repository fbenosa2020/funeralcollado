-- Harbor & Hearth database schema
-- Import this file after selecting the database created by your hosting provider.
-- Do not include CREATE DATABASE or USE statements on shared hosting.

CREATE TABLE IF NOT EXISTS obituaries (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(180) NOT NULL,
    birth_date DATE NOT NULL,
    death_date DATE NOT NULL,
    photo_url VARCHAR(255) NULL,
    biography TEXT NOT NULL,
    service_details TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_obituaries_death_date (death_date),
    INDEX idx_obituaries_created_at (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tributes (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    obituary_id INT UNSIGNED NOT NULL,
    author_name VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_tributes_obituary_status (obituary_id, status, created_at),
    CONSTRAINT fk_tributes_obituary
        FOREIGN KEY (obituary_id) REFERENCES obituaries(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    price_range VARCHAR(120) NOT NULL,
    category VARCHAR(100) NOT NULL,
    INDEX idx_services_category (category)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_inquiries (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(40) NULL,
    message TEXT NOT NULL,
    submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_contact_submitted (submitted_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO services (service_name, description, price_range, category)
SELECT
    'Traditional burial',
    'A meaningful gathering and burial service, with time for family, friends, and the rituals that bring comfort.',
    'Personalized estimate',
    'Funeral services'
WHERE NOT EXISTS (
    SELECT 1 FROM services
    WHERE service_name = 'Traditional burial'
      AND category = 'Funeral services'
);

INSERT INTO services (service_name, description, price_range, category)
SELECT
    'Cremation & remembrance',
    'Flexible cremation care with the option of a private farewell, memorial gathering, or celebration of life.',
    'Personalized estimate',
    'Funeral services'
WHERE NOT EXISTS (
    SELECT 1 FROM services
    WHERE service_name = 'Cremation & remembrance'
      AND category = 'Funeral services'
);

INSERT INTO services (service_name, description, price_range, category)
SELECT
    'Pre-planning guidance',
    'Thoughtful, no-pressure planning to record your wishes and make future decisions a little easier for loved ones.',
    'Complimentary conversation',
    'Planning ahead'
WHERE NOT EXISTS (
    SELECT 1 FROM services
    WHERE service_name = 'Pre-planning guidance'
      AND category = 'Planning ahead'
);

INSERT INTO services (service_name, description, price_range, category)
SELECT
    'Memorial merchandise',
    'A considered selection of urns, keepsakes, flowers, printed materials, and other personal touches.',
    'Options for every budget',
    'Merchandise'
WHERE NOT EXISTS (
    SELECT 1 FROM services
    WHERE service_name = 'Memorial merchandise'
      AND category = 'Merchandise'
);
