<?php /** @var float $subtotal @var float $deliveryFee @var float $total */ ?>
<dl class="space-y-2.5">
    <div class="flex justify-between gap-4"><dt class="text-text-secondary-strong">ค่าอาหาร</dt><dd class="tabular-nums"><?= e(baht($subtotal)) ?></dd></div>
    <div class="flex justify-between gap-4"><dt class="text-text-secondary-strong">ค่าจัดส่ง<?php if (restaurant()['is_sample']): ?><span class="block text-small">ข้อมูลตัวอย่าง</span><?php endif ?></dt><dd class="<?= $deliveryFee > 0 ? 'tabular-nums' : 'font-semibold text-status-success' ?>"><?= $deliveryFee > 0 ? e(baht($deliveryFee)) : 'ฟรี' ?></dd></div>
    <div class="mt-4 flex items-baseline justify-between gap-4 border-t border-border-default pt-4">
        <dt>ยอดรวมทั้งหมด</dt>
        <dd class="text-h3 font-semibold tabular-nums"><?= e(baht($total)) ?></dd>
    </div>
</dl>
