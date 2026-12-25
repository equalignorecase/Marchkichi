-- Illustrative menu data from DESIGN.md. Safe to run again: existing rows are left unchanged.
INSERT IGNORE INTO categories (id, slug, name_th, image, sort_order) VALUES
    (1, 'sushi',   'ซูชิ',           'cat-sushi.webp',   1),
    (2, 'sashimi', 'ซาชิมิ',         'cat-sashimi.webp', 2),
    (3, 'ramen',   'ราเมง',          'cat-ramen.webp',   3),
    (4, 'donburi', 'ข้าวหน้าต่าง ๆ', 'cat-donburi.webp', 4),
    (5, 'curry',   'แกงกะหรี่',      'cat-curry.webp',   5),
    (6, 'bento',   'เบนโตะ',         'cat-bento.webp',   6),
    (7, 'snacks',  'อาหารทานเล่น',   'cat-snack.webp',   7),
    (8, 'drinks',  'เครื่องดื่ม',    'cat-drink.webp',   8),
    (9, 'dessert', 'ของหวาน',        'cat-dessert.webp', 9);

INSERT IGNORE INTO menu_items
    (category_id, slug, name_th, name_en, description_th, price, image, is_available, sort_order, recommended_order, popular_order) VALUES
    (3, 'tonkotsu-ramen',   'ทงคตสึราเมง',          'Tonkotsu Ramen',        'ราเมงน้ำซุปกระดูกหมูรสเข้มข้น เสิร์ฟพร้อมหมูชาชู ไข่ต้ม และต้นหอม', 189, 'tonkotsu-ramen.webp',   TRUE,  1,  1,    NULL),
    (3, 'miso-ramen',       'มิโซะราเมง',           'Miso Ramen',            'น้ำซุปมิโซะหอมกลมกล่อม ใส่ข้าวโพด หมูชาชู และไข่ต้ม',               179, 'miso-ramen.webp',       TRUE,  2,  NULL, NULL),
    (2, 'salmon-sashimi',   'แซลมอนซาชิมิ',         'Salmon Sashimi',        'แซลมอนสดหั่นชิ้นหนา เสิร์ฟพร้อมแตงกวา',                             259, 'salmon-sashimi.webp',   TRUE,  3,  2,    NULL),
    (1, 'salmon-nigiri',    'ซูชิแซลมอน',           'Salmon Nigiri',         'ข้าวปั้นหน้าแซลมอน เนื้อนุ่ม รสละมุน',                              129, 'salmon-nigiri.webp',    TRUE,  4,  NULL, 4),
    (4, 'beef-rice-bowl',   'ข้าวหน้าเนื้อญี่ปุ่น', 'Beef Rice Bowl',        'เนื้อสไลซ์ราดซอสญี่ปุ่น บนข้าวสวยร้อน ๆ เคียงแตงกวา',               169, 'beef-rice-bowl.webp',   TRUE,  5,  NULL, 5),
    (4, 'salmon-rice-bowl', 'ข้าวหน้าปลาแซลมอน',    'Salmon Rice Bowl',      'แซลมอนสดบนข้าวญี่ปุ่น เพิ่มรสด้วยวาซาบิและหอมซอย',                  229, 'salmon-rice-bowl.webp', TRUE,  6,  3,    NULL),
    (5, 'katsu-curry',      'ข้าวแกงกะหรี่หมูทอด',  'Katsu Curry',           'หมูทอดกรอบนอกนุ่มใน ราดแกงกะหรี่ญี่ปุ่นรสเข้มข้น',                  189, 'katsu-curry.webp',      TRUE,  7,  NULL, 1),
    (4, 'teriyaki-chicken', 'ข้าวหน้าไก่เทอริยากิ', 'Teriyaki Chicken Bowl', 'ไก่ซอสเทอริยากิหวานเค็ม โรยงาและต้นหอม',                            159, 'teriyaki-chicken.webp', FALSE, 8,  NULL, NULL),
    (6, 'salmon-bento',     'ชุดเบนโตะปลาแซลมอน',   'Salmon Bento',          'แซลมอนย่าง ข้าวญี่ปุ่น ไข่หวาน และเครื่องเคียงในกล่องเดียว',        249, 'salmon-bento.webp',     TRUE,  9,  4,    NULL),
    (7, 'gyoza',            'เกี๊ยวซ่า',            'Gyoza',                 'เกี๊ยวญี่ปุ่นทอดกรอบด้านเดียว ไส้หมูและกะหล่ำปลี',                  89,  'gyoza.webp',            TRUE,  10, NULL, 2),
    (7, 'karaage',          'ไก่คาราอาเกะ',         'Chicken Karaage',       'ไก่ทอดสไตล์ญี่ปุ่น กรอบนอกฉ่ำใน เสิร์ฟพร้อมเลมอน',                  99,  'karaage.webp',          TRUE,  11, NULL, 3),
    (8, 'matcha',           'ชาเขียวมัทฉะ',         'Matcha',                'มัทฉะชงจนฟองละเอียด หอมเข้ม รสละมุน',                               79,  'matcha-tea.webp',       TRUE,  12, NULL, 6),
    (8, 'japanese-tea',     'ชาญี่ปุ่น',            'Japanese Tea',          'ชาเขียวร้อนหอมอ่อน ดื่มคู่กับอาหารได้ทุกจาน',                       49,  'japanese-tea.webp',     TRUE,  13, NULL, NULL),
    (9, 'mochi',            'โมจิ',                 'Mochi',                 'แป้งเหนียวนุ่ม สอดไส้หวานกำลังดี',                                  69,  'mochi.webp',            TRUE,  14, NULL, NULL);
