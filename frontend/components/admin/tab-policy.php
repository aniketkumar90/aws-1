<?php
/**
 * Admin Tab: Legal Policy Page Editor
 * - Privacy Policy & Terms of Service: Single full-page editor
 * - Refund Policy: Section-by-section card editor
 *
 * @var string $policyKey
 * @var string $tabKey
 * @var array  $policyData
 */
$policyKey     = $policyKey ?? 'privacy-policy';
$tabKey        = $tabKey ?? 'policy-privacy';
$policy        = $policyData ?? [];
$sections      = $policy['sections'] ?? [];
$isDbConnected = (getDb() instanceof PDO);
$isSingleMode  = ($policyKey !== 'refund-policy');

// If switching an existing sectioned policy to single-page mode, pre-fill seamlessly
$singleContent = (string) ($policy['content'] ?? '');
if ($isSingleMode && trim($singleContent) === '' && (!empty($policy['intro']) || !empty($sections))) {
    $chunks = [];
    if (!empty($policy['intro'])) {
        $chunks[] = trim((string) $policy['intro']);
    }
    foreach ($sections as $sec) {
        if (!empty($sec['heading'])) {
            $chunks[] = '## ' . trim((string) $sec['heading']);
        }
        if (!empty($sec['body'])) {
            $chunks[] = trim((string) $sec['body']);
        }
        if (!empty($sec['list']) && is_array($sec['list'])) {
            foreach ($sec['list'] as $li) {
                $li = trim((string) $li);
                if ($li !== '') {
                    $chunks[] = '- ' . $li;
                }
            }
        }
    }
    $singleContent = implode("\n\n", $chunks);
}
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=' . $tabKey)) ?>" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="legal_policy">
    <input type="hidden" name="policy_key" value="<?= e($policyKey) ?>">
    <input type="hidden" name="editor_mode" value="<?= $isSingleMode ? 'single' : 'sections' ?>">

    <!-- Header -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-base font-bold text-white"><?= e($policy['title'] ?? 'Policy Page') ?></h2>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider <?= $isDbConnected ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-300 border border-amber-500/30' ?>">
                    <span class="w-1.5 h-1.5 rounded-full <?= $isDbConnected ? 'bg-emerald-400' : 'bg-amber-400' ?>"></span>
                    <?= $isDbConnected ? 'MySQL Synced' : 'JSON Fallback' ?>
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1">
                <?= $isSingleMode
                    ? 'Single-page editor — write or paste the complete policy content at once and click Save.'
                    : 'Manage page title, intro paragraph, and policy sections stored in MySQL.' ?>
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="<?= e(url('?page=' . $policyKey)) ?>" target="_blank" rel="noopener noreferrer"
               class="px-4 py-2 rounded-full border border-white/15 text-xs font-semibold text-slate-200 hover:bg-white/5 transition-colors">
                Open Page ↗
            </a>
            <button type="submit"
                    class="px-6 py-2 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                Save Policy
            </button>
        </div>
    </div>

    <?php if ($isSingleMode): ?>
        <!-- Single Full-Page Editor (Privacy Policy & Terms of Service) -->
        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 sm:p-6 space-y-4">
            <div>
                <label class="block text-xs text-slate-400 mb-1">Page Title</label>
                <input type="text" name="title" value="<?= e($policy['title'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm font-semibold text-white focus:border-yellow-300 focus:outline-none">
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                    <label class="block text-xs text-slate-400">Full Page Content</label>
                    <span class="text-[11px] text-slate-500">Supports <code class="text-yellow-300">## Heading</code>, <code class="text-yellow-300">### Subheading</code>, and <code class="text-yellow-300">- Bullet</code></span>
                </div>
                <textarea name="content" rows="20" placeholder="Write or paste the entire policy document here..."
                          class="w-full rounded-xl bg-neutral-950 border border-white/10 px-4 py-3 text-sm text-slate-100 leading-relaxed focus:border-yellow-300 focus:outline-none font-sans"><?= e($singleContent) ?></textarea>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                    Save Policy
                </button>
            </div>
        </div>
    <?php else: ?>
        <!-- Section-by-Section Editor (Refund Policy) -->
        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 sm:p-6 space-y-4">
            <div>
                <label class="block text-xs text-slate-400 mb-1">Page Title</label>
                <input type="text" name="title" value="<?= e($policy['title'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm font-semibold text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Intro Paragraph (Optional)</label>
                <textarea name="intro" rows="3" placeholder="Opening paragraph shown before the sections..."
                          class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-xs sm:text-sm text-slate-200 focus:border-yellow-300 focus:outline-none"><?= e($policy['intro'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-bold text-white">Policy Sections (<?= count($sections) ?>)</h3>
                <button type="button" id="add-policy-section-btn"
                        class="px-4 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-white hover:bg-white/15 transition-colors">
                    + Add Section
                </button>
            </div>

            <div id="policy-sections-list" class="space-y-4">
                <?php foreach ($sections as $idx => $sec):
                    $listText = !empty($sec['list']) && is_array($sec['list']) ? implode("\n", $sec['list']) : '';
                ?>
                    <div class="policy-section-card rounded-2xl bg-neutral-900 border border-white/10 p-5 space-y-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-yellow-300">Section #<?= $idx + 1 ?></span>
                            <button type="button" class="remove-policy-section-btn px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-[11px] font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors">
                                Remove
                            </button>
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Heading</label>
                            <input type="text" name="sections[<?= (int) $idx ?>][heading]" value="<?= e($sec['heading'] ?? '') ?>"
                                   placeholder="e.g. 1. Cancellation Requests"
                                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Body Text</label>
                            <textarea name="sections[<?= (int) $idx ?>][body]" rows="3"
                                      class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs sm:text-sm text-slate-200 focus:border-yellow-300 focus:outline-none"><?= e($sec['body'] ?? '') ?></textarea>
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Numbered List Items (Optional — one item per line)</label>
                            <textarea name="sections[<?= (int) $idx ?>][list]" rows="2" placeholder="Optional list points..."
                                      class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"><?= e($listText) ?></textarea>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="rounded-2xl bg-neutral-900 border border-white/10 px-5 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-3">
            <button type="button" id="add-policy-section-btn-bottom"
                    class="px-4 py-2 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-white hover:bg-white/15 transition-colors">
                + Add Section
            </button>
            <button type="submit"
                    class="px-6 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                Save Policy
            </button>
        </div>

        <script>
        (function () {
            const list = document.getElementById('policy-sections-list');
            if (!list) return;
            let nextIdx = list.querySelectorAll('.policy-section-card').length;

            function addSection() {
                const idx = nextIdx++;
                const card = document.createElement('div');
                card.className = 'policy-section-card rounded-2xl bg-neutral-900 border border-yellow-300/30 p-5 space-y-3';
                card.innerHTML = `
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-yellow-300">New Section #${idx + 1}</span>
                        <button type="button" class="remove-policy-section-btn px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-[11px] font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors">
                            Remove
                        </button>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Heading</label>
                        <input type="text" name="sections[${idx}][heading]" value="" placeholder="Section heading..."
                               class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Body Text</label>
                        <textarea name="sections[${idx}][body]" rows="3" placeholder="Section details..."
                                  class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs sm:text-sm text-slate-200 focus:border-yellow-300 focus:outline-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Numbered List Items (Optional — one item per line)</label>
                        <textarea name="sections[${idx}][list]" rows="2" placeholder="Optional list points..."
                                  class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"></textarea>
                    </div>
                `;
                list.appendChild(card);
                card.scrollIntoView({ behavior: 'smooth', block: 'center' });
                card.querySelector('input')?.focus();
            }

            document.getElementById('add-policy-section-btn')?.addEventListener('click', addSection);
            document.getElementById('add-policy-section-btn-bottom')?.addEventListener('click', addSection);
            list.addEventListener('click', (e) => {
                const rm = e.target.closest('.remove-policy-section-btn');
                if (rm) rm.closest('.policy-section-card')?.remove();
            });
        })();
        </script>
    <?php endif; ?>
</form>
