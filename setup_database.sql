-- Create products table
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insert sample data
INSERT INTO `products` (`name`, `price`) VALUES
('Kopi Hitam', 15000.00),
('Teh Manis', 8000.00),
('Kopi Susu', 12000.00),
('Espresso', 20000.00);