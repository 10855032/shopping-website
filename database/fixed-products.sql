CREATE DATABASE IF NOT EXISTS shopping_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE shopping_db;

CREATE TABLE IF NOT EXISTS product (
  product_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  category VARCHAR(100) NOT NULL,
  price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  description TEXT NULL,
  PRIMARY KEY (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE product
  ADD COLUMN IF NOT EXISTS category VARCHAR(100) NOT NULL DEFAULT 'category1';

ALTER TABLE product
  ADD COLUMN IF NOT EXISTS description TEXT NULL;

UPDATE product
SET name = '復古機器人', category = '經典系列', price = 680.00,
    description = '復古造型的經典機器人模型，適合收藏展示。'
WHERE name = 'item1' AND category = 'category1' AND price = 0.00;

UPDATE product
SET name = '慵懶貓咪', category = '動物系列', price = 420.00,
    description = '慵懶坐姿的貓咪公仔，為桌面增添可愛氣息。'
WHERE name = 'item2' AND category = 'category2' AND price = 0.00;

UPDATE product
SET name = '星月魔法師', category = '奇幻系列', price = 790.00,
    description = '以星月元素設計的魔法師模型。'
WHERE name = 'item3' AND category = 'category3' AND price = 0.00;

INSERT INTO product (name, category, price, description)
SELECT seed.name, seed.category, seed.price, seed.description
FROM (
  SELECT '復古機器人' AS name, '經典系列' AS category, 680.00 AS price,
         '復古造型的經典機器人模型，適合收藏展示。' AS description
  UNION ALL SELECT '慵懶貓咪', '動物系列', 420.00, '慵懶坐姿的貓咪公仔，為桌面增添可愛氣息。'
  UNION ALL SELECT '星月魔法師', '奇幻系列', 790.00, '以星月元素設計的魔法師模型。'
  UNION ALL SELECT '雨天青蛙', '動物系列', 350.00, '雨天主題的青蛙公仔，造型俏皮。'
  UNION ALL SELECT '太空探險家', '科幻系列', 920.00, '太空探險主題模型，適合科幻收藏。'
  UNION ALL SELECT '竹林熊貓', '動物系列', 480.00, '竹林風格的熊貓公仔。'
  UNION ALL SELECT '花園小精靈', '奇幻系列', 720.00, '帶有花園元素的小精靈模型。'
  UNION ALL SELECT '冰原企鵝', '動物系列', 390.00, '冰原主題的企鵝公仔。'
  UNION ALL SELECT '城市守護者', '英雄系列', 850.00, '守護城市的英雄模型。'
  UNION ALL SELECT '胡蘿蔔兔兔', '動物系列', 360.00, '胡蘿蔔造型搭配兔兔的可愛收藏擺飾。'
  UNION ALL SELECT '海洋人魚', '奇幻系列', 760.00, '海洋主題的人魚模型。'
  UNION ALL SELECT '森林小狐狸', '動物系列', 440.00, '森林中的小狐狸公仔。'
  UNION ALL SELECT '迷你飛碟', '科幻系列', 550.00, '迷你飛碟造型的科幻擺飾。'
  UNION ALL SELECT '野餐小熊', '動物系列', 460.00, '野餐主題的可愛熊公仔。'
  UNION ALL SELECT '古堡吸血鬼', '奇幻系列', 810.00, '古堡風格的吸血鬼奇幻模型。'
  UNION ALL SELECT '慢步小烏龜', '動物系列', 320.00, '慢步前行的小烏龜公仔。'
  UNION ALL SELECT '月球漫步者', '科幻系列', 880.00, '月球漫步主題的太空科幻模型。'
  UNION ALL SELECT '元氣柴犬', '動物系列', 430.00, '充滿元氣的柴犬公仔。'
  UNION ALL SELECT '森林精靈弓手', '奇幻系列', 740.00, '手持弓箭的森林精靈模型。'
  UNION ALL SELECT '雲朵小鯨魚', '動物系列', 510.00, '雲朵造型的可愛小鯨魚公仔。'
) AS seed
WHERE NOT EXISTS (
  SELECT 1
  FROM product AS existing
  WHERE existing.name = seed.name
);

CREATE TABLE IF NOT EXISTS cart (
  product_id INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (product_id),
  CONSTRAINT fk_cart_product
    FOREIGN KEY (product_id) REFERENCES product (product_id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
