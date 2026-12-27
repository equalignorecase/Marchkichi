<?php
/**
 * @var bool $notFound @var ?array<string, mixed> $editing @var bool $isSelf
 * @var array<string, string> $values @var array<string, string> $errors @var ?string $formError
 */
?>
<p><a href="/admin/users" class="link inline-flex min-h-11 items-center text-small text-text-secondary-strong hover:text-text-primary">← กลับไปรายการผู้ใช้</a></p>

<?php if ($notFound): ?>
    <div class="mt-4 rounded-card border border-border-default bg-bg-surface p-10 text-center">
        <h1 class="text-h3 font-bold">ไม่พบบัญชีผู้ใช้นี้</h1>
        <p class="mt-2 text-small text-text-secondary-strong">บัญชีนี้อาจถูกลบไปแล้ว</p>
    </div>
<?php else:
    $actionUrl = $editing !== null ? '/admin/users/' . $editing['id'] . '/edit' : '/admin/users/new';
?>
    <h1 class="mt-2 text-h2"><?= $editing !== null ? 'แก้ไขบัญชีผู้ใช้' : 'เพิ่มผู้ใช้ใหม่' ?></h1>

    <?php if ($formError !== null): ?>
        <p role="alert" class="mt-4 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span><?= e($formError) ?></p>
    <?php endif ?>

    <form action="<?= e($actionUrl) ?>" method="post" novalidate class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <div class="space-y-6 rounded-card border border-border-default bg-bg-surface p-6 lg:p-8">
            <h2 class="text-h3 font-bold">ข้อมูลบัญชี</h2>

            <div class="grid gap-6 md:grid-cols-2">
                <?php
                view('partials/ui/field', ['id' => 'name', 'label' => 'ชื่อ–นามสกุล', 'type' => 'text', 'autocomplete' => 'off', 'maxlength' => 150, 'value' => $values['name'], 'error' => $errors['name'] ?? null]);
                view('partials/ui/field', ['id' => 'email', 'label' => 'อีเมล', 'type' => 'email', 'autocomplete' => 'off', 'maxlength' => 254, 'value' => $values['email'], 'error' => $errors['email'] ?? null]);
                view('partials/ui/field', ['id' => 'phone', 'label' => 'เบอร์โทรศัพท์ (ถ้ามี)', 'type' => 'tel', 'autocomplete' => 'off', 'maxlength' => 30, 'required' => false, 'value' => $values['phone'], 'error' => $errors['phone'] ?? null]);
                ?>
                <div>
                    <label for="role" class="block">สิทธิ์การใช้งาน</label>
                    <select id="role" name="role" <?= $isSelf ? 'aria-describedby="role-self-hint"' : '' ?> class="field w-full rounded-none bg-transparent">
                        <?php foreach (UserRepository::ROLES as $roleKey => $roleLabel): ?>
                            <option value="<?= e($roleKey) ?>" <?= $values['role'] === $roleKey ? 'selected' : '' ?> <?= $isSelf && $roleKey !== 'admin' ? 'disabled' : '' ?>><?= e($roleLabel) ?></option>
                        <?php endforeach ?>
                    </select>
                    <?php if ($isSelf): ?><p id="role-self-hint" class="mt-2 text-small text-text-secondary-strong">ไม่สามารถลดสิทธิ์บัญชีที่กำลังใช้งานอยู่ได้</p><?php endif ?>
                    <?php if (isset($errors['role'])): ?><p class="mt-2 text-small text-status-error"><?= e($errors['role']) ?></p><?php endif ?>
                </div>
            </div>

            <div class="border-t border-border-default pt-6">
                <h3 class="font-bold"><?= $editing !== null ? 'ตั้งรหัสผ่านใหม่ (เว้นว่างหากไม่ต้องการเปลี่ยน)' : 'รหัสผ่าน' ?></h3>
                <div class="mt-4 grid gap-6 md:grid-cols-2">
                    <?php
                    view('partials/ui/field', ['id' => 'password', 'label' => $editing !== null ? 'รหัสผ่านใหม่' : 'รหัสผ่าน', 'type' => 'password', 'autocomplete' => 'new-password', 'required' => $editing === null, 'error' => $errors['password'] ?? null, 'hint' => isset($errors['password']) ? null : 'อย่างน้อย 8 ตัวอักษร']);
                    view('partials/ui/field', ['id' => 'password_confirmation', 'label' => 'ยืนยันรหัสผ่าน', 'type' => 'password', 'autocomplete' => 'new-password', 'required' => $editing === null, 'error' => $errors['password_confirmation'] ?? null]);
                    ?>
                </div>
            </div>
        </div>

        <aside class="space-y-5 rounded-card border border-border-default bg-bg-surface p-6 lg:sticky lg:top-8">
            <h2 class="text-h3 font-bold">สรุปบัญชี</h2>
            <?php if ($editing !== null): ?>
                <dl class="space-y-3 text-small">
                    <div>
                        <dt class="text-text-secondary-strong">รหัสผู้ใช้</dt>
                        <dd class="mt-0.5 font-latin font-semibold tabular-nums">#<?= $editing['id'] ?></dd>
                    </div>
                    <div>
                        <dt class="text-text-secondary-strong">สมัครสมาชิกเมื่อ</dt>
                        <dd class="mt-0.5"><?= e(thai_datetime($editing['created'])) ?></dd>
                    </div>
                    <div>
                        <dt class="text-text-secondary-strong">จำนวนคำสั่งซื้อ</dt>
                        <dd class="mt-0.5 tabular-nums"><?= $editing['order_count'] ?> ออเดอร์</dd>
                    </div>
                </dl>
            <?php else: ?>
                <p class="text-small text-text-secondary-strong">บัญชีใหม่จะใช้งานเข้าสู่ระบบได้ทันทีด้วยอีเมลและรหัสผ่านที่กำหนด</p>
            <?php endif ?>

            <div class="flex flex-col gap-2.5 border-t border-border-default pt-5">
                <button type="submit" class="btn btn-primary w-full font-bold"><?= $editing !== null ? 'บันทึกการแก้ไข' : 'สร้างบัญชีผู้ใช้' ?></button>
                <a href="/admin/users" class="btn btn-outline w-full">ยกเลิก</a>
            </div>
        </aside>
    </form>
<?php endif ?>
