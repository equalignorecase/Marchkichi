<?php /** @var string $returnTo @var string $email @var array<string, string> $errors @var ?string $formError @var bool $signedInAsCustomer */ ?>
<div class="grid min-h-dvh lg:grid-cols-2">
    <?php view('partials/ui/auth-photo') ?>

    <div class="flex items-center justify-center px-6 py-16">
        <div class="w-full max-w-100">
            <div class="flex items-center gap-3">
                <a href="/" aria-label="Marchkichi หน้าแรก" class="inline-flex min-h-11 items-center"><?php view('partials/layout/wordmark') ?></a>
                <span class="rounded-full bg-brand-primary-soft px-3 py-0.5 text-small font-semibold text-brand-primary">Admin</span>
            </div>
            <h1 class="mt-10 text-h2">เข้าสู่ระบบหลังบ้าน</h1>

            <?php if ($signedInAsCustomer): ?>
                <p class="mt-4 rounded-standard bg-bg-subtle px-4 py-3 text-small text-text-secondary-strong">ขณะนี้คุณเข้าสู่ระบบในฐานะลูกค้าอยู่ กรอกบัญชีแอดมินด้านล่างเพื่อสลับเข้าสู่หลังบ้าน</p>
            <?php endif ?>

            <?php if ($formError !== null): ?>
                <p role="alert" class="mt-6 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span><?= e($formError) ?></p>
            <?php endif ?>

            <form action="/admin/login" method="post" novalidate data-pending-form="กำลังเข้าสู่ระบบ" class="mt-8">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">

                <div class="space-y-6">
                    <?php
                    view('partials/ui/field', ['id' => 'email', 'label' => 'อีเมลแอดมิน', 'type' => 'email', 'autocomplete' => 'email', 'maxlength' => 254, 'value' => $email, 'error' => $errors['email'] ?? null, 'autofocus' => isset($errors['email']) || $email === '']);
                    view('partials/ui/field', ['id' => 'password', 'label' => 'รหัสผ่าน', 'type' => 'password', 'autocomplete' => 'current-password', 'error' => $errors['password'] ?? null, 'autofocus' => !isset($errors['email']) && $email !== '']);
                    ?>
                </div>

                <button type="submit" class="btn btn-primary mt-10 w-full">เข้าสู่ระบบหลังบ้าน</button>
                <p data-pending-status role="status" class="sr-only"></p>
            </form>

            <p class="mt-8 text-text-secondary-strong"><a href="/" class="link text-text-primary">กลับไปหน้าร้าน Marchkichi</a></p>
        </div>
    </div>
</div>
