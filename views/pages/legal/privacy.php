<?php
$shop = restaurant();
?>
<section class="px-6 pt-8 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
    <article class="mx-auto max-w-3xl">
        <h1 class="text-h2">นโยบายความเป็นส่วนตัว</h1>
        <p class="mt-3 text-lead text-text-secondary-strong">อธิบายว่า Marchkichi เก็บและใช้ข้อมูลส่วนบุคคลของคุณอย่างไรเมื่อใช้งานเว็บไซต์นี้</p>

        <?php if ($shop['is_sample']): ?>
            <p class="mt-6 flex items-start gap-2.5 rounded-standard bg-bg-subtle px-4 py-3 text-small text-text-secondary-strong">
                <?= icon('circle-alert', 'mt-0.5 size-4 text-brand-primary') ?>
                <span>เว็บไซต์นี้เป็นผลงานตัวอย่าง ไม่มีการจัดส่งอาหารหรือการตัดเงินจริง กรุณาหลีกเลี่ยงการใช้รหัสผ่านเดียวกับบริการอื่น</span>
            </p>
        <?php endif ?>

        <div class="mt-10 space-y-10">
            <section>
                <h2 class="text-h3 font-bold">1. ข้อมูลที่เราเก็บ</h2>
                <ul class="mt-3 list-disc space-y-2 pl-5 text-text-secondary-strong">
                    <li><strong class="font-semibold text-text-primary">ข้อมูลบัญชีสมาชิก:</strong> ชื่อ–นามสกุล อีเมล เบอร์โทรศัพท์ และรหัสผ่านในรูปแบบที่เข้ารหัสแล้ว</li>
                    <li><strong class="font-semibold text-text-primary">ที่อยู่จัดส่ง:</strong> ชื่อผู้รับ เบอร์โทร รายละเอียดที่อยู่ และหมายเหตุการจัดส่งที่คุณบันทึกไว้ในหน้า<a href="/addresses" class="link text-text-primary">ที่อยู่จัดส่ง</a> หรือกรอกตอนชำระเงิน</li>
                    <li><strong class="font-semibold text-text-primary">ข้อมูลคำสั่งซื้อ:</strong> รายการอาหาร จำนวน หมายเหตุอาหาร ยอดรวม วิธีชำระเงิน และสถานะของออเดอร์</li>
                    <li><strong class="font-semibold text-text-primary">ข้อมูลความปลอดภัย:</strong> ค่าแฮชของอีเมลและที่อยู่ IP เมื่อกรอกรหัสผ่านผิด เพื่อป้องกันการเดารหัสผ่าน และจะถูกลบอัตโนมัติเมื่อครบเวลา</li>
                </ul>
            </section>

            <section>
                <h2 class="text-h3 font-bold">2. วัตถุประสงค์การใช้ข้อมูล</h2>
                <ul class="mt-3 list-disc space-y-2 pl-5 text-text-secondary-strong">
                    <li>ยืนยันตัวตนและรักษาสถานะการเข้าสู่ระบบของคุณ</li>
                    <li>รับคำสั่งซื้อ แสดงประวัติการสั่งอาหาร และติดตามสถานะจัดส่ง</li>
                    <li>จดจำที่อยู่จัดส่งที่คุณบันทึกไว้ เพื่อให้สั่งอาหารครั้งถัดไปได้สะดวกขึ้น</li>
                    <li>ป้องกันการใช้งานที่ผิดปกติ เช่น การส่งคำขอซ้ำหรือการสุ่มเดารหัสผ่าน</li>
                </ul>
            </section>

            <section>
                <h2 class="text-h3 font-bold">3. คุกกี้และเซสชัน</h2>
                <p class="mt-3 text-text-secondary-strong">เว็บไซต์ใช้เฉพาะคุกกี้เซสชันที่จำเป็นต่อการทำงาน (<code class="font-latin text-small text-text-primary">marchkichi_session</code> แบบ HttpOnly และ SameSite=Lax) เพื่อเก็บรายการในตะกร้า สถานะการเข้าสู่ระบบ และโทเค็นป้องกัน CSRF โดยไม่มีคุกกี้โฆษณาหรือตัวติดตามจากบุคคลภายนอก</p>
            </section>

            <section>
                <h2 class="text-h3 font-bold">4. การรักษาความปลอดภัยและการชำระเงิน</h2>
                <p class="mt-3 text-text-secondary-strong">รหัสผ่านถูกเข้ารหัสแบบทางเดียวด้วย bcrypt (cost 12) และจำกัดการลองรหัสผ่านผิดสูงสุด 5 ครั้งภายใน 15 นาทีต่ออีเมลและที่อยู่ IP ระบบไม่เก็บข้อมูลบัตรเครดิตหรือเลขบัญชีธนาคารของคุณ</p>
            </section>

            <section>
                <h2 class="text-h3 font-bold">5. การจัดการข้อมูลของคุณ</h2>
                <p class="mt-3 text-text-secondary-strong">คุณสามารถแก้ไขชื่อ–นามสกุล เบอร์โทรศัพท์ และเปลี่ยนรหัสผ่านได้ด้วยตนเองที่หน้า<a href="/account" class="link text-text-primary">บัญชีของฉัน</a> รวมถึงเพิ่ม แก้ไข หรือลบที่อยู่จัดส่งได้ทุกเมื่อที่หน้า<a href="/addresses" class="link text-text-primary">ที่อยู่จัดส่ง</a></p>
            </section>

            <section class="border-t border-border-default pt-8">
                <h2 class="text-h3 font-bold">6. ช่องทางติดต่อ</h2>
                <p class="mt-3 text-text-secondary-strong">หากมีคำถามเกี่ยวกับข้อมูลส่วนบุคคล สามารถติดต่อร้านได้ผ่านช่องทางด้านล่าง<?= $shop['is_sample'] ? ' (ข้อมูลตัวอย่าง)' : '' ?>:</p>
                <dl class="mt-4 space-y-1 text-small text-text-secondary-strong">
                    <div><dt class="inline font-semibold text-text-primary">อีเมล: </dt><dd class="inline font-latin"><?= e($shop['email']) ?></dd></div>
                    <div><dt class="inline font-semibold text-text-primary">โทรศัพท์: </dt><dd class="inline tabular-nums"><?= e($shop['phone']) ?></dd></div>
                    <div><dt class="inline font-semibold text-text-primary">ที่อยู่ร้าน: </dt><dd class="inline"><?= e($shop['address']) ?></dd></div>
                </dl>
                <p class="mt-6 text-small text-text-secondary-strong">ดูเพิ่มเติม: <a href="/terms" class="link text-text-primary">เงื่อนไขการใช้งาน</a></p>
            </section>
        </div>
    </article>
</section>
