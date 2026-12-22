<?php
/**
 * Admin Tab: Hero Banner & Image Manager
 *
 * @var array $siteContent
 */
$hero = $siteContent['hero'] ?? [];
$features = $hero['features'] ?? [];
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
            </div>

            <!-- Center 3D Image Upload + URL -->
            <div class="rounded-xl bg-neutral-800/60 border border-white/10 p-4 space-y-3">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Center 3D Image</label>
                <div class="h-44 rounded-xl bg-sky-950/50 border border-white/10 overflow-hidden flex items-center justify-center">
                    <img src="<?= e($hero['centerImage'] ?? '') ?>" alt="Center Preview" class="max-h-full object-contain">
                </div>
                <div>
                    <label class="block text-[11px] text-slate-400 mb-1">Upload New Image (JPG/PNG/WEBP)</label>
                    <input type="file" name="center_image_file" accept="image/*" class="w-full text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-[#e2ff3d] file:text-black file:font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] text-slate-400 mb-1">Or Image URL</label>
                    <input type="text" name="center_image_url" value="<?= e($hero['centerImage'] ?? '') ?>" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white">
                </div>
            </div>
        </div>
    </div>

    <!-- 3 Right-Side Accordion Cards -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6">
        <h3 class="text-base font-bold text-white mb-4">Hero Accordion Cards (3 Cards)</h3>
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
