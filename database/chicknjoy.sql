-- Chick n' Joy database (PHP + MySQL version)
-- Import with phpMyAdmin (Import tab) or:  mysql -u root < database/chicknjoy.sql
-- WARNING: this script DROPS and recreates the chicknjoy tables, so run it on a fresh/dev database.

CREATE DATABASE IF NOT EXISTS chicknjoy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE chicknjoy;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS points_ledger, redemptions, rewards, order_items, orders, menu_options, menu_items, messages, users;
SET FOREIGN_KEY_CHECKS = 1;

-- Customers and admins. Passwords are stored hashed (PHP password_hash), never as plain text.
CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email         VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  points        INT UNSIGNED NOT NULL DEFAULT 0,          -- current loyalty balance
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- The menu. Every menu page is built from this table, and the server prices every order from it.
CREATE TABLE menu_items (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  category      ENUM('classic','special','rice','extra','drink','sauce') NOT NULL,
  name          VARCHAR(100) NOT NULL,
  pack          ENUM('half','whole','none') NOT NULL DEFAULT 'none',
  price         INT UNSIGNED NOT NULL,                    -- whole pesos
  display_name  VARCHAR(120) NULL,                        -- card title; | marks a line break
  description   VARCHAR(200) NULL,
  image         VARCHAR(150) NULL,                        -- card image
  popup_image   VARCHAR(150) NULL,                        -- image in the add-to-cart popup
  art           VARCHAR(150) NULL,                        -- spinning-art path prefix (rice / add-ons)
  art_origin    VARCHAR(40) NULL,
  star_pos      VARCHAR(40) NULL,
  sort_order    INT NOT NULL DEFAULT 0,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  stock         INT UNSIGNED NOT NULL DEFAULT 100,        -- units on hand (inventory)
  low_stock_at  INT UNSIGNED NOT NULL DEFAULT 10,         -- warn the admin at or below this
  PRIMARY KEY (id),
  UNIQUE KEY uq_menu_item (category, name, pack)
) ENGINE=InnoDB;

-- Paid options on rice meals (pieces, add-ons, drinks).
CREATE TABLE menu_options (
  id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name   VARCHAR(60) NOT NULL,
  kind   ENUM('pieces','addon','drink') NOT NULL,
  price  INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_menu_option (name)
) ENGINE=InnoDB;

