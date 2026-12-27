<?php

declare(strict_types=1);

/**
 * Restaurant details shown on the Home page, in the cart and in the footer.
 * These are made-up sample values. Replace them all with real ones, then set is_sample to false:
 * that removes the "ข้อมูลตัวอย่าง" labels and turns the phone and email into links.
 */
return [
    'is_sample' => false,
    'delivery_radius_km' => 5,
    'delivery_fee' => 40,
    'free_delivery_from' => 500, // Food total from which delivery is free.
    'delivery_postcodes' => ['10110', '10120', '10330', '10400', '10500'],
    'qr_minutes' => 10, // How long a PromptPay QR code can be used.
    // false: admin updates order status steps manually; true: steps also advance automatically using order_minutes.
    'auto_order_status' => true,
    // The delivery status moves by itself when auto_order_status is true: minutes after acceptance at which each of the five steps starts.
    'order_minutes' => [0, 1, 3, 5, 8],
    'opens' => '10:00',
    'closes' => '21:00',
    'phone' => '000-000-0000',
    'email' => 'hello@marchkichi.example',
    'address' => '156/77 ม.5 มบ.พฤกษาวิลล์ 11 ถ.บางไผ่-วัดตึก ต.บางไผ่ อ.เมืองนนทบุรี จ.นนทบุรี 11000',
    'owner' => ['name' => 'Pannawato Kenjanmoto', 'nickname' => 'มาร์ชซัง'], // Shown with public/assets/images/brand/owner.webp.
    // Invented reviews that show how the section looks. Replace them with real ones, or use [] to hide the section.
    // slug is the last part of the dish's address: /menu/miso-ramen.
    // rating goes from 0 to 5; half stars work.
    'reviews' => [
        ['name' => 'ลูกค้าตัวอย่าง 1', 'dish' => 'มิโซะราเมง', 'slug' => 'miso-ramen', 'image' => 'miso-ramen.webp', 'rating' => 5.0, 'text' => 'เลิกงานแล้วไม่ต้องคิดเยอะ สั่งแป๊บเดียวก็เสร็จ น้ำซุปหอม ไข่กำลังดี'],
        ['name' => 'ลูกค้าตัวอย่าง 2', 'dish' => 'แซลมอนซาชิมิ', 'slug' => 'salmon-sashimi', 'image' => 'salmon-sashimi.webp', 'rating' => 5.0, 'text' => 'แซลมอนหั่นชิ้นหนา จัดมาสวย เห็นค่าส่งตั้งแต่ในตะกร้าเลย ชอบมาก'],
        ['name' => 'ลูกค้าตัวอย่าง 3', 'dish' => 'เกี๊ยวซ่า', 'slug' => 'gyoza', 'image' => 'gyoza.webp', 'rating' => 4.5, 'text' => 'สั่งเกี๊ยวซ่าเพิ่มให้ครบยอดส่งฟรี แป้งกรอบ ไส้แน่น ได้กินหลายอย่างคุ้มดี'],
    ],
];
