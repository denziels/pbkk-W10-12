CREATE DATABASE IF NOT EXISTS db_shopease;
USE db_shopease;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) UNIQUE,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(12,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Data awal kategori
INSERT INTO categories (name, slug, description) VALUES
('Elektronik', 'elektronik', 'Headphone, smartwatch, dan gadget harian.'),
('Fashion', 'fashion', 'Sneakers, pakaian casual, dan outfit harian.'),
('Aksesoris', 'aksesoris', 'Jam tangan, tas, dan pelengkap gaya.');

-- Data awal produk (10 produk)
INSERT INTO products (category_id, name, description, price, stock, image, status) VALUES
(1, 'Wireless Headphone Pro', 'Headphone Bluetooth dengan peredam bising dan baterai 24 jam.', 299000, 20, 'https://placehold.co/600x450/e2e8f0/1e293b?text=Wireless+Headphone', 'active'),
(2, 'Sneakers Casual Urban', 'Sepatu casual nyaman untuk aktivitas kuliah maupun santai.', 350000, 15, 'https://placehold.co/600x450/dbeafe/1e3a8a?text=Sneakers+Casual', 'active'),
(3, 'Smart Watch Active S2', 'Jam tangan digital dengan pemantau detak jantung.', 450000, 10, 'https://placehold.co/600x450/ede9fe/4c1d95?text=Smart+Watch', 'active'),
(3, 'Backpack Minimalist 20L', 'Tas punggung tahan cipratan air dengan slot laptop 15 inci.', 245000, 12, 'https://placehold.co/600x450/dcfce7/14532d?text=Backpack+20L', 'active'),
(1, 'Mechanical Keyboard Mini', 'Keyboard mekanikal compact 65% dengan switch responsif.', 389000, 8, 'https://placehold.co/600x450/fee2e2/7f1d1d?text=Keyboard+Mini', 'active'),
(2, 'Jaket Windbreaker Daily', 'Jaket ringan anti angin untuk aktivitas luar ruangan.', 275000, 14, 'https://placehold.co/600x450/fef3c7/78350f?text=Windbreaker', 'active'),
(1, 'TWS Earbuds Lite', 'Earbuds nirkabel dengan charging case ringkas.', 199000, 25, 'https://placehold.co/600x450/e0f2fe/0c4a6e?text=TWS+Earbuds', 'active'),
(2, 'Kemeja Linen Oversize', 'Kemeja adem dan ringan untuk tampilan kasual rapi.', 185000, 18, 'https://placehold.co/600x450/fce7f3/831843?text=Kemeja+Linen', 'active'),
(3, 'Dompet Kulit Slim', 'Dompet tipis dengan 6 slot kartu dan kompartemen uang.', 149000, 30, 'https://placehold.co/600x450/f3e8ff/581c87?text=Dompet+Slim', 'active'),
(1, 'Powerbank Fast Charge 20000mAh', 'Pengisian cepat USB-C dengan dua port output.', 320000, 16, 'https://placehold.co/600x450/ecfccb/365314?text=Powerbank+20K', 'active');
