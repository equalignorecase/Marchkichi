<?php /** @var array $categories @var array $recommended @var array $popular */ $feature = array_shift($popular) ?>
<section class="grid lg:grid-cols-[calc(max(5rem,50%-40rem)+32.5rem)_minmax(0,1fr)] lg:gap-6">
    <div class="flex flex-col items-start justify-end px-6 py-16 lg:pr-0 lg:pl-[max(5rem,calc(50vw-40rem))]">
        <p class="text-brand-primary">อาหารญี่ปุ่น ในแบบที่คุณชอบ</p>
        <h1 class="mt-6 text-h1 font-semibold lg:text-display">รสชาติญี่ปุ่น<br>ที่คุณคิดถึง</h1>
        <p class="mt-6 max-w-108 text-body-lg text-text-secondary-strong">สัมผัสความอร่อยจากอาหารญี่ปุ่นที่ปรุงอย่างพิถีพิถัน พร้อมส่งตรงถึงหน้าบ้านคุณ</p>
        <a href="/menu" class="btn btn-primary mt-10">เลือกเมนูอาหาร</a>
    </div>
    <img src="<?= e(asset('images/hero.webp')) ?>" alt="ชุดเบนโตะญี่ปุ่นในกล่องไม้ จัดคู่กับถ้วยซุปสีแดงและกาน้ำชา" width="1720" height="1320" fetchpriority="high" class="h-80 w-full object-cover lg:h-155">
</section>

<section class="px-6 py-24 lg:px-20" aria-labelledby="categories-title">
    <div class="mx-auto max-w-content">
        <h2 id="categories-title" class="text-h2 font-semibold">เลือกตามหมวดหมู่</h2>
        <ul class="mt-8 grid grid-cols-3 gap-4 md:grid-cols-5 lg:grid-cols-10">
            <?php foreach ([['slug' => null, 'name_th' => 'ทั้งหมด', 'image' => 'cat-all.webp'], ...$categories] as $category): ?>
                <li>
                    <a href="<?= e(menu_url(['category' => $category['slug']])) ?>" class="block transition-colors hover:text-brand-primary">
                        <img src="<?= e(asset('images/' . $category['image'])) ?>" alt="" width="480" height="480" loading="lazy" class="aspect-square w-full rounded-small object-cover">
                        <span class="mt-2 block"><?= e($category['name_th']) ?></span>
                    </a>
                </li>
            <?php endforeach ?>
        </ul>
    </div>
</section>

<section class="px-6 pb-24 lg:px-20" aria-labelledby="recommended-title">
    <div class="mx-auto max-w-content">
        <div class="flex items-center justify-between gap-6">
            <h2 id="recommended-title" class="text-h2 font-semibold">เมนูแนะนำ</h2>
            <a href="/menu" class="btn btn-text">ดูเมนูทั้งหมด<?= icon('arrow-right') ?></a>
        </div>
        <ul class="mt-8 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($recommended as $item) view('partials/food-card', ['item' => $item]) ?>
        </ul>
    </div>
</section>

<?php if ($feature): ?>
<section class="px-6 pb-24 lg:px-20" aria-labelledby="popular-title">
    <div class="mx-auto max-w-content">
        <h2 id="popular-title" class="text-h2 font-semibold">เมนูยอดนิยม</h2>
        <div class="mt-8 grid gap-16 lg:grid-cols-[minmax(0,157fr)_minmax(0,147fr)]">
            <article>
                <img src="<?= e(asset('images/' . $feature['image'])) ?>" alt="<?= e($feature['name_th']) ?>" width="960" height="720" loading="lazy" class="aspect-4/3 w-full rounded-small object-cover">
                <div class="mt-6 flex items-end justify-between gap-6">
                    <div>
                        <h3 class="text-h3 font-semibold"><?= e($feature['name_th']) ?></h3>
                        <p class="mt-1 text-text-secondary-strong"><?= e($feature['description_th']) ?></p>
                        <p class="mt-1 text-h3 font-semibold"><?= e(baht($feature['price'])) ?></p>
                    </div>
                    <?php view('partials/add-button', ['item' => $feature, 'large' => true]) ?>
                </div>
            </article>
            <ul class="border-t border-border-default">
                <?php foreach ($popular as $item) view('partials/food-row', ['item' => $item]) ?>
            </ul>
        </div>
    </div>
</section>
<?php endif ?>

<section class="grid items-center gap-12 pb-24 lg:grid-cols-[minmax(0,1fr)_calc(30rem+max(5rem,50%-40rem))] lg:gap-24" aria-labelledby="brand-title">
    <img src="<?= e(asset('images/brand.webp')) ?>" alt="ถ้วยชาเขียวและกาน้ำชาเซรามิกบนโต๊ะไม้" width="1480" height="1200" loading="lazy" class="h-80 w-full object-cover lg:h-140">
    <div class="px-6 lg:max-w-120 lg:px-0">
        <h2 id="brand-title" class="text-h2 font-semibold">มื้อเรียบง่าย<br>ที่ได้ลิ้มรสอย่างเต็มที่</h2>
        <p class="mt-6 text-text-secondary-strong">Marchkichi อยากให้มื้ออาหารญี่ปุ่นที่บ้านเป็นช่วงเวลาที่คุณได้พัก เราจึงจัดทุกจานอย่างเรียบง่าย เพื่อให้รสชาติของวัตถุดิบโดดเด่น</p>
        <a href="/menu" class="btn btn-outline mt-6">ดูเมนูทั้งหมด</a>
    </div>
</section>
