<?php
/**
 * @var array{id: int, name: string, email: string, phone: string, created: int} $profile
 * @var array{name: string, phone: string} $values
 * @var array<string, string> $profileErrors @var ?string $profileFormError
 * @var array<string, string> $passwordErrors @var ?string $passwordFormError
 */
$profileFields = [
    ['id' => 'name', 'label' => 'ชื่อ–นามสกุล', 'type' => 'text', 'autocomplete' => 'name', 'maxlength' => 150, 'value' => $values['name']],
    ['id' => 'phone', 'label' => 'เบอร์โทรศัพท์', 'type' => 'tel', 'autocomplete' => 'tel', 'maxlength' => 30, 'value' => $values['phone']],
];
$passwordFields = [
    ['id' => 'current_password', 'label' => 'รหัสผ่านปัจจุบัน', 'type' => 'password', 'autocomplete' => 'current-password'],
    ['id' => 'new_password', 'label' => 'รหัสผ่านใหม่', 'type' => 'password', 'autocomplete' => 'new-password', 'hint' => isset($passwordErrors['new_password']) ? null : 'อย่างน้อย 8 ตัวอักษร'],
    ['id' => 'new_password_confirmation', 'label' => 'ยืนยันรหัสผ่านใหม่', 'type' => 'password', 'autocomplete' => 'new-password'],
];
$firstProfileError = array_key_first(array_intersect_key(array_column($profileFields, 'id', 'id'), $profileErrors));
$firstPasswordError = array_key_first(array_intersect_key(array_column($passwordFields, 'id', 'id'), $passwordErrors));
?>
<section class="px-6 pt-8 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
    <div class="mx-auto max-w-content">
        <h1 class="text-h2">บัญชีของฉัน</h1>
        <?php view('partials/account/account-tabs', ['current' => 'account']) ?>

        <div class="mt-8 grid gap-8 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start lg:gap-x-16">
            <div class="space-y-8">
                <section aria-labelledby="profile-heading" class="rounded-card border border-border-default bg-bg-surface p-6 lg:p-8">
                    <h2 id="profile-heading" class="text-h3 font-bold">ข้อมูลส่วนตัว</h2>
                    <?php if ($profileFormError !== null): ?>
                        <p role="alert" class="mt-4 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span><?= e($profileFormError) ?></p>
                    <?php endif ?>

                    <form action="/account" method="post" novalidate class="mt-6 space-y-6">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="profile">

                        <div>
                            <p class="text-text-secondary-strong">อีเมล</p>
                            <p class="mt-1 font-latin break-all"><?= e($profile['email']) ?></p>
                            <p class="mt-1 text-small text-text-secondary-strong">ใช้อีเมลนี้สำหรับเข้าสู่ระบบ ไม่สามารถเปลี่ยนแปลงได้</p>
                        </div>

                        <div class="grid gap-6 md:grid-cols-2">
                            <?php foreach ($profileFields as $field) view('partials/ui/field', $field + ['error' => $profileErrors[$field['id']] ?? null, 'autofocus' => $firstProfileError === $field['id']]) ?>
                        </div>

                        <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
                    </form>
                </section>

                <section aria-labelledby="password-heading" class="rounded-card border border-border-default bg-bg-surface p-6 lg:p-8">
                    <h2 id="password-heading" class="text-h3 font-bold">เปลี่ยนรหัสผ่าน</h2>
                    <?php if ($passwordFormError !== null): ?>
                        <p role="alert" class="mt-4 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span><?= e($passwordFormError) ?></p>
                    <?php endif ?>

                    <form action="/account" method="post" novalidate class="mt-6 space-y-6">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="password">

                        <div class="max-w-md space-y-6">
                            <?php foreach ($passwordFields as $field) view('partials/ui/field', $field + ['error' => $passwordErrors[$field['id']] ?? null, 'autofocus' => $firstPasswordError === $field['id']]) ?>
                        </div>

                        <button type="submit" class="btn btn-outline">เปลี่ยนรหัสผ่าน</button>
                    </form>
                </section>
            </div>

            <aside aria-labelledby="account-summary-heading" class="rounded-card border border-border-default bg-bg-surface p-6 lg:sticky lg:top-28">
                <h2 id="account-summary-heading" class="text-h3 font-bold">ภาพรวมบัญชี</h2>
                <dl class="mt-4 space-y-3 text-small">
                    <div>
                        <dt class="text-text-secondary-strong">ชื่อสมาชิก</dt>
                        <dd class="mt-0.5 text-body font-semibold"><?= e($profile['name']) ?></dd>
                    </div>
                    <div>
                        <dt class="text-text-secondary-strong">สมาชิกตั้งแต่</dt>
                        <dd class="mt-0.5"><?= e(thai_datetime($profile['created'])) ?></dd>
                    </div>
                </dl>

                <ul class="mt-6 divide-y divide-border-default border-y border-border-default">
                    <li><a href="/orders" class="flex min-h-11 items-center justify-between gap-3 py-2 transition-colors hover:text-brand-primary"><span class="flex items-center gap-2.5"><?= icon('receipt-text', 'size-4') ?>ประวัติการสั่งอาหาร</span><?= icon('arrow-right', 'size-4') ?></a></li>
                    <li><a href="/addresses" class="flex min-h-11 items-center justify-between gap-3 py-2 transition-colors hover:text-brand-primary"><span class="flex items-center gap-2.5"><?= icon('map-pin', 'size-4') ?>ที่อยู่จัดส่ง</span><?= icon('arrow-right', 'size-4') ?></a></li>
                </ul>

                <form action="/logout" method="post" class="mt-6">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <button type="submit" class="btn btn-outline w-full">ออกจากระบบ</button>
                </form>
            </aside>
        </div>
    </div>
</section>
