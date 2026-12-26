# Marchkichi Web

เว็บแอปพลิเคชันสั่งอาหารญี่ปุ่น พัฒนาด้วย PHP, MySQL และ Tailwind CSS 4 แบบไม่พึ่งพาเฟรมเวิร์กภายนอก

## ฟีเจอร์ปัจจุบัน

- **หน้าแรก (`/`)** — แสดงหมวดหมู่อาหาร เมนูแนะนำ และเมนูยอดนิยม
- **หน้าเมนูอาหาร (`/menu`)** — ค้นหา กรองตามหมวดหมู่ และเรียงลำดับรายการอาหาร
- **ตะกร้าสินค้า (`/cart`)** — เพิ่ม ลดจำนวน และลบรายการอาหารในเซสชัน (รองรับสูงสุด 99 ชิ้นต่อรายการ) พร้อมสรุปค่าอาหาร ใช้งานได้แม้ปิด JavaScript
- **ระบบสมาชิก (`/register`, `/login`, `/logout`)** — สมัครสมาชิก เข้าสู่ระบบและออกจากระบบพร้อมป้องกัน CSRF, เข้ารหัสรหัสผ่านด้วย bcrypt และจำกัดการลองรหัสผ่านผิด (ล็อกชั่วคราว 15 นาทีเมื่อใส่ผิด 5 ครั้งต่ออีเมลและ IP)

> หน้าอื่นๆ ที่เชื่อมไว้ในเมนูนำทาง (`/checkout`, `/track`, `/account`, `/addresses`, `/orders`, `/privacy`, `/terms`) อยู่ระหว่างพัฒนา

## เทคโนโลยีและความต้องการระบบ

- **PHP** 8.2 ขึ้นไป (พัฒนาและทดสอบบน PHP 8.5) พร้อมส่วนขยาย `pdo_mysql` และ `mbstring`
- **MySQL** 8.0 ขึ้นไป (ทดสอบบน MySQL 8.4)
- **Web Server** (เช่น Caddy, Nginx หรือ Apache) ที่ตั้ง Document Root เป็น `public/` และส่งเส้นทางที่ไม่มีไฟล์จริงไปยัง `public/index.php`
- **Tailwind CSS 4** (Standalone CLI สำหรับคอมไพล์ไฟล์ CSS)

## การติดตั้งและเริ่มต้นใช้งาน

### 1. โคลนโปรเจกต์

```sh
git clone https://github.com/equalignorecase/Marchkichi.git marchkichi
cd marchkichi
```

### 2. ตั้งค่าฐานข้อมูล

รันสคริปต์เพื่อสร้างฐานข้อมูล `marchkichi`, ตาราง, ข้อมูลตัวอย่าง, ผู้ใช้ `marchkichi_app` (สิทธิ์เฉพาะที่ระบบต้องใช้) และไฟล์ `config/local.php`:

```sh
DB_ADMIN_PASSWORD='your-mysql-root-password' php bin/setup-database.php
```

ตัวแปรสภาพแวดล้อมที่กำหนดเพิ่มได้:

| ตัวแปร | ค่าเริ่มต้น | คำอธิบาย |
| --- | --- | --- |
| `DB_HOST` | `127.0.0.1` | โฮสต์ของ MySQL |
| `DB_PORT` | `3307` | พอร์ตของ MySQL (หากใช้พอร์ตมาตรฐานให้กำหนดเป็น `3306`) |
| `DB_ADMIN_USER` | `root` | ชื่อผู้ใช้แอดมินสำหรับสร้างฐานข้อมูลและสิทธิ์ |
| `DB_ADMIN_PASSWORD` | *(ว่าง)* | รหัสผ่านของผู้ใช้แอดมิน |

สคริปต์นี้สามารถรันซ้ำได้โดยไม่เขียนทับข้อมูลเดิมและรหัสผ่านใน `config/local.php` (ดูโครงสร้างไฟล์ตั้งค่าได้ที่ [`config/local.example.php`](config/local.example.php))

