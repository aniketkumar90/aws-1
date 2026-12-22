<?php
/**
 * Products Page - Interactive FAQs Component
 *
 * @var array $faqs
 */
$faqs = $faqs ?? [];
if (empty($faqs)) {
    return;
}
?>
<section class="w-full bg-white py-16 sm:py-20 border-t border-slate-100">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 text-center mb-8">
                Frequently Asked <span class="text-blue-600">Questions</span>
            </h2>

            <div class="space-y-3">
                <?php foreach ($faqs as $idx => $faq): ?>
                    <div class="rounded-2xl bg-slate-50 border border-slate-200/80 overflow-hidden">
                        <button
                            type="button"
                            data-product-faq-toggle
                            class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-bold text-sm sm:text-base text-slate-900 hover:text-blue-600 transition-colors"
                        >
                            <span><?= e($faq['q'] ?? '') ?></span>
                            <span data-product-faq-icon class="text-lg font-bold text-slate-400 transition-transform duration-200 shrink-0"><?= $idx === 0 ? '−' : '+' ?></span>
                        </button>
                        <div data-product-faq-body class="<?= $idx === 0 ? '' : 'hidden' ?> px-6 pb-5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                            <?= e($faq['a'] ?? '') ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const buttons = document.querySelectorAll('[data-product-faq-toggle]');
    if (!buttons.length) return;

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const card = btn.parentElement;
            const body = card ? card.querySelector('[data-product-faq-body]') : null;
            const icon = btn.querySelector('[data-product-faq-icon]');
            if (!body) return;

            const isHidden = body.classList.contains('hidden');
            body.classList.toggle('hidden', !isHidden);
            if (icon) {
                icon.textContent = isHidden ? '−' : '+';
            }
        });
    });
})();
</script>
