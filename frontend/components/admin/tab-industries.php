<?php
/**
 * Admin Tab: Home Industries / Fields We Have Worked In Manager
 *
 * @var array $siteContent
 */
$indData = $siteContent['industries'] ?? (require BACKEND_PATH . '/data/home2-industries.php');
$items   = $indData['industries'] ?? [];

$themeOptions = [
    'bg-emerald-50/75 border-emerald-200/80 hover:border-emerald-400' => 'Fresh Mint',
    'bg-amber-50/80 border-amber-200/80 hover:border-amber-400'       => 'Warm Amber',
    'bg-rose-50/80 border-rose-200/80 hover:border-rose-400'          => 'Soft Rose',
    'bg-green-50/75 border-green-200/80 hover:border-green-400'       => 'Light Green',
    'bg-violet-50/80 border-violet-200/80 hover:border-violet-400'    => 'Soft Violet',
    'bg-sky-50/80 border-sky-200/80 hover:border-sky-400'             => 'Sky Blue',
    'bg-fuchsia-50/75 border-fuchsia-200/80 hover:border-fuchsia-400' => 'Berry Pink',
    'bg-cyan-50/75 border-cyan-200/80 hover:border-cyan-400'          => 'Ice Cyan',
];
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=industries')) ?>" enctype="multipart/form-data" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="industries">

    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-white">Fields We Have Worked In (<?= count($items) ?> Cards)</h2>
            <p class="text-xs text-slate-400 mt-1">Manage section heading, card text, color theme, and optional background image (600×400 px) for each field.</p>
        </div>
        <button type="submit"
                class="px-5 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors shrink-0">
            Save Industries
        </button>
    </div>

    <!-- Section Heading -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Heading Prefix</label>
            <input type="text" name="heading_prefix" value="<?= e($indData['headingPrefix'] ?? 'Fields We Have') ?>"
                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Heading Highlight</label>
            <input type="text" name="heading_highlight" value="<?= e($indData['headingHighlight'] ?? 'Worked In') ?>"
                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
        </div>
    </div>

    <!-- 8 Industry Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <?php foreach ($items as $idx => $item):
            $curTheme = $item['cardTheme'] ?? '';
            $bgImg    = $item['bgImage'] ?? '';
        ?>
            <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Field Title</label>
                        <input type="text" name="industries[<?= $idx ?>][title]" value="<?= e($item['title'] ?? '') ?>"
                               class="w-full rounded-lg bg-neutral-950 border border-white/10 px-3 py-2 text-xs font-semibold text-white focus:border-yellow-300 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Color Theme</label>
                        <select name="industries[<?= $idx ?>][cardTheme]"
                                class="w-full rounded-lg bg-neutral-950 border border-white/10 px-3 py-2 text-xs text-white focus:border-yellow-300 focus:outline-none">
                            <?php foreach ($themeOptions as $tVal => $tLabel): ?>
                                <option value="<?= e($tVal) ?>" <?= $curTheme === $tVal ? 'selected' : '' ?>><?= e($tLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1">Description</label>
                    <textarea name="industries[<?= $idx ?>][text]" rows="2"
                              class="w-full rounded-lg bg-neutral-950 border border-white/10 px-3 py-2 text-xs text-white focus:border-yellow-300 focus:outline-none"><?= e($item['text'] ?? '') ?></textarea>
                </div>

                <div class="pt-1 space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs text-slate-400">Background Image (Optional)</label>
                        <?php if ($bgImg !== ''): ?>
                            <img src="<?= e($bgImg) ?>" alt="" class="w-10 h-6 rounded object-cover border border-white/15">
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="file" name="industry_bg_file[<?= $idx ?>]" accept="image/*"
                               class="block w-full sm:w-44 text-xs text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[11px] file:font-semibold file:bg-yellow-300 file:text-neutral-950 hover:file:bg-yellow-200 shrink-0">
                        <input type="text" name="industries[<?= $idx ?>][bg_image_url]" value="<?= e($bgImg) ?>"
                               placeholder="Or paste background image URL (leave blank for clean pastel)"
                               class="flex-1 min-w-0 rounded-lg bg-neutral-950 border border-white/10 px-3 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</form>
