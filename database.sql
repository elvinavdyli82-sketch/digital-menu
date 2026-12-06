CREATE DATABASE IF NOT EXISTS `digital-menu`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `elvin-php`;

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS menu_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  name VARCHAR(150) NOT NULL,
  description VARCHAR(500) NOT NULL DEFAULT '',
  price DECIMAL(8,2) NOT NULL,
  CONSTRAINT fk_menu_category FOREIGN KEY (category_id)
    REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_menu_price CHECK (price >= 0),
  INDEX idx_menu_category (category_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO categories (id, name) VALUES
(1, 'Pjata kryesore'),
(2, 'Pije'),
(3, 'Ëmbëlsira');

INSERT INTO menu_items (category_id, name, description, price) VALUES
(1, 'Burger Shija', 'Burger me mish viçi, djathë, sallatë dhe salcë shtëpie.', 5.50),
(1, 'Pasta Alfredo', 'Pasta kremoze me pulë dhe parmezan.', 6.00),
(1, 'Pizza Margherita', 'Brumë i freskët, mozzarella, domate dhe borzilok.', 7.00),
(2, 'Limonatë e freskët', 'Limon i shtrydhur, ujë dhe mente.', 2.00),
(2, 'Coca-Cola 0.33L', 'Pije e gazuar, e shërbyer e ftohtë.', 1.50),
(2, 'Ujë 0.5L', 'Ujë natyral.', 1.00),
(3, 'Cheesecake', 'Ëmbëlsirë kremoze me bazë biskote.', 3.50),
(3, 'Tiramisu', 'Krem mascarpone, kafe dhe kakao.', 3.80),
(3, 'Brownie', 'Brownie me çokollatë, i shërbyer i freskët.', 3.00);

-- Admini krijohet në hapin e parë përmes admin/create-admin.php.
