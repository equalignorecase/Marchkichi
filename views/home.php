<?php /** @var array $categories @var array $recommended @var array $popular */ $feature = array_shift($popular) ?>
<section class="px-6 pt-12 lg:px-20 lg:pt-16">
    <div class="mx-auto max-w-content">
        <div class="flex flex-wrap items-end justify-between gap-x-16 gap-y-8">
            <h1 class="text-h1 font-semibold lg:text-display">รสชาติญี่ปุ่น<br>ที่คุณคิดถึง</h1>
            <div>
                <p class="text-body-lg text-text-secondary-strong">อาหารญี่ปุ่นปรุงอย่างพิถีพิถัน ส่งตรงถึงหน้าบ้านคุณ</p>
                <a href="/menu" class="btn btn-primary mt-6">เลือกเมนูอาหาร</a>
            </div>
        </div>
        <img src="<?= e(asset('images/hero.webp')) ?>" alt="สำรับอาหารญี่ปุ่นบนโต๊ะสีขาว มีปลาย่าง ไข่ม้วน ข้าวสวย และเครื่องเคียง" width="2560" height="1280" fetchpriority="high" class="mt-12 aspect-3/2 w-full rounded-small object-cover md:aspect-2/1">
    </div>
</section>

<section class="px-6 pt-32 lg:px-20" aria-labelledby="categories-title">
    <div class="mx-auto max-w-content">
        <h2 id="categories-title" class="text-text-secondary-strong">เลือกตามหมวดหมู่</h2>
        <ul class="mt-6 grid grid-cols-2 gap-x-6 gap-y-4 text-h3 md:grid-cols-5 md:text-h4 lg:gap-y-6 lg:text-h3 xl:text-h2">
            <?php foreach ([['slug' => null, 'name_th' => 'ทั้งหมด'], ...$categories] as $category): ?>
                <li><a href="<?= e(menu_url(['category' => $category['slug']])) ?>" class="link whitespace-nowrap decoration-1 underline-offset-8"><?= e($category['name_th']) ?></a></li>
            <?php endforeach ?>
        </ul>
    </div>
</section>

<section class="px-6 pt-32 lg:px-20" aria-labelledby="recommended-title">
    <div class="mx-auto max-w-content">
        <div class="flex items-center justify-between gap-6">
            <h2 id="recommended-title" class="text-h2 font-semibold">เมนูแนะนำ</h2>
            <a href="/menu" class="btn btn-text link">ดูเมนูทั้งหมด<?= icon('arrow-right') ?></a>
        </div>
        <ul class="mt-8 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($recommended as $item) view('partials/food-card', ['item' => $item]) ?>
        </ul>
    </div>
</section>

<?php if ($feature): ?>
<section class="px-6 pt-32 lg:px-20" aria-labelledby="popular-title">
    <div class="mx-auto max-w-content">
        <h2 id="popular-title" class="text-h2 font-semibold">เมนูยอดนิยม</h2>
        <div class="mt-8 grid gap-x-16 gap-y-12 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
            <article class="group">
                <?php view('partials/food-photo', ['item' => $feature]) ?>
                <div class="mt-6 flex items-center justify-between gap-6">
                    <div>
                        <h3 class="text-h3 font-semibold"><?= e($feature['name_th']) ?></h3>
                        <p class="mt-1 text-body-lg text-text-secondary-strong"><?= e(baht($feature['price'])) ?></p>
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

<section class="px-6 py-32 lg:px-20" aria-labelledby="brand-title">
    <div class="mx-auto grid max-w-content items-center gap-x-16 gap-y-12 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)]">
        <img src="<?= e(asset('images/brand.webp')) ?>" alt="ถ้วยชาเขียวและกาน้ำชาเซรามิกบนโต๊ะไม้" width="1500" height="1000" loading="lazy" class="aspect-3/2 w-full rounded-small object-cover">
        <div>
            <h2 id="brand-title" class="text-h2 font-semibold">มื้อเรียบง่าย<br>ที่ได้ลิ้มรสอย่างเต็มที่</h2>
            <p class="mt-6 text-text-secondary-strong">Marchkichi อยากให้มื้ออาหารญี่ปุ่นที่บ้านเป็นช่วงเวลาที่คุณได้พัก เราจึงจัดทุกจานอย่างเรียบง่าย เพื่อให้รสชาติของวัตถุดิบโดดเด่น</p>
            <a href="/menu" class="btn btn-outline mt-6">ดูเมนูทั้งหมด</a>
        </div>
    </div>
</section>
