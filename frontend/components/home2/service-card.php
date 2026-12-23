<?php
/**
 * Home V2 - Tall Portrait Hover-Reveal Card Component
 *
 * Expected variable:
 * @var array $service
 */
$cardBg = $service['cardBg'] ?? 'from-slate-900 via-sky-900 to-cyan-600';
$orbTop = $service['orbTop'] ?? 'from-white/20 to-transparent';
$orbBottom = $service['orbBottom'] ?? 'from-sky-400/35 via-white/10 to-transparent';
?>
<a
    href="<?= e($service['href']) ?>"
    data-v2-hover-card
    data-open-popup="<?= e($service['title']) ?>"
    class="group relative overflow-hidden rounded-2xl bg-gradient-to-br <?= e($cardBg) ?> p-6 sm:p-7 min-h-[320px] flex flex-col justify-between border border-white/15 shadow-lg hover:shadow-2xl hover:-translate-y-1.5 [&.is-inview]:shadow-2xl [&.is-inview]:-translate-y-1.5 transition-[transform,box-shadow] duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform text-white"
>
    <!-- Decorative Overlapping Glowing Orb Circles -->
    <div class="pointer-events-none absolute -top-14 left-1/2 -translate-x-1/2 w-64 h-64 rounded-full bg-gradient-to-b <?= e($orbTop) ?> border border-white/15 transition-[transform,opacity] duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110 group-hover:opacity-30 group-[.is-inview]:scale-110 group-[.is-inview]:opacity-30"></div>
    <div class="pointer-events-none absolute -bottom-24 left-1/2 -translate-x-1/2 w-72 h-72 rounded-full bg-gradient-to-t <?= e($orbBottom) ?> border border-white/15 transition-[transform,opacity] duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110 group-hover:opacity-30 group-[.is-inview]:scale-110 group-[.is-inview]:opacity-30"></div>

    <!-- Hover / In-View Deep Overlay (GPU-friendly opacity transition, no backdrop-blur stutter) -->
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-slate-950/75 via-slate-950/80 to-slate-950/90 opacity-0 group-hover:opacity-100 group-[.is-inview]:opacity-100 transition-opacity duration-700 ease-[cubic-bezier(0.22,1,0.36,1)]"></div>

    <!-- Top Content: Subtle Category Label, Title & Reveal Description -->
    <div class="relative z-10">
        <span class="block text-[10px] font-bold uppercase tracking-[0.2em] text-white/70 mb-2">
            <?= e($service['tag']) ?>
        </span>

        <h3 class="text-xl sm:text-2xl font-bold text-white leading-snug mb-3">
            <?= e($service['title']) ?>
        </h3>

        <p class="text-xs sm:text-sm text-white/85 leading-relaxed opacity-0 translate-y-3 group-hover:opacity-100 group-hover:translate-y-0 group-[.is-inview]:opacity-100 group-[.is-inview]:translate-y-0 transition-[opacity,transform] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] delay-75">
            <?= e($service['description']) ?>
        </p>
    </div>

    <!-- Bottom Reveal Neon-Lime Pill Button -->
    <div class="relative z-10 pt-5 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 group-[.is-inview]:opacity-100 group-[.is-inview]:translate-y-0 transition-[opacity,transform] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] delay-100">
        <span class="inline-flex items-center gap-2.5 pl-4 pr-1.5 py-1.5 rounded-full bg-[#e2ff3d] text-black text-xs font-bold tracking-wide shadow-md">
            <span>Learn More</span>
            <span class="w-6 h-6 rounded-full bg-black text-white flex items-center justify-center text-[11px]">→</span>
        </span>
    </div>
</a>
