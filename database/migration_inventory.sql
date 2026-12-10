-- Run once on an existing chicknjoy database (phpMyAdmin > SQL tab).
-- Not needed if you re-import chicknjoy.sql from scratch.
USE chicknjoy;

ALTER TABLE menu_items
  ADD COLUMN stock        INT UNSIGNED NOT NULL DEFAULT 100 AFTER is_active,
  ADD COLUMN low_stock_at INT UNSIGNED NOT NULL DEFAULT 10  AFTER stock;

ALTER TABLE order_items
  ADD COLUMN item_id INT UNSIGNED NULL AFTER order_id;

-- Reward-code discount stored on each order (checkout needs this column).
-- Skip this line if you get "Duplicate column name 'discount'".
ALTER TABLE orders
  ADD COLUMN discount INT UNSIGNED NOT NULL DEFAULT 0 AFTER total;

-- Order status wording: Pending, Preparing, Out for Delivery, Delivered (+ Cancelled).
-- Run these three statements in order; existing 'confirmed' orders become 'preparing'.
ALTER TABLE orders
  MODIFY status ENUM('pending','confirmed','preparing','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'pending';
UPDATE orders SET status = 'preparing' WHERE status = 'confirmed';
ALTER TABLE orders
  MODIFY status ENUM('pending','preparing','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'pending';