-- user_id is NULL for guest orders (guests can order but do not earn points).
CREATE TABLE orders (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_no       VARCHAR(20) NOT NULL,
  user_id        INT UNSIGNED NULL,
  customer_name  VARCHAR(100) NOT NULL,
  phone          VARCHAR(30) NOT NULL,
  address        VARCHAR(255) NOT NULL,
  payment_method VARCHAR(40) NOT NULL DEFAULT 'Cash on delivery',
  notes          VARCHAR(500) NOT NULL DEFAULT '',
  total          INT UNSIGNED NOT NULL,                   -- whole pesos
  discount       INT UNSIGNED NOT NULL DEFAULT 0,         -- pesos taken off by a reward code
  points_earned  INT UNSIGNED NOT NULL DEFAULT 0,         -- FLOOR(total / 10)
  status         ENUM('pending','preparing','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'pending',
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_orders_no (order_no),
  KEY idx_orders_user (user_id),
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id    INT UNSIGNED NOT NULL,
  item_id     INT UNSIGNED NULL,                          -- menu item, used to give stock back on cancel
  item_name   VARCHAR(100) NOT NULL,
  detail      VARCHAR(200) NOT NULL DEFAULT '',
  unit_price  INT UNSIGNED NOT NULL,
  qty         INT UNSIGNED NOT NULL,
  line_total  INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  KEY idx_items_order (order_id),
  CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Rewards catalog (shown on rewards.php).
CREATE TABLE rewards (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name         VARCHAR(60) NOT NULL,
  points_cost  INT UNSIGNED NOT NULL,
  sort_order   INT NOT NULL DEFAULT 0,
  is_active    TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_reward_name (name)
) ENGINE=InnoDB;

CREATE TABLE redemptions (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id       INT UNSIGNED NOT NULL,
  reward_id     INT UNSIGNED NOT NULL,
  points_spent  INT UNSIGNED NOT NULL,
  code          VARCHAR(20) NOT NULL,                     -- shown at the counter
  status        ENUM('unused','used') NOT NULL DEFAULT 'unused',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_redemption_code (code),
  CONSTRAINT fk_red_user   FOREIGN KEY (user_id)   REFERENCES users (id)   ON DELETE CASCADE,
  CONSTRAINT fk_red_reward FOREIGN KEY (reward_id) REFERENCES rewards (id)
) ENGINE=InnoDB;

-- Every change to a user's points (earned or spent), with the balance afterwards.
CREATE TABLE points_ledger (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id        INT UNSIGNED NOT NULL,
  order_id       INT UNSIGNED NULL,
  change_amount  INT NOT NULL,                            -- +25 earned, -50 redeemed
  balance_after  INT UNSIGNED NOT NULL,
  reason         ENUM('order','redeem','adjust') NOT NULL,
  note           VARCHAR(200) NOT NULL DEFAULT '',
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_ledger_user (user_id),
  CONSTRAINT fk_ledger_user  FOREIGN KEY (user_id)  REFERENCES users (id)  ON DELETE CASCADE,
  CONSTRAINT fk_ledger_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE messages (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(100) NOT NULL,
  email       VARCHAR(120) NOT NULL,
  address     VARCHAR(255) NOT NULL,
  message     TEXT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

-- ---------- Seed data ----------
INSERT INTO menu_items
  (category, name, pack, price, display_name, description, image, popup_image, art, art_origin, star_pos, sort_order) VALUES
  ('classic', 'Original', 'half', 220, NULL, NULL, 'assets/menu/classic-1.png', NULL, NULL, NULL, NULL, 10),
  ('classic', 'Lemon Glazed', 'half', 235, NULL, NULL, 'assets/menu/classic-2.png', NULL, NULL, NULL, NULL, 11),
  ('classic', 'Buffalo', 'half', 235, NULL, NULL, 'assets/menu/classic-3.png', NULL, NULL, NULL, NULL, 12),
  ('classic', 'Original', 'whole', 420, NULL, NULL, 'assets/menu/classic-1.png', NULL, NULL, NULL, NULL, 10),
  ('classic', 'Lemon Glazed', 'whole', 450, NULL, NULL, 'assets/menu/classic-2.png', NULL, NULL, NULL, NULL, 11),
  ('classic', 'Buffalo', 'whole', 450, NULL, NULL, 'assets/menu/classic-3.png', NULL, NULL, NULL, NULL, 12),
  ('special', 'Snow Cheese', 'half', 250, NULL, NULL, 'assets/menu/special-1.png', NULL, NULL, NULL, NULL, 20),
  ('special', 'Salted Egg', 'half', 250, NULL, NULL, 'assets/menu/special-2.png', NULL, NULL, NULL, NULL, 21),
  ('special', 'Smoky BBQ Rub', 'half', 250, NULL, NULL, 'assets/menu/special-3.png', NULL, NULL, NULL, NULL, 22),
  ('special', 'Honey Soy', 'half', 250, NULL, NULL, 'assets/menu/special-4.png', NULL, NULL, NULL, NULL, 23),
  ('special', 'Garlic Parmesan', 'half', 250, NULL, NULL, 'assets/menu/special-5.png', NULL, NULL, NULL, NULL, 24),
  ('special', 'Snow Cheese', 'whole', 450, NULL, NULL, 'assets/menu/special-1.png', NULL, NULL, NULL, NULL, 20),
  ('special', 'Salted Egg', 'whole', 450, NULL, NULL, 'assets/menu/special-2.png', NULL, NULL, NULL, NULL, 21),
  ('special', 'Smoky BBQ Rub', 'whole', 450, NULL, NULL, 'assets/menu/special-3.png', NULL, NULL, NULL, NULL, 22),
  ('special', 'Honey Soy', 'whole', 450, NULL, NULL, 'assets/menu/special-4.png', NULL, NULL, NULL, NULL, 23),
  ('special', 'Garlic Parmesan', 'whole', 450, NULL, NULL, 'assets/menu/special-5.png', NULL, NULL, NULL, NULL, 24),
  ('rice', 'Original Flavor', 'none', 89, 'Original|Flavor', 'Bowl of Rice with Original Chicken', NULL, 'assets/menu/rice-1-pop.png', 'assets/menu/spin/rice-1', '47.7% 50.68%', NULL, 30),
  ('rice', 'Lemon Glazed', 'none', 99, 'Lemon|Glazed', 'Bowl of Rice with Lemon Glazed Chicken', NULL, 'assets/menu/rice-2-pop.png', 'assets/menu/spin/rice-2', '49.67% 56.08%', NULL, 31),
  ('rice', 'Buffalo', 'none', 99, 'Buffalo', 'Bowl of Rice with Buffalo Chicken', NULL, 'assets/menu/rice-3-pop.png', 'assets/menu/spin/rice-3', '48.85% 54.05%', NULL, 32),
  ('rice', 'Snow Cheese', 'none', 109, 'Snow|Cheese', 'Bowl of Rice with Snow Cheese Chicken', NULL, 'assets/menu/rice-4-pop.png', 'assets/menu/spin/rice-4', '47.87% 53.72%', NULL, 33),
  ('rice', 'Salted Egg', 'none', 109, 'Salted|Egg', 'Bowl of Rice with Salted Egg Chicken', NULL, 'assets/menu/rice-5-pop.png', 'assets/menu/spin/rice-5', '49.67% 48.82%', NULL, 34),
  ('rice', 'Smokey BBQ Rub', 'none', 109, 'Smokey|BBQ Rub', 'Bowl of Rice with Smokey BBQ Rub Chicken', NULL, 'assets/menu/rice-6-pop.png', 'assets/menu/spin/rice-6', '50.0% 50.34%', NULL, 35),
  ('rice', 'Honey Soy', 'none', 109, 'Honey|Soy', 'Bowl of Rice with Honey Soy Chicken', NULL, 'assets/menu/rice-7-pop.png', 'assets/menu/spin/rice-7', '51.31% 51.18%', NULL, 36),
  ('rice', 'Garlic Parmesan', 'none', 109, 'Garlic|Parmesan', 'Bowl of Rice with Garlic Parmesan Chicken', NULL, 'assets/menu/rice-8-pop.png', 'assets/menu/spin/rice-8', '48.03% 47.3%', NULL, 37),
  ('extra', 'Plain Rice', 'none', 20, 'Plain|Rice', 'Extra side for your meal', NULL, 'assets/menu/addon-1-pop.png', 'assets/menu/spin/addon-1', '48.14% 54.6%', '75.6%,24.6%', 40),
  ('extra', 'Java Rice', 'none', 50, 'Java|Rice', 'Extra side for your meal', NULL, 'assets/menu/addon-2-pop.png', 'assets/menu/spin/addon-2', '47.95% 55.33%', '76.9%,25.2%', 41),
  ('extra', 'Kimchi Rice', 'none', 50, 'Kimchi|Rice', 'Extra side for your meal', NULL, 'assets/menu/addon-3-pop.png', 'assets/menu/spin/addon-3', '49.66% 55.7%', '72.8%,26.6%', 42),
  ('drink', 'Canned Soda', 'none', 45, 'Canned|Soda', 'Cold drink for your meal', 'assets/menu/drink-1-clean.png', 'assets/menu/drink-1-pop.png', NULL, NULL, '31.4%,16.8%', 50),
  ('drink', 'Mineral Water', 'none', 25, 'Mineral|Water', 'Cold drink for your meal', 'assets/menu/drink-2-clean.png', 'assets/menu/drink-2-pop.png', NULL, NULL, '26.7%,23.6%', 51),
  ('drink', '1.5L Soda', 'none', 85, '1.5 Liter|Soda', 'Cold drink for your meal', 'assets/menu/drink-3-clean.png', 'assets/menu/drink-3-pop.png', NULL, NULL, '25.6%,25.4%', 52),
  ('sauce', 'Honey Garlic Soy', 'none', 35, NULL, 'Honey Garlic Soy dip', 'assets/menu/sauce-1.png', NULL, NULL, NULL, NULL, 60),
  ('sauce', 'Mango Habanero', 'none', 35, NULL, 'Mango Habanero dip', 'assets/menu/sauce-2.png', NULL, NULL, NULL, NULL, 61),
  ('sauce', 'Smoked Hickory BBQ', 'none', 35, NULL, 'Smoked Hickory BBQ dip', 'assets/menu/sauce-3.png', NULL, NULL, NULL, NULL, 62),
  ('sauce', 'Creamy Buttermilk Ranch', 'none', 35, NULL, 'Creamy Buttermilk Ranch dip', 'assets/menu/sauce-4.png', NULL, NULL, NULL, NULL, 63),
  ('sauce', 'Garlic Parmesan', 'none', 35, NULL, 'Garlic Parmesan dip', 'assets/menu/sauce-5.png', NULL, NULL, NULL, NULL, 64),
  ('sauce', 'Melted Cheese', 'none', 35, NULL, 'Melted Cheese dip', 'assets/menu/sauce-6.png', NULL, NULL, NULL, NULL, 65),
  ('sauce', 'Garlic Mayo', 'none', 35, NULL, 'Garlic Mayo dip', 'assets/menu/sauce-7.png', NULL, NULL, NULL, NULL, 66);

INSERT INTO menu_options (name, kind, price) VALUES
  ('2 pcs', 'pieces', 0), ('3 pcs', 'pieces', 0),
  ('Plain Rice', 'addon', 20), ('Java Rice', 'addon', 50), ('Kimchi Rice', 'addon', 50),
  ('Water', 'drink', 25), ('Soda Can', 'drink', 45), ('1.5L Soda', 'drink', 85);

INSERT INTO rewards (name, points_cost, sort_order) VALUES
  ('Whole Pack', 100, 1), ('Half Pack', 50, 2), ('Rice Meal', 75, 3),
  ('Chicken Dip', 25, 4), ('Add-Ons & Drinks', 15, 5);
