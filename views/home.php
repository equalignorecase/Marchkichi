<?php
/** @var array $categories @var array $recommended @var ?array $feature @var array $freeDelivery */
// Photo, top and height of the dish in it (pixels / 1920), dish and description of each hero slide.
// The photos are 1920 x 1564 cut-outs with the dish in the middle.
$heroSlides = [
    ['hero.webp', 0.155, 0.535, 'มิโซะราเมง', 'มิโซะราเมงในชาม มีหมูชาชู ไข่ต้มยางมะตูม ข้าวโพด หน่อไม้ และผักใบเขียว'],
    ['hero-beef-rice-bowl.webp', 0.125, 0.596, 'ข้าวหน้าเนื้อญี่ปุ่น', 'ข้าวหน้าเนื้อญี่ปุ่นในชาม มีเนื้อย่างสไลซ์ ไข่ สาหร่ายเส้น และแตงกวา'],
    ['hero-salmon-rice-bowl.webp', 0.131, 0.584, 'ข้าวหน้าปลาแซลมอน', 'ข้าวหน้าปลาแซลมอนในชามสีน้ำเงิน มีผักดอง ถั่ว และผักใบเขียว'],
    ['hero-karaage.webp', 0.207, 0.432, 'ไก่คาราอาเกะ', 'ไก่คาราอาเกะบนจาน มีเลมอนและสลัดผัก'],
];
// One dish stands for each category.
$categoryPhotos = [
    'sushi' => 'salmon-nigiri.webp',
    'sashimi' => 'salmon-sashimi.webp',
    'ramen' => 'tonkotsu-ramen.webp',
    'donburi' => 'salmon-rice-bowl.webp',
    'curry' => 'katsu-curry.webp',
    'bento' => 'salmon-bento.webp',
    'snacks' => 'karaage.webp',
    'drinks' => 'japanese-tea.webp',
    'dessert' => 'mochi.webp',
];
$shop = restaurant();
$threshold = baht($shop['free_delivery_from']);
$sampleNote = $shop['is_sample'] ? 'ข้อมูลตัวอย่าง' : '';
?>
<?php // A red band from edge to edge, about three quarters of the screen high, so the next section shows below it.
// It starts at the top of the page, behind the floating header.
// Text left and dish right on landscape screens (the split variant in app.css), dish below the text on portrait ones. ?>
<section class="on-red -mt-(--header-height) flex min-h-[calc(75svh+var(--header-height))] flex-col overflow-hidden pt-(--header-height)" aria-labelledby="hero-title">
    <div class="mx-auto flex w-full max-w-360 grow flex-col px-6 text-center lg:px-20 split:grid split:grid-cols-[5fr_6fr] split:gap-x-6 split:text-left">
        <div class="relative z-10 pt-[clamp(1.25rem,5svh,4.5rem)] split:self-center split:py-6">
            <h1 id="hero-title" class="text-h1 lg:text-hero">รสชาติญี่ปุ่น<br class="sm:portrait:hidden">ที่คุณคิดถึง</h1>
            <p class="mt-2 text-lead text-text-secondary-strong lg:split:mt-4">อาหารญี่ปุ่นปรุงอย่างพิถีพิถัน<br class="sm:portrait:hidden lg:hidden"> ส่งตรงถึงหน้าบ้านคุณ</p>
            <div class="mt-[clamp(1rem,3svh,2rem)] flex flex-wrap justify-center gap-3 split:justify-start">
                <a href="/menu" class="btn btn-light font-bold">เลือกเมนูอาหาร</a>
                <a href="#how-to-order" class="btn border-current hover:bg-brand-primary-pressed">ดูวิธีสั่ง</a>
            </div>
        </div>
        <div class="relative mt-[clamp(1rem,3svh,2.5rem)] min-h-72 grow split:mt-6 split:min-h-52">
            <div data-slides class="hero-stage absolute inset-0">
                <?php foreach ($heroSlides as $index => [$image, $top, $height, , $alt]): ?>
                    <img src="<?= e(asset("images/$image")) ?>" srcset="<?= e(srcset($image, 1920, HERO_WIDTHS)) ?>" sizes="(orientation: portrait) 114vw, min(56vw, 48rem)" alt="<?= e($alt) ?>" width="1920" height="1564" fetchpriority="<?= $index === 0 ? 'high' : 'low' ?>" class="hero-slide <?= $index === 0 ? 'is-active' : '' ?>" style="--dish-top: <?= e($top) ?>; --dish-height: <?= e($height) ?>">
                <?php endforeach ?>
                <?php // Shown by app.js, because the photos do not move without it. ?>
                <div data-slide-controls role="group" aria-label="ภาพอาหาร" hidden class="absolute inset-x-0 bottom-0 flex items-center justify-center [&[hidden]]:hidden">
                    <button type="button" data-slide-toggle aria-label="หยุดเลื่อนภาพ" class="flex size-11 items-center justify-center rounded-standard">
                        <span data-pause class="contents"><?= icon('pause', 'size-4') ?></span>
                        <span data-play hidden><?= icon('play', 'size-4') ?></span>
                    </button>
                    <?php foreach ($heroSlides as $index => [, , , $dish]): ?>
                        <button type="button" data-slide-to="<?= $index ?>" aria-label="ภาพที่ <?= $index + 1 ?> <?= e($dish) ?>" <?= $index === 0 ? 'aria-current="true"' : '' ?> class="hero-dot"></button>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section lg:pt-20" aria-labelledby="categories-title">
    <div class="mx-auto max-w-content">
        <div class="flex flex-wrap items-center justify-between gap-x-8 gap-y-4">
            <h2 id="categories-title" class="text-h2 lg:text-h1">วันนี้อยากกินอะไร</h2>
            <form action="/menu" method="get" role="search" class="relative w-full md:w-90">
                <label for="home-search" class="sr-only">ค้นหาเมนูอาหาร</label>
                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center"><?= icon('search') ?></span>
                <input id="home-search" name="q" type="text" inputmode="search" enterkeyhint="search" maxlength="100" placeholder="ค้นหาเมนูอาหาร..." class="h-12 w-full rounded-standard border border-border-control pr-4 pl-12 transition-colors placeholder:text-text-secondary-strong hover:border-text-primary">
            </form>
        </div>
        <ul class="mt-8 grid auto-rows-[7rem] grid-flow-dense grid-cols-2 gap-3 md:auto-rows-[11rem] md:grid-cols-4 md:gap-4 lg:auto-rows-[13rem]">
            <?php foreach ($categories as $category): $photo = $categoryPhotos[$category['slug']] ?? null; $large = $category['slug'] === 'ramen' ?>
                <li class="<?= $large ? 'col-span-2 row-span-2 md:col-start-2 md:row-start-1' : '' ?>">
                    <a href="<?= e(menu_url(['category' => $category['slug']])) ?>" class="tile group h-full <?= $large ? 'bg-brand-primary-soft' : 'bg-bg-subtle' ?>">
                        <span class="tile-name <?= $large ? 'text-h3 md:text-h2' : '' ?>"><?= e($category['name_th']) ?></span>
                        <?php if ($photo): ?><img src="<?= e(asset("images/$photo")) ?>" srcset="<?= e(srcset($photo, 1000, DISH_WIDTHS)) ?>" sizes="<?= $large ? '(min-width: 48rem) 30rem, 60vw' : '(min-width: 48rem) 13rem, 28vw' ?>" alt="" width="1000" height="1000" loading="lazy" class="tile-photo <?= $large ? '-right-4 -bottom-10 w-60 md:-right-8 md:-bottom-14 md:w-96 lg:w-[30rem]' : '-bottom-3 w-23 md:-bottom-6 md:w-40 lg:w-50 ' . ($category['slug'] === 'sushi' || $category['slug'] === 'bento' ? 'right-0' : '-right-3') ?>"><?php endif ?>
                    </a>
                </li>
            <?php endforeach ?>
        </ul>
    </div>
