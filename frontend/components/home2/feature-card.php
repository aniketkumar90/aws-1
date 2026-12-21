<?php
/**
 * Home V2 - Vertical Accordion Card (Matching Home 1 Visual Design)
 *
 * Expected variables:
 * @var array $feature
 * @var int   $index
 * @var bool  $isActive
 */
$index = $index ?? 0;
$isActive = $isActive ?? false;
?>
<article
    data-v2-feature
    data-index="<?= (int) $index ?>"
    data-active="<?= $isActive ? 'true' : 'false' ?>"
    role="button"
    tabindex="0"
    aria-expanded="<?= $isActive ? 'true' : 'false' ?>"
    aria-label="<?= e($feature['title']) ?>"
    class="group relative overflow-hidden rounded-xl border border-white/25 shadow-md cursor-pointer select-none h-full lg:w-full transition-[flex] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]
           <?= $isActive ? 'flex-[1_1_0px]' : 'flex-[0_0_58px] lg:flex-[0_0_72px]' ?>"
>
    <!-- Full-Bleed Background Image -->
    <img
        src="<?= e($feature['thumb']) ?>"
        alt="<?= e($feature['title']) ?>"
        class="absolute inset-0 w-full h-full object-cover object-center"
        loading="<?= $index === 0 ? 'eager' : 'lazy' ?>"
    >

    <!-- Gradient Overlays (Expanded vs Collapsed Strip) -->
    <div
        data-v2-overlay
        class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-sky-950/65 to-slate-900/40 transition-opacity duration-500 <?= $isActive ? 'opacity-100' : 'opacity-0 pointer-events-none' ?>"
    ></div>
    <div
        data-v2-collapsed-overlay
        class="absolute inset-0 bg-gradient-to-r from-sky-950/90 via-slate-900/85 to-sky-900/90 transition-opacity duration-500 <?= $isActive ? 'opacity-0 pointer-events-none' : 'opacity-95' ?>"
    ></div>

    <!-- MOBILE SINGLE PIVOTING TITLE + DOT (Rotates around ○ between vertical & horizontal) -->
    <div class="lg:hidden flex items-center gap-3 absolute top-5 right-[24px] z-20 pointer-events-none text-white">
        <span
            data-v2-pivot-title
            class="inline-block text-sm font-medium tracking-[0.14em] whitespace-nowrap text-white/95 origin-[calc(100%+17px)_50%] transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] <?= $isActive ? 'rotate-0' : '-rotate-90' ?>"
        >
            <?= e($feature['title']) ?>
        </span>
        <span class="w-2.5 h-2.5 rounded-full border border-white/80 shrink-0"></span>
    </div>

    <!-- EXPANDED CONTENT -->
    <div
        data-v2-expanded
        class="absolute inset-0 min-w-[240px] lg:min-w-0 lg:min-h-[280px] z-10 h-full flex flex-col justify-between p-4 lg:p-5 text-white transition-opacity duration-300
               <?= $isActive ? 'opacity-100 pointer-events-auto delay-150' : 'opacity-0 pointer-events-none' ?>"
    >
        <!-- Top Row: Hollow Circle -->
        <div class="flex items-center justify-end text-xs font-semibold tracking-widest text-white/85">
            <span class="hidden lg:inline-block w-2.5 h-2.5 rounded-full border border-white/80"></span>
        </div>

        <!-- Center: Title & Description -->
        <div class="my-3">
            <h3 class="text-lg sm:text-xl font-semibold leading-snug tracking-tight text-white mb-2">
                <?= e($feature['title']) ?>
            </h3>
            <p class="text-xs sm:text-sm text-white/85 leading-relaxed">
                <?= e($feature['detail']) ?>
            </p>
        </div>

        <!-- Bottom: Accent Divider & Circular Arrow -->
        <div class="pt-2">
            <div class="w-full h-[1px] bg-white/30 relative mb-3.5">
                <span class="absolute left-0 top-0 h-[2px] w-1/3 bg-amber-400"></span>
            </div>

            <div class="flex items-center justify-between gap-3">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-white/85">
                    <?= e($feature['title']) ?>
                </span>
                <span
                    aria-hidden="true"
                    class="shrink-0 w-9 h-9 rounded-full border border-white/70 flex items-center justify-center text-white group-hover:bg-white group-hover:text-slate-900 transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6l6 6-6 6" />
                    </svg>
                </span>
            </div>
        </div>
    </div>

    <!-- COLLAPSED STRIP (Vertical Strip on Mobile, Horizontal Strip on Desktop) -->
    <div
        data-v2-collapsed
        class="absolute inset-0 z-10 h-full flex flex-col lg:flex-row items-center justify-end lg:justify-between gap-3 py-4 px-2 lg:px-4 lg:py-3 text-white transition-opacity duration-300
               <?= $isActive ? 'opacity-0 pointer-events-none' : 'opacity-100 pointer-events-auto delay-150' ?>"
    >
        <div class="hidden lg:flex items-center gap-3 min-w-0">
            <span class="w-2.5 h-2.5 rounded-full border border-white/80 shrink-0"></span>
            <div class="min-w-0">
                <span class="block text-sm font-medium tracking-wide text-white/95 truncate">
                    <?= e($feature['title']) ?>
                </span>
            </div>
        </div>

        <!-- Circular Plus Icon -->
        <span class="w-8 h-8 rounded-full border border-white/60 flex items-center justify-center text-white group-hover:bg-white group-hover:text-slate-900 transition-colors shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14M5 12h14" />
            </svg>
        </span>
    </div>
</article>
