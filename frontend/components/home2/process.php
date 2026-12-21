<?php
/**
 * Home V2 - Process & CTA Strip Component
 */

$steps = [
    [
        'step' => '01',
        'title' => 'Discover & Plan',
        'text' => 'We understand your goals, audience, and technical requirements before writing a single line of code.',
    ],
    [
        'step' => '02',
        'title' => 'Design & Build',
        'text' => 'Clean modular components, responsive Tailwind UI, and reliable PHP backend architecture.',
    ],
    [
        'step' => '03',
        'title' => 'Launch & Grow',
        'text' => 'Thorough testing, fast deployment, and ongoing optimization to keep conversions climbing.',
    ],
];
?>
<section class="w-full bg-slate-900 text-white py-16 sm:py-20">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-amber-400 mb-2">
                How We Work
            </p>
            <h2 class="text-3xl sm:text-4xl font-black tracking-tight">
                Simple, Transparent 3-Step Process
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($steps as $item): ?>
                <div class="rounded-2xl bg-slate-800/70 border border-slate-700/80 p-7">
                    <span class="inline-block text-xs font-extrabold tracking-widest uppercase text-amber-400 mb-3">
                        Step <?= e($item['step']) ?>
                    </span>
                    <h3 class="text-xl font-bold text-white mb-2">
                        <?= e($item['title']) ?>
                    </h3>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        <?= e($item['text']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
