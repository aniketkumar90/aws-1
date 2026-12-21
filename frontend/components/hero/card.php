<?php
/**
 * Reusable Hero Accordion Card Component
 *
 * Expected variables:
 * @var array $slide
 * @var int   $index
 * @var bool  $isActive
 */

$isActive = $isActive ?? false;
$index = $index ?? 0;
$subServices = $slide['subServices'] ?? [];
?>
<article
    data-hero-card
    data-index="<?= (int) $index ?>"
    data-active="<?= $isActive ? 'true' : 'false' ?>"
    role="button"
    tabindex="0"
    aria-expanded="<?= $isActive ? 'true' : 'false' ?>"
    aria-label="<?= e($slide['label']) ?>"
    class="group relative overflow-hidden rounded-lg cursor-pointer select-none lg:h-full transition-[flex-grow,flex-basis] duration-500 ease-in-out
           <?= $isActive ? 'lg:flex-[1_1_0px] min-h-[460px]' : 'lg:flex-[0_0_86px] min-h-[76px]' ?>"
>
    <!-- Background Image -->
    <img
        src="<?= e($slide['image']) ?>"
        alt="<?= e($slide['label']) ?>"
        class="absolute inset-0 w-full h-full object-cover object-center"
        loading="<?= $index === 0 ? 'eager' : 'lazy' ?>"
    >

    <!-- Gradient Overlay (switches look between expanded & collapsed) -->
    <div
        data-card-overlay
        class="absolute inset-0 bg-gradient-to-r transition-opacity duration-500 <?= e($slide['gradient']) ?> <?= $isActive ? 'opacity-100' : 'opacity-0 pointer-events-none' ?>"
    ></div>
    <div
        data-card-collapsed-overlay
        class="absolute inset-0 bg-gradient-to-b transition-opacity duration-500 <?= e($slide['collapsedBg']) ?> <?= $isActive ? 'opacity-0 pointer-events-none' : 'opacity-95' ?>"
    ></div>

    <!-- SINGLE PIVOTING TITLE + DOT (Rotates around ○ between vertical collapsed and horizontal expanded) -->
    <div class="hidden lg:flex items-center gap-3 absolute top-8 right-[38px] z-20 pointer-events-none text-white">
        <span
            data-card-pivot-title
            class="inline-block text-sm font-medium tracking-wide whitespace-nowrap text-white/95 origin-[calc(100%+17px)_50%] transition-transform duration-500 ease-in-out <?= $isActive ? 'rotate-0' : '-rotate-90' ?>"
        >
            <?= e($slide['label']) ?>
        </span>
        <span class="w-2.5 h-2.5 rounded-full border border-white/80 shrink-0"></span>
    </div>

    <!-- EXPANDED CONTENT -->
    <div
        data-card-expanded
        class="relative lg:absolute lg:inset-0 lg:min-w-[680px] z-10 h-full flex flex-col justify-between p-6 sm:p-8 lg:p-10 text-white transition-opacity duration-300
               <?= $isActive ? 'opacity-100 pointer-events-auto delay-150' : 'opacity-0 pointer-events-none max-lg:hidden' ?>"
    >
        <!-- Top Right Service Label (Mobile only; desktop uses pivoting title above) -->
        <div class="flex lg:invisible justify-end items-center gap-2.5 text-xs sm:text-sm font-medium text-white/90">
            <span><?= e($slide['label']) ?></span>
            <span class="w-2.5 h-2.5 rounded-full border border-white/80 inline-block"></span>
        </div>

        <!-- Center Headline + Description + CTA -->
        <div class="my-8 max-w-xl">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-semibold leading-tight tracking-tight text-white mb-4">
                <?= e($slide['heading']) ?>
            </h1>
            <p class="text-sm sm:text-base text-white/85 leading-relaxed mb-7">
                <?= e($slide['description']) ?>
            </p>
            <a
                href="<?= e($slide['ctaUrl']) ?>"
                onclick="event.stopPropagation()"
                class="inline-flex items-center px-5 py-2.5 rounded-md bg-white text-slate-900 text-xs sm:text-sm font-semibold shadow-sm hover:bg-slate-100 transition-colors"
            >
                <?= e($slide['ctaText']) ?>
            </a>
        </div>

        <!-- Bottom Progress Line, Sub-services & Arrow -->
        <div class="pt-4">
            <!-- Accent Divider Line -->
            <div class="w-full h-[1px] bg-white/30 relative mb-5">
                <span class="absolute left-0 top-0 h-[2px] w-1/4 bg-amber-500"></span>
            </div>

            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-sm sm:text-base font-semibold text-white mb-2.5">
                        <?= e($slide['label']) ?>
                    </h2>
                    <?php if (!empty($subServices)): ?>
                        <div class="flex flex-wrap gap-x-6 gap-y-1.5 text-xs sm:text-sm text-white/85">
                            <?php foreach ($subServices as $sub): ?>
                                <span><?= e($sub) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Right Circular Arrow -->
                <a
                    href="<?= e($slide['ctaUrl']) ?>"
                    onclick="event.stopPropagation()"
                    aria-label="Learn more about <?= e($slide['label']) ?>"
                    class="shrink-0 w-10 h-10 rounded-full border border-white/70 flex items-center justify-center text-white hover:bg-white hover:text-slate-900 transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12h14m-6-6l6 6-6 6" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- COLLAPSED CONTENT (Plus icon at bottom on Desktop; full row on Mobile) -->
    <div
        data-card-collapsed
        class="relative lg:absolute lg:inset-0 z-10 h-full flex lg:flex-col items-center justify-between lg:justify-end px-5 py-4 lg:py-8 text-white transition-opacity duration-300
               <?= $isActive ? 'opacity-0 pointer-events-none max-lg:hidden' : 'opacity-100 pointer-events-auto delay-150' ?>"
    >
        <!-- Top Indicator Dot (Mobile only; desktop uses pivoting dot above) -->
        <span class="lg:hidden w-2.5 h-2.5 rounded-full border border-white/80 shrink-0"></span>

        <!-- Horizontal Label (Mobile only; desktop uses pivoting title above) -->
        <span class="lg:hidden text-sm font-medium tracking-wide text-white/95 whitespace-nowrap">
            <?= e($slide['label']) ?>
        </span>

        <!-- Plus Circle Icon -->
        <span class="w-9 h-9 rounded-full border border-white/60 flex items-center justify-center text-white group-hover:bg-white group-hover:text-slate-900 transition-colors shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14M5 12h14" />
            </svg>
        </span>
    </div>
</article>
