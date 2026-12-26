<?php /** @var array $categories @var array $recommended @var array $popular */ $feature = array_shift($popular) ?>
<section class="on-red relative overflow-hidden px-6 pt-12 md:flex md:h-105 md:items-center md:pt-0 lg:h-[min(40rem,calc(100svh-5.0625rem))] lg:px-20">
    <div class="relative z-1 mx-auto w-full max-w-content">
        <h1 class="text-h1 lg:text-display xl:text-hero">รสชาติญี่ปุ่น<br>ที่คุณคิดถึง</h1>
        <p class="mt-4 text-text-secondary-strong lg:mt-5">อาหารญี่ปุ่นปรุงอย่างพิถีพิถัน<br> ส่งตรงถึงหน้าบ้านคุณ</p>
        <a href="/menu" class="btn btn-light mt-6 lg:mt-8">เลือกเมนูอาหาร</a>
    </div>
    <?php // The bowl fills 80.6% of the photo width; the right offset lines its edge up with the content column. ?>
    <img src="<?= e(asset('images/hero.webp')) ?>" srcset="<?= e(srcset('hero.webp', 1920, HERO_WIDTHS)) ?>" sizes="(min-width: 90.75rem) 900px, (min-width: 48rem) 62vw, 125vw" alt="มิโซะราเมงในชาม มีหมูชาชู ไข่ต้มยางมะตูม ข้าวโพด หน่อไม้ และผักใบเขียว" width="1920" height="1564" fetchpriority="high" class="-mx-11 -mt-2 w-[calc(100%+5.5rem)] max-w-none md:absolute md:top-1/2 md:right-[calc(1.5rem-6vw)] md:m-0 md:w-[min(56.25rem,62vw)] md:-translate-y-[52%] lg:right-[calc(max(5rem,(100%-80rem)/2)-min(5.47rem,6.03vw))]">
</section>

<?php
// One dish stands for each category. Dishes that are not in the recommended row are used where there is a choice.
$categoryPhotos = [
    'sushi' => 'salmon-nigiri.webp',
    'sashimi' => 'salmon-sashimi.webp',
    'ramen' => 'miso-ramen.webp',
    'donburi' => 'salmon-rice-bowl.webp',
    'curry' => 'katsu-curry.webp',
    'bento' => 'salmon-bento.webp',
    'snacks' => 'karaage.webp',
    'drinks' => 'japanese-tea.webp',
    'dessert' => 'mochi.webp',
];
?>
<section class="px-6 pt-16 lg:px-20 lg:pt-24" aria-labelledby="categories-title">
    <div class="mx-auto max-w-content">
        <h2 id="categories-title" class="text-text-secondary-strong">เลือกตามหมวดหมู่</h2>
        <ul class="mt-6 grid grid-cols-3 gap-x-3 gap-y-5 text-center text-small min-[22.5rem]:text-body md:grid-cols-5 md:gap-x-6 lg:grid-cols-9 lg:gap-x-3 lg:text-small xl:gap-x-4 xl:text-body">
            <?php foreach ($categories as $category): $photo = $categoryPhotos[$category['slug']] ?? null ?>
                <li class="min-w-0">
                    <a href="<?= e(menu_url(['category' => $category['slug']])) ?>" class="group block underline-offset-4 hover:underline">
                        <span class="block aspect-square overflow-hidden rounded-small bg-bg-subtle">
                            <?php if ($photo): ?><img src="<?= e(asset("images/$photo")) ?>" srcset="<?= e(srcset($photo, 1000, DISH_WIDTHS)) ?>" sizes="(min-width: 90rem) 128px, (min-width: 64rem) 9vw, (min-width: 48rem) 17vw, 29vw" alt="" width="1000" height="1000" loading="lazy" class="size-full object-cover transition-transform motion-safe:group-hover:scale-102"><?php endif ?>
                        </span>
                        <span class="mt-2 block"><?= e($category['name_th']) ?></span>
                    </a>
                </li>
            <?php endforeach ?>
        </ul>
    </div>
</section>