</section>

<section class="section" aria-labelledby="recommended-title">
    <div class="mx-auto max-w-content">
        <div class="flex items-center justify-between gap-6">
            <h2 id="recommended-title" class="text-h2 lg:text-h1">เมนูแนะนำ</h2>
            <a href="/menu" class="link inline-flex min-h-11 items-center gap-2">ดูเมนูทั้งหมด<?= icon('arrow-right') ?></a>
        </div>
        <div class="mt-8 grid gap-3 md:gap-4 lg:grid-cols-2">
            <?php if ($feature): ?>
                <article class="group flex flex-col overflow-hidden rounded-card bg-bg-subtle md:flex-row lg:flex-col">
                    <div class="flex grow items-center justify-center px-6 pt-6 md:w-1/2 md:p-6 lg:w-auto lg:pb-0">
                        <img src="<?= e(asset('images/' . $feature['image'])) ?>" srcset="<?= e(srcset($feature['image'], 1000, DISH_WIDTHS)) ?>" sizes="(min-width: 64rem) 30rem, (min-width: 48rem) 45vw, 85vw" alt="<?= e($feature['name_th']) ?>" width="1000" height="1000" loading="lazy" class="w-full max-w-120 transition-transform motion-safe:group-hover:scale-102">
                    </div>
                    <div class="p-5 md:flex md:w-1/2 md:flex-col md:justify-center md:p-8 lg:block lg:w-auto">
                        <h3 class="text-h3 font-bold lg:text-h2"><?= e($feature['name_th']) ?></h3>
                        <p class="mt-1 text-text-secondary-strong"><?= e($feature['description_th']) ?></p>
                        <div class="mt-4 flex min-h-12 items-center justify-between gap-6">
                            <p class="text-h3 font-bold"><?= e(baht($feature['price'])) ?></p>
                            <?php if ($feature['is_available']): view('partials/add-button', ['item' => $feature, 'large' => true]); else: ?><span>หมดแล้ว</span><?php endif ?>
                        </div>
                    </div>
                </article>
            <?php endif ?>
            <ul class="grid grid-cols-2 gap-3 md:gap-4">
                <?php foreach ($recommended as $item) view('partials/food-card', ['item' => $item, 'sizes' => '(min-width: 64rem) 18rem, 45vw']) ?>
            </ul>
        </div>
    </div>
