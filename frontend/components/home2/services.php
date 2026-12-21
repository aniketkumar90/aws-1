<?php
/**
 * Home V2 - Trust Stats, Our Products (3) & Our Services (3) Bento Section
 */

$servicesData = !empty($servicesData) ? $servicesData : require BACKEND_PATH . '/data/home2-services.php';
$stats = $servicesData['stats'] ?? [];
$products = $servicesData['products'] ?? [];
$services = $servicesData['services'] ?? [];
?>
<section id="services" class="relative z-20 -mt-8 sm:-mt-12 w-full bg-slate-50 rounded-t-[28px] sm:rounded-t-[40px] shadow-[0_-12px_36px_-8px_rgba(15,23,42,0.12)] pt-12 sm:pt-16 pb-14 sm:pb-20">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
        <!-- Trust Stats Strip -->
        <?php if (!empty($stats)): ?>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-14">
                <?php foreach ($stats as $stat): ?>
                    <div class="rounded-xl bg-gradient-to-b <?= e($stat['bg']) ?> px-5 py-6 text-center">
                        <p class="text-3xl sm:text-4xl font-bold tracking-tight <?= e($stat['valueColor']) ?>">
                            <?= e($stat['value']) ?>
                        </p>
                        <p class="text-xs sm:text-sm font-semibold text-slate-800 mt-1.5">
                            <?= e($stat['label']) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Row 1: Our Products (3 Cards) -->
        <div id="product" class="mb-14">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-neutral-900 text-[#e2ff3d] text-[11px] font-semibold uppercase tracking-wider mb-3">
                        Our Products
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-slate-900">
                        Ready-to-Launch Digital Products
                    </h2>
                </div>
                <p class="text-sm text-slate-600 max-w-md">
                    Scalable software products built to accelerate your business operations from day one.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?php foreach ($products as $product): ?>
                    <?php renderComponent('home2/service-card', ['service' => $product]); ?>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Row 2: Our Services (3 Cards) -->
        <div>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-neutral-900 text-[#e2ff3d] text-[11px] font-semibold uppercase tracking-wider mb-3">
                        Our Services
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-slate-900">
                        Everything You Need to Launch &amp; Scale
                    </h2>
                </div>
                <p class="text-sm text-slate-600 max-w-md">
                    Clean modular architecture, modern UI/UX, and performance-driven digital solutions tailored for your brand.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?php foreach ($services as $service): ?>
                    <?php renderComponent('home2/service-card', ['service' => $service]); ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
