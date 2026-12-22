<?php
/**
 * Home V2 - Industries / Fields We Have Worked In Component
 */

$data = !empty($industriesData) ? $industriesData : require BACKEND_PATH . '/data/home2-industries.php';
$industries = $data['industries'] ?? [];
?>
<section id="industries" class="w-full overflow-hidden bg-white py-10 sm:py-14 border-t border-slate-100">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
        <!-- Clean Centered Header (No small eyebrow text) -->
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                <?= e($data['headingPrefix'] ?? 'Fields We Have') ?>
                <span class="text-blue-600"><?= e($data['headingHighlight'] ?? 'Worked In') ?></span>
            </h2>
            <p class="text-sm sm:text-base text-slate-500 mt-3 leading-relaxed">
                <?= e($data['subheading'] ?? '') ?>
            </p>
        </div>

        <!-- 4x2 Clean Grid Cards (Slide in from outside toward center on scroll) -->
        <div id="industries-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ($industries as $idx => $item): ?>
                <?php
                $col = $idx % 4;
                $fromLeft = ($col < 2);
                $initialOffset = $fromLeft ? '-translate-x-16' : 'translate-x-16';
                $delayMs = ($col === 1 || $col === 2) ? 140 : 0;
                $cardTheme = $item['cardTheme'] ?? 'bg-white border-slate-200/80 hover:border-blue-500';
                $bgImage   = trim($item['bgImage'] ?? '');
                ?>
                <a
                    href="#get-a-quote"
                    data-industry-card
                    data-offset="<?= e($initialOffset) ?>"
                    style="transition-delay: <?= (int) $delayMs ?>ms;"
                    class="group relative overflow-hidden rounded-2xl border p-6 min-h-[190px] sm:min-h-[205px] flex flex-col justify-center text-center opacity-0 scale-95 <?= e($initialOffset) ?> <?= e($cardTheme) ?> transition-[transform,opacity,border-color,box-shadow] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)] hover:shadow-md"
                >
                    <?php if ($bgImage !== ''): ?>
                        <img
                            src="<?= e($bgImage) ?>"
                            alt="<?= e($item['title']) ?>"
                            class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-15 group-hover:opacity-25 group-hover:scale-105 transition-all duration-500"
                            loading="lazy"
                        >
                        <div class="pointer-events-none absolute inset-0 bg-white/45"></div>
                    <?php endif; ?>

                    <!-- Card Content: Title & Description -->
                    <div class="relative z-10">
                        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-2">
                            <?= e($item['title']) ?>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            <?= e($item['text']) ?>
                        </p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
    (function () {
        const grid = document.getElementById('industries-grid');
        if (!grid) return;

        const cards = Array.from(grid.querySelectorAll('[data-industry-card]'));

        function showCard(card) {
            const offset = card.getAttribute('data-offset');
            if (offset) card.classList.remove(offset);
            card.classList.remove('opacity-0', 'scale-95');
            card.classList.add('opacity-100', 'scale-100', 'translate-x-0');
        }

        function hideCard(card) {
            const offset = card.getAttribute('data-offset');
            card.classList.remove('opacity-100', 'scale-100', 'translate-x-0');
            card.classList.add('opacity-0', 'scale-95');
            if (offset) card.classList.add(offset);
        }

        if (!('IntersectionObserver' in window)) {
            cards.forEach(showCard);
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        showCard(entry.target);
                    } else {
                        hideCard(entry.target);
                    }
                });
            },
            {
                rootMargin: '-5% 0px -5% 0px',
                threshold: 0.05,
            }
        );

        cards.forEach((card) => observer.observe(card));
    })();
</script>