</section>

<section id="promotions" class="section" aria-labelledby="promotions-title">
    <div class="mx-auto max-w-content">
        <h2 id="promotions-title" class="text-h2 lg:text-h1">โปรโมชั่น</h2>
        <div class="mt-8 grid gap-3 md:grid-cols-2 md:gap-4 lg:grid-cols-[1.25fr_1fr_1fr]">
            <div class="flex flex-col justify-between gap-10 rounded-card bg-brand-primary-soft p-6 md:p-8">
                <h3 class="text-h1 text-bg-brand lg:text-display">ส่งฟรี</h3>
                <div>
                    <p class="text-lead">เมื่อสั่งอาหารครบ <?= e($threshold) ?> ไม่ต้องกรอกโค้ด ตะกร้าคิดให้เอง</p>
                    <?php if ($sampleNote): ?><p class="mt-2 text-small text-text-secondary-strong"><?= e($sampleNote) ?></p><?php endif ?>
                </div>
            </div>
            <div data-free-delivery class="flex flex-col justify-between gap-8 rounded-card border border-border-default p-6 md:p-8">
                <div>
                    <p class="flex justify-between gap-4"><span class="text-text-secondary-strong">ค่าอาหารในตะกร้า</span><span data-subtotal><?= e($freeDelivery['subtotal']) ?></span></p>
                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-border-default"><div data-bar class="h-full origin-left rounded-full bg-brand-primary transition-transform duration-500" style="transform: scaleX(<?= e($freeDelivery['progress']) ?>)"></div></div>
                    <p data-message class="mt-4 font-bold"><?= e($freeDelivery['message']) ?></p>
                </div>
                <a href="/cart" class="btn btn-outline w-full">ดูตะกร้า</a>
            </div>
            <a href="<?= e(menu_url(['category' => 'snacks'])) ?>" class="tile group min-h-64 bg-bg-subtle md:max-lg:col-span-2">
                <span class="tile-name text-h3">เติมให้ครบด้วย<br>ของทานเล่น</span>
                <img src="<?= e(asset('images/gyoza.webp')) ?>" srcset="<?= e(srcset('gyoza.webp', 1000, DISH_WIDTHS)) ?>" sizes="(min-width: 64rem) 24rem, 80vw" alt="" width="1000" height="1000" loading="lazy" class="tile-photo -right-6 -bottom-20 w-80 xl:-bottom-22 xl:w-88">
            </a>
        </div>
    </div>
