<?php

declare(strict_types=1);

/**
 * Toppings and quick-pick special requests per category slug.
 * Managed by /admin/toppings (writes back to this file).
 */
return [
    'toppings' => [
        ['id' => 'ajitama-egg', 'name_th' => 'ไข่ต้มยางมะตูม', 'price' => 25, 'categories' => ['ramen'], 'is_available' => true],
        ['id' => 'extra-chashu', 'name_th' => 'หมูชาชูเพิ่ม', 'price' => 45, 'categories' => ['ramen'], 'is_available' => true],
        ['id' => 'nori-seaweed', 'name_th' => 'สาหร่ายโนริ', 'price' => 15, 'categories' => ['ramen', 'donburi'], 'is_available' => true],
        ['id' => 'menma', 'name_th' => 'หน่อไม้เมนมะ', 'price' => 20, 'categories' => ['ramen'], 'is_available' => true],
        ['id' => 'extra-noodles', 'name_th' => 'เพิ่มเส้นราเมง', 'price' => 30, 'categories' => ['ramen'], 'is_available' => true],
        ['id' => 'onsen-egg', 'name_th' => 'ไข่ออนเซ็น', 'price' => 25, 'categories' => ['donburi', 'curry', 'bento'], 'is_available' => true],
        ['id' => 'melted-cheese', 'name_th' => 'ชีสยืด', 'price' => 30, 'categories' => ['donburi', 'curry'], 'is_available' => true],
        ['id' => 'extra-rice', 'name_th' => 'เพิ่มข้าวญี่ปุ่น', 'price' => 20, 'categories' => ['donburi', 'curry', 'bento'], 'is_available' => true],
        ['id' => 'extra-teriyaki', 'name_th' => 'ซอสเทอริยากิเพิ่ม', 'price' => 15, 'categories' => ['donburi', 'bento'], 'is_available' => true],
        ['id' => 'fresh-wasabi', 'name_th' => 'วาซาบิสดเพิ่ม', 'price' => 15, 'categories' => ['sushi', 'sashimi'], 'is_available' => true],
        ['id' => 'pickled-ginger', 'name_th' => 'ขิงดองเพิ่ม', 'price' => 10, 'categories' => ['sushi', 'sashimi'], 'is_available' => true],
        ['id' => 'tonkatsu-sauce', 'name_th' => 'ซอสทงคัตสึเพิ่ม', 'price' => 15, 'categories' => ['snacks', 'curry'], 'is_available' => true],
        ['id' => 'japanese-mayo', 'name_th' => 'มายองเนสญี่ปุ่น', 'price' => 15, 'categories' => ['snacks', 'donburi'], 'is_available' => true],
        ['id' => 'konjac-pearls', 'name_th' => 'ไข่มุกบุก', 'price' => 20, 'categories' => ['drinks'], 'is_available' => true],
        ['id' => 'extra-matcha', 'name_th' => 'เพิ่มช็อตมัทฉะ', 'price' => 30, 'categories' => ['drinks'], 'is_available' => true],
        ['id' => 'red-bean', 'name_th' => 'ถั่วแดงกวน', 'price' => 20, 'categories' => ['dessert'], 'is_available' => true],
        ['id' => 'kinako-powder', 'name_th' => 'ผงคินาโกะ', 'price' => 15, 'categories' => ['dessert'], 'is_available' => true],
    ],
    'special_requests' => [
        'drinks' => ['หวานน้อย', 'ไม่หวาน', 'น้ำแข็งน้อย', 'ไม่ใส่น้ำแข็ง', 'ไม่รับหลอด'],
        'dessert' => ['หวานน้อย', 'แยกซอส', 'ไม่รับช้อนส้อม'],
        'default' => ['ไม่ใส่ต้นหอม', 'ไม่ใส่กระเทียม', 'แยกน้ำซุป/ซอส', 'เผ็ดน้อย', 'ไม่รับช้อนส้อม'],
    ],
];
