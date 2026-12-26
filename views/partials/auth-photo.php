<div class="relative hidden lg:block">
    <div class="sticky top-0 h-dvh">
        <?php // The photo is twice as wide as it is tall and fills the screen height, so it is drawn 200vh wide and cropped. ?>
        <img src="<?= e(asset('images/login.webp')) ?>" srcset="<?= e(srcset('login.webp', 2560, LOGIN_WIDTHS)) ?>" sizes="max(50vw, 200vh)" alt="ปลาแซลมอนย่างและข้าวสวยบนโต๊ะสีขาว วางคู่กับตะเกียบ" width="2560" height="1280" loading="lazy" class="absolute inset-0 size-full object-cover object-[75%_50%]">
    </div>
</div>
