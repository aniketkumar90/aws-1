<?php
/**
 * Products Page - Why Choose Addymize Products (Animated 4 Cards)
 *
 * @var array $benefits
 */
$benefits = $benefits ?? [];
?>
<section class="w-full overflow-hidden bg-slate-50 py-16 sm:py-20 border-t border-slate-100">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                Why Choose <span class="text-blue-600">Addymize Products</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ($benefits as $idx => $item): ?>
                <?php
                $col = $idx % 4;
                $initialOffset = ($col < 2) ? '-translate-x-16' : 'translate-x-16';
                $delayMs = ($col === 1 || $col === 2) ? 140 : 0;
                ?>
                <div
                    data-benefit-card
                    data-offset="<?= e($initialOffset) ?>"
                    style="transition-delay: <?= (int) $delayMs ?>ms;"
                    class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-sm opacity-0 scale-95 <?= e($initialOffset) ?> transition-[transform,opacity,box-shadow] duration-[1100ms] ease-[cubic-bezier(0.22,1,0.36,1)] hover:shadow-md"
                >
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 mb-1.5">
                        <?= e($item['title']) ?>
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <?= e($item['text']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
    (function () {
        const cards = Array.from(document.querySelectorAll('[data-benefit-card]'));
        if (!cards.length) return;

        const showCard = (card) => {
            const offset = card.getAttribute('data-offset');
            if (offset) card.classList.remove(offset);
            card.classList.remove('opacity-0', 'scale-95');
            card.classList.add('opacity-100', 'scale-100', 'translate-x-0');
        };
        const hideCard = (card) => {
            const offset = card.getAttribute('data-offset');
            card.classList.remove('opacity-100', 'scale-100', 'translate-x-0');
            card.classList.add('opacity-0', 'scale-95');
            if (offset) card.classList.add(offset);
        };

        if ('IntersectionObserver' in window) {
            const obs = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) showCard(entry.target);
                        else hideCard(entry.target);
                    });
                },
                { rootMargin: '-5% 0px -5% 0px', threshold: 0.05 }
            );
            cards.forEach((c) => obs.observe(c));
        } else {
            cards.forEach(showCard);
        }
    })();
</script>