</section>

<?php
$facts = [
    'พื้นที่จัดส่ง' => "ภายใน {$shop['delivery_radius_km']} กม. จากร้าน",
    'ค่าจัดส่ง' => baht($shop['delivery_fee']) . " หรือส่งฟรีเมื่อครบ $threshold",
    'เวลารับออเดอร์' => "ทุกวัน {$shop['opens']}–{$shop['closes']} น.",
    'วิธีชำระเงิน' => 'พร้อมเพย์ หรือเงินสดปลายทาง',
];
$example = array_slice($recommended, 0, 2);
?>
<section id="how-to-order" class="section" aria-labelledby="how-title">
    <div class="mx-auto max-w-content">
        <h2 id="how-title" class="text-h2 lg:text-h1">สั่งง่ายใน 3 ขั้นตอน</h2>
        <?php // The small panels are pictures of the real interface, so screen readers skip them. ?>
        <ol class="mt-8 grid gap-x-4 gap-y-10 md:grid-cols-2 lg:grid-cols-[1.25fr_1fr_1fr]">
            <li class="step md:max-lg:col-span-2">
                <h3 class="text-h3 font-bold">1. เลือกเมนู</h3>
                <p class="mt-1 text-text-secondary-strong">กด + ที่จานที่อยากกิน แล้วปรับจำนวนในตะกร้า</p>
                <div aria-hidden="true" class="step-panel">
                    <?php foreach ($example as $index => $item): ?>
                        <div class="flex items-center gap-3 py-2">
                            <img src="<?= e(asset('images/' . str_replace('.webp', '-320.webp', $item['image']))) ?>" alt="" width="320" height="320" loading="lazy" class="size-14">
                            <span class="min-w-0 flex-1 leading-6"><?= e($item['name_th']) ?><span class="block text-text-secondary-strong"><?= e(baht($item['price'])) ?></span></span>
                            <span class="flex size-9 items-center justify-center rounded-standard <?= $index === 0 ? 'bg-status-success' : 'bg-brand-primary' ?> text-text-on-brand"><?= icon($index === 0 ? 'check' : 'plus') ?></span>
                        </div>
                    <?php endforeach ?>
                </div>
            </li>
            <li class="step">
                <h3 class="text-h3 font-bold">2. ชำระเงิน</h3>
                <p class="mt-1 text-text-secondary-strong">ใส่ที่อยู่ เห็นค่าส่งก่อนยืนยัน แล้วเลือกวิธีจ่าย</p>
                <div aria-hidden="true" class="step-panel">
                    <p class="flex min-h-14 items-center gap-3 border-b border-border-default font-bold"><span class="size-5 shrink-0 rounded-full border-6 border-brand-primary"></span>พร้อมเพย์</p>
                    <p class="flex min-h-14 items-center gap-3"><span class="size-5 shrink-0 rounded-full border border-border-control"></span>เงินสดปลายทาง</p>
                </div>
            </li>
            <li class="step">
                <h3 class="text-h3 font-bold">3. รออร่อยที่บ้าน</h3>
                <p class="mt-1 text-text-secondary-strong">ติดตามสถานะได้ตั้งแต่ครัวจนถึงหน้าบ้าน</p>
                <div aria-hidden="true" class="step-panel">
                    <?php foreach (['ได้รับคำสั่งซื้อแล้ว', 'กำลังเตรียมอาหาร', 'กำลังจัดส่ง'] as $index => $status): ?>
                        <p class="flex h-10 items-center gap-3 <?= $index === 1 ? 'font-bold' : ($index === 2 ? 'text-text-secondary-strong' : '') ?>"><span class="flex size-5 shrink-0 items-center justify-center rounded-full <?= $index === 0 ? 'bg-brand-primary text-text-on-brand' : ($index === 1 ? 'border-6 border-brand-primary' : 'border border-border-control') ?>"><?= $index === 0 ? icon('check', 'size-3') : '' ?></span><?= e($status) ?></p>
                    <?php endforeach ?>
                </div>
            </li>
        </ol>
        <dl class="mt-10 grid gap-x-4 gap-y-5 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($facts as $label => $value): ?>
                <div><dt class="text-small text-text-secondary-strong"><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
            <?php endforeach ?>
        </dl>
        <?php if ($sampleNote): ?><p class="mt-4 text-small text-text-secondary-strong"><?= e($sampleNote) ?></p><?php endif ?>
    </div>
