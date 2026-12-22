<?php
/**
 * Services Page - Process, Tech Stack & Interactive FAQ Component
 *
 * @var array $process
 * @var array $technologies
 * @var array $faqs
 */
$process = $process ?? [];
$technologies = $technologies ?? [];
$faqs = $faqs ?? [];
$defaultTechKey = array_key_first($technologies) ?? 'frontend';
?>
<section class="w-full overflow-hidden bg-slate-50 py-10 sm:py-14 border-t border-slate-100">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 space-y-12">
        <!-- 4-Step Work Process -->
        <div>
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                    How We <span class="text-blue-600">Deliver</span>
                </h2>
            </div>

            <div id="process-steps-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?php foreach ($process as $idx => $step): ?>
                    <?php
                    $col = $idx % 4;
                    $initialOffset = ($col < 2) ? '-translate-x-16' : 'translate-x-16';
                    $delayMs = ($col === 1 || $col === 2) ? 140 : 0;
                    ?>
                    <div
                        data-process-card
                        data-offset="<?= e($initialOffset) ?>"
                        style="transition-delay: <?= (int) $delayMs ?>ms;"
                        class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-sm opacity-0 scale-95 <?= e($initialOffset) ?> transition-[transform,opacity,box-shadow] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)] hover:shadow-md"
                    >
                        <span class="inline-block text-xs font-extrabold tracking-widest text-blue-600 mb-2">
                            STEP <?= e($step['step']) ?>
                        </span>
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 mb-1.5">
                            <?= e($step['title']) ?>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            <?= e($step['text']) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Interactive "Our Technology" Logos Showcase -->
        <?php if (!empty($technologies)): ?>
            <div class="w-full overflow-hidden rounded-3xl bg-slate-950 text-white p-5 sm:p-12 shadow-xl">
                <div class="text-center mb-8">
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight mb-6">
                        Our <span class="text-amber-400">Technology</span>
                    </h2>

                    <!-- 4 Category Filter Pill Bar (Unified Gray Sliding Pill) -->
                    <div class="w-full overflow-hidden flex justify-center">
                        <div
                            id="tech-tabs-bar"
                            class="relative inline-flex flex-nowrap items-center gap-1 max-w-full overflow-x-auto bg-neutral-800/90 border border-white/10 rounded-full p-1.5 shadow-md [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden"
                        >
                            <span
                                id="tech-tab-slider"
                                aria-hidden="true"
                                class="absolute rounded-full bg-white/15 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] pointer-events-none z-0"
                            ></span>

                            <?php foreach ($technologies as $key => $group): ?>
                                <?php $isActive = ($key === $defaultTechKey); ?>
                                <button
                                    type="button"
                                    data-tech-tab="<?= e($key) ?>"
                                    class="relative z-10 px-4 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-medium whitespace-nowrap transition-colors duration-300
                                           <?= $isActive ? 'text-white' : 'text-neutral-300 hover:text-white' ?>"
                                >
                                    <?= e($group['label']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Tech Icon Panels -->
                <?php foreach ($technologies as $key => $group): ?>
                    <?php $isActive = ($key === $defaultTechKey); ?>
                    <div
                        data-tech-panel="<?= e($key) ?>"
                        class="<?= $isActive ? 'grid' : 'hidden' ?> grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-6 sm:gap-8 items-center justify-items-center pt-4"
                    >
                        <?php foreach ($group['items'] as $tech): ?>
                            <div class="group flex flex-col items-center gap-3 p-3 rounded-2xl hover:bg-white/5 transition-colors w-full">
                                <img
                                    src="<?= e($tech['icon']) ?>"
                                    alt="<?= e($tech['name']) ?>"
                                    class="w-14 h-14 sm:w-16 sm:h-16 object-contain group-hover:scale-110 transition-transform duration-300"
                                    loading="lazy"
                                >
                                <span class="text-xs sm:text-sm font-semibold text-slate-300 group-hover:text-white">
                                    <?= e($tech['name']) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Interactive FAQs -->
        <?php if (!empty($faqs)): ?>
            <div class="max-w-3xl mx-auto">
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 text-center mb-8">
                    Frequently Asked <span class="text-blue-600">Questions</span>
                </h2>

                <div class="space-y-3">
                    <?php foreach ($faqs as $idx => $faq): ?>
                        <div class="rounded-2xl bg-white border border-slate-200/80 overflow-hidden">
                            <button
                                type="button"
                                data-faq-toggle
                                class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-bold text-sm sm:text-base text-slate-900 hover:text-blue-600 transition-colors"
                            >
                                <span><?= e($faq['q']) ?></span>
                                <span data-faq-icon class="text-lg font-bold text-slate-400 transition-transform duration-200 shrink-0">+</span>
                            </button>
                            <div data-faq-body class="<?= $idx === 0 ? '' : 'hidden' ?> px-6 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                <?= e($faq['a']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
    (function () {
        const techTabsBar = document.getElementById('tech-tabs-bar');
        const techSlider = document.getElementById('tech-tab-slider');
        const techTabs = Array.from(document.querySelectorAll('[data-tech-tab]'));
        const techPanels = Array.from(document.querySelectorAll('[data-tech-panel]'));
        let activeTechTab = techTabs[0];

        function moveTechSlider(tab) {
            if (!techSlider || !tab) return;
            activeTechTab = tab;
            techSlider.style.left = `${tab.offsetLeft}px`;
            techSlider.style.top = `${tab.offsetTop}px`;
            techSlider.style.width = `${tab.offsetWidth}px`;
            techSlider.style.height = `${tab.offsetHeight}px`;
        }

        if (techTabs.length) {
            techTabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const target = tab.getAttribute('data-tech-tab');
                    moveTechSlider(tab);
                    if (techTabsBar && techTabsBar.scrollWidth > techTabsBar.clientWidth) {
                        const targetLeft = tab.offsetLeft - (techTabsBar.clientWidth - tab.offsetWidth) / 2;
                        techTabsBar.scrollTo({ left: Math.max(0, targetLeft), behavior: 'smooth' });
                    }

                    techTabs.forEach((t) => {
                        const active = t === tab;
                        t.classList.toggle('text-white', active);
                        t.classList.toggle('text-neutral-300', !active);
                    });
                    techPanels.forEach((p) => {
                        const match = p.getAttribute('data-tech-panel') === target;
                        p.classList.toggle('hidden', !match);
                        p.classList.toggle('grid', match);
                    });
                });
            });

            moveTechSlider(activeTechTab);
            window.addEventListener('resize', () => moveTechSlider(activeTechTab));
        }

        const toggles = document.querySelectorAll('[data-faq-toggle]');
        toggles.forEach((btn) => {
            btn.addEventListener('click', () => {
                const body = btn.nextElementSibling;
                const icon = btn.querySelector('[data-faq-icon]');
                if (!body) return;
                const isHidden = body.classList.toggle('hidden');
                if (icon) icon.style.transform = isHidden ? 'rotate(0deg)' : 'rotate(45deg)';
            });
        });

        // Process cards outer-to-center bidirectional scroll animation
        const processCards = Array.from(document.querySelectorAll('[data-process-card]'));
        if (processCards.length) {
            const showProcessCard = (card) => {
                const offset = card.getAttribute('data-offset');
                if (offset) card.classList.remove(offset);
                card.classList.remove('opacity-0', 'scale-95');
                card.classList.add('opacity-100', 'scale-100', 'translate-x-0');
            };
            const hideProcessCard = (card) => {
                const offset = card.getAttribute('data-offset');
                card.classList.remove('opacity-100', 'scale-100', 'translate-x-0');
                card.classList.add('opacity-0', 'scale-95');
                if (offset) card.classList.add(offset);
            };

            if ('IntersectionObserver' in window) {
                const pObserver = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                showProcessCard(entry.target);
                            } else {
                                hideProcessCard(entry.target);
                            }
                        });
                    },
                    { rootMargin: '-5% 0px -5% 0px', threshold: 0.05 }
                );
                processCards.forEach((c) => pObserver.observe(c));
            } else {
                processCards.forEach(showProcessCard);
            }
        }
    })();
</script>
