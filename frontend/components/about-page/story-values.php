<?php
/**
 * About Page - Intro, What We Stand For, Mission, Vision & Why Choose Addymize
 *
 * @var array $aboutData
 */
$aboutData = $aboutData ?? [];
$intro     = $aboutData['intro'] ?? [];
$blocks    = $aboutData['blocks'] ?? [];
$whyChoose = $aboutData['whyChoose'] ?? [];
$office    = $aboutData['office'] ?? [];
?>
<section class="relative z-20 -mt-8 sm:-mt-12 w-full bg-white rounded-t-[28px] sm:rounded-t-[40px] shadow-[0_-12px_36px_-8px_rgba(15,23,42,0.10)] pt-10 sm:pt-14 pb-10 sm:pb-14">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 space-y-12 sm:space-y-16">
        <!-- About Us Intro (3 Paragraphs) -->
        <?php if (!empty($intro['paragraphs'])): ?>
            <div class="w-full text-center space-y-4">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                    About <span class="text-blue-600">Us</span>
                </h2>
                <div class="space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed pt-2 max-w-[1280px] mx-auto">
                    <?php foreach ($intro['paragraphs'] as $p): ?>
                        <p><?= e($p) ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Alternating Sections: What We Stand For, Our Mission, Our Vision -->
        <?php foreach ($blocks as $idx => $block):
            $reverse = ($idx % 2 === 1);
            $points  = $block['points'] ?? [];
        ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6 <?= $reverse ? 'lg:order-2' : '' ?> space-y-4">
                    <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                        <?= e($block['title'] ?? '') ?>
                    </h3>

                    <?php foreach (($block['paragraphs'] ?? []) as $bp): ?>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            <?= e($bp) ?>
                        </p>
                    <?php endforeach; ?>

                    <?php if (!empty($points)): ?>
                        <ul class="space-y-2.5 pt-2">
                            <?php foreach ($points as $pt): ?>
                                <li class="flex items-center gap-2.5 text-sm font-semibold text-slate-800">
                                    <span class="w-5 h-5 rounded-full bg-blue-50 border border-blue-200 text-blue-600 flex items-center justify-center shrink-0">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                    <span><?= e($pt) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <div class="lg:col-span-6 <?= $reverse ? 'lg:order-1' : '' ?>">
                    <div class="relative rounded-3xl overflow-hidden bg-slate-900 border border-slate-200/80 shadow-xl">
                        <img
                            src="<?= e($block['image'] ?? '') ?>"
                            alt="<?= e($block['title'] ?? '') ?>"
                            class="w-full h-[260px] sm:h-[360px] object-cover"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/35 via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Why Choose Addymize (2 Left + Center Image + 2 Right) -->
        <?php if (!empty($whyChoose)): ?>
            <div class="rounded-3xl bg-slate-50 border border-slate-200/80 p-6 sm:p-12">
                <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                        Why Choose <span class="text-blue-600">Addymize</span>
                    </h2>
                    <?php if (!empty($whyChoose['subheading'])): ?>
                        <p class="mt-2.5 text-sm sm:text-base text-slate-600">
                            <?= e($whyChoose['subheading']) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <!-- Left 2 Cards -->
                    <div class="lg:col-span-4 space-y-5">
                        <?php foreach (($whyChoose['left'] ?? []) as $item): ?>
                            <div class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-sm">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-slate-900 mb-1"><?= e($item['title'] ?? '') ?></h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><?= e($item['text'] ?? '') ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Center Image -->
                    <div class="lg:col-span-4">
                        <div class="rounded-3xl overflow-hidden bg-slate-900 border border-slate-200/80 shadow-lg">
                            <img
                                src="<?= e($whyChoose['image'] ?? '') ?>"
                                alt="Why Choose Addymize"
                                class="w-full h-[240px] sm:h-[300px] object-cover"
                                loading="lazy"
                            >
                        </div>
                    </div>

                    <!-- Right 2 Cards -->
                    <div class="lg:col-span-4 space-y-5">
                        <?php foreach (($whyChoose['right'] ?? []) as $item): ?>
                            <div class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-sm">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-slate-900 mb-1"><?= e($item['title'] ?? '') ?></h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><?= e($item['text'] ?? '') ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Registered Office Card -->
        <?php if (!empty($office['address'])): ?>
            <div class="rounded-2xl bg-white border border-slate-200/80 p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-sm">
                <div class="space-y-1.5 max-w-2xl">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600"><?= e($office['title'] ?? 'Office') ?></span>
                    <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($office['address']) ?>"
                       target="_blank" rel="noopener noreferrer"
                       class="block text-sm sm:text-base font-semibold text-slate-900 hover:text-blue-600 transition-colors leading-relaxed">
                        <?= e($office['address']) ?>
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <?php if (!empty($office['email'])): ?>
                        <a href="mailto:<?= e($office['email']) ?>" class="px-4 py-2 rounded-full bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 hover:border-blue-400 hover:text-blue-600 transition-colors">
                            <?= e($office['email']) ?>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($office['phone'])): ?>
                        <a href="tel:<?= e(preg_replace('/\s+/', '', $office['phone'])) ?>" class="px-4 py-2 rounded-full bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 hover:border-blue-400 hover:text-blue-600 transition-colors">
                            <?= e($office['phone']) ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
