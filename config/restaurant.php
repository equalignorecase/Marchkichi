<?php

declare(strict_types=1);

/**
 * Restaurant details shown on the Home page, in the cart and in the footer.
 * These are made-up sample values. Replace them all with real ones, then set is_sample to false:
 * that removes the "ข้อมูลตัวอย่าง" labels and turns the phone and email into links.
 */
return [
    'is_sample' => true,
    'delivery_radius_km' => 5,
    'delivery_fee' => 40,
    'free_delivery_from' => 500, // Food total from which delivery is free.
    'opens' => '10:00',
    'closes' => '21:00',
    'phone' => '000-000-0000',
    'email' => 'hello@marchkichi.example',
    'address' => 'ถนนตัวอย่าง กรุงเทพมหานคร',
    // Invented reviews that show how the section looks. Replace them with real ones, or use [] to hide the section.
    'reviews' => [
        ['name' => 'ลูกค้าตัวอย่าง 1', 'dish' => 'มิโซะราเมง', 'image' => 'miso-ramen.webp', 'text' => 'เลิกงานแล้วไม่ต้องคิดเยอะ สั่งแป๊บเดียวก็เสร็จ น้ำซุปหอม ไข่กำลังดี'],
        ['name' => 'ลูกค้าตัวอย่าง 2', 'dish' => 'แซลมอนซาชิมิ', 'image' => 'salmon-sashimi.webp', 'text' => 'แซลมอนหั่นชิ้นหนา จัดมาสวย เห็นค่าส่งตั้งแต่ในตะกร้าเลย ชอบมาก'],
        ['name' => 'ลูกค้าตัวอย่าง 3', 'dish' => 'เกี๊ยวซ่า', 'image' => 'gyoza.webp', 'text' => 'สั่งเกี๊ยวซ่าเพิ่มให้ครบยอดส่งฟรี แป้งกรอบ ไส้แน่น ได้กินหลายอย่างคุ้มดี'],
    ],
];