<section class="px-6 pt-16 lg:px-20 lg:pt-24" aria-labelledby="recommended-title">
    <div class="mx-auto max-w-content">
        <div class="flex items-center justify-between gap-6">
            <h2 id="recommended-title" class="text-h2">เมนูแนะนำ</h2>
            <a href="/menu" class="btn btn-text link">ดูเมนูทั้งหมด<?= icon('arrow-right') ?></a>
        </div>
        <ul class="mt-8 grid grid-cols-2 gap-x-4 gap-y-10 md:gap-x-6 lg:grid-cols-4">
            <?php foreach ($recommended as $item) view('partials/food-card', ['item' => $item, 'sizes' => '(min-width: 90rem) 302px, (min-width: 64rem) 22vw, 45vw']) ?>
        </ul>
    </div>
</section>

<?php if ($feature): ?>
<section class="px-6 pt-16 lg:px-20 lg:pt-24" aria-labelledby="popular-title">
    <div class="mx-auto max-w-content">
        <h2 id="popular-title" class="text-h2">เมนูยอดนิยม</h2>
        <div class="mt-8 grid gap-x-16 gap-y-12 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
            <article class="group">
                <?php view('partials/food-photo', ['item' => $feature, 'sizes' => '(min-width: 90rem) 507px, (min-width: 64rem) 36vw, 90vw']) ?>
                <h3 class="mt-6 text-h3 font-semibold"><?= e($feature['name_th']) ?></h3>
                <p class="mt-1 text-text-secondary-strong"><?= e($feature['description_th']) ?></p>
                <div class="mt-3 flex min-h-12 items-center justify-between gap-6">
                    <p><?= e(baht($feature['price'])) ?></p>
                    <?php if ($feature['is_available']) view('partials/add-button', ['item' => $feature, 'large' => true]) ?>
                </div>
            </article>
            <ul class="flex flex-col border-t border-border-default">
                <?php foreach ($popular as $item) view('partials/food-row', ['item' => $item]) ?>
            </ul>
        </div>
    </div>
</section>
<?php endif ?>

<?php
$shop = restaurant();
$facts = [
    'พื้นที่จัดส่ง' => "ภายใน {$shop['delivery_radius_km']} กม. จากร้าน",
    'ค่าจัดส่ง' => baht($shop['delivery_fee']) . ' ทุกออเดอร์',
    'เวลารับออเดอร์' => "ทุกวัน {$shop['opens']}–{$shop['closes']} น.",
    'วิธีชำระเงิน' => 'พร้อมเพย์ หรือเงินสดปลายทาง',
];
?>
<section class="px-6 pt-16 lg:px-20 lg:pt-24" aria-labelledby="delivery-title">
    <div class="mx-auto grid max-w-content gap-x-16 gap-y-6 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
        <div>
            <h2 id="delivery-title" class="text-h2">การจัดส่งและชำระเงิน</h2>
            <?php if ($shop['is_sample']): ?><p class="mt-2 text-small text-text-secondary-strong">ข้อมูลตัวอย่าง</p><?php endif ?>
        </div>
        <dl class="border-t border-border-default">
            <?php foreach ($facts as $label => $value): ?>
                <div class="flex justify-between gap-6 border-b border-border-default py-4 md:justify-start"><dt class="shrink-0 text-text-secondary-strong md:w-48"><?= e($label) ?></dt><dd class="text-right md:text-left"><?= e($value) ?></dd></div>
            <?php endforeach ?>
        </dl>
    </div>
</section>

<section class="px-6 py-20 lg:px-20 lg:py-28" aria-labelledby="brand-title">
    <div class="mx-auto grid max-w-content gap-x-16 gap-y-6 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
        <h2 id="brand-title" class="text-h2">มื้อเรียบง่าย<br>ที่ได้ลิ้มรสอย่างเต็มที่</h2>
        <p class="max-w-130 text-text-secondary-strong lg:pt-2">Marchkichi อยากให้มื้ออาหารญี่ปุ่นที่บ้านเป็นช่วงเวลาที่คุณได้พัก เราจึงจัดทุกจานอย่างเรียบง่าย เพื่อให้รสชาติของวัตถุดิบโดดเด่น</p>
    </div>
</section>
