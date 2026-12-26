<?php /** @var string $returnTo @var string $email @var array<string, string> $errors @var ?string $formError */ ?>
<div class="grid min-h-dvh lg:grid-cols-2">
    <?php view('partials/ui/auth-photo') ?>

    <div class="flex items-center justify-center px-6 py-16">
        <div class="w-full max-w-100">
            <a href="/" aria-label="Marchkichi หน้าแรก" class="inline-flex min-h-11 items-center"><?php view('partials/layout/wordmark') ?></a>
            <h1 class="mt-16 text-h2">เข้าสู่ระบบ</h1>

            <?php if ($formError !== null): ?>
                <p role="alert" class="mt-6 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span><?= e($formError) ?></p>
            <?php endif ?>

            <form action="/login" method="post" novalidate data-pending-form="กำลังเข้าสู่ระบบ" class="mt-10">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">

                <div class="space-y-8">
                    <?php
                    view('partials/ui/field', ['id' => 'email', 'label' => 'อีเมล', 'type' => 'email', 'autocomplete' => 'email', 'maxlength' => 254, 'value' => $email, 'error' => $errors['email'] ?? null, 'autofocus' => isset($errors['email']) || $email === '']);
                    view('partials/ui/field', ['id' => 'password', 'label' => 'รหัสผ่าน', 'type' => 'password', 'autocomplete' => 'current-password', 'error' => $errors['password'] ?? null, 'autofocus' => !isset($errors['email']) && $email !== '']);
                    ?>
                </div>

                <button type="submit" class="btn btn-primary mt-10 w-full">เข้าสู่ระบบ</button>
                <p data-pending-status role="status" class="sr-only"></p>
            </form>

            <p class="mt-8 text-text-secondary-strong">ยังไม่มีบัญชี? <a href="<?= e(auth_url('/register', $returnTo)) ?>" class="text-text-primary underline underline-offset-4">สมัครสมาชิก</a></p>
        </div>
    </div>
</div>
