<?php
/** @var array $categories @var array $recommended @var array $freeDelivery */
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
<section class="on-red hero-bg -mt-(--header-height) flex min-h-[calc(75svh+var(--header-height))] flex-col overflow-hidden pt-(--header-height)" aria-labelledby="hero-title">
    <div class="relative z-10 mx-auto flex w-full max-w-360 grow flex-col px-6 text-center lg:px-20 split:grid split:grid-cols-[5fr_6fr] split:gap-x-6 split:text-left">
        <div class="relative z-10 pt-[clamp(1.25rem,5svh,4.5rem)] split:self-center split:py-6">
            <p lang="en" class="mb-2 font-latin text-small font-semibold tracking-[0.2em] text-text-secondary-strong uppercase lg:mb-3">Marchkichi</p>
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
                    <img src="<?= e(asset("images/hero/$image")) ?>" srcset="<?= e(srcset("hero/$image", 1920, HERO_WIDTHS)) ?>" sizes="(orientation: portrait) 114vw, min(56vw, 48rem)" alt="<?= e($alt) ?>" width="1920" height="1564" fetchpriority="<?= $index === 0 ? 'high' : 'low' ?>" class="hero-slide <?= $index === 0 ? 'is-active' : '' ?>" style="--dish-top: <?= e($top) ?>; --dish-height: <?= e($height) ?>">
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
        <div data-reveal class="flex flex-wrap items-center justify-between gap-x-8 gap-y-4">
            <h2 id="categories-title" class="text-h2 lg:text-h1">วันนี้อยากกินอะไร</h2>
            <form action="/menu" method="get" role="search" class="relative w-full md:w-90">
                <label for="home-search" class="sr-only">ค้นหาเมนูอาหาร</label>
                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center"><?= icon('search') ?></span>
                <input id="home-search" name="q" type="text" inputmode="search" enterkeyhint="search" maxlength="100" placeholder="ค้นหาเมนูอาหาร..." class="h-12 w-full rounded-standard border border-border-control pr-4 pl-12 transition-colors placeholder:text-text-secondary-strong hover:border-text-primary">
            </form>
        </div>
        <ul class="mt-8 grid auto-rows-[7rem] grid-flow-dense grid-cols-2 gap-3 md:auto-rows-[11rem] md:grid-cols-4 md:gap-4 lg:auto-rows-[13rem]">
            <?php foreach ($categories as $category): $photo = $categoryPhotos[$category['slug']] ?? null; $large = $category['slug'] === 'ramen' ?>
                <li data-reveal class="<?= $large ? 'col-span-2 row-span-2 md:col-start-2 md:row-start-1' : '' ?>">
                    <a href="<?= e(menu_url(['category' => $category['slug']])) ?>" class="tile group h-full <?= $large ? 'bg-brand-primary-soft' : 'bg-bg-subtle' ?>">
                        <span class="tile-name <?= $large ? 'text-h3 md:text-h2' : '' ?>"><?= e($category['name_th']) ?></span>
                        <?php if ($photo): ?><img src="<?= e(asset("images/dishes/$photo")) ?>" srcset="<?= e(srcset("dishes/$photo", 1000, DISH_WIDTHS)) ?>" sizes="<?= $large ? '(min-width: 48rem) 30rem, 60vw' : '(min-width: 48rem) 13rem, 28vw' ?>" alt="" width="1000" height="1000" loading="lazy" class="tile-photo <?= $large ? '-right-4 -bottom-10 w-60 md:-right-8 md:-bottom-14 md:w-96 lg:w-[30rem]' : '-bottom-3 w-23 md:-bottom-6 md:w-40 lg:w-50 ' . ($category['slug'] === 'sushi' || $category['slug'] === 'bento' ? 'right-0' : '-right-3') ?>"><?php endif ?>
                    </a>
                </li>
            <?php endforeach ?>
        </ul>
    </div>
</section>

