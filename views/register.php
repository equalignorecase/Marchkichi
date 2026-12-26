<?php
/** @var string $returnTo @var array{name: string, email: string, phone: string} $values @var bool $accepted @var array<string, string> $errors @var ?string $formError */
$fields = [
    ['id' => 'name', 'label' => 'ชื่อ–นามสกุล', 'type' => 'text', 'autocomplete' => 'name', 'maxlength' => 150, 'value' => $values['name']],
    ['id' => 'email', 'label' => 'อีเมล', 'type' => 'email', 'autocomplete' => 'email', 'maxlength' => 254, 'value' => $values['email']],
    ['id' => 'phone', 'label' => 'เบอร์โทรศัพท์', 'type' => 'tel', 'autocomplete' => 'tel', 'maxlength' => 30, 'value' => $values['phone']],
    ['id' => 'password', 'label' => 'รหัสผ่าน', 'type' => 'password', 'autocomplete' => 'new-password', 'hint' => isset($errors['password']) ? null : 'อย่างน้อย 8 ตัวอักษร'],
    ['id' => 'password_confirmation', 'label' => 'ยืนยันรหัสผ่าน', 'type' => 'password', 'autocomplete' => 'new-password'],
];
$firstError = array_key_first(array_intersect_key(array_column($fields, 'id', 'id') + ['terms' => 'terms'], $errors));
?>
<div class="grid min-h-dvh lg:grid-cols-2">
    <?php view('partials/auth-photo') ?>

    <div class="flex items-center justify-center px-6 py-16">
        <div class="w-full max-w-100">
            <a href="/" aria-label="Marchkichi หน้าแรก" class="inline-flex min-h-11 items-center"><?php view('partials/wordmark') ?></a>
            <h1 class="mt-10 text-h2 font-semibold">สมัครสมาชิก</h1>

            <?php if ($formError !== null): ?>
                <p role="alert" class="mt-6 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span><?= e($formError) ?></p>
            <?php endif ?>

            <form action="/register" method="post" novalidate data-pending-form="กำลังสมัครสมาชิก" class="mt-10">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">

                <div class="space-y-6">
                    <?php foreach ($fields as $field) view('partials/field', $field + ['error' => $errors[$field['id']] ?? null, 'autofocus' => $firstError === $field['id']]) ?>
                </div>

                <div class="mt-8 flex items-start gap-3">
                    <input id="terms" name="terms" type="checkbox" value="1" required <?= $accepted ? 'checked' : '' ?> <?= isset($errors['terms']) ? 'aria-invalid="true" aria-describedby="terms-error"' : '' ?> <?= $firstError === 'terms' ? 'autofocus' : '' ?> class="mt-1 size-5 shrink-0 accent-brand-primary">
                    <label for="terms">ฉันยอมรับ<a href="/terms" target="_blank" class="underline underline-offset-4">เงื่อนไขการใช้งาน<span class="sr-only"> (เปิดแท็บใหม่)</span></a> และ<a href="/privacy" target="_blank" class="underline underline-offset-4">นโยบายความเป็นส่วนตัว<span class="sr-only"> (เปิดแท็บใหม่)</span></a></label>
                </div>
                <?php if (isset($errors['terms'])): ?><p id="terms-error" class="mt-2 text-small text-status-error"><?= e($errors['terms']) ?></p><?php endif ?>

                <button type="submit" class="btn btn-primary mt-10 w-full">สมัครสมาชิก</button>
                <p data-pending-status role="status" class="sr-only"></p>
            </form>

            <p class="mt-8 text-text-secondary-strong">มีบัญชีแล้ว? <a href="<?= e(auth_url('/login', $returnTo)) ?>" class="text-text-primary underline underline-offset-4">เข้าสู่ระบบ</a></p>
        </div>
    </div>
</div>
