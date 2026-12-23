<?php
/**
 * Reusable Legal Policy Page Component (Clean White Document Layout)
 *
 * Expected variable:
 * @var string $policyKey ('privacy-policy' | 'terms-of-service' | 'refund-policy')
 */

require_once BACKEND_PATH . '/helpers/content.php';
$legalPages = getLegalPagesContent();
$policyKey = $policyKey ?? 'privacy-policy';
$policy = $legalPages[$policyKey] ?? ($legalPages['privacy-policy'] ?? ['title' => 'Policy', 'intro' => '', 'sections' => []]);
?>
<section class="w-full bg-white text-slate-800 pt-28 pb-20">
    <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 text-center mb-10">
            <?= e($policy['title']) ?>
        </h1>

        <div class="space-y-5 text-sm sm:text-[15px] text-slate-700 leading-relaxed">
            <?php if (!empty($policy['content']) && trim((string) $policy['content']) !== ''): ?>
                <?php
                $lines = preg_split('/\r\n|\r|\n/', trim((string) $policy['content']));
                foreach ($lines as $line) {
                    $trimmed = trim($line);
                    if ($trimmed === '') {
                        continue;
                    }
                    if (str_starts_with($trimmed, '## ')) {
                        echo '<h2 class="text-base sm:text-lg font-bold text-slate-900 pt-3">' . e(substr($trimmed, 3)) . '</h2>';
                    } elseif (str_starts_with($trimmed, '### ')) {
                        echo '<h3 class="text-sm sm:text-base font-bold text-slate-900 pt-2">' . e(substr($trimmed, 4)) . '</h3>';
                    } elseif (str_starts_with($trimmed, '- ')) {
                        echo '<div class="flex items-start gap-2.5 pl-1"><span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-2 shrink-0"></span><span>' . e(substr($trimmed, 2)) . '</span></div>';
                    } else {
                        echo '<p>' . e($trimmed) . '</p>';
                    }
                }
                ?>
            <?php else: ?>
                <?php if ($policyKey !== 'privacy-policy' && !empty($policy['intro'])): ?>
                    <p><?= e($policy['intro']) ?></p>
                <?php endif; ?>

                <?php foreach (($policy['sections'] ?? []) as $section): ?>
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
            <?php endif; ?>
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