<section class="section" aria-labelledby="recommended-title">
    <div class="mx-auto max-w-content">
        <div data-reveal class="flex items-center justify-between gap-6">
            <h2 id="recommended-title" class="text-h2 lg:text-h1">เมนูแนะนำ</h2>
            <a href="/menu" class="link inline-flex min-h-11 items-center gap-2">ดูเมนูทั้งหมด<?= icon('arrow-right') ?></a>
        </div>
        <?php // A row that scrolls sideways. app.js moves it one dish at a time and joins its end to its start. ?>
        <div data-carousel data-reveal>
            <ul data-carousel-track class="carousel mt-4 lg:mt-6">
                <?php foreach ($recommended as $item) view('partials/menu/food-card', ['item' => $item, 'plain' => true, 'sizes' => '(min-width: 90rem) 296px, (min-width: 64rem) 21vw, 45vw']) ?>
            </ul>
            <div data-carousel-controls role="group" aria-label="เลื่อนเมนูแนะนำ" hidden class="mt-4 flex items-center justify-center gap-1 [&[hidden]]:hidden">
                <button type="button" data-carousel-step="-1" aria-label="เมนูก่อนหน้า" class="btn btn-icon"><?= icon('chevron-down', 'size-5 rotate-90') ?></button>
                <button type="button" data-slide-toggle aria-label="หยุดเลื่อนเมนู" class="btn btn-icon">
                    <span data-pause class="contents"><?= icon('pause', 'size-4') ?></span>
                    <span data-play hidden><?= icon('play', 'size-4') ?></span>
                </button>
                <button type="button" data-carousel-step="1" aria-label="เมนูถัดไป" class="btn btn-icon"><?= icon('chevron-down', 'size-5 -rotate-90') ?></button>
            </div>
        </div>
    </div>
</section>

<?php // Deep red from edge to edge, like the hero. app.js updates [data-free-delivery] each time a dish is added. ?>
<section id="promotions" class="on-red mt-20 overflow-hidden px-6 lg:mt-28 lg:px-20" aria-labelledby="promotions-title">
    <div class="mx-auto grid max-w-content md:grid-cols-2 md:gap-10 lg:gap-20">
        <div data-free-delivery data-reveal class="pt-12 md:pb-12 lg:py-20">
            <h2 id="promotions-title" class="text-h1 lg:text-[5rem] lg:leading-[6.5rem]">ส่งฟรี <span class="block whitespace-nowrap">เมื่อครบ <?= e($threshold) ?></span></h2>
            <p class="mt-3 text-lead">ไม่ต้องกรอกโค้ด ตะกร้าคิดให้เอง</p>
            <div class="mt-8 max-w-md">
                <div class="mb-2 flex justify-between gap-4"><p data-message class="font-bold"><?= e($freeDelivery['message']) ?></p><p><span class="sr-only">ค่าอาหารในตะกร้า </span><span data-subtotal><?= e($freeDelivery['subtotal']) ?></span></p></div>
                <div class="h-3 overflow-hidden rounded-full bg-bg-surface/30"><div data-bar class="h-full origin-left rounded-full bg-bg-surface transition-transform duration-500" style="transform: scaleX(<?= e($freeDelivery['progress']) ?>)"></div></div>
            </div>
            <div class="mt-8 flex flex-wrap items-center gap-x-5 gap-y-2">
                <a data-next href="<?= e($freeDelivery['next']['url']) ?>" class="btn btn-light"><?= e($freeDelivery['next']['label']) ?></a>
                <?php if ($sampleNote): ?><p class="text-small text-text-secondary-strong"><?= e($sampleNote) ?></p><?php endif ?>
            </div>
        </div>
        <?php // Below the text on phones. Beside it on wider screens, larger than its column so that it runs towards the edge. ?>
        <div data-reveal class="relative">
            <img src="<?= e(asset('images/hero/hero-karaage.webp')) ?>" srcset="<?= e(srcset('hero/hero-karaage.webp', 1920, HERO_WIDTHS)) ?>" sizes="(min-width: 90rem) 750px, (min-width: 48rem) 56vw, 90vw" alt="" width="1920" height="1564" loading="lazy" class="w-full md:absolute md:top-1/2 md:left-0 md:w-[110%] md:max-w-none md:-translate-y-1/2 lg:w-[125%]">
        </div>
    </div>
</section>

