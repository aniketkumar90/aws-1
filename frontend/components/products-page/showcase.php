<?php
/**
 * Products Page - Alternating CRM & HRMS Showcase Component
 *
 * @var array $products
 */
$products = $products ?? [];
?>
<section class="relative z-20 -mt-8 sm:-mt-12 w-full bg-white rounded-t-[28px] sm:rounded-t-[40px] shadow-[0_-12px_36px_-8px_rgba(15,23,42,0.10)] pt-10 sm:pt-14 pb-10 sm:pb-14">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 space-y-12 sm:space-y-14">
        <?php foreach ($products as $idx => $product): ?>
            <?php
            $reverse = ($idx % 2 === 1);
            $modules = $product['modules'] ?? [];
            ?>
            <div id="<?= e($product['id'] ?? '') ?>" class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <!-- Image Column -->
                <div class="lg:col-span-6 <?= $reverse ? 'lg:order-2' : '' ?>">
                    <div class="relative rounded-3xl overflow-hidden bg-slate-900 border border-slate-200/80 shadow-xl">
                        <img
                            src="<?= e($product['image']) ?>"
                            alt="<?= e($product['title']) ?>"
                            class="w-full h-[300px] sm:h-[400px] object-cover"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/50 via-transparent to-transparent"></div>
                    </div>
                </div>

                <!-- Details & 2x2 Modules Column -->
                <div class="lg:col-span-6 <?= $reverse ? 'lg:order-1' : '' ?> space-y-6">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                            <?= e($product['title']) ?>
                        </h2>
                        <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">
                            <?= e($product['description']) ?>
                        </p>
                    </div>

                    <?php if (!empty($modules)): ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                            <?php foreach ($modules as $mod): ?>
                                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4">
                                    <h3 class="text-sm font-bold text-slate-900 mb-1">
                                        <?= e($mod['title']) ?>
                                    </h3>
                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        <?= e($mod['text']) ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="pt-2">
                        <a
                            href="#get-a-quote"
                            class="group inline-flex items-center gap-3 pl-6 pr-2 py-2 rounded-full text-xs sm:text-sm font-bold uppercase tracking-wider shadow-md transition-colors <?= e($product['btnClass'] ?? 'bg-blue-600 hover:bg-blue-700 text-white') ?>"
                        >
                            <span><?= e($product['ctaText'] ?? 'Request Demo') ?></span>
                            <span class="w-7 h-7 rounded-full bg-white text-blue-600 flex items-center justify-center group-hover:translate-x-0.5 transition-transform">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 12h14m-6-6l6 6-6 6" />
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
