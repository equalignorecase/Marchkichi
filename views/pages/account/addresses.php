<?php
/**
 * @var list<array<string, mixed>> $addresses @var ?array<string, mixed> $editing
 * @var array<string, string> $values @var bool $makeDefault
 * @var array<string, string> $errors @var ?string $formError
 */
$shop = restaurant();
$postcodeHint = 'จัดส่งที่ ' . implode(', ', $shop['delivery_postcodes']) . ($shop['is_sample'] ? ' (ข้อมูลตัวอย่าง)' : '');
$fields = [
    ['id' => 'label', 'label' => 'ป้ายชื่อที่อยู่ (ถ้ามี เช่น บ้าน, ที่ทำงาน)', 'autocomplete' => 'off', 'maxlength' => 50, 'required' => false, 'span' => true],
    ['id' => 'recipient', 'label' => 'ชื่อผู้รับ', 'autocomplete' => 'name', 'maxlength' => 150],
    ['id' => 'phone', 'label' => 'เบอร์โทรศัพท์', 'type' => 'tel', 'autocomplete' => 'tel', 'maxlength' => 30],
    ['id' => 'house_no', 'label' => 'บ้านเลขที่', 'autocomplete' => 'address-line1', 'maxlength' => 50],
    ['id' => 'building', 'label' => 'อาคาร / หมู่บ้าน (ถ้ามี)', 'autocomplete' => 'address-line2', 'maxlength' => 150, 'required' => false],
    ['id' => 'street', 'label' => 'ซอย / ถนน (ถ้ามี)', 'autocomplete' => 'address-line3', 'maxlength' => 150, 'required' => false],
    ['id' => 'subdistrict', 'label' => 'แขวง / ตำบล', 'autocomplete' => 'address-level3', 'maxlength' => 100],
    ['id' => 'district', 'label' => 'เขต / อำเภอ', 'autocomplete' => 'address-level2', 'maxlength' => 100],
    ['id' => 'province', 'label' => 'จังหวัด', 'autocomplete' => 'address-level1', 'maxlength' => 100],
    ['id' => 'postcode', 'label' => 'รหัสไปรษณีย์', 'autocomplete' => 'postal-code', 'maxlength' => 5, 'inputmode' => 'numeric', 'hint' => $postcodeHint],
    ['id' => 'delivery_note', 'label' => 'หมายเหตุสำหรับการจัดส่ง (ถ้ามี)', 'autocomplete' => 'off', 'maxlength' => 200, 'required' => false, 'span' => true],
];
$firstError = array_key_first(array_intersect_key(array_column($fields, 'id', 'id'), $errors));
$atLimit = count($addresses) >= AddressRepository::MAX_PER_USER;
?>
<section class="px-6 pt-8 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
    <div class="mx-auto max-w-content">
        <h1 class="text-h2">ที่อยู่จัดส่ง</h1>
        <?php view('partials/account/account-tabs', ['current' => 'addresses']) ?>

        <div class="mt-8 grid gap-10 lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:items-start lg:gap-x-12">
            <div>
                <div class="flex items-baseline justify-between gap-4">
                    <h2 class="text-h3 font-bold">ที่อยู่ที่บันทึกไว้</h2>
                    <p class="text-small text-text-secondary-strong tabular-nums"><?= count($addresses) ?> / <?= AddressRepository::MAX_PER_USER ?></p>
                </div>

                <?php if (!$addresses): ?>
                    <div class="mt-4 rounded-card border border-border-default bg-bg-surface p-8 text-center">
                        <span class="mx-auto flex size-12 items-center justify-center rounded-full bg-bg-subtle text-text-secondary-strong"><?= icon('map-pin', 'size-6') ?></span>
                        <p class="mt-4 font-semibold">ยังไม่มีที่อยู่ที่บันทึกไว้</p>
                        <p class="mt-1 text-small text-text-secondary-strong">เพิ่มที่อยู่จัดส่งไว้ล่วงหน้า เพื่อเลือกใช้ได้ทันทีตอนชำระเงิน</p>
                    </div>
                <?php else: ?>
                    <ul class="mt-4 space-y-4">
                        <?php foreach ($addresses as $address): $isEditingThis = $editing !== null && $editing['id'] === $address['id'] ?>
                            <li class="rounded-card border p-5 transition-colors <?= $isEditingThis ? 'border-brand-primary bg-brand-primary-soft/30' : 'border-border-default bg-bg-surface' ?>">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-bold"><?= e($address['label'] !== '' ? $address['label'] : 'ที่อยู่จัดส่ง') ?></p>
                                        <?php if ($address['is_default']): ?>
                                            <span class="rounded-full bg-brand-primary-soft px-2.5 py-0.5 text-small font-semibold text-brand-primary">ที่อยู่หลัก</span>
                                        <?php endif ?>
                                    </div>
                                </div>
                                <p class="mt-2"><?= e($address['recipient']) ?> · <span class="tabular-nums"><?= e($address['phone']) ?></span></p>
                                <p class="mt-1 text-small text-text-secondary-strong"><?= e(AddressRepository::format($address)) ?></p>
                                <?php if ($address['delivery_note'] !== ''): ?>
                                    <p class="mt-1 text-small text-text-secondary-strong">หมายเหตุ: <?= e($address['delivery_note']) ?></p>
                                <?php endif ?>

                                <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-border-default pt-3 text-small">
                                    <?php if (!$address['is_default']): ?>
                                        <form action="/addresses" method="post">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="default">
                                            <input type="hidden" name="address_id" value="<?= $address['id'] ?>">
                                            <button type="submit" class="link inline-flex min-h-11 items-center text-brand-primary">ตั้งเป็นที่อยู่หลัก</button>
                                        </form>
                                    <?php endif ?>
                                    <a href="/addresses?edit=<?= $address['id'] ?>#address-form" class="link inline-flex min-h-11 items-center">แก้ไข</a>
                                    <form action="/addresses" method="post" data-confirm-title="ลบที่อยู่จัดส่ง?" data-confirm-body="ลบที่อยู่ “<?= e($address['label'] !== '' ? $address['label'] : $address['recipient']) ?>” ออกจากสมุดที่อยู่ของคุณ" data-confirm-ok="ยืนยันลบที่อยู่" class="ml-auto">
                                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="address_id" value="<?= $address['id'] ?>">
                                        <button type="submit" class="link inline-flex min-h-11 items-center text-text-secondary-strong hover:text-status-error">ลบ</button>
                                    </form>
                                </div>
                            </li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
            </div>

            <section id="address-form" aria-labelledby="address-form-heading" class="rounded-card border border-border-default bg-bg-surface p-6 lg:sticky lg:top-28 lg:p-8">
                <div class="flex items-center justify-between gap-4">
                    <h2 id="address-form-heading" class="text-h3 font-bold"><?= $editing !== null ? 'แก้ไขที่อยู่จัดส่ง' : 'เพิ่มที่อยู่ใหม่' ?></h2>
                    <?php if ($editing !== null): ?>
                        <a href="/addresses" class="link inline-flex min-h-11 items-center text-small text-text-secondary-strong hover:text-text-primary">ยกเลิกการแก้ไข</a>
                    <?php endif ?>
                </div>

                <?php if ($formError !== null): ?>
                    <p role="alert" class="mt-4 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span><?= e($formError) ?></p>
                <?php endif ?>

                <?php if ($atLimit && $editing === null): ?>
                    <p class="mt-4 rounded-standard bg-bg-subtle px-4 py-3 text-small text-text-secondary-strong">
                        คุณบันทึกที่อยู่ครบ <?= AddressRepository::MAX_PER_USER ?> รายการแล้ว สามารถแก้ไขหรือลบที่อยู่เดิมเพื่อเพิ่มรายการใหม่ได้
                    </p>
                <?php else: ?>
                    <form action="/addresses" method="post" novalidate class="mt-6">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="save">
                        <?php if ($editing !== null): ?><input type="hidden" name="address_id" value="<?= $editing['id'] ?>"><?php endif ?>

                        <div class="grid gap-6 md:grid-cols-2">
                            <?php foreach ($fields as $field): ?>
                                <div class="<?= !empty($field['span']) ? 'md:col-span-2' : '' ?>">
                                    <?php view('partials/ui/field', $field + [
                                        'type' => 'text',
                                        'value' => $values[$field['id']],
                                        'error' => $errors[$field['id']] ?? null,
                                        'autofocus' => $firstError === $field['id'],
                                    ]) ?>
                                </div>
                            <?php endforeach ?>
                        </div>

                        <label class="mt-6 flex cursor-pointer items-center gap-3">
                            <input type="checkbox" name="is_default" value="1" <?= $makeDefault ? 'checked' : '' ?> class="size-5 shrink-0 accent-brand-primary">
                            <span>ตั้งเป็นที่อยู่หลักสำหรับจัดส่ง</span>
                        </label>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <button type="submit" class="btn btn-primary"><?= $editing !== null ? 'บันทึกการแก้ไข' : 'บันทึกที่อยู่' ?></button>
                            <?php if ($editing !== null): ?>
                                <a href="/addresses" class="btn btn-outline">ยกเลิก</a>
                            <?php endif ?>
                        </div>
                    </form>
                <?php endif ?>
            </section>
        </div>
    </div>
</section>
