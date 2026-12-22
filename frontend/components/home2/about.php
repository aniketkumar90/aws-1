<?php
/**
 * Home V2 - About Us ("What We Do") Section Component
 */

$about = !empty($about) ? $about : require BACKEND_PATH . '/data/home2-about.php';
$pillars = $about['pillars'] ?? [];

$renderPillarIcon = static function (string $icon): string {
    switch ($icon) {
        case 'code':
            return '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>';
        case 'chart':
            return '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>';
        case 'users':
            return '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>';
        case 'brush':
        default:
            return '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>';
    }
};
?>
<section id="about" class="w-full bg-gradient-to-b from-white to-slate-50/60 py-10 sm:py-14 border-t border-slate-100">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <!-- Left Content: What We Do -->
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold tracking-tight text-slate-900 leading-[1.12]">
                        <?= e($about['headingPrefix']) ?>
                        <span class="block text-blue-600">
                            <?= e($about['headingHighlight']) ?>
                        </span>
                    </h2>
                    <!-- Subtle Blue Brush Underline -->
                    <svg class="w-56 h-3 mt-1.5 text-blue-500" viewBox="0 0 220 12" fill="none" aria-hidden="true">
                        <path d="M2 8.5C58 3.5 148 2.5 218 7.5" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                    </svg>
                </div>

                <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                    <?= e($about['description']) ?>
                </p>

                <!-- 2x2 Capability Cards with Soft Blue Icon Circles -->
                <?php if (!empty($pillars)): ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                        <?php foreach ($pillars as $pillar): ?>
                            <div class="rounded-2xl bg-white border border-slate-200/80 p-4 shadow-sm hover:shadow-md hover:border-blue-200 transition-all flex items-start gap-3.5">
                                <span class="w-11 h-11 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <?= $renderPillarIcon($pillar['icon'] ?? 'code') ?>
                                </span>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-slate-900 leading-snug mb-1">
                                        <?= e($pillar['title']) ?>
                                    </h3>
                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        <?= e($pillar['text']) ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="pt-2">
                    <a
                        href="<?= e($about['ctaUrl']) ?>"
                        class="group inline-flex items-center gap-3 pl-5 pr-2 py-2 rounded-full bg-blue-600 text-white text-xs sm:text-sm font-semibold shadow-md shadow-blue-600/20 hover:bg-blue-700 transition-colors"
                    >
                        <span><?= e($about['ctaText']) ?></span>
                        <span class="w-7 h-7 rounded-full bg-white text-blue-600 flex items-center justify-center group-hover:translate-x-0.5 transition-transform">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 12h14m-6-6l6 6-6 6" />
                            </svg>
                        </span>
                    </a>
                </div>
            </div>

            <!-- Right Visual Card -->
            <div class="lg:col-span-6">
                <div class="relative rounded-2xl overflow-hidden shadow-lg border border-slate-200/80 bg-slate-900">
                    <img
                        src="<?= e($about['image']) ?>"
                        alt="Addymize Web Solutions Team"
                        class="w-full h-[360px] sm:h-[460px] object-cover opacity-90"
                        loading="lazy"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>

                    <!-- Bottom Caption -->
                    <div class="absolute bottom-5 left-5 right-5 sm:right-auto sm:max-w-sm rounded-xl bg-white/95 backdrop-blur-md p-4 sm:p-5 text-slate-900 shadow-lg">
                        <p class="text-xs font-bold uppercase tracking-wider text-blue-600 mb-1">
                            <?= e($about['badgeTitle']) ?>
                        </p>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            <?= e($about['badgeText']) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