### 3. เปิดใช้งานเว็บเซิร์ฟเวอร์

ชี้ Document Root ของเว็บเซิร์ฟเวอร์มาที่โฟลเดอร์ `public/` โดยให้ทุกคำขอที่ไม่ตรงกับไฟล์จริงถูกส่งต่อไปที่ `public/index.php`

**หากใช้ CAMPP:** เริ่มบริการ Caddy, PHP และ MySQL แล้วเปิด `http://marchkichi.localhost:8080`

## การสร้างบัญชีลูกค้า

ลูกค้าสมัครเองได้ที่ `/register` หรือสร้างบัญชีผ่าน Terminal ได้ด้วยคำสั่ง:

```sh
php bin/create-user.php "ชื่อ นามสกุล" name@example.com
```

ระบบจะถามรหัสผ่าน (ต้องมีความยาวอย่างน้อย 8 ตัวอักษร และไม่เกิน 72 ไบต์) หรือกำหนดผ่านตัวแปรสภาพแวดล้อม `USER_PASSWORD`

## การพัฒนา UI และ CSS

ไฟล์ CSS ที่คอมไพล์แล้วอยู่ที่ `public/assets/css/app.css` เมื่อแก้ไขเทมเพลตใน `views/` หรือสไตล์ใน `resources/css/app.css` ให้ build ใหม่ด้วย:

```sh
./bin/build-css.sh
```

หรือรันแบบเฝ้าดูการเปลี่ยนแปลงอัตโนมัติขณะพัฒนา:

```sh
./bin/build-css.sh --watch
```

> หมายเหตุ: หากยังไม่มีไฟล์ `bin/tailwindcss` สคริปต์จะดาวน์โหลด Tailwind CSS v4.3.5 รุ่น `macos-arm64` ให้อัตโนมัติ สำหรับระบบปฏิบัติการอื่น สามารถดาวน์โหลด Standalone CLI ที่ตรงกับเครื่องมาวางที่ `bin/tailwindcss` และตั้งสิทธิ์ execute

## ภาพ

ภาพอาหารเป็นไฟล์ WebP จัตุรัส 1000px พื้นหลังโปร่งใส สีพื้นของภาพมาจาก CSS

ภาพแต่ละไฟล์ใน `public/assets/images/` มีสำเนาขนาดเล็กให้เบราว์เซอร์เลือกตามขนาดจอ เมื่อเพิ่มหรือเปลี่ยนภาพให้สร้างสำเนาใหม่ด้วย:

```sh
php bin/resize-images.php
```

ภาพอาหารต้องเป็นสี่เหลี่ยมจัตุรัสขนาด 1000 × 1000 px และต้องใช้ส่วนขยาย PHP `gd`

## โครงสร้างโปรเจกต์

```text
.
├── bin/               # สคริปต์ CLI (ตั้งค่าฐานข้อมูล, สร้างบัญชี, build CSS, ย่อภาพ)
├── config/            # ไฟล์ตั้งค่าฐานข้อมูล (local.example.php / local.php ที่ไม่ถูก commit)
├── database/          # schema.sql และ seed.sql สำหรับตารางและข้อมูลตัวอย่าง
├── public/            # Document Root (index.php และไฟล์ assets: css, js, fonts, images)
├── resources/         # ไฟล์ต้นทาง CSS (Tailwind 4) และไอคอน SVG
├── src/               # โลจิกฝั่งเซิร์ฟเวอร์ (Database, Auth, Cart, MenuRepository, handlers)
└── views/             # เทมเพลตหน้าเว็บและ partials
```

## เครดิตและสัญญาอนุญาตสื่อ

- **ภาพอาหารและภาพประกอบ** — ภาพจาก Unsplash ดูรายการเครดิตทั้งหมดได้ที่ [`PHOTO_CREDITS.md`](PHOTO_CREDITS.md)
- **ฟอนต์** — LINE Seed Sans TH, Noto Sans Thai และ Manrope (SIL Open Font License)
- **ไอคอน** — Lucide Icons (ISC License)
