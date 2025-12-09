-- Insert 6 Categories
INSERT INTO `categories` (`name`) VALUES
('Sedan'),
('SUV'),
('Sports Car'),
('Electric'),
('Luxury'),
('Coupe');

-- Insert 6 Products with images
INSERT INTO `products` (`name`, `description`, `image`, `price`, `quantity`, `view`, `category_id`) VALUES
('Mercedes-Benz S-Class 2024', 'Sedan hạng sang đỉnh cao với nội thất xa hoa, công nghệ tiên tiến nhất. Động cơ V8 4.0L Twin-turbo, 496 HP. Hệ thống lái bán tự động, màn hình OLED 12.8 inch.', 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&q=80', 7500000000, 3, 156, 1),

('Range Rover Autobiography 2024', 'SUV siêu sang với khả năng off-road vượt trội. Động cơ V8 4.4L Twin-turbo, 523 HP. Nội thất da Semi-Aniline, hệ thống treo khí nén thích ứng.', 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=800&q=80', 12500000000, 2, 234, 2),

('Lamborghini Huracán EVO', 'Siêu xe thể thao với động cơ V10 5.2L, 640 HP. Tăng tốc 0-100km/h trong 2.9 giây. Hệ thống LDVI (Lamborghini Dinamica Veicolo Integrata) thông minh.', 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&q=80', 25000000000, 1, 567, 3),

('Tesla Model S Plaid', 'Xe điện cao cấp với công nghệ tự lái Autopilot. 1,020 HP, tăng tốc 0-100km/h trong 2.1 giây. Phạm vi hoạt động 637km, màn hình 17 inch.', 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=800&q=80', 4500000000, 5, 432, 4),

('Rolls-Royce Phantom VIII', 'Đỉnh cao của xe siêu sang, biểu tượng của sự thành đạt. Động cơ V12 6.75L, 563 HP. Nội thất thủ công với gỗ quý và da cao cấp nhất.', 'https://images.unsplash.com/photo-1563720360172-67b8f3dce741?w=800&q=80', 65000000000, 1, 789, 5),

('BMW M8 Competition Coupe', 'Coupe thể thao hạng sang với động cơ V8 4.4L Twin-turbo, 617 HP. Hệ thống M xDrive thông minh, nội thất Merino leather cao cấp.', 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800&q=80', 13500000000, 2, 321, 6);

