<?php
/**
 * Home V2 - Trust Stats, Our Products (3) & Our Services (3) Bento Section
 */

$servicesData = !empty($servicesData) ? $servicesData : require BACKEND_PATH . '/data/home2-services.php';
$products = $servicesData['products'] ?? [];
$services = $servicesData['services'] ?? [];
$showProducts = $showProducts ?? true;
$showServices = $showServices ?? true;
?>
<section id="services" class="w-full bg-slate-50 py-10 sm:py-14">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">

        <!-- Row 1: Our Products (4 Cards) -->
        <?php if ($showProducts && !empty($products)): ?>
        <div id="product" class="<?= $showServices ? 'mb-10 sm:mb-12' : '' ?>">
            <div class="mb-9">
                <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight text-slate-900 leading-tight">
                    Our
                    <span class="bg-gradient-to-r from-sky-600 to-cyan-500 bg-clip-text text-transparent">
                        Digital Products
                    </span>
                </h2>
                <div class="mt-3 h-1 w-16 rounded-full bg-gradient-to-r from-sky-500 to-[#e2ff3d]"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?php foreach ($products as $product): ?>
                    <?php renderComponent('home2/service-card', ['service' => $product]); ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Row 2: Our Services (4 Cards) -->
        <?php if ($showServices && !empty($services)): ?>
        <div>
            <div class="mb-9">
                <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight text-slate-900 leading-tight">
                    Everything You Need to
                    <span class="bg-gradient-to-r from-rose-600 to-amber-500 bg-clip-text text-transparent">
                        Launch &amp; Scale
                    </span>
                </h2>
                <div class="mt-3 h-1 w-16 rounded-full bg-gradient-to-r from-rose-500 to-amber-400"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?php foreach ($services as $service): ?>
                    <?php renderComponent('home2/service-card', ['service' => $service]); ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
    (function () {
        const cards = Array.from(document.querySelectorAll('[data-v2-hover-card]'));
        if (!cards.length) return;

        let ticking = false;

        function updateActiveCardOnMobile() {
            ticking = false;
            if (window.innerWidth >= 1024) {
                cards.forEach((c) => c.classList.remove('is-inview'));
                return;
            }

            const viewportCenter = window.innerHeight * 0.5;
            const activeBandHalf = window.innerHeight * 0.28;

            cards.forEach((card) => {
                const rect = card.getBoundingClientRect();
                const cardCenter = rect.top + rect.height * 0.5;
                const distFromCenter = Math.abs(cardCenter - viewportCenter);

                if (distFromCenter <= activeBandHalf) {
                    card.classList.add('is-inview');
                } else {
                    card.classList.remove('is-inview');
                }
            });
        }

        function onScrollOrResize() {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(updateActiveCardOnMobile);
            }
        }

        updateActiveCardOnMobile();
        window.addEventListener('scroll', onScrollOrResize, { passive: true });
        window.addEventListener('resize', onScrollOrResize);
    })();
</script>
