<?php
/**
 * Services Page - Hero Banner Component
 *
 * @var array $hero
 */
$hero = $hero ?? [];
?>
<section class="relative overflow-hidden bg-gradient-to-br from-[#6eb2f7] via-[#94c9fc] to-[#d4ebff] pt-28 pb-16 sm:pb-24">
    <div class="pointer-events-none absolute -top-24 left-1/3 w-[480px] h-[480px] rounded-full bg-white/30 blur-3xl"></div>

    <div class="relative z-10 w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 text-center">
        <div class="max-w-3xl mx-auto space-y-5">
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight leading-tight drop-shadow-sm">
                <?= e($hero['heading'] ?? 'Digital Services Built to Grow Your Business') ?>
            </h1>
            <p class="text-sm sm:text-base text-white/95 leading-relaxed max-w-2xl mx-auto">
                <?= e($hero['subheading'] ?? '') ?>
            </p>
            <div class="pt-2">
                <a
                    href="<?= e($hero['ctaUrl'] ?? '#get-a-quote') ?>"
                    class="group inline-flex items-center gap-3 pl-6 pr-2 py-2 rounded-full bg-white text-slate-900 text-xs sm:text-sm font-bold uppercase tracking-wider shadow-md hover:bg-slate-50 transition-all duration-300"
                >
                    <span><?= e($hero['ctaText'] ?? 'Get a Free Quote') ?></span>
                    <span class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center group-hover:translate-x-0.5 transition-transform">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 12h14m-6-6l6 6-6 6" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>
