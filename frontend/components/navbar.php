<?php
$activePage = $activePage ?? 'home';
$isBannerBg = ($activePage === 'home2');

$navItems = [
    'home' => [
        'label' => 'Home',
        'href' => url('?page=home'),
    ],
    'home2' => [
        'label' => 'Home V2',
        'href' => url('?page=home2'),
    ],
    'services' => [
        'label' => 'Services',
        'href' => '#services',
        'children' => [
            ['label' => 'Web Design Services', 'href' => '#web-design'],
            ['label' => 'Web Development Services', 'href' => '#web-development'],
            ['label' => 'Digital Marketing Services', 'href' => '#digital-marketing'],
        ],
    ],
    'product' => [
        'label' => 'Products',
        'href' => '#products',
        'children' => [
            ['label' => 'CRM Solutions', 'href' => '#crm-solutions'],
            ['label' => 'E-Commerce Suite', 'href' => '#ecommerce-suite'],
            ['label' => 'Custom SaaS Tools', 'href' => '#saas-tools'],
        ],
    ],
];
?>
<header id="main-navbar" data-banner-bg="<?= $isBannerBg ? 'true' : 'false' ?>" class="fixed top-0 left-0 right-0 z-50 bg-transparent transition-all duration-300">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Left: Brand Logo (Addymize) -->
            <a href="<?= e(url('?page=home')) ?>" class="flex items-center gap-2.5 group shrink-0">
                <span class="flex items-center gap-0.5" aria-hidden="true">
                    <span data-brand-soft class="w-1.5 h-3.5 rounded-full transition-colors <?= $isBannerBg ? 'bg-white/80' : 'bg-slate-900/70' ?>"></span>
                    <span data-brand-solid class="w-3.5 h-3.5 rounded-full transition-colors <?= $isBannerBg ? 'bg-white' : 'bg-slate-900' ?>"></span>
                    <span data-brand-soft class="w-1.5 h-3.5 rounded-full transition-colors <?= $isBannerBg ? 'bg-white/80' : 'bg-slate-900/70' ?>"></span>
                </span>
                <span class="flex flex-col leading-none">
                    <span data-brand-title class="text-base sm:text-lg font-bold tracking-tight transition-colors <?= $isBannerBg ? 'text-white' : 'text-slate-900' ?>">
                        Addymize
                    </span>
                    <span data-brand-sub class="text-[9px] font-medium tracking-[0.14em] uppercase mt-0.5 transition-colors <?= $isBannerBg ? 'text-white/80' : 'text-slate-500' ?>">
                        Web Solutions
                    </span>
                </span>
            </a>

            <!-- Center: Dark Charcoal Pill Navigation -->
            <nav class="hidden md:flex items-center gap-1 bg-neutral-800/90 border border-white/5 rounded-full px-2 py-1.5">
                <?php foreach ($navItems as $key => $item): ?>
                    <?php
                    $isActive = $activePage === $key;
                    $hasChildren = !empty($item['children']);
                    ?>
                    <?php if ($hasChildren): ?>
                        <div class="relative group">
                            <a
                                href="<?= e($item['href']) ?>"
                                class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-medium tracking-wide transition-colors <?= $isActive ? 'bg-white/15 text-white' : 'text-neutral-200 hover:text-white hover:bg-white/10' ?>"
                            >
                                <span><?= e($item['label']) ?></span>
                                <svg class="w-3 h-3 text-neutral-400 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </a>

                            <!-- Dropdown Menu -->
                            <div class="absolute left-0 top-full pt-3 w-56 opacity-0 invisible translate-y-1 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200 z-50">
                                <div class="bg-neutral-900 rounded-2xl shadow-2xl border border-white/10 py-2 overflow-hidden">
                                    <?php foreach ($item['children'] as $child): ?>
                                        <a
                                            href="<?= e($child['href']) ?>"
                                            class="block px-4 py-2 text-xs font-medium text-neutral-300 hover:bg-white/10 hover:text-[#e2ff3d] transition-colors"
                                        >
                                            <?= e($child['label']) ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a
                            href="<?= e($item['href']) ?>"
                            class="px-4 py-1.5 rounded-full text-xs font-medium tracking-wide transition-colors <?= $isActive ? 'bg-white/15 text-white' : 'text-neutral-200 hover:text-white hover:bg-white/10' ?>"
                        >
                            <?= e($item['label']) ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>

            <!-- Right: Neon-Lime Pill CTA with Black Circle Arrow -->
            <div class="hidden md:flex items-center">
                <a
                    href="#get-a-quote"
                    class="group inline-flex items-center gap-3 pl-5 pr-1.5 py-1.5 rounded-full bg-[#e2ff3d] text-black text-xs font-semibold tracking-wide hover:bg-[#d8f52e] transition-colors"
                >
                    <span>Contact</span>
                    <span class="w-7 h-7 rounded-full bg-black text-white flex items-center justify-center group-hover:translate-x-0.5 transition-transform">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6" />
                        </svg>
                    </span>
                </a>
            </div>

            <!-- Mobile Single-Line Unified Pill: Services, Product + Yellow Contact Inside Same Pill -->
            <nav class="relative md:hidden inline-flex items-center gap-0 bg-neutral-800/90 border border-white/5 rounded-full p-0.5">
                <?php foreach (['services', 'product'] as $key): ?>
                    <?php $item = $navItems[$key]; ?>
                    <div>
                        <button
                            type="button"
                            data-mobile-pill-toggle="<?= e($key) ?>"
                            class="inline-flex items-center gap-0.5 px-2 py-1 rounded-full text-[11px] font-medium text-neutral-200 hover:text-white hover:bg-white/10 transition-colors"
                        >
                            <span><?= e($item['label']) ?></span>
                            <svg class="w-2.5 h-2.5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div
                            data-mobile-pill-menu="<?= e($key) ?>"
                            class="hidden absolute left-0 right-0 top-full mt-2 w-full bg-neutral-900/95 backdrop-blur-md rounded-2xl shadow-2xl border border-white/10 py-1.5 z-50"
                        >
                            <?php foreach ($item['children'] as $child): ?>
                                <a
                                    href="<?= e($child['href']) ?>"
                                    class="block px-4 py-2 text-[11px] font-medium text-neutral-300 hover:bg-white/10 hover:text-[#e2ff3d] transition-colors"
                                >
                                    <?= e($child['label']) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <a
                    href="#get-a-quote"
                    class="inline-flex items-center gap-1 pl-2.5 pr-1 py-1 ml-0.5 rounded-full bg-[#e2ff3d] text-black text-[11px] font-semibold tracking-wide shrink-0"
                >
                    <span>Contact</span>
                    <span class="w-5 h-5 rounded-full bg-black text-white flex items-center justify-center">
                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6" />
                        </svg>
                    </span>
                </a>
            </nav>
        </div>
    </div>
