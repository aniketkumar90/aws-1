<?php
/**
 * Services Grid Section Component
 */

$services = $services ?? require BACKEND_PATH . '/data/services-grid.php';
$eyebrow = $eyebrow ?? 'OUR DESIGN PRINCIPLES';
$heading = $heading ?? 'Crafting Brilliance With Stunning UI UX';
?>
<section id="services" class="w-full bg-slate-950 py-16 sm:py-20">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-teal-400 mb-3">
                <?= e($eyebrow) ?>
            </p>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight">
                <?= e($heading) ?>
            </h2>
        </div>

        <!-- 4x2 Responsive Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 max-w-6xl mx-auto">
            <?php foreach ($services as $item): ?>
                <?php renderComponent('services/card', ['item' => $item]); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
