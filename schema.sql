CREATE TABLE IF NOT EXISTS products (
    sku VARCHAR(64) NOT NULL,
    name VARCHAR(255) NOT NULL,
    stocks JSON NOT NULL,
    updated_at DATETIME NOT NULL,
    PRIMARY KEY (sku)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