<?php
// Only what this website really does. DESIGN.md does not allow an invented history or awards.
$principles = [
    'สั่งตรงกับร้าน' => 'ไม่ผ่านแอปคนกลาง',
    'เห็นยอดจริงก่อนจ่าย' => 'ค่าอาหารและค่าส่งแสดงตั้งแต่ในตะกร้า',
    'ให้อาหารเป็นเรื่องหลัก' => 'ไม่มีโฆษณา ไม่มีร้านอื่นมาแทรก',
];
?>
<section id="about" class="section" aria-labelledby="about-title">
    <div class="mx-auto grid max-w-content gap-8 md:grid-cols-2 md:items-center md:gap-10 lg:gap-20">
        <div data-reveal>
            <h2 id="about-title" class="text-h2 lg:text-h1">เกี่ยวกับเรา</h2>
            <p class="mt-4 text-lead">Marchkichi คือร้านอาหารญี่ปุ่นสำหรับมื้อธรรมดาของทุกวัน เราอยากให้การสั่งอาหารดี ๆ สักจานเป็นเรื่องง่าย เปิดเมนู เลือกจานที่ชอบ แล้วรอรับที่หน้าบ้าน</p>
            <figure class="mt-6 flex items-center gap-5 lg:mt-8">
                <img src="<?= e(asset('images/brand/owner.webp')) ?>" alt="<?= e($shop['owner']['nickname']) ?> สวมชุดเชฟญี่ปุ่นสีกรมท่าและผ้ากันเปื้อนสีดำ" width="640" height="800" loading="lazy" class="aspect-4/5 w-32 shrink-0 rounded-card object-cover lg:w-48">
                <figcaption>
                    <span class="block text-h3"><?= e($shop['owner']['name']) ?> <span class="whitespace-nowrap">(<?= e($shop['owner']['nickname']) ?>)</span></span>
                    <span class="mt-1 block text-text-secondary-strong">เจ้าของร้าน Marchkichi</span>
                    <?php if ($sampleNote): ?><span class="mt-1 block text-small text-text-secondary-strong"><?= e($sampleNote) ?></span><?php endif ?>
                </figcaption>
            </figure>
            <dl class="mt-6 divide-y divide-border-default border-y border-border-default lg:mt-8">
                <?php foreach ($principles as $title => $text): ?>
                    <div class="py-4"><dt class="font-bold"><?= e($title) ?></dt><dd class="text-text-secondary-strong"><?= e($text) ?></dd></div>
                <?php endforeach ?>
            </dl>
            <?php if ($shop['is_sample']): ?><p class="mt-4 text-small text-text-secondary-strong">เว็บนี้เป็นผลงานตัวอย่าง ยังไม่มีร้านจริง</p><?php endif ?>
        </div>
        <?php // The square crop shows less of the width, so sizes asks for a wider file than the box. ?>
        <img data-reveal src="<?= e(asset('images/brand/about.webp')) ?>" srcset="<?= e(srcset('brand/about.webp', 1720, ABOUT_WIDTHS)) ?>" sizes="(min-width: 90rem) 782px, (min-width: 48rem) 58vw, 90vw" alt="ชุดเบนโตะสองกล่องกับชามซุปสีแดงบนโต๊ะไม้" width="1720" height="1320" loading="lazy" class="aspect-4/3 w-full rounded-card object-cover md:aspect-square">
    </div>
</section>

<?php
$facts = [
    'พื้นที่จัดส่ง' => ['map-pin', "ภายใน {$shop['delivery_radius_km']} กม. จากร้าน"],
    'ค่าจัดส่ง' => ['truck', baht($shop['delivery_fee']) . " หรือส่งฟรีเมื่อครบ $threshold"],
    'เวลารับออเดอร์' => ['clock', "ทุกวัน {$shop['opens']}–{$shop['closes']} น."],
    'วิธีชำระเงิน' => ['banknote', 'พร้อมเพย์ หรือเงินสดปลายทาง'],
];
$steps = [
    'menu' => ['เลือกเมนู', 'กด + ที่จานที่อยากกิน แล้วปรับจำนวนในตะกร้า'],
    'pay' => ['ชำระเงิน', 'ใส่ที่อยู่ เห็นค่าส่งก่อนยืนยัน แล้วเลือกวิธีจ่าย'],
    'track' => ['รออร่อยที่บ้าน', 'ติดตามสถานะได้ตั้งแต่ครัวจนถึงหน้าบ้าน'],
];
?>
<section id="how-to-order" class="section" aria-labelledby="how-title">
    <div class="mx-auto max-w-content">
        <h2 id="how-title" data-reveal class="text-h2 lg:text-h1">สั่งง่ายใน 3 ขั้นตอน</h2>
        <ol class="mt-8 grid grid-cols-1 gap-x-8 gap-y-12 md:gap-y-8 lg:grid-cols-3">
            <?php foreach (array_keys($steps) as $index => $screen): [$step, $text] = $steps[$screen] ?>
                <li data-reveal class="md:grid md:grid-cols-2 md:items-center md:gap-10 lg:block">
                    <?php if ($recommended) view('partials/ui/step-screen', ['screen' => $screen, 'dishes' => array_slice($recommended, 0, 3)]) ?>
                    <div class="mt-5 flex gap-4 md:mt-0 lg:mt-5">
                        <span aria-hidden="true" class="home-step-number"><?= $index + 1 ?></span>
                        <div>
                            <h3 class="text-h3 font-bold"><?= e($step) ?></h3>
                            <p class="mt-1 text-text-secondary-strong"><?= e($text) ?></p>
                        </div>
                    </div>
                </li>
            <?php endforeach ?>
        </ol>
        <dl data-reveal class="mt-12 grid gap-x-8 gap-y-5 border-t border-border-default pt-8 grid-cols-2 lg:grid-cols-4">
            <?php foreach ($facts as $label => [$icon, $value]): ?>
                <div><dt class="flex items-center gap-2 text-small text-text-secondary-strong"><?= icon($icon, 'size-5 text-brand-primary') ?><?= e($label) ?></dt><dd class="mt-1"><?= e($value) ?></dd></div>
            <?php endforeach ?>
        </dl>
        <?php if ($sampleNote): ?><p class="mt-4 text-small text-text-secondary-strong"><?= e($sampleNote) ?></p><?php endif ?>
    </div>
