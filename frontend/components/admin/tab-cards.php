<?php
/**
 * Admin Tab: Shared Cards Editor (Products or Services)
 *
 * @var array  $siteContent
 * @var string $cardType ('products' | 'services')
 */
$cardType = $cardType ?? 'products';
$cards = $siteContent[$cardType] ?? [];

$bgPresets = [
    'from-slate-950 via-sky-900 to-cyan-700' => 'Midnight Sky',
    'from-orange-400 via-rose-500 to-indigo-950' => 'Sunset Coral',
    'from-indigo-950 via-violet-800 to-sky-500' => 'Royal Violet',
    'from-emerald-950 via-teal-800 to-cyan-600' => 'Emerald Teal',
    'from-rose-500 via-fuchsia-700 to-slate-950' => 'Berry Fuchsia',
    'from-slate-900 via-blue-900 to-sky-500' => 'Ocean Blue',
    'from-amber-500 via-orange-600 to-stone-950' => 'Warm Amber',
];
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=' . $cardType)) ?>" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="<?= e($cardType) ?>">

    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-lg font-bold text-white"><?= e(ucfirst($cardType)) ?> Cards (4 Cards)</h2>
                <p class="text-xs text-slate-400 mt-0.5">Update each card's title, tag, description, link, and color theme.</p>
            </div>
            <button type="submit" class="px-5 py-2 rounded-full bg-[#e2ff3d] text-black text-xs font-bold uppercase tracking-wider hover:bg-[#d8f52e] transition-colors">
                Save <?= e(ucfirst($cardType)) ?>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <?php foreach ($cards as $idx => $card): ?>
                <div class="rounded-xl bg-neutral-800/70 border border-white/10 p-5 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Tag Label</label>
                            <input type="text" name="cards[<?= (int) $idx ?>][tag]" value="<?= e($card['tag'] ?? '') ?>" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Color Theme</label>
                            <select name="cards[<?= (int) $idx ?>][cardBg]" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white">
                                <?php foreach ($bgPresets as $class => $label): ?>
                                    <option value="<?= e($class) ?>" <?= ($card['cardBg'] ?? '') === $class ? 'selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Card Title</label>
                        <input type="text" name="cards[<?= (int) $idx ?>][title]" value="<?= e($card['title'] ?? '') ?>" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Description</label>
                        <textarea name="cards[<?= (int) $idx ?>][description]" rows="2" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white"><?= e($card['description'] ?? '') ?></textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Button Link</label>
                        <input type="text" name="cards[<?= (int) $idx ?>][href]" value="<?= e($card['href'] ?? '#') ?>" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</form>
