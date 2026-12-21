<?php
/**
 * Home V2 - Tall Portrait Hover-Reveal Card Component
 *
 * Expected variable:
 * @var array $service
 */
$isFeatured = !empty($service['featured']);
?>
<a
    href="<?= e($service['href']) ?>"
    class="group relative overflow-hidden rounded-xl p-6 sm:p-7 min-h-[320px] flex flex-col justify-between transition-all duration-500 shadow-lg hover:shadow-2xl
           <?= $isFeatured
               ? 'bg-gradient-to-br from-orange-400 via-pink-600 to-indigo-950 text-white'
               : 'bg-gradient-to-br from-slate-900 via-sky-900 to-cyan-600 text-white' ?>"
>
    <!-- Decorative Overlapping Glowing Orb Circles -->
    <div class="pointer-events-none absolute -top-12 left-1/2 -translate-x-1/2 w-64 h-64 rounded-full bg-gradient-to-b from-white/20 to-transparent border border-white/15 transition-opacity duration-500 group-hover:opacity-20"></div>
    <div class="pointer-events-none absolute -bottom-20 left-1/2 -translate-x-1/2 w-72 h-72 rounded-full bg-gradient-to-t from-pink-500/35 via-white/10 to-transparent border border-white/15 transition-opacity duration-500 group-hover:opacity-20"></div>

    <!-- Hover Deep Gradient Overlay -->
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-rose-950/90 via-slate-950/90 to-sky-950/90 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

    <!-- Top Content: Clean Title & Hover-Reveal Description -->
    <div class="relative z-10">
        <h3 class="text-xl sm:text-2xl font-bold text-white leading-snug mb-3">
            <?= e($service['title']) ?>
        </h3>

        <p class="text-xs sm:text-sm text-white/85 leading-relaxed opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
            <?= e($service['description']) ?>
        </p>
    </div>

    <!-- Bottom Hover-Reveal "Learn More" Pill Button -->
    <div class="relative z-10 pt-5 opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
        <span class="inline-flex items-center justify-center px-6 py-2.5 rounded-full text-xs font-semibold tracking-wide text-white bg-gradient-to-r from-red-600 to-amber-500 shadow-md">
            Learn More
        </span>
    </div>
</a>