</section>

<?php if ($shop['reviews']): ?>
<section id="reviews" class="mt-20 bg-brand-primary-soft px-6 py-20 lg:mt-28 lg:px-20 lg:py-28" aria-labelledby="reviews-title">
    <div class="mx-auto max-w-content">
        <div data-reveal class="mx-auto max-w-2xl text-center">
            <?php if ($shop['is_sample']): ?><p class="mb-4 inline-flex rounded-full bg-bg-surface px-4 py-1.5 text-small text-brand-primary-hover">รีวิวตัวอย่าง</p><?php endif ?>
            <h2 id="reviews-title" class="text-h2 lg:text-h1">เสียงจาก<span class="text-brand-primary">ลูกค้า</span></h2>
            <?php if ($shop['is_sample']): ?><p class="mt-3 text-balance">ข้อความและคะแนนเขียนขึ้นเพื่อแสดงหน้าตาของส่วนนี้ ไม่ใช่ความเห็นของลูกค้าจริง</p><?php endif ?>
        </div>
        <ul class="mt-10 grid gap-5 lg:mt-14 lg:grid-cols-3 lg:gap-8">
            <?php foreach ($shop['reviews'] as $review): $rating = number_format($review['rating'], 1) ?>
                <li data-reveal>
                    <figure class="flex h-full flex-col rounded-card bg-bg-surface p-6 lg:p-8">
                        <p class="flex items-center gap-2">
                            <span class="sr-only">ให้ <?= e($rating) ?> จาก 5 ดาว</span>
                            <span class="relative flex text-border-default" aria-hidden="true">
                                <?= str_repeat(icon('star', 'size-5 fill-current'), 5) ?>
                                <span class="absolute inset-y-0 left-0 flex overflow-hidden text-brand-primary" style="width: <?= $review['rating'] * 20 ?>%"><?= str_repeat(icon('star', 'size-5 fill-current'), 5) ?></span>
                            </span>
                            <span class="text-small text-text-secondary-strong tabular-nums" aria-hidden="true"><?= e($rating) ?></span>
                        </p>
                        <blockquote class="mt-4 mb-6 text-lead"><p>“<?= e($review['text']) ?>”</p></blockquote>
                        <figcaption class="mt-auto">
                            <a href="/menu/<?= e($review['slug']) ?>" class="group flex items-center gap-4">
                                <img src="<?= e(asset('images/dishes/' . $review['image'])) ?>" srcset="<?= e(srcset('dishes/' . $review['image'], 1000, DISH_WIDTHS)) ?>" sizes="56px" alt="" width="1000" height="1000" loading="lazy" class="size-14 shrink-0 rounded-full bg-brand-primary-soft object-cover">
                                <span><span class="block font-bold"><?= e($review['name']) ?></span><span class="block text-small text-text-secondary-strong underline-offset-4 group-hover:text-brand-primary group-hover:underline">สั่ง<?= e($review['dish']) ?></span></span>
                            </a>
                        </figcaption>
                    </figure>
                </li>
            <?php endforeach ?>
        </ul>
    </div>
</section>
<?php endif ?>