</header>

<script>
    (function () {
        const navbar = document.getElementById('main-navbar');
        const isBannerBg = navbar?.dataset.bannerBg === 'true';
        const brandSoft = document.querySelectorAll('[data-brand-soft]');
        const brandSolid = document.querySelector('[data-brand-solid]');
        const brandTitle = document.querySelector('[data-brand-title]');
        const brandSub = document.querySelector('[data-brand-sub]');

        function updateNavbarOnScroll() {
            if (!navbar) return;
            const scrolled = window.scrollY > 20;

            if (scrolled) {
                navbar.classList.remove('bg-transparent');
                navbar.classList.add('bg-white/95', 'backdrop-blur-md', 'shadow-sm', 'border-b', 'border-slate-200/70');

                if (isBannerBg) {
                    brandSoft.forEach((el) => {
                        el.classList.remove('bg-white/80');
                        el.classList.add('bg-slate-900/70');
                    });
                    brandSolid?.classList.remove('bg-white');
                    brandSolid?.classList.add('bg-slate-900');
                    brandTitle?.classList.remove('text-white');
                    brandTitle?.classList.add('text-slate-900');
                    brandSub?.classList.remove('text-white/80');
                    brandSub?.classList.add('text-slate-500');
                }
            } else {
                navbar.classList.add('bg-transparent');
                navbar.classList.remove('bg-white/95', 'backdrop-blur-md', 'shadow-sm', 'border-b', 'border-slate-200/70');

                if (isBannerBg) {
                    brandSoft.forEach((el) => {
                        el.classList.add('bg-white/80');
                        el.classList.remove('bg-slate-900/70');
                    });
                    brandSolid?.classList.add('bg-white');
                    brandSolid?.classList.remove('bg-slate-900');
                    brandTitle?.classList.add('text-white');
                    brandTitle?.classList.remove('text-slate-900');
                    brandSub?.classList.add('text-white/80');
                    brandSub?.classList.remove('text-slate-500');
                }
            }
        }

        window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
        updateNavbarOnScroll();

        const toggles = document.querySelectorAll('[data-mobile-pill-toggle]');
        const menus = document.querySelectorAll('[data-mobile-pill-menu]');

        toggles.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const targetKey = btn.getAttribute('data-mobile-pill-toggle');
                menus.forEach((menu) => {
                    if (menu.getAttribute('data-mobile-pill-menu') === targetKey) {
                        menu.classList.toggle('hidden');
                    } else {
                        menu.classList.add('hidden');
                    }
                });
            });
        });

        document.addEventListener('click', () => {
            menus.forEach((menu) => menu.classList.add('hidden'));
        });
    })();
</script>
