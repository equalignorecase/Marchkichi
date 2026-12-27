<?php /** Dishes of a cart or an order, without controls. */ /** @var list<array{item: array, quantity: int, note: string, total: float, unit_price?: float}> $lines */ ?>
<ul class="space-y-4">
    <?php foreach ($lines as $line):
        $item = $line['item'];
        $quantity = $line['quantity'];
        $note = $line['note'];
        $lineTotal = $line['total'];
        $unitPrice = $line['unit_price'] ?? (float) $item['price'];
    ?>
        <li class="flex gap-4">
            <img src="<?= e(asset('images/dishes/' . $item['image'])) ?>" srcset="<?= e(srcset('dishes/' . $item['image'], 1000, DISH_WIDTHS)) ?>" sizes="56px" alt="" width="1000" height="1000" loading="lazy" class="size-14 shrink-0 rounded-small bg-bg-subtle object-cover">
            <div class="min-w-0 flex-1">
                <p><?= e($item['name_th']) ?></p>
                <p class="text-small text-text-secondary-strong tabular-nums"><?= $quantity ?> × <?= e(baht($unitPrice)) ?></p>
                <?php if ($note !== ''): ?><p class="text-small wrap-anywhere text-text-secondary-strong"><?= e($note) ?></p><?php endif ?>
            </div>
            <p class="tabular-nums"><?= e(baht($lineTotal)) ?></p>
        </li>
    <?php endforeach ?>
</ul>
