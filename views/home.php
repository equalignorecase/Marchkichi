<?php /** @var array $categories @var array $recommended @var array $popular */ $feature = array_shift($popular) ?>
<?php // The backdrop of hero.webp is painted in bg-subtle, so the photo has no visible edge. Change both together. ?>
<section class="relative overflow-hidden bg-bg-subtle px-6 pt-12 md:flex md:h-105 md:items-center md:pt-0 lg:h-[min(40rem,calc(100svh-5.0625rem))] lg:px-20">
    <div class="relative z-1 mx-auto w-full max-w-content">
        <h1 class="text-h1 lg:text-display xl:text-hero">รสชาติญี่ปุ่น<br>ที่คุณคิดถึง</h1>
        <p class="mt-4 text-text-secondary-strong lg:mt-5">อาหารญี่ปุ่นปรุงอย่างพิถีพิถัน<br> ส่งตรงถึงหน้าบ้านคุณ</p>
        <a href="/menu" class="btn btn-primary mt-6 lg:mt-8">เลือกเมนูอาหาร</a>
    </div>
    <img src="<?= e(asset('images/hero.webp')) ?>" srcset="<?= e(srcset('hero.webp', 1440, HERO_WIDTHS)) ?>" sizes="(min-width: 90.75rem) 900px, (min-width: 48rem) 62vw, 125vw" alt="ข้าวแกงกะหรี่ญี่ปุ่นในชามสีขาว วางบนแผ่นหินอ่อน" width="1440" height="1173" fetchpriority="high" class="-mx-11 -mt-2 w-[calc(100%+5.5rem)] max-w-none md:absolute md:top-1/2 md:right-[max(-2.5rem,calc((100%-80rem)/2-7.5rem))] md:m-0 md:w-[min(56.25rem,62vw)] md:-translate-y-[52%]">
</section>

<section class="px-6 pt-20 lg:px-20 lg:pt-32" aria-labelledby="categories-title">
    <div class="mx-auto max-w-content">
        <h2 id="categories-title" class="text-text-secondary-strong">เลือกตามหมวดหมู่</h2>
        <ul class="mt-6 grid grid-cols-2 gap-x-6 text-h3 md:grid-cols-5 lg:gap-y-3 xl:text-h2">
            <?php foreach ([['slug' => null, 'name_th' => 'ทั้งหมด'], ...$categories] as $category): ?>
                <li><a href="<?= e(menu_url(['category' => $category['slug']])) ?>" class="link inline-flex min-h-11 min-w-11 items-center whitespace-nowrap decoration-1 underline-offset-8"><?= e($category['name_th']) ?></a></li>
            <?php endforeach ?>
        </ul>
    </div>
</section>

<section class="px-6 pt-20 lg:px-20 lg:pt-32" aria-labelledby="recommended-title">
    <div class="mx-auto max-w-content">
        <div class="flex items-center justify-between gap-6">
            <h2 id="recommended-title" class="text-h2 font-semibold">เมนูแนะนำ</h2>
            <a href="/menu" class="btn btn-text link">ดูเมนูทั้งหมด<?= icon('arrow-right') ?></a>
        </div>
        <ul class="mt-8 grid grid-cols-2 gap-x-4 gap-y-10 md:gap-x-6 lg:grid-cols-4">
            <?php foreach ($recommended as $item) view('partials/food-card', ['item' => $item, 'sizes' => '(min-width: 90rem) 302px, (min-width: 64rem) 22vw, 45vw']) ?>
        </ul>
    </div>
</section>

<?php if ($feature): ?>
<section class="px-6 pt-20 lg:px-20 lg:pt-32" aria-labelledby="popular-title">
    <div class="mx-auto max-w-content">
        <h2 id="popular-title" class="text-h2 font-semibold">เมนูยอดนิยม</h2>
        <div class="mt-8 grid gap-x-16 gap-y-12 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
            <article class="group">
                <?php view('partials/food-photo', ['item' => $feature, 'sizes' => '(min-width: 90rem) 507px, (min-width: 64rem) 36vw, 90vw']) ?>
                <div class="mt-6 flex items-center justify-between gap-6">
                    <div>
                        <h3 class="text-h3 font-semibold"><?= e($feature['name_th']) ?></h3>
                        <p class="mt-1 text-text-secondary-strong"><?= e(baht($feature['price'])) ?></p>
                    </div>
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

<section class="px-6 py-20 lg:px-20 lg:py-32" aria-labelledby="brand-title">
    <div class="mx-auto grid max-w-content items-center gap-x-16 gap-y-12 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)]">
        <img src="<?= e(asset('images/brand.webp')) ?>" srcset="<?= e(srcset('brand.webp', 1500, BRAND_WIDTHS)) ?>" sizes="(min-width: 90rem) 710px, (min-width: 64rem) 50vw, 90vw" alt="ถ้วยชาเขียวและกาน้ำชาเซรามิกบนโต๊ะไม้" width="1500" height="1000" loading="lazy" class="aspect-3/2 w-full rounded-small object-cover">
        <div>
            <h2 id="brand-title" class="text-h2 font-semibold">มื้อเรียบง่าย<br>ที่ได้ลิ้มรสอย่างเต็มที่</h2>
            <p class="mt-6 text-text-secondary-strong">Marchkichi อยากให้มื้ออาหารญี่ปุ่นที่บ้านเป็นช่วงเวลาที่คุณได้พัก เราจึงจัดทุกจานอย่างเรียบง่าย เพื่อให้รสชาติของวัตถุดิบโดดเด่น</p>
            <a href="/menu" class="btn btn-outline mt-6">ดูเมนูทั้งหมด</a>
        </div>
    </div>
</section>
