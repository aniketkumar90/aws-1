<?php
/**
 * Hero Banner Component
 * Renders an interactive horizontal expanding card accordion.
 */

$slides = $slides ?? require BACKEND_PATH . '/data/hero-slides.php';
$defaultActive = $defaultActive ?? 0;
?>
<section class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-4">
    <div
        id="hero-accordion"
        class="flex flex-col lg:flex-row gap-2 w-full lg:h-[580px]"
    >
        <?php foreach ($slides as $index => $slide): ?>
            <?php renderComponent('hero/card', [
                'slide' => $slide,
                'index' => $index,
                'isActive' => ($index === $defaultActive),
            ]); ?>
        <?php endforeach; ?>
    </div>
</section>

<script>
    (function () {
        const container = document.getElementById('hero-accordion');
        if (!container) return;

        const cards = Array.from(container.querySelectorAll('[data-hero-card]'));

        function setActiveCard(targetCard) {
            cards.forEach((card) => {
                const isTarget = card === targetCard;
                card.dataset.active = isTarget ? 'true' : 'false';
                card.setAttribute('aria-expanded', isTarget ? 'true' : 'false');

                const expanded = card.querySelector('[data-card-expanded]');
                const collapsed = card.querySelector('[data-card-collapsed]');
                const pivotTitle = card.querySelector('[data-card-pivot-title]');
                const overlay = card.querySelector('[data-card-overlay]');
                const collapsedOverlay = card.querySelector('[data-card-collapsed-overlay]');

                if (isTarget) {
                    card.classList.remove('lg:flex-[0_0_86px]', 'min-h-[76px]');
                    card.classList.add('lg:flex-[1_1_0px]', 'min-h-[460px]');

                    pivotTitle?.classList.remove('-rotate-90');
                    pivotTitle?.classList.add('rotate-0');

                    expanded?.classList.remove('max-lg:hidden', 'opacity-0', 'pointer-events-none');
                    expanded?.classList.add('opacity-100', 'pointer-events-auto', 'delay-150');

                    collapsed?.classList.add('max-lg:hidden', 'opacity-0', 'pointer-events-none');
                    collapsed?.classList.remove('opacity-100', 'pointer-events-auto', 'delay-150');

                    overlay?.classList.remove('opacity-0', 'pointer-events-none');
                    overlay?.classList.add('opacity-100');

                    collapsedOverlay?.classList.add('opacity-0', 'pointer-events-none');
                    collapsedOverlay?.classList.remove('opacity-95');
                } else {
                    card.classList.remove('lg:flex-[1_1_0px]', 'min-h-[460px]');
                    card.classList.add('lg:flex-[0_0_86px]', 'min-h-[76px]');

                    pivotTitle?.classList.remove('rotate-0');
                    pivotTitle?.classList.add('-rotate-90');

                    expanded?.classList.add('max-lg:hidden', 'opacity-0', 'pointer-events-none');
                    expanded?.classList.remove('opacity-100', 'pointer-events-auto', 'delay-150');

                    collapsed?.classList.remove('max-lg:hidden', 'opacity-0', 'pointer-events-none');
                    collapsed?.classList.add('opacity-100', 'pointer-events-auto', 'delay-150');

                    overlay?.classList.add('opacity-0', 'pointer-events-none');
                    overlay?.classList.remove('opacity-100');

                    collapsedOverlay?.classList.remove('opacity-0', 'pointer-events-none');
                    collapsedOverlay?.classList.add('opacity-95');
                }
            });
        }

        cards.forEach((card) => {
            card.addEventListener('click', () => {
                if (card.dataset.active !== 'true') {
                    setActiveCard(card);
                }
            });

            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    setActiveCard(card);
                }
            });
        });
    })();
</script>