</section>

<?php if ($shop['reviews']): [$lead, $others] = [$shop['reviews'][0], array_slice($shop['reviews'], 1)] ?>
<section class="section pb-20 lg:pb-28" aria-labelledby="reviews-title">
    <div class="mx-auto max-w-content">
        <h2 id="reviews-title" class="text-h2 lg:text-h1">รีวิวลูกค้า</h2>
        <?php if ($shop['is_sample']): ?><p class="mt-1 text-text-secondary-strong">รีวิวตัวอย่าง เขียนขึ้นเพื่อแสดงหน้าตาของส่วนนี้ ไม่ใช่ความเห็นของลูกค้าจริง</p><?php endif ?>
        <div class="mt-8 grid gap-3 md:grid-cols-2 md:gap-4">
            <figure class="on-red relative flex min-h-80 flex-col justify-between overflow-hidden rounded-card p-6 md:row-span-2 md:p-10">
                <blockquote class="relative z-10 text-h3 font-bold lg:text-h2"><p><?= e($lead['text']) ?></p></blockquote>
                <figcaption class="relative z-10 mt-28 max-w-1/2"><?= e($lead['name']) ?><span class="block text-text-secondary-strong">สั่ง<?= e($lead['dish']) ?></span></figcaption>
                <img src="<?= e(asset('images/' . $lead['image'])) ?>" srcset="<?= e(srcset($lead['image'], 1000, DISH_WIDTHS)) ?>" sizes="(min-width: 64rem) 22rem, 16rem" alt="" width="1000" height="1000" loading="lazy" class="absolute -right-16 -bottom-18 w-64 max-w-none lg:-right-20 lg:-bottom-22 lg:w-88">
            </figure>
            <?php foreach ($others as $review): ?>
                <figure class="flex flex-col justify-between gap-6 rounded-card border border-border-default p-6 md:p-8">
                    <blockquote class="text-lead"><p><?= e($review['text']) ?></p></blockquote>
                    <figcaption class="flex items-center gap-4">
                        <img src="<?= e(asset('images/' . str_replace('.webp', '-320.webp', $review['image']))) ?>" alt="" width="320" height="320" loading="lazy" class="size-14 rounded-small bg-bg-subtle">
                        <span class="leading-6"><?= e($review['name']) ?><span class="block text-text-secondary-strong">สั่ง<?= e($review['dish']) ?></span></span>
                    </figcaption>
                </figure>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>
