<?php
/**
 * Home V2 - Dribbble-Inspired Sky-Blue Glassmorphic Hero Banner
 */

$hero = $hero ?? require BACKEND_PATH . '/data/home2-hero.php';
$features = $hero['features'] ?? [];
?>
<section class="relative overflow-hidden bg-gradient-to-br from-[#6eb2f7] via-[#94c9fc] to-[#d4ebff]">
    <!-- Soft Atmospheric Radial Glows -->
    <div class="pointer-events-none absolute -top-24 left-1/3 w-[520px] h-[520px] rounded-full bg-white/30 blur-3xl"></div>
    <div class="pointer-events-none absolute bottom-0 right-1/4 w-[420px] h-[420px] rounded-full bg-sky-200/50 blur-3xl"></div>

    <div class="relative w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 pt-20 sm:pt-24 pb-16 sm:pb-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-center min-h-[520px]">
            <!-- Left Column: Headline, Subtitle & Glass CTA Buttons (on mobile, buttons order below 3D model) -->
            <div class="contents lg:flex lg:flex-col lg:justify-center lg:col-span-4 z-10 lg:space-y-5">
                <div class="order-1 lg:order-none space-y-4">
                    <h1 class="text-3xl sm:text-4xl xl:text-[44px] font-semibold text-white leading-[1.12] tracking-tight drop-shadow-sm">
                        <?= e($hero['heading']) ?>
                    </h1>

                    <p class="text-sm sm:text-base text-white/90 leading-relaxed max-w-sm">
                        <?= e($hero['subheading']) ?>
                    </p>
                </div>

                <div class="order-3 lg:order-none flex flex-wrap items-center gap-3 pt-2 z-10">
                    <a
                        href="<?= e($hero['primaryCta']['href']) ?>"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-white text-slate-900 text-xs font-bold uppercase tracking-wider shadow-sm hover:bg-slate-100 transition-colors"
                    >
                        <span><?= e($hero['primaryCta']['label']) ?></span>
                        <span aria-hidden="true">↗</span>
                    </a>

                    <a
                        href="<?= e($hero['secondaryCta']['href']) ?>"
                        class="inline-flex items-center px-5 py-2.5 rounded-md bg-white/20 backdrop-blur-md border border-white/35 text-white text-xs font-bold uppercase tracking-wider hover:bg-white/30 transition-colors"
                    >
                        <?= e($hero['secondaryCta']['label']) ?>
                    </a>
                </div>
            </div>

            <!-- Center Column: 3D Glassmorphic Visual Centerpiece -->
            <div class="order-2 lg:order-none lg:col-span-5 flex items-center justify-center z-10 my-4 lg:my-0 lg:-translate-x-8">
                <div class="relative w-full max-w-[720px] scale-[1.3] lg:scale-[1.45] flex items-center justify-center">
                    <img
                        src="<?= e($hero['centerImage']) ?>"
                        alt="3D Glassmorphic Digital Innovation"
                        class="w-full h-auto block pointer-events-none select-none"
                        style="animation: floatHero2 6s ease-in-out infinite; -webkit-mask-image: radial-gradient(ellipse closest-side, rgba(0,0,0,1) 46%, rgba(0,0,0,0) 76%); mask-image: radial-gradient(ellipse closest-side, rgba(0,0,0,1) 46%, rgba(0,0,0,0) 76%);"
                    >
                </div>
            </div>

            <!-- Right Column: Vertical Strips on Mobile, Vertical Accordion on Desktop -->
            <div
                id="home2-vertical-accordion"
                class="order-4 lg:order-none lg:col-span-3 z-10 flex flex-row lg:flex-col gap-2 lg:gap-2.5 h-[360px] lg:h-[460px]"
            >
                <?php foreach ($features as $index => $feature): ?>
                    <?php renderComponent('home2/feature-card', [
                        'feature' => $feature,
                        'index' => $index,
                        'isActive' => ($index === 0),
                    ]); ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<style>
    @keyframes floatHero2 {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
</style>

<script>
    (function () {
        const container = document.getElementById('home2-vertical-accordion');
        if (!container) return;

        const cards = Array.from(container.querySelectorAll('[data-v2-feature]'));

        function setActiveCard(targetCard) {
            cards.forEach((card) => {
                const isTarget = card === targetCard;
                card.dataset.active = isTarget ? 'true' : 'false';
                card.setAttribute('aria-expanded', isTarget ? 'true' : 'false');

                const expanded = card.querySelector('[data-v2-expanded]');
                const collapsed = card.querySelector('[data-v2-collapsed]');
                const pivotTitle = card.querySelector('[data-v2-pivot-title]');
                const overlay = card.querySelector('[data-v2-overlay]');
                const collapsedOverlay = card.querySelector('[data-v2-collapsed-overlay]');

                if (isTarget) {
                    card.classList.remove('flex-[0_0_58px]', 'lg:flex-[0_0_72px]');
                    card.classList.add('flex-[1_1_0px]');

                    pivotTitle?.classList.remove('-rotate-90');
                    pivotTitle?.classList.add('rotate-0');

                    expanded?.classList.remove('opacity-0', 'pointer-events-none');
                    expanded?.classList.add('opacity-100', 'pointer-events-auto', 'delay-150');

                    collapsed?.classList.add('opacity-0', 'pointer-events-none');
                    collapsed?.classList.remove('opacity-100', 'pointer-events-auto', 'delay-150');

                    overlay?.classList.remove('opacity-0', 'pointer-events-none');
                    overlay?.classList.add('opacity-100');

                    collapsedOverlay?.classList.add('opacity-0', 'pointer-events-none');
                    collapsedOverlay?.classList.remove('opacity-95');
                } else {
                    card.classList.remove('flex-[1_1_0px]');
                    card.classList.add('flex-[0_0_58px]', 'lg:flex-[0_0_72px]');

                    pivotTitle?.classList.remove('rotate-0');
                    pivotTitle?.classList.add('-rotate-90');

                    expanded?.classList.add('opacity-0', 'pointer-events-none');
                    expanded?.classList.remove('opacity-100', 'pointer-events-auto', 'delay-150');

                    collapsed?.classList.remove('opacity-0', 'pointer-events-none');
                    collapsed?.classList.add('opacity-100', 'pointer-events-auto', 'delay-150');

                    overlay?.classList.add('opacity-0', 'pointer-events-none');
                    overlay?.classList.remove('opacity-100');

                    collapsedOverlay?.classList.remove('opacity-0', 'pointer-events-none');
                    collapsedOverlay?.classList.add('opacity-95');
                }
            });
        }

        cards.forEach((card) => {
            card.addEventListener('click', () => {
                if (card.dataset.active !== 'true') {
                    setActiveCard(card);
                }
            });

            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    if (card.dataset.active !== 'true') {
                        setActiveCard(card);
                    }
                }
            });
        });
    })();
</script>
