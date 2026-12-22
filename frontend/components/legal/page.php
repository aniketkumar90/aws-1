<?php
/**
 * Reusable Legal Policy Page Component (Clean White Document Layout)
 *
 * Expected variable:
 * @var string $policyKey ('privacy-policy' | 'terms-of-service' | 'refund-policy')
 */

$legalPages = require BACKEND_PATH . '/data/legal-pages.php';
$policyKey = $policyKey ?? 'privacy-policy';
$policy = $legalPages[$policyKey] ?? $legalPages['privacy-policy'];
?>
<section class="w-full bg-white text-slate-800 pt-28 pb-20">
    <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 text-center mb-10">
            <?= e($policy['title']) ?>
        </h1>

        <div class="space-y-7 text-sm sm:text-[15px] text-slate-700 leading-relaxed">
            <?php if ($policyKey !== 'privacy-policy' && !empty($policy['intro'])): ?>
                <p><?= e($policy['intro']) ?></p>
            <?php endif; ?>

            <?php foreach ($policy['sections'] as $section): ?>
                <div class="<?= $policyKey === 'refund-policy' ? 'rounded-xl bg-slate-50 border border-slate-200/80 p-6' : '' ?>">
                    <?php if (!empty($section['heading'])): ?>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 mb-2">
                            <?= e($section['heading']) ?>
                        </h2>
                    <?php endif; ?>
                    <?php if (!empty($section['body'])): ?>
                        <p class="whitespace-pre-line">
                            <?= e($section['body']) ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($section['list'])): ?>
                        <ol class="list-decimal pl-6 space-y-3 mt-2">
                            <?php foreach ($section['list'] as $li): ?>
                                <li><?= e($li) ?></li>
                            <?php endforeach; ?>
                        </ol>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-10">
            <a
                href="<?= e(url('?page=home')) ?>"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-white text-sm font-semibold shadow-sm transition-colors"
            >
                <span aria-hidden="true">←</span>
                <span>Go to Home</span>
            </a>
        </div>
    </div>
</section>
