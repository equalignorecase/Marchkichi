<?php
$shop = restaurant();
$postcodes = implode(', ', $shop['delivery_postcodes']);
?>
<section class="px-6 pt-8 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
    <article class="mx-auto max-w-3xl">
        <h1 class="text-h2">เงื่อนไขการใช้งาน</h1>
        <p class="mt-3 text-lead text-text-secondary-strong">ข้อตกลงและกติกาเบื้องต้นสำหรับการสั่งอาหารผ่านเว็บไซต์ Marchkichi</p>

        <?php if ($shop['is_sample']): ?>
            <p class="mt-6 flex items-start gap-2.5 rounded-standard bg-bg-subtle px-4 py-3 text-small text-text-secondary-strong">
                <?= icon('circle-alert', 'mt-0.5 size-4 text-brand-primary') ?>
                <span>เว็บไซต์นี้เป็นผลงานตัวอย่าง ข้อมูลร้าน ราคา พื้นที่จัดส่ง และการชำระเงินทั้งหมดใช้เพื่อการสาธิต ไม่มีการเก็บเงินหรือส่งอาหารจริง</span>
            </p>
        <?php endif ?>

        <div class="mt-10 space-y-10">
            <section>
                <h2 class="text-h3 font-bold">1. บัญชีผู้ใช้</h2>
                <p class="mt-3 text-text-secondary-strong">การสั่งอาหารจำเป็นต้องเข้าสู่ระบบด้วยบัญชีที่ลงทะเบียนไว้ ผู้ใช้มีหน้าที่เก็บรักษารหัสผ่านเป็นความลับและตรวจสอบให้ข้อมูลผู้รับ เบอร์โทรศัพท์ และที่อยู่จัดส่งถูกต้องก่อนยืนยันคำสั่งซื้อ</p>
            </section>

            <section>
                <h2 class="text-h3 font-bold">2. เวลาให้บริการ พื้นที่จัดส่ง และค่าจัดส่ง</h2>
                <ul class="mt-3 list-disc space-y-2 pl-5 text-text-secondary-strong">
                    <li><strong class="font-semibold text-text-primary">เวลารับออเดอร์:</strong> ทุกวัน <?= e($shop['opens']) ?>–<?= e($shop['closes']) ?> น.</li>
                    <li><strong class="font-semibold text-text-primary">พื้นที่จัดส่ง:</strong> ภายในระยะ <?= e($shop['delivery_radius_km']) ?> กิโลเมตรจากร้าน (รหัสไปรษณีย์ <?= e($postcodes) ?>)</li>
                    <li><strong class="font-semibold text-text-primary">ค่าจัดส่ง:</strong> <?= e(baht($shop['delivery_fee'])) ?> ต่อคำสั่งซื้อ และส่งฟรีอัตโนมัติเมื่อยอดค่าอาหารตั้งแต่ <?= e(baht($shop['free_delivery_from'])) ?> ขึ้นไป</li>
                </ul>
            </section>

            <section>
                <h2 class="text-h3 font-bold">3. รายการอาหารและราคา</h2>
                <p class="mt-3 text-text-secondary-strong">ราคาอาหารแสดงเป็นสกุลเงินบาทตามที่ระบุบนหน้าเมนู ณ เวลาที่สั่งซื้อ สั่งได้สูงสุด <?= Cart::MAX_PER_ITEM ?> ชิ้นต่อรายการ หากรายการใดหมดชั่วคราวหรือราคาเปลี่ยนแปลงก่อนกดยืนยัน ระบบจะแจ้งให้ตรวจสอบยอดรวมใหม่ก่อนสร้างคำสั่งซื้อ</p>
            </section>

            <section>
                <h2 class="text-h3 font-bold">4. การชำระเงิน</h2>
                <ul class="mt-3 list-disc space-y-2 pl-5 text-text-secondary-strong">
                    <li><strong class="font-semibold text-text-primary">พร้อมเพย์ (QR Code):</strong> ชำระเงินภายใน <?= e($shop['qr_minutes']) ?> นาทีหลังสร้างคำสั่งซื้อ หากเกินเวลาหรือชำระไม่สำเร็จสามารถสร้าง QR ใหม่ได้จากหน้าชำระเงิน</li>
                    <li><strong class="font-semibold text-text-primary">เงินสดปลายทาง:</strong> ชำระเงินเต็มจำนวนเมื่อได้รับอาหาร</li>
                    <?php if ($shop['is_sample']): ?>
                        <li>ในเวอร์ชันตัวอย่างนี้ การสแกนพร้อมเพย์และการเดินสถานะจัดส่งเป็นการจำลองทั้งหมด ไม่มีการหักเงินจริง</li>
                    <?php endif ?>
                </ul>
            </section>

            <section>
                <h2 class="text-h3 font-bold">5. การยกเลิกคำสั่งซื้อ</h2>
                <p class="mt-3 text-text-secondary-strong">คุณสามารถกดยกเลิกคำสั่งซื้อได้จากหน้าติดตามออเดอร์ก่อนที่ครัวจะเริ่มเตรียมอาหาร (หรือระหว่างรอชำระเงินพร้อมเพย์) เมื่อครัวเริ่มเตรียมอาหารแล้วจะไม่สามารถยกเลิกผ่านหน้าเว็บได้</p>
            </section>

            <section class="border-t border-border-default pt-8">
                <h2 class="text-h3 font-bold">6. การติดต่อและเอกสารที่เกี่ยวข้อง</h2>
                <p class="mt-3 text-text-secondary-strong">หากพบปัญหาเกี่ยวกับคำสั่งซื้อ สามารถติดต่อร้านได้ที่อีเมล <span class="font-latin text-text-primary"><?= e($shop['email']) ?></span> หรือโทรศัพท์ <span class="tabular-nums text-text-primary"><?= e($shop['phone']) ?></span><?= $shop['is_sample'] ? ' (ข้อมูลตัวอย่าง)' : '' ?></p>
                <p class="mt-4 text-small text-text-secondary-strong">ดูเพิ่มเติม: <a href="/privacy" class="link text-text-primary">นโยบายความเป็นส่วนตัว</a></p>
            </section>
        </div>
    </article>
</section>
