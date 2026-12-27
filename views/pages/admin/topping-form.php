<?php
/**
 * @var bool $notFound @var ?array<string, mixed> $editing @var list<array<string, mixed>> $categories
 * @var array<string, mixed> $values @var array<string, string> $errors @var ?string $formError
 */
?>
<p><a href="/admin/toppings" class="link inline-flex min-h-11 items-center text-small text-text-secondary-strong hover:text-text-primary">← กลับไปรายการ Topping</a></p>

<?php if ($notFound): ?>
    <div class="mt-4 rounded-card border border-border-default bg-bg-surface p-10 text-center">
        <h1 class="text-h3 font-bold">ไม่พบ Topping นี้</h1>
        <p class="mt-2 text-small text-text-secondary-strong">รายการนี้อาจถูกลบไปแล้ว</p>
    </div>
<?php else:
    $actionUrl = $editing !== null ? '/admin/toppings/' . e($editing['id']) . '/edit' : '/admin/toppings/new';
?>
    <h1 class="mt-2 text-h2"><?= $editing !== null ? 'แก้ไข Topping' : 'เพิ่ม Topping ใหม่' ?></h1>

    <?php if ($formError !== null): ?>
        <p role="alert" class="mt-4 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span><?= e($formError) ?></p>
    <?php endif ?>

    <form action="<?= $actionUrl ?>" method="post" novalidate class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <div class="space-y-6 rounded-card border border-border-default bg-bg-surface p-6 lg:p-8">
            <h2 class="text-h3 font-bold">รายละเอียด Topping</h2>

            <div class="grid gap-6 md:grid-cols-2">
                <?php
                view('partials/ui/field', ['id' => 'name_th', 'label' => 'ชื่อ Topping', 'type' => 'text', 'autocomplete' => 'off', 'maxlength' => 100, 'value' => $values['name_th'], 'error' => $errors['name_th'] ?? null]);
                view('partials/ui/field', ['id' => 'id', 'label' => 'รหัส (Slug)', 'type' => 'text', 'autocomplete' => 'off', 'maxlength' => 60, 'value' => $values['id'], 'error' => $errors['id'] ?? null, 'hint' => 'เช่น onsen-egg ใช้ได้เฉพาะ a-z, 0-9 และ -']);
                view('partials/ui/field', ['id' => 'price', 'label' => 'ราคาบวกเพิ่ม (บาท)', 'type' => 'text', 'inputmode' => 'decimal', 'autocomplete' => 'off', 'maxlength' => 20, 'value' => $values['price'], 'error' => $errors['price'] ?? null]);
                ?>
            </div>

            <fieldset class="border-t border-border-default pt-6">
                <legend class="font-bold">หมวดหมู่อาหารที่ใช้ Topping นี้ได้</legend>
                <div class="mt-3 grid gap-2.5 sm:grid-cols-2 md:grid-cols-3">
                    <?php foreach ($categories as $cat): $checked = in_array($cat['slug'], $values['categories'], true) ?>
                        <label class="flex cursor-pointer items-center gap-2.5 rounded-standard border border-border-default px-3.5 py-2.5 text-small transition-colors hover:border-border-control has-checked:border-brand-primary has-checked:bg-brand-primary-soft">
                            <input type="checkbox" name="categories[]" value="<?= e($cat['slug']) ?>" <?= $checked ? 'checked' : '' ?> class="size-4.5 shrink-0 accent-brand-primary">
                            <span><?= e($cat['name_th']) ?></span>
                        </label>
                    <?php endforeach ?>
                </div>
                <?php if (isset($errors['categories'])): ?><p class="mt-2 text-small text-status-error"><?= e($errors['categories']) ?></p><?php endif ?>
            </fieldset>

            <label class="flex cursor-pointer items-center gap-3 pt-2">
                <input type="checkbox" name="is_available" value="1" <?= $values['is_available'] ? 'checked' : '' ?> class="size-5 shrink-0 accent-brand-primary">
                <span>พร้อมสั่ง (แสดงให้ลูกค้าเลือกบนหน้ารายละเอียดเมนู)</span>
            </label>
        </div>

        <aside class="space-y-5 rounded-card border border-border-default bg-bg-surface p-6 lg:sticky lg:top-8">
            <h2 class="text-h3 font-bold">การบันทึก</h2>
            <p class="text-small text-text-secondary-strong">ข้อมูลจะถูกบันทึกลง <code class="font-latin">config/toppings.php</code> และมีผลทันทีในหน้ารายละเอียดเมนูของหมวดหมู่ที่เลือก</p>
            <div class="flex flex-col gap-2.5 border-t border-border-default pt-5">
                <button type="submit" class="btn btn-primary w-full font-bold"><?= $editing !== null ? 'บันทึกการแก้ไข' : 'เพิ่ม Topping' ?></button>
                <a href="/admin/toppings" class="btn btn-outline w-full">ยกเลิก</a>
            </div>
        </aside>
    </form>
<?php endif ?>
