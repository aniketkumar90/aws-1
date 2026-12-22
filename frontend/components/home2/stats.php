<?php
/**
 * Home V2 - Overlapping Trust Stats Strip Component
 */

$stats = !empty($stats) ? $stats : (require BACKEND_PATH . '/data/home2-services.php')['stats'] ?? [];
?>
<section class="relative z-20 -mt-8 sm:-mt-12 w-full bg-slate-50 rounded-t-[28px] sm:rounded-t-[40px] shadow-[0_-12px_36px_-8px_rgba(15,23,42,0.12)] pt-12 sm:pt-16 pb-10">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
        <?php if (!empty($stats)): ?>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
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
    </div>
</section>
