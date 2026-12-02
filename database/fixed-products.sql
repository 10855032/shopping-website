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

INSERT INTO product (product_id, name, category, price, description)
SELECT seed.product_id, seed.name, seed.category, seed.price, seed.description
FROM (
  SELECT 1 AS product_id, '愛麗速子' AS name, '動漫系列' AS category, 990.00 AS price,
         '來自日本遊戲《賽馬娘 Pretty Derby》，是一位以真實競賽馬匹為原型創作的賽馬娘。她是一名熱愛科學研究的天才，經常進行各種實驗，目標是探索賽馬娘的速度極限。造型的經典機器人模型，適合收藏展示。' AS description
  UNION ALL SELECT 2, '克勞德·史特萊夫', '遊戲系列', 1040.00,
        '來自日本角色扮演遊戲《Final Fantasy VII》，是作品中的主要男主角。他曾自稱是神羅公司的前特種兵，擁有冷酷寡言的性格，並以巨大的破壞劍作為代表武器。。'
  UNION ALL SELECT 3, '花火', '遊戲系列', 790.00,
        '來自遊戲《崩壞：星穹鐵道》，是星神「阿哈」所屬的歡愉命途信徒，也是「假面愚者」的一員。她擅長偽裝、欺騙與操弄局勢，個性難以捉摸，總是以戲劇性的方式參與各種事件。'
  UNION ALL SELECT 4, '喜多川海夢', '動漫系列', 580.00,
        '來自日本漫畫及動畫《戀上換裝娃娃》，是一位熱愛動漫、遊戲及角色扮演的女高中生。她個性開朗活潑，對喜愛的作品充滿熱情，並且非常享受 Cosplay 帶來的樂趣。'
  UNION ALL SELECT 5, '時雨羽衣', 'VTuber系列', 920.00,
        '誕生於日本虛擬創作者文化，是一位插畫家、漫畫家及虛擬 YouTuber。她以可愛的角色設計與繪畫作品聞名，也因其獨特的直播風格和創作能力受到許多觀眾喜愛。'
  UNION ALL SELECT 6, '比爾·瑞澤', '遊戲系列', 880.00,
        '來自日本經典射擊遊戲《魂斗羅》（Contra），是遊戲中的主要主角之一。他是一名身經百戰的特種部隊戰士，擅長使用各種武器對抗外星生物與敵方勢力，是經典的動作遊戲角色。'
  UNION ALL SELECT 7, '吟霖', '遊戲系列', 720.00,
        '來自開放世界動作遊戲《鳴潮》，是一位曾經擔任治安署共鳴者的角色。她擁有冷靜、神祕的氣質，擅長使用電屬性力量與傀儡進行戰鬥，代表武器為迅刀。'
  UNION ALL SELECT 8, '月之美兔', 'VTuber系列', 490.00,
        '誕生於日本 VTuber 圈，是彩虹社（NIJISANJI）旗下的虛擬 YouTuber。她以高中女生的形象活動，平時穿著制服並戴著兔耳髮箍，直播內容多元，個性活潑且充滿幽默感。'
  UNION ALL SELECT 9, '高松燈', '動漫系列', 850.00,
        '來自日本跨媒體企劃《BanG Dream! Its MyGO!!!!!》，是樂團 MyGO!!!!! 的主唱。她個性內向、不擅長表達自己的情緒，卻透過詩歌與音樂傳達內心的想法。'
  UNION ALL SELECT 10, '輝耀', '動漫系列', 660.00,
        '來自動畫電影《超時空輝耀姬！》，是一位從月球來到地球的神祕少女。她個性活潑、充滿好奇心，並在虛擬世界「月讀」中展開直播活動，探索與人們交流的樂趣。'
  UNION ALL SELECT 11, '重音teto', 'VTuber系列', 760.00,
        '誕生於日本網路音樂文化，最初是為愚人節企劃而創作的虛擬歌手角色，後來成為 UTAU 的代表性音源之一。她以紅色雙螺旋馬尾、獨特的聲音及麵包造型的特色聞名，在虛擬歌手文化中擁有極高人氣。'
  UNION ALL SELECT 12, '可琳', '遊戲系列', 440.00,
        '來自遊戲《絕區零》，是維多利亞家政陣營的一員。她是一名個性害羞、容易緊張的女僕，雖然對自己缺乏信心，卻總是努力完成工作，並使用電鋸作為戰鬥武器。'
  UNION ALL SELECT 13, '尾鳥綻', '動漫系列', 550.00,
        '來自日本漫畫《學生會也有洞！》，是藤成學園學生會的宣傳委員。她外表是綠髮的可愛少年，個性調皮、自戀又喜歡捉弄他人，同時也擁有相當優秀的資訊技術能力。'
  UNION ALL SELECT 14, '初音未來', 'VTuber系列', 460.00,
        '誕生於日本 Crypton Future Media 公司推出的虛擬歌手企劃，是以 VOCALOID 語音合成技術為基礎創作的虛擬歌手。她以藍綠色雙馬尾作為代表外觀，透過全球創作者的音樂與作品，成為極具代表性的虛擬偶像。'
  UNION ALL SELECT 15, '宮永野乃花', '動漫系列', 810.00,
        '來自《BanG Dream!》企劃旗下的《夢限大MewType》，是虛擬樂團的吉他手。她個性天真爛漫、活潑且自由奔放，喜歡透過音樂與表演帶給觀眾歡樂。'
  UNION ALL SELECT 16, '卡芙卡', '遊戲系列', 1120.00,
        '來自遊戲《崩壞：星穹鐵道》，是神祕組織「星核獵手」的成員。她擁有優雅從容的氣質，擅長操控雷電與使用言靈影響他人，並且是推動遊戲故事發展的重要人物。'
  UNION ALL SELECT 17, '戌神沁音', 'VTuber系列', 880.00,
        '誕生於日本 VTuber 團體 hololive，是旗下 GAMERS 組別的虛擬 YouTuber。她以狗狗為原型，擁有活潑可愛的外表與親切的個性，平時主要進行遊戲直播及與觀眾互動。。'
  UNION ALL SELECT 18, '威龍-王宇昊', '遊戲系列', 630.00,
        '來自第一人稱戰術射擊遊戲《三角洲行動》，是遊戲中的突擊型幹員。王宇昊擁有優秀的戰鬥能力與身體素質，擅長運用噴射背包進行高速移動，是一名具有強大機動性的戰鬥人員。'
  UNION ALL SELECT 19, '爆氣超三', '動漫系列', 740.00,
        '來自日本經典動漫《七龍珠》，是主角孫悟空所能變身的超級賽亞人第三階段。此形態擁有極為龐大的氣息與力量，最明顯的特徵是金色長髮延伸至腰部，以及失去眉毛的外觀。'
  UNION ALL SELECT 20, 'Gawr Gura', 'VTuber系列', 510.00,
        '誕生於日本 VTuber 團體 hololive English，是 Myth 組別的成員，於 2020 年正式出道。她的角色設定是來自亞特蘭提斯的鯊魚少女，以藍白色鯊魚帽、可愛的外表及招牌口頭禪「A」聞名。'
) AS seed
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  category = VALUES(category),
  price = VALUES(price),
  description = VALUES(description);

CREATE TABLE IF NOT EXISTS cart (
  product_id INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (product_id),
  CONSTRAINT fk_cart_product
    FOREIGN KEY (product_id) REFERENCES product (product_id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
