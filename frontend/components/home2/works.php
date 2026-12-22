<?php
/**
 * Home V2 - Our Works / Case Studies Tabbed Showcase Component (Light/White Theme)
 */

$works = !empty($works) ? $works : require BACKEND_PATH . '/data/home2-works.php';
$categories = $works['categories'] ?? [];
$defaultCategory = $categories[0]['id'] ?? 'design';

$renderTabIcon = static function (string $id): string {
    switch ($id) {
        case 'design':
            return '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>';
        case 'development':
            return '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>';
        case 'marketing':
            return '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>';
        case 'crm':
        default:
            return '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>';
    }
};
?>
<section id="case-studies" class="w-full bg-white text-slate-900 py-10 sm:py-14 border-t border-slate-100">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
        <!-- Centered Header -->
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-900">
                <?= e($works['heading'] ?? 'Case Studies, a selection of successful projects') ?>
            </h2>
        </div>

        <!-- Category Filter Pill Bar (Single Line Scrollable, Hidden Scrollbar) -->
        <div class="flex justify-center mb-10">
            <div
                id="work-tabs-bar"
                class="relative inline-flex flex-nowrap items-center gap-1 max-w-full overflow-x-auto bg-neutral-800/90 border border-white/5 rounded-full p-1.5 shadow-md [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden"
            >
                <!-- Sliding Active Pill (Gray) -->
                <span
                    id="work-tab-slider"
                    aria-hidden="true"
                    class="absolute rounded-full bg-white/15 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] pointer-events-none z-0"
                ></span>

                <?php foreach ($categories as $cat): ?>
                    <?php $isActive = ($cat['id'] === $defaultCategory); ?>
                    <button
                        type="button"
                        data-work-tab="<?= e($cat['id']) ?>"
                        class="relative z-10 inline-flex items-center gap-1.5 px-3.5 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-medium whitespace-nowrap transition-colors duration-300
                               <?= $isActive ? 'text-white' : 'text-neutral-300 hover:text-white' ?>"
                    >
                        <?= $renderTabIcon($cat['id']) ?>
                        <span><?= e($cat['label']) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Tab Panels -->
        <?php foreach ($categories as $cat): ?>
            <?php
            $isActive = ($cat['id'] === $defaultCategory);
            $projects = $cat['projects'] ?? [];
            ?>
            <div
                data-work-panel="<?= e($cat['id']) ?>"
                class="<?= $isActive ? 'grid' : 'hidden' ?> grid-cols-1 md:grid-cols-12 gap-6 items-start"
            >
                <?php foreach ($projects as $project): ?>
                    <a
                        href="<?= e($project['href']) ?>"
                        class="md:col-span-5 group block"
                    >
                        <div class="relative rounded-2xl overflow-hidden bg-slate-100 border border-slate-200/80 shadow-sm group-hover:shadow-xl transition-shadow aspect-[16/10]">
                            <img
                                src="<?= e($project['image']) ?>"
                                alt="<?= e($project['title']) ?>"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                            >
                        </div>
                        <h3 class="mt-4 text-center text-base sm:text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors">
                            <?= e($project['title']) ?>
                        </h3>
                    </a>
                <?php endforeach; ?>

                <!-- Right "View all" Peek Card -->
                <div class="md:col-span-2">
                    <a
                        href="#get-a-quote"
                        class="group relative block rounded-2xl overflow-hidden bg-slate-900 border border-slate-200/80 shadow-sm aspect-[16/10] md:aspect-auto md:h-[260px] lg:h-[290px]"
                    >
                        <img
                            src="<?= e($cat['peekImage'] ?? '') ?>"
                            alt="View all <?= e($cat['label']) ?>"
                            class="w-full h-full object-cover opacity-55 group-hover:scale-105 transition-transform duration-500"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/35 to-transparent flex items-end justify-center p-5">
                            <span class="inline-flex items-center justify-center px-6 py-2.5 rounded-full bg-blue-600 text-white text-xs sm:text-sm font-bold shadow-lg group-hover:bg-blue-700 transition-colors">
                                View all
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
    (function () {
        const tabsBar = document.getElementById('work-tabs-bar');
        const slider = document.getElementById('work-tab-slider');
        const tabs = Array.from(document.querySelectorAll('[data-work-tab]'));
        const panels = Array.from(document.querySelectorAll('[data-work-panel]'));
        if (!tabsBar || !slider || !tabs.length || !panels.length) return;

        let currentActiveTab = tabs[0];

        function moveSliderTo(tab) {
            currentActiveTab = tab;
            slider.style.left = `${tab.offsetLeft}px`;
            slider.style.top = `${tab.offsetTop}px`;
            slider.style.width = `${tab.offsetWidth}px`;
            slider.style.height = `${tab.offsetHeight}px`;
        }

        function activateTab(tab) {
            const targetId = tab.getAttribute('data-work-tab');
            moveSliderTo(tab);
            tab.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });

            tabs.forEach((t) => {
                const active = t === tab;
                t.classList.toggle('text-white', active);
                t.classList.toggle('text-neutral-300', !active);
            });

            panels.forEach((panel) => {
                const match = panel.getAttribute('data-work-panel') === targetId;
                panel.classList.toggle('hidden', !match);
                panel.classList.toggle('grid', match);
            });
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => activateTab(tab));
        });

        // Initial position & keep aligned on resize
        moveSliderTo(currentActiveTab);
        window.addEventListener('resize', () => moveSliderTo(currentActiveTab));
    })();
</script>
