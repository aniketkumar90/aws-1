<?php
/**
 * Reusable Service Grid Card Component
 *
 * Expected variable:
 * @var array $item
 */
?>
<a
    href="<?= e($item['href']) ?>"
    class="group relative overflow-hidden rounded-2xl bg-gradient-to-br <?= e($item['cardBg']) ?> p-6 sm:p-7 min-h-[280px] flex flex-col justify-between border border-white/10 shadow-md hover:shadow-2xl transition-all duration-500"
>
    <!-- Default Decorative Ambient Glow & Geometric Circles -->
    <div class="pointer-events-none absolute -right-10 -bottom-10 w-44 h-44 rounded-full blur-2xl transition-all duration-500 group-hover:opacity-30 <?= e($item['glow']) ?>"></div>
    <div class="pointer-events-none absolute -left-8 -bottom-12 w-48 h-48 rounded-full bg-white/5 border border-white/10 transition-opacity duration-500 group-hover:opacity-20"></div>
    <div class="pointer-events-none absolute right-6 top-16 w-32 h-32 rounded-full bg-white/5 border border-white/10 transition-opacity duration-500 group-hover:opacity-20"></div>

    <!-- Hover Deep Gradient Overlay -->
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-rose-950/90 via-slate-950/85 to-cyan-950/90 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

    <!-- Top Content: Number Badge, Title & Hover-Reveal Description -->
    <div class="relative z-10">
        <div class="flex items-center justify-between mb-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold tracking-wider border <?= e($item['accent']) ?>">
                <?= e($item['number']) ?>
            </span>
        </div>

        <h3 class="text-xl sm:text-2xl font-bold text-white leading-snug mb-3">
            <?= e($item['title']) ?>
        </h3>

        <p class="text-xs sm:text-sm text-white/85 leading-relaxed opacity-10 translate-y-1 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
            <?= e($item['description']) ?>
        </p>
    </div>

    <!-- Bottom Hover-Reveal "Learn More" Pill Button -->
    <div class="relative z-10 pt-5 opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
        <span class="inline-flex items-center justify-center px-6 py-2.5 rounded-full text-xs font-semibold tracking-wide text-white bg-gradient-to-r from-red-600 to-amber-500 shadow-md">
            Learn More
        </span>
    </div>
</a>
