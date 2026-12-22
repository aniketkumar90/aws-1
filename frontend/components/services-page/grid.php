<?php
/**
 * Services Page - Detailed Services Grid Component
 *
 * @var array $services
 */
$services = $services ?? [];
?>
<section class="relative z-20 -mt-8 sm:-mt-12 w-full bg-white rounded-t-[28px] sm:rounded-t-[40px] shadow-[0_-12px_36px_-8px_rgba(15,23,42,0.10)] pt-10 sm:pt-12 pb-10 sm:pb-12">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-900">
                What We Can Build <span class="text-blue-600">For You</span>
            </h2>
            <p class="text-sm sm:text-base text-slate-500 mt-2.5">
                Modular, scalable, and conversion-focused services tailored to your goals.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($services as $item): ?>
                <div class="group rounded-2xl border p-6 sm:p-7 flex flex-col justify-between transition-all duration-300 hover:shadow-md <?= e($item['theme'] ?? 'bg-slate-50 border-slate-200') ?>">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900 mb-2">
                            <?= e($item['title']) ?>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-5">
                            <?= e($item['description']) ?>
                        </p>

                        <?php if (!empty($item['deliverables'])): ?>
                            <ul class="space-y-2 mb-6">
                                <?php foreach ($item['deliverables'] as $point): ?>
                                    <li class="flex items-center gap-2.5 text-xs font-medium text-slate-700">
                                        <span class="w-1.5 h-1.5 rounded-full shrink-0 <?= e($item['dot'] ?? 'bg-blue-600') ?>"></span>
                                        <span><?= e($point) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <a
                        href="#get-a-quote"
                        class="group/btn inline-flex items-center justify-between w-full pl-5 pr-2 py-2 rounded-full bg-white/90 border border-blue-200 text-blue-700 text-xs font-bold uppercase tracking-wider shadow-sm hover:bg-blue-600 hover:border-blue-600 hover:text-white transition-all duration-300"
                    >
                        <span>Enquire Now</span>
                        <span class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center group-hover/btn:bg-white group-hover/btn:text-blue-600 group-hover/btn:translate-x-0.5 transition-all duration-300">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 12h14m-6-6l6 6-6 6" />
                            </svg>
                        </span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
