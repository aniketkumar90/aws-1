<?php
/**
 * Reusable Admin Partial: Page Hero Banner Controls
 *
 * @var array $hero
 */
$hero       = $hero ?? [];
$bannerOn   = !isset($hero['enabled']) || !empty($hero['enabled']);
$bgTheme    = $hero['bgTheme'] ?? 'sky';
$bgImage    = trim($hero['bgImage'] ?? '');

$bannerThemes = [
    'sky'     => 'Sky Blue Gradient (Default)',
    'royal'   => 'Royal Blue Gradient',
    'dark'    => 'Midnight Dark Slate',
    'emerald' => 'Teal Emerald Gradient',
];
?>
<div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h3 class="text-sm font-bold text-white">Page Banner Controls</h3>
            <p class="text-xs text-slate-400 mt-0.5">Customize banner visibility, text, CTA button, gradient theme, or background image.</p>
        </div>
        <label class="inline-flex items-center gap-2.5 cursor-pointer px-3.5 py-1.5 rounded-full bg-neutral-950 border border-white/10 self-start sm:self-auto">
            <span class="text-xs font-semibold <?= $bannerOn ? 'text-emerald-400' : 'text-slate-400' ?>">
                <?= $bannerOn ? 'Banner ON' : 'Banner OFF' ?>
            </span>
            <span class="relative inline-flex items-center">
                <input type="checkbox" name="hero_enabled" value="1" class="sr-only peer" <?= $bannerOn ? 'checked' : '' ?>>
                <span class="w-10 h-5 bg-slate-700 rounded-full peer peer-checked:bg-emerald-500 transition-colors"></span>
                <span class="absolute left-0.5 top-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></span>
            </span>
        </label>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs text-slate-400 mb-1.5">Banner Heading</label>
                <input type="text" name="hero_heading" value="<?= e($hero['heading'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs text-slate-400 mb-1.5">Banner Subheading</label>
                <textarea name="hero_subheading" rows="2"
                          class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none"><?= e($hero['subheading'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">CTA Button Text</label>
                <input type="text" name="hero_cta_text" value="<?= e($hero['ctaText'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">CTA Button Link</label>
                <input type="text" name="hero_cta_url" value="<?= e($hero['ctaUrl'] ?? '#get-a-quote') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs text-slate-400 mb-1.5">Banner Gradient Theme (used when no background image is set)</label>
                <select name="hero_bg_theme"
                        class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
                    <?php foreach ($bannerThemes as $tKey => $tLabel): ?>
                        <option value="<?= e($tKey) ?>" <?= $bgTheme === $tKey ? 'selected' : '' ?>><?= e($tLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Banner Background Image -->
        <div class="space-y-3">
            <label class="block text-xs text-slate-400">Banner Background Image (Optional · 1600×500 px)</label>
            <div class="rounded-xl overflow-hidden border border-white/10 bg-neutral-950 aspect-video flex items-center justify-center">
                <?php if ($bgImage !== ''): ?>
                    <img src="<?= e($bgImage) ?>" alt="Banner Background" class="w-full h-full object-cover">
                <?php else: ?>
                    <span class="text-[11px] text-slate-500 px-3 text-center">Using gradient theme (upload or paste URL below)</span>
                <?php endif; ?>
            </div>
            <input type="file" name="hero_bg_file" accept="image/*"
                   class="block w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-yellow-300 file:text-neutral-950 hover:file:bg-yellow-200">
            <input type="text" name="hero_bg_url" value="<?= e($bgImage) ?>"
                   placeholder="Or paste image URL (clear to use gradient)"
                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3 py-2 text-xs text-white focus:border-yellow-300 focus:outline-none">
        </div>
    </div>
</div>
