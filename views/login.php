<?php /** @var string $returnTo @var string $email @var array<string, string> $errors @var ?string $formError */ ?>
<div class="grid min-h-dvh lg:grid-cols-2">
    <div class="relative hidden lg:block">
        <img src="<?= e(asset('images/login.webp')) ?>" alt="ข้าวแกงกะหรี่ญี่ปุ่นในชามสีขาว วางบนแผ่นหินอ่อน" width="1440" height="2253" class="absolute inset-0 size-full object-cover object-bottom">
        <p class="absolute bottom-12 left-12 text-body-lg">รสชาติญี่ปุ่นที่คุณคิดถึง</p>
    </div>

    <div class="flex items-center justify-center px-6 py-16">
        <div class="w-full max-w-100">
            <a href="/" aria-label="Marchkichi หน้าแรก"><?php view('partials/wordmark', ['size' => 'text-[1.625rem]']) ?></a>
            <h1 class="mt-16 text-h2 font-semibold">เข้าสู่ระบบ</h1>

            <?php if ($formError !== null): ?>
                <p role="alert" class="mt-6 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span><?= e($formError) ?></p>
            <?php endif ?>

            <form action="/login" method="post" novalidate class="mt-10">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">

                <label for="email" class="block">อีเมล</label>
                <input id="email" name="email" type="email" autocomplete="email" autocapitalize="none" spellcheck="false" maxlength="254" required value="<?= e($email) ?>"
                       <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?> <?= isset($errors['email']) || $email === '' ? 'autofocus' : '' ?> class="field w-full rounded-none">
                <?php if (isset($errors['email'])): ?><p id="email-error" class="mt-2 text-small text-status-error"><?= e($errors['email']) ?></p><?php endif ?>

                <label for="password" class="mt-8 block">รหัสผ่าน</label>
                <div class="relative">
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="password-error"' : '' ?> <?= !isset($errors['email']) && $email !== '' ? 'autofocus' : '' ?> class="field w-full rounded-none pr-12">
                    <button type="button" hidden data-password-toggle aria-controls="password" aria-pressed="false" aria-label="แสดงรหัสผ่าน" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-standard hover:text-text-secondary-strong [&[hidden]]:hidden">
                        <span data-show class="contents [&[hidden]]:hidden"><?= icon('eye') ?></span><span data-hide hidden class="contents [&[hidden]]:hidden"><?= icon('eye-off') ?></span>
                    </button>
                </div>
                <?php if (isset($errors['password'])): ?><p id="password-error" class="mt-2 text-small text-status-error"><?= e($errors['password']) ?></p><?php endif ?>

                <button type="submit" class="btn btn-primary mt-10 w-full">เข้าสู่ระบบ</button>
            </form>

            <p class="mt-8 text-text-secondary-strong">ยังไม่มีบัญชี? <a href="/register" class="text-text-primary underline underline-offset-4">สมัครสมาชิก</a></p>
        </div>
    </div>
</div>
