/*
 Navicat Premium Dump SQL

 Source Server         : local
 Source Server Type    : MySQL
 Source Server Version : 80041 (8.0.41)
 Source Host           : localhost:3306
 Source Schema         : coffeeshop_db

 Target Server Type    : MySQL
 Target Server Version : 80041 (8.0.41)
 File Encoding         : 65001

 Date: 12/07/2026 20:49:58
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for cart_items
-- ----------------------------
DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE `cart_items`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NULL DEFAULT 1,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `user_id`(`user_id` ASC, `product_id` ASC) USING BTREE,
  INDEX `product_id`(`product_id` ASC) USING BTREE,
  CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 14 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of cart_items
-- ----------------------------

-- ----------------------------
-- Table structure for categories
-- ----------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `name`(`name` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 8 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of categories
-- ----------------------------
INSERT INTO `categories` VALUES (7, 'Cold Coffee');
INSERT INTO `categories` VALUES (1, 'Espresso Drinks');
INSERT INTO `categories` VALUES (5, 'Hot Coffee');
INSERT INTO `categories` VALUES (2, 'Iced Coffee');
INSERT INTO `categories` VALUES (3, 'Non-Coffee / Tea');

-- ----------------------------
-- Table structure for order_items
-- ----------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price_at_purchase` decimal(5, 2) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `order_id`(`order_id` ASC) USING BTREE,
  INDEX `product_id`(`product_id` ASC) USING BTREE,
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 14 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of order_items
-- ----------------------------
INSERT INTO `order_items` VALUES (1, 1, 1, 5, 4.25);
INSERT INTO `order_items` VALUES (2, 1, 3, 1, 4.75);
INSERT INTO `order_items` VALUES (3, 1, 6, 1, 3.25);
INSERT INTO `order_items` VALUES (4, 2, 1, 2, 4.25);
INSERT INTO `order_items` VALUES (5, 3, 1, 1, 4.25);
INSERT INTO `order_items` VALUES (6, 3, 4, 1, 4.50);
INSERT INTO `order_items` VALUES (7, 3, 5, 1, 4.00);
INSERT INTO `order_items` VALUES (8, 4, 4, 1, 4.50);
INSERT INTO `order_items` VALUES (9, 5, 1, 1, 4.25);
INSERT INTO `order_items` VALUES (10, 5, 5, 1, 4.00);
INSERT INTO `order_items` VALUES (11, 5, 11, 1, 3.75);
INSERT INTO `order_items` VALUES (12, 6, 1, 1, 4.25);
INSERT INTO `order_items` VALUES (13, 6, 12, 1, 10.00);

-- ----------------------------
-- Table structure for orders
-- ----------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `total_amount` decimal(7, 2) NOT NULL,
  `status` enum('pending','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `user_id`(`user_id` ASC) USING BTREE,
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of orders
-- ----------------------------
INSERT INTO `orders` VALUES (1, 3, 29.25, 'pending', '2026-07-12 13:13:22');
INSERT INTO `orders` VALUES (2, 3, 8.50, 'completed', '2026-07-12 13:13:52');
INSERT INTO `orders` VALUES (3, 3, 12.75, 'pending', '2026-07-12 13:21:50');
INSERT INTO `orders` VALUES (4, 3, 4.50, 'completed', '2026-07-12 13:31:43');
INSERT INTO `orders` VALUES (5, 3, 12.00, 'completed', '2026-07-12 14:16:04');
INSERT INTO `orders` VALUES (6, 3, 14.25, 'pending', '2026-07-12 20:42:56');

-- ----------------------------
-- Table structure for products
-- ----------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(5, 2) NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'images/default-coffee.jpg',
  `is_available` tinyint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `category_id`(`category_id` ASC) USING BTREE,
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 13 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of products
-- ----------------------------
INSERT INTO `products` VALUES (1, 1, 'Signature Touch Latte', 4.25, 'Our classic espresso with perfectly steamed milk and a hint of house-made vanilla syrup.', 'images/latte.jpg', 1);
INSERT INTO `products` VALUES (2, 5, 'Espresso Macchiato', 5.00, 'A bold shot of our premium dark roast espresso marked with a dollop of creamy foam.', 'images/drink_6a533f7a1849e.webp', 1);
INSERT INTO `products` VALUES (3, 2, 'Caramel Cold Brew', 4.75, 'Slow-steeped for 16 hours, served over ice and topped with a sweet caramel drizzle.', 'images/cold-brew.jpg', 1);
INSERT INTO `products` VALUES (4, 3, 'Matcha Green Tea Latte', 4.50, 'Organic, stone-ground Japanese matcha whisked with your choice of milk.', 'images/matcha.jpg', 1);
INSERT INTO `products` VALUES (5, 1, 'Cappuccino', 4.00, 'Equal parts espresso, steamed milk, and a thick, luxurious layer of milk foam.', 'images/drink_6a533dce88bf5.webp', 1);
INSERT INTO `products` VALUES (6, 1, 'Americano', 3.25, 'Rich espresso shots topped with hot water, capturing the deep essence of the bean.', 'images/americano.jpg', 1);
INSERT INTO `products` VALUES (11, 5, 'Hot Americano', 3.75, 'New Coffee', 'images/drink_6a533e781d553.jpg', 1);
INSERT INTO `products` VALUES (12, 7, 'Test Cold Coffee', 10.00, 'Test', 'images/drink_6a533fb28a696.jpg', 1);

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','customer') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'customer',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `email`(`email` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'Torn', 'Rathy', 'admin@gmail.com', '$2y$10$9FMDF14UTtZUK1F.0KdqKOl7JPPRjgTL2ZNApas71cQDgAgLmP4eC', 'admin', '2026-07-12 11:55:02');
INSERT INTO `users` VALUES (3, 'Test', '001', 'test@gmail.com', '$2y$10$9FMDF14UTtZUK1F.0KdqKOl7JPPRjgTL2ZNApas71cQDgAgLmP4eC', 'customer', '2026-07-12 11:58:43');

SET FOREIGN_KEY_CHECKS = 1;
