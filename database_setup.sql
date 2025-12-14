/*
 Navicat Premium Data Transfer

 Source Server         : LocalKo
 Source Server Type    : MySQL
 Source Server Version : 100432 (10.4.32-MariaDB)
 Source Host           : localhost:3306
 Source Schema         : bir_simulator

 Target Server Type    : MySQL
 Target Server Version : 100432 (10.4.32-MariaDB)
 File Encoding         : 65001

 Date: 14/12/2025 03:54:13
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for invoices
-- ----------------------------
DROP TABLE IF EXISTS `invoices`;
CREATE TABLE `invoices`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `invoice_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `invoice_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `company_invoice_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `eis_unique_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `seller_tin` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `buyer_tin` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `buyer_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `total_amount` decimal(15, 2) NULL DEFAULT NULL,
  `vat_amount` decimal(15, 2) NULL DEFAULT NULL,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `invoice_number`(`invoice_number` ASC) USING BTREE,
  INDEX `user_id`(`user_id` ASC) USING BTREE,
  CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of invoices
-- ----------------------------
INSERT INTO `invoices` VALUES (1, 1, 'INV-20251214-1193', '{\"CompInvoiceId\":\"INV-20251214-1193\",\"IssueDtm\":\"20251214\",\"EisUniqueId\":\"2025121439249743ECAB83C3\",\"CorrYN\":\"N\",\"TransClass\":\"01\",\"DocType\":\"01\",\"Rmk1\":\"Generated test invoice\",\"SellerInfo\":{\"Tin\":\"475949536164\",\"BranchCd\":\"000708\",\"Type\":\"0\",\"RegNm\":\"Tech Innovations Inc\",\"BusinessNm\":\"ABC Corporation\",\"Email\":\"sales@company379.com\",\"RegAddr\":\"254 Main Street, Makati\"},\"BuyerInfo\":{\"Tin\":\"488030253001\",\"BranchCd\":\"000326\",\"RegNm\":\"Maria Garcia\",\"BusinessNm\":\"Maria Garcia Enterprises\",\"Email\":\"johndoe@email.com\",\"RegAddr\":\"279 Oak Street, Paranaque\"},\"ItemList\":[{\"Nm\":\"ITEM001\",\"Desc\":\"Mouse\",\"Qty\":5,\"Unit\":\"PC\",\"UnitCost\":899,\"SalesAmt\":4495,\"RegDscntAmt\":362,\"SpeDscntAmt\":0,\"NetSales\":4133},{\"Nm\":\"ITEM002\",\"Desc\":\"Laptop Computer\",\"Qty\":20,\"Unit\":\"PC\",\"UnitCost\":72973,\"SalesAmt\":1459460,\"RegDscntAmt\":140189,\"SpeDscntAmt\":0,\"NetSales\":1319271}],\"TotNetItemSales\":1323404,\"Discount\":{\"ScAmt\":0,\"PwdAmt\":0,\"RegAmt\":0,\"SpeAmt\":0},\"OtherTaxRev\":0,\"TotNetSalesAftDisct\":1323404,\"VATAmt\":158808.48,\"WithholdIncome\":0,\"WithholdBusVAT\":0,\"WithholdBusPT\":0,\"OtherNonTaxCharge\":0,\"NetAmtPay\":1482212.48,\"PtuNum\":6747861724}', NULL, '2025121439249743ECAB83C3', '475949536164', '488030253001', 'Maria Garcia', 1482212.48, 158808.48, 'pending', '2025-12-14 03:40:12', '2025-12-14 03:40:12');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `role` enum('admin','user') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `username`(`username` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'admin', '$2y$10$qIhS8b5PU2qVfElKfJWmM.VcVHgPkPgMqXrx3a6MjPqI.xG0L8QFW', 'admin@bir.com', 'admin', '2025-12-14 03:27:24', '2025-12-14 03:27:24');
INSERT INTO `users` VALUES (2, 'ramon', '$2y$10$wCnQKQnaO1fnFkq0kYXanOVVJoIGpE9dhEh6C5XRZUXoKmpKZqzbW', 'me@mail.com', 'admin', '2025-12-14 03:28:10', '2025-12-14 03:36:39');
INSERT INTO `users` VALUES (3, 'monra', '$2y$10$hWCuXqc3LenHPqv1FNiTRe6zKaIkmAj.SGDxR1FCqKpUhheW9eWRG', 'monra@mail.com', 'user', '2025-12-14 03:31:37', '2025-12-14 03:31:37');

SET FOREIGN_KEY_CHECKS = 1;
