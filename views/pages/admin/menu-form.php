<?php
/**
 * @var bool $notFound @var ?array<string, mixed> $editing @var list<array<string, mixed>> $categories
 * @var list<string> $existingImages @var array<string, mixed> $values @var array<string, string> $errors @var ?string $formError
 */
?>
<p><a href="/admin/menu" class="link inline-flex min-h-11 items-center text-small text-text-secondary-strong hover:text-text-primary">← กลับไปรายการเมนูอาหาร</a></p>

<?php if ($notFound): ?>
    <div class="mt-4 rounded-card border border-border-default bg-bg-surface p-10 text-center">
        <h1 class="text-h3 font-bold">ไม่พบเมนูอาหารนี้</h1>
        <p class="mt-2 text-small text-text-secondary-strong">เมนูนี้อาจถูกลบไปแล้ว</p>
    </div>
<?php else:
    $actionUrl = $editing !== null ? '/admin/menu/' . (int) $editing['id'] . '/edit' : '/admin/menu/new';
?>
    <h1 class="mt-2 text-h2"><?= $editing !== null ? 'แก้ไขเมนูอาหาร' : 'เพิ่มเมนูอาหารใหม่' ?></h1>

    <?php if ($formError !== null): ?>
        <p role="alert" class="mt-4 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span><?= e($formError) ?></p>
    <?php endif ?>

    <form action="<?= e($actionUrl) ?>" method="post" enctype="multipart/form-data" novalidate class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <div class="space-y-6 rounded-card border border-border-default bg-bg-surface p-6 lg:p-8">
            <h2 class="text-h3 font-bold">รายละเอียดเมนู</h2>

            <div class="grid gap-6 md:grid-cols-2">
                <?php
                view('partials/ui/field', ['id' => 'name_th', 'label' => 'ชื่อเมนู (ภาษาไทย)', 'type' => 'text', 'autocomplete' => 'off', 'maxlength' => 150, 'value' => $values['name_th'], 'error' => $errors['name_th'] ?? null]);
                view('partials/ui/field', ['id' => 'name_en', 'label' => 'ชื่อเมนู (ภาษาอังกฤษ, ถ้ามี)', 'type' => 'text', 'autocomplete' => 'off', 'maxlength' => 150, 'required' => false, 'value' => $values['name_en'], 'error' => $errors['name_en'] ?? null]);
                view('partials/ui/field', ['id' => 'slug', 'label' => 'Slug สำหรับ URL', 'type' => 'text', 'autocomplete' => 'off', 'maxlength' => 80, 'value' => $values['slug'], 'error' => $errors['slug'] ?? null, 'hint' => 'เช่น salmon-don ใช้ได้เฉพาะ a-z, 0-9 และ -']);
                ?>
                <div>
                    <label for="category_id" class="block">หมวดหมู่</label>
                    <select id="category_id" name="category_id" required class="field w-full rounded-none bg-transparent">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (string) $cat['id'] === (string) $values['category_id'] ? 'selected' : '' ?>><?= e($cat['name_th']) ?></option>
                        <?php endforeach ?>
                    </select>
                    <?php if (isset($errors['category_id'])): ?><p class="mt-2 text-small text-status-error"><?= e($errors['category_id']) ?></p><?php endif ?>
                </div>
                <?php
                view('partials/ui/field', ['id' => 'price', 'label' => 'ราคา (บาท)', 'type' => 'text', 'inputmode' => 'decimal', 'autocomplete' => 'off', 'maxlength' => 20, 'value' => $values['price'], 'error' => $errors['price'] ?? null]);
                view('partials/ui/field', ['id' => 'sort_order', 'label' => 'ลำดับแสดงผล', 'type' => 'text', 'inputmode' => 'numeric', 'autocomplete' => 'off', 'maxlength' => 10, 'required' => false, 'value' => $values['sort_order'], 'error' => $errors['sort_order'] ?? null, 'hint' => 'เลขน้อยขึ้นก่อน (ค่าเริ่มต้น 0)']);
                ?>
            </div>

            <div>
                <label for="description_th" class="block">คำอธิบายเมนู (ถ้ามี)</label>
                <textarea id="description_th" name="description_th" rows="3" maxlength="500" class="mt-2 w-full rounded-standard border border-border-control bg-transparent p-3 text-body transition-colors hover:border-text-primary focus-visible:border-border-focus focus-visible:outline-none"><?= e($values['description_th']) ?></textarea>
                <?php if (isset($errors['description_th'])): ?><p class="mt-2 text-small text-status-error"><?= e($errors['description_th']) ?></p><?php endif ?>
            </div>

            <div class="grid gap-6 border-t border-border-default pt-6 md:grid-cols-2">
                <?php
                view('partials/ui/field', ['id' => 'recommended_order', 'label' => 'ลำดับเมนูแนะนำ (เว้นว่างถ้าไม่แสดง)', 'type' => 'text', 'inputmode' => 'numeric', 'autocomplete' => 'off', 'maxlength' => 10, 'required' => false, 'value' => $values['recommended_order'], 'error' => $errors['recommended_order'] ?? null, 'hint' => 'เลขน้อยแสดงก่อน หน้าแรกแสดงสูงสุด 8 เมนู ถ้าไม่ครบจะเติมจากเมนูยอดนิยม']);
                view('partials/ui/field', ['id' => 'popular_order', 'label' => 'ลำดับเมนูยอดนิยม (เว้นว่างถ้าไม่แสดง)', 'type' => 'text', 'inputmode' => 'numeric', 'autocomplete' => 'off', 'maxlength' => 10, 'required' => false, 'value' => $values['popular_order'], 'error' => $errors['popular_order'] ?? null]);
                ?>
            </div>

            <label class="flex cursor-pointer items-center gap-3 pt-2">
                <input type="checkbox" name="is_available" value="1" <?= $values['is_available'] ? 'checked' : '' ?> class="size-5 shrink-0 accent-brand-primary">
                <span>พร้อมสั่ง (หากเอาออกจะขึ้นว่าหมดชั่วคราวบนหน้าร้าน)</span>
            </label>
        </div>

        <aside class="space-y-6 rounded-card border border-border-default bg-bg-surface p-6 lg:sticky lg:top-8">
            <h2 class="text-h3 font-bold">รูปภาพอาหาร</h2>

            <?php if ($values['image'] !== '' && DishImage::exists($values['image'])): ?>
                <div class="aspect-square overflow-hidden rounded-card bg-bg-subtle">
                    <img src="<?= e(asset('images/dishes/' . $values['image'])) ?>" srcset="<?= e(srcset('dishes/' . $values['image'], 1000, DISH_WIDTHS)) ?>" sizes="320px" alt="" width="1000" height="1000" class="size-full object-cover">
                </div>
            <?php endif ?>

            <div>
                <label for="image_file" class="block font-semibold">อัปโหลดรูปใหม่ (ถ้าต้องการเปลี่ยน)</label>
                <input id="image_file" name="image_file" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-small file:mr-3 file:rounded-standard file:border-0 file:bg-bg-subtle file:px-3.5 file:py-2 file:font-semibold file:text-text-primary hover:file:bg-border-default">
                <p class="mt-2 text-small text-text-secondary-strong">JPG, PNG หรือ WebP ไม่เกิน 5 MB ระบบจะครอปเป็นสี่เหลี่ยมจัตุรัส WebP 1000×1000 พร้อมรุ่นย่อ 320/640 ให้อัตโนมัติ</p>
                <?php if (isset($errors['image_file'])): ?><p class="mt-2 text-small text-status-error"><?= e($errors['image_file']) ?></p><?php endif ?>
            </div>

            <div class="border-t border-border-default pt-5">
                <label for="image" class="block font-semibold">หรือเลือกจากรูปที่มีอยู่ในระบบ</label>
                <select id="image" name="image" class="field mt-1 w-full rounded-none bg-transparent font-latin text-small">
                    <?php foreach ($existingImages as $filename): ?>
                        <option value="<?= e($filename) ?>" <?= $values['image'] === $filename ? 'selected' : '' ?>><?= e($filename) ?></option>
                    <?php endforeach ?>
                </select>
                <?php if (isset($errors['image'])): ?><p class="mt-2 text-small text-status-error"><?= e($errors['image']) ?></p><?php endif ?>
            </div>

            <div class="flex flex-col gap-2.5 border-t border-border-default pt-5">
                <button type="submit" class="btn btn-primary w-full font-bold"><?= $editing !== null ? 'บันทึกการแก้ไข' : 'เพิ่มเมนูอาหาร' ?></button>
                <a href="/admin/menu" class="btn btn-outline w-full">ยกเลิก</a>
            </div>
        </aside>
    </form>
<?php endif ?>
