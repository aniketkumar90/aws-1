<?php
/**
 * Admin Tab: Overview (Section Visibility Toggles + Trust Stats)
 *
 * @var array $siteContent
 */
$sections = $siteContent['sectionsEnabled'] ?? [];
$stats = $siteContent['stats'] ?? [];

$sectionLabels = [
    'banner' => ['title' => 'Hero Banner', 'desc' => 'Sky-blue 3D centerpiece hero & 3 accordion cards'],
    'stats' => ['title' => 'Trust Stats Strip', 'desc' => '4 key metrics bar overlapping the hero banner'],
    'about' => ['title' => 'About Us (What We Do)', 'desc' => 'Company overview, 4 capability cards & team image'],
    'products' => ['title' => 'Launched Products', 'desc' => '4 product showcase cards'],
    'services' => ['title' => 'Our Services', 'desc' => '4 service showcase cards'],
];
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=overview')) ?>" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="overview">

    <!-- Section Visibility Controls -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-lg font-bold text-white">Home Page Sections Control</h2>
                <p class="text-xs text-slate-400 mt-0.5">Show or hide any Home page section in one click.</p>
            </div>
            <button type="submit" class="px-5 py-2 rounded-full bg-[#e2ff3d] text-black text-xs font-bold uppercase tracking-wider hover:bg-[#d8f52e] transition-colors">
                Save Changes
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($sectionLabels as $key => $meta): ?>
                <?php $checked = !empty($sections[$key]); ?>
                <label class="flex items-start justify-between gap-4 rounded-xl bg-neutral-800/70 border border-white/10 p-4 cursor-pointer hover:border-white/25 transition-colors">
                    <div>
                        <span class="block text-sm font-semibold text-white"><?= e($meta['title']) ?></span>
                        <span class="block text-xs text-slate-400 mt-1"><?= e($meta['desc']) ?></span>
                    </div>
                    <input
                        type="checkbox"
                        name="sections[<?= e($key) ?>]"
                        value="1"
                        <?= $checked ? 'checked' : '' ?>
                        class="mt-1 w-5 h-5 accent-[#e2ff3d] rounded cursor-pointer shrink-0"
                    >
                </label>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Trust Stats Editor -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6">
        <h2 class="text-lg font-bold text-white mb-1">Trust Stats Strip</h2>
        <p class="text-xs text-slate-400 mb-5">Edit stats numbers and labels.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ($stats as $idx => $stat): ?>
                <div class="rounded-xl bg-neutral-800/70 border border-white/10 p-4 space-y-3">
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Value</label>
                        <input
                            type="text"
                            name="stats[<?= (int) $idx ?>][value]"
                            value="<?= e($stat['value'] ?? '') ?>"
                            class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-[#e2ff3d]"
                        >
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Label</label>
                        <input
                            type="text"
                            name="stats[<?= (int) $idx ?>][label]"
                            value="<?= e($stat['label'] ?? '') ?>"
                            class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-sm text-white focus:outline-none focus:border-[#e2ff3d]"
                        >
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</form>
