<?php
/**
 * @var list<array> $lines @var float $subtotal @var float $deliveryFee @var float $total @var array<string, string> $values
 * @var list<array<string, mixed>> $savedAddresses @var ?int $selectedAddressId @var bool $saveAddress
 * @var string $paymentMethod @var array<string, string> $errors @var ?string $formError
 */
$shop = restaurant();
$postcodeHint = 'จัดส่งที่ ' . implode(', ', $shop['delivery_postcodes']) . ($shop['is_sample'] ? ' (ข้อมูลตัวอย่าง)' : '');
$customerFields = [
    ['id' => 'recipient', 'label' => 'ชื่อผู้รับ', 'autocomplete' => 'name', 'maxlength' => 150],
    ['id' => 'phone', 'label' => 'เบอร์โทรศัพท์', 'type' => 'tel', 'autocomplete' => 'tel', 'maxlength' => 30],
];
$addressFields = [
    ['id' => 'house_no', 'label' => 'บ้านเลขที่', 'autocomplete' => 'address-line1', 'maxlength' => 50],
    ['id' => 'building', 'label' => 'อาคาร / หมู่บ้าน (ถ้ามี)', 'autocomplete' => 'address-line2', 'maxlength' => 150, 'required' => false],
    ['id' => 'street', 'label' => 'ซอย / ถนน (ถ้ามี)', 'autocomplete' => 'address-line3', 'maxlength' => 150, 'required' => false],
    ['id' => 'subdistrict', 'label' => 'แขวง / ตำบล', 'autocomplete' => 'address-level3', 'maxlength' => 100],
    ['id' => 'district', 'label' => 'เขต / อำเภอ', 'autocomplete' => 'address-level2', 'maxlength' => 100],
    ['id' => 'province', 'label' => 'จังหวัด', 'autocomplete' => 'address-level1', 'maxlength' => 100],
    ['id' => 'postcode', 'label' => 'รหัสไปรษณีย์', 'autocomplete' => 'postal-code', 'maxlength' => 5, 'inputmode' => 'numeric', 'hint' => $postcodeHint],
];
$noteField = ['id' => 'delivery_note', 'label' => 'หมายเหตุสำหรับการจัดส่ง (ถ้ามี)', 'autocomplete' => 'off', 'maxlength' => 200, 'required' => false];
$order = array_column([...$customerFields, ...$addressFields, $noteField], 'id', 'id') + ['payment_method' => 'payment_method'];
$firstError = array_key_first(array_intersect_key($order, $errors));
$field = static fn (array $field) => view('partials/ui/field', $field + [
    'type' => 'text',
    'value' => $values[$field['id']],
    'error' => $errors[$field['id']] ?? null,
    'autofocus' => $firstError === $field['id'],
]);
$methods = [
    'promptpay' => ['qr-code', 'พร้อมเพย์ / สแกน QR Code', 'สแกนจ่ายในหน้าถัดไป เป็นการจำลอง ไม่ตัดเงินจริง'],
    'cod' => ['banknote', 'เงินสดปลายทาง', 'จ่ายเมื่อได้รับอาหาร'],
];
?>
<section class="px-6 pt-8 pb-20 lg:px-20 lg:pt-16 lg:pb-24">
    <div class="mx-auto max-w-content">
        <h1 class="text-h2">ชำระเงิน</h1>
        <?php if ($formError !== null): ?>
            <p role="alert" class="mt-6 flex items-start gap-2 text-status-error"><span class="mt-1"><?= icon('circle-alert') ?></span><?= e($formError) ?></p>
        <?php endif ?>

        <form action="/checkout" method="post" novalidate data-pending-form="กำลังส่งคำสั่งซื้อ" class="mt-8 lg:grid lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start lg:gap-x-20">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="checkout_token" value="<?= e($_SESSION['checkout_token']) ?>">
            <input type="hidden" name="shown_total" value="<?= e(number_format($total, 2, '.', '')) ?>">

            <div class="space-y-12">
                <?php if ($savedAddresses): ?>
                    <section aria-labelledby="saved-addresses-heading">
                        <div class="flex items-center justify-between gap-4">
                            <h2 id="saved-addresses-heading" class="text-h3 font-bold">เลือกจากที่อยู่ที่บันทึกไว้</h2>
                            <a href="/addresses" class="link inline-flex min-h-11 items-center text-small text-text-secondary-strong hover:text-text-primary">จัดการที่อยู่</a>
                        </div>
                        <ul class="mt-3 grid gap-3 md:grid-cols-2">
                            <?php foreach ($savedAddresses as $saved):
                                $isSelected = $selectedAddressId === $saved['id'];
                                $payload = array_intersect_key($saved, array_flip(OrderRepository::DELIVERY_FIELDS));
                            ?>
                                <li>
                                    <a href="/checkout?address=<?= $saved['id'] ?>" <?= $isSelected ? 'aria-current="true"' : '' ?> data-saved-address="<?= e((string) json_encode($payload, JSON_UNESCAPED_UNICODE)) ?>" class="block h-full rounded-card border p-4 transition-colors hover:border-text-primary aria-[current=true]:border-brand-primary aria-[current=true]:bg-brand-primary-soft border-border-control">
                                        <span class="flex flex-wrap items-center gap-2">
                                            <span class="font-bold"><?= e($saved['label'] !== '' ? $saved['label'] : $saved['recipient']) ?></span>
                                            <?php if ($saved['is_default']): ?><span class="rounded-full bg-bg-surface px-2 py-0.5 text-small text-brand-primary">หลัก</span><?php endif ?>
                                        </span>
                                        <span class="mt-1 block text-small text-text-secondary-strong"><?= e(AddressRepository::format($saved)) ?></span>
                                    </a>
                                </li>
                            <?php endforeach ?>
                        </ul>
                    </section>
                <?php endif ?>

                <section aria-labelledby="customer-heading">
                    <h2 id="customer-heading" class="text-h3 font-bold">ข้อมูลผู้รับ</h2>
                    <div class="mt-4 grid gap-6 md:grid-cols-2"><?php array_map($field, $customerFields) ?></div>
                </section>

                <section aria-labelledby="address-heading">
                    <h2 id="address-heading" class="text-h3 font-bold">ที่อยู่จัดส่ง</h2>
                    <div class="mt-4 grid gap-6 md:grid-cols-2"><?php array_map($field, $addressFields) ?></div>
                    <div class="mt-6"><?php $field($noteField) ?></div>
                    <?php if (count($savedAddresses) < AddressRepository::MAX_PER_USER): ?>
                        <label class="mt-6 flex cursor-pointer items-center gap-3">
                            <input type="checkbox" name="save_address" value="1" <?= $saveAddress ? 'checked' : '' ?> class="size-5 shrink-0 accent-brand-primary">
                            <span>บันทึกที่อยู่นี้ไว้ใช้ครั้งต่อไป</span>
                        </label>
                    <?php endif ?>
                </section>

                <fieldset <?= isset($errors['payment_method']) ? 'aria-describedby="payment_method-error"' : '' ?>>
                    <legend class="text-h3 font-bold">วิธีชำระเงิน</legend>
                    <div class="mt-4 grid gap-3 md:grid-cols-2">
                        <?php foreach ($methods as $value => [$icon, $label, $description]): ?>
                            <label class="flex cursor-pointer gap-3 rounded-card border border-border-control p-4 transition-colors hover:border-text-primary has-checked:border-brand-primary has-checked:bg-brand-primary-soft">
                                <input type="radio" name="payment_method" value="<?= e($value) ?>" required <?= $paymentMethod === $value ? 'checked' : '' ?> <?= $firstError === 'payment_method' && $value === 'promptpay' ? 'autofocus' : '' ?> class="mt-1 size-5 shrink-0 accent-brand-primary">
                                <span class="min-w-0 flex-1"><span class="block"><?= e($label) ?></span><span class="block text-small text-text-secondary-strong"><?= e($description) ?></span></span>
                                <?= icon($icon, 'mt-1 size-5') ?>
                            </label>
                        <?php endforeach ?>
                    </div>
                    <?php if (isset($errors['payment_method'])): ?><p id="payment_method-error" class="mt-2 text-small text-status-error"><?= e($errors['payment_method']) ?></p><?php endif ?>
                </fieldset>
            </div>

            <section aria-labelledby="summary-heading" class="mt-12 lg:sticky lg:top-28 lg:mt-0">
                <div class="flex items-center justify-between gap-4">
                    <h2 id="summary-heading" class="text-h3 font-bold">สรุปคำสั่งซื้อ</h2>
                    <a href="/cart" class="link inline-flex min-h-11 items-center">แก้ไขตะกร้า</a>
                </div>
                <div class="mt-2"><?php view('partials/order/order-items', ['lines' => $lines]) ?></div>
                <div class="mt-6 border-t border-border-default pt-6"><?php view('partials/order/order-totals', ['subtotal' => $subtotal, 'deliveryFee' => $deliveryFee, 'total' => $total]) ?></div>
                <button type="submit" class="btn btn-primary mt-6 w-full font-bold">ยืนยันคำสั่งซื้อ</button>
                <p data-pending-status role="status" class="sr-only"></p>
                <p class="mt-3 text-small text-text-secondary-strong">เว็บนี้เป็นผลงานตัวอย่าง ไม่มีการเก็บเงินหรือส่งอาหารจริง</p>
            </section>
        </form>
    </div>
</section>
