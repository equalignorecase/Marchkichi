# Marchkichi Web

เว็บสั่งอาหารญี่ปุ่น เขียนด้วย PHP 8.5, Tailwind CSS 4 และ MySQL 8.4 รันบน CAMPP

## เปิดเว็บ

1. เปิด CAMPP แล้วเริ่ม Caddy, PHP และ MySQL
2. เปิด http://marchkichi.localhost:8080

ไฟล์จริงอยู่ที่ `~/Library/Application Support/campp/projects/marchkichi` ส่วน `~/Desktop/marchkichi-web` เป็นทางลัด
อย่าย้ายไฟล์จริงไป Desktop เพราะตอนทดสอบ Caddy อ่านไฟล์ที่นั่นไม่ได้ (น่าจะติดสิทธิ์ของ macOS)

## ตั้งค่าฐานข้อมูลใหม่

ใช้รหัสผ่าน root ของ MySQL จากหน้า Settings ใน CAMPP

```sh
cd ~/Desktop/marchkichi-web
DB_ADMIN_PASSWORD='รหัสผ่าน root' "$HOME/Library/Application Support/campp/runtime/php" bin/setup-database.php
```

คำสั่งนี้สร้างฐานข้อมูล `marchkichi`, ผู้ใช้ `marchkichi_app` ที่อ่านข้อมูลได้อย่างเดียว และไฟล์ `config/local.php`
รันซ้ำได้ แถวข้อมูลเดิมจะไม่ถูกเขียนทับ

## แก้หน้าตา

แก้ `views/` หรือ `resources/css/app.css` แล้วรัน `./bin/build-css.sh` (เพิ่ม `--watch` เพื่อ build อัตโนมัติ)

ชื่อ token ตรงกับตัวแปรใน Figma เช่น `color/brand/primary` คือ `--color-brand-primary`

## โครงสร้าง

- `public/` ไฟล์ที่เปิดจากเว็บได้ `index.php` รับทุก URL
- `src/` ฐานข้อมูล เมนู และตะกร้า
- `views/` หน้าเว็บและชิ้นส่วน
- `database/` ตารางและข้อมูลตัวอย่าง

ฟอนต์ LINE Seed Sans TH, Noto Sans Thai และ Manrope ใช้สัญญาอนุญาต OFL ไอคอนจาก Lucide ใช้ ISC
