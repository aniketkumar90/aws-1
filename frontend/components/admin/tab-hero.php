<?php
/**
 * Admin Tab: Hero Banner & Image Manager
 *
 * @var array $siteContent
 */
$hero = $siteContent['hero'] ?? [];
$features = $hero['features'] ?? [];
$bgTheme = $hero['bgTheme'] ?? 'sky';
$bannerThemes = [
    'sky'     => 'Sky Blue Gradient (Default)',
    'royal'   => 'Royal Blue Gradient',
    'dark'    => 'Midnight Dark Slate',
    'emerald' => 'Teal Emerald Gradient',
];
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=hero')) ?>" enctype="multipart/form-data" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="hero">

    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-white">Hero Banner Content &amp; 3D Image</h2>
                <p class="text-xs text-slate-400 mt-0.5">Update headline, CTA buttons, and center 3D image.</p>
            </div>
            <button type="submit" class="px-5 py-2 rounded-full bg-[#e2ff3d] text-black text-xs font-bold uppercase tracking-wider hover:bg-[#d8f52e] transition-colors">
                Save Hero
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Heading</label>
                    <input
                        type="text"
                        name="heading"
                        value="<?= e($hero['heading'] ?? '') ?>"
                        class="w-full rounded-xl bg-neutral-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#e2ff3d]"
                    >
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Subheading</label>
                    <textarea
                        name="subheading"
                        rows="3"
                        class="w-full rounded-xl bg-neutral-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-[#e2ff3d]"
                    ><?= e($hero['subheading'] ?? '') ?></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Primary Button</label>
                        <input type="text" name="primary_label" value="<?= e($hero['primaryCta']['label'] ?? '') ?>" class="w-full rounded-xl bg-neutral-800 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Primary Link</label>
                        <input type="text" name="primary_href" value="<?= e($hero['primaryCta']['href'] ?? '') ?>" class="w-full rounded-xl bg-neutral-800 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Secondary Button</label>
                        <input type="text" name="secondary_label" value="<?= e($hero['secondaryCta']['label'] ?? '') ?>" class="w-full rounded-xl bg-neutral-800 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Secondary Link</label>
                        <input type="text" name="secondary_href" value="<?= e($hero['secondaryCta']['href'] ?? '') ?>" class="w-full rounded-xl bg-neutral-800 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Banner Gradient Theme</label>
                    <select name="hero_bg_theme" class="w-full rounded-xl bg-neutral-800 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#e2ff3d]">
                        <?php foreach ($bannerThemes as $tKey => $tLabel): ?>
                            <option value="<?= e($tKey) ?>" <?= $bgTheme === $tKey ? 'selected' : '' ?>><?= e($tLabel) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Center 3D Image Upload + URL + Preset Selector -->
            <div class="rounded-xl bg-neutral-800/60 border border-white/10 p-4 space-y-3">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Center 3D Image (800×800 px)</label>
                <div class="h-44 rounded-xl bg-gradient-to-br from-emerald-800/40 via-sky-900/40 to-slate-900/60 border border-white/10 overflow-hidden flex items-center justify-center p-2">
                    <img id="hero-center-preview" src="<?= e($hero['centerImage'] ?? '') ?>" alt="Center Preview" class="max-h-full object-contain">
                </div>
                <div>
                    <label class="block text-[11px] text-slate-400 mb-1">Upload New Image (JPG/PNG/WEBP)</label>
                    <input type="file" name="center_image_file" accept="image/*" class="w-full text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-[#e2ff3d] file:text-black file:font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] text-slate-400 mb-1">Or Image URL</label>
                    <input type="text" id="hero-center-url-input" name="center_image_url" value="<?= e($hero['centerImage'] ?? '') ?>" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white">
                </div>
                <?php
                $heroPresets = [
                    [
                        'label' => 'Glass Rings (CRM / HRMS)',
                        'url'   => url('frontend/assets/images/hero2-centerpiece-clean.png') . '?v=2',
                    ],
                    [
                        'label' => 'Geometric Blocks',
                        'url'   => url('frontend/assets/images/hero2-centerpiece-blocks.png') . '?v=4',
                    ],
                    [
                        'label' => 'Addymize 3D Logo',
                        'url'   => url('frontend/assets/images/hero2-centerpiece-logo3d.png') . '?v=6',
                    ],
                ];
                $currentCenter = (string) ($hero['centerImage'] ?? '');
                ?>
                <div class="pt-1 space-y-2">
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Or Pick a 3D Design Preset</label>
                    <div class="grid grid-cols-3 gap-2">
                        <?php foreach ($heroPresets as $preset):
                            $isPresetActive = ($currentCenter !== '' && str_contains($currentCenter, basename($preset['url'])));
                        ?>
                            <button
                                type="button"
                                data-hero-preset="<?= e($preset['url']) ?>"
                                class="hero-preset-btn group rounded-xl border p-2 text-left transition-all <?= $isPresetActive ? 'border-[#e2ff3d] bg-[#e2ff3d]/10' : 'border-white/10 bg-neutral-900/70 hover:border-white/30' ?>"
                            >
                                <div class="h-16 rounded-lg bg-gradient-to-br from-emerald-800/40 via-sky-900/40 to-slate-900/60 flex items-center justify-center p-1 overflow-hidden">
                                    <img src="<?= e($preset['url']) ?>" alt="<?= e($preset['label']) ?>" class="max-h-full object-contain">
                                </div>
                                <p class="text-[11px] font-semibold text-slate-200 mt-1.5 truncate"><?= e($preset['label']) ?></p>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <script>
            (function () {
                const urlInput = document.getElementById('hero-center-url-input');
                const preview = document.getElementById('hero-center-preview');
                const btns = Array.from(document.querySelectorAll('.hero-preset-btn'));
                btns.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const presetUrl = btn.getAttribute('data-hero-preset') || '';
                        if (urlInput) urlInput.value = presetUrl;
                        if (preview) preview.src = presetUrl;
                        btns.forEach((b) => {
                            const act = b === btn;
                            b.classList.toggle('border-[#e2ff3d]', act);
                            b.classList.toggle('bg-[#e2ff3d]/10', act);
                            b.classList.toggle('border-white/10', !act);
                            b.classList.toggle('bg-neutral-900/70', !act);
                        });
                    });
                });
                urlInput?.addEventListener('input', () => {
                    if (preview && urlInput.value.trim()) preview.src = urlInput.value.trim();
                });
            })();
            </script>
        </div>
    </div>

    <!-- 3 Right-Side Accordion Cards -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6">
        <h3 class="text-base font-bold text-white mb-4">Hero Accordion Cards (3 Cards · Image size: 900×600 px)</h3>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <?php foreach ($features as $idx => $feat): ?>
                <div class="rounded-xl bg-neutral-800/70 border border-white/10 p-4 space-y-3">
                    <div class="h-32 rounded-lg overflow-hidden bg-slate-900">
                        <img src="<?= e($feat['thumb'] ?? '') ?>" alt="Card <?= (int) $idx + 1 ?>" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Card Title</label>
                        <input type="text" name="features[<?= (int) $idx ?>][title]" value="<?= e($feat['title'] ?? '') ?>" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Description</label>
                        <textarea name="features[<?= (int) $idx ?>][detail]" rows="2" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white"><?= e($feat['detail'] ?? '') ?></textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Upload Card Image</label>
                        <input type="file" name="feature_files[<?= (int) $idx ?>]" accept="image/*" class="w-full text-[11px] text-slate-300 file:mr-2 file:py-1 file:px-2.5 file:rounded-full file:border-0 file:bg-white/15 file:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Or Image URL</label>
                        <input type="text" name="features[<?= (int) $idx ?>][thumb_url]" value="<?= e($feat['thumb'] ?? '') ?>" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs text-white">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</form>
