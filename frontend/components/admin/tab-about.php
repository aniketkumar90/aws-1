<?php
/**
 * Admin Tab: About Us Section & Image Manager
 *
 * @var array $siteContent
 */
$about = $siteContent['about'] ?? [];
$pillars = $about['pillars'] ?? [];
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=about')) ?>" enctype="multipart/form-data" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="about">

    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-white">About Us Section &amp; Team Image</h2>
                <p class="text-xs text-slate-400 mt-0.5">Manage heading, description, 4 capability cards, and right-side image.</p>
            </div>
            <button type="submit" class="px-5 py-2 rounded-full bg-[#e2ff3d] text-black text-xs font-bold uppercase tracking-wider hover:bg-[#d8f52e] transition-colors">
                Save About
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Heading Prefix</label>
                        <input type="text" name="heading_prefix" value="<?= e($about['headingPrefix'] ?? '') ?>" class="w-full rounded-lg bg-neutral-800 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Heading Highlight</label>
                        <input type="text" name="heading_highlight" value="<?= e($about['headingHighlight'] ?? '') ?>" class="w-full rounded-lg bg-neutral-800 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] text-slate-400 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full rounded-lg bg-neutral-800 border border-white/10 px-3 py-2 text-sm text-white"><?= e($about['description'] ?? '') ?></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">CTA Text</label>
                        <input type="text" name="cta_text" value="<?= e($about['ctaText'] ?? '') ?>" class="w-full rounded-lg bg-neutral-800 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">CTA Link</label>
                        <input type="text" name="cta_url" value="<?= e($about['ctaUrl'] ?? '') ?>" class="w-full rounded-lg bg-neutral-800 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Image Badge Title</label>
                        <input type="text" name="badge_title" value="<?= e($about['badgeTitle'] ?? '') ?>" class="w-full rounded-lg bg-neutral-800 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Image Badge Text</label>
                        <input type="text" name="badge_text" value="<?= e($about['badgeText'] ?? '') ?>" class="w-full rounded-lg bg-neutral-800 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                </div>
            </div>

            <!-- About Image Upload + URL -->
            <div class="rounded-xl bg-neutral-800/60 border border-white/10 p-4 space-y-3">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Right Side Image (1000×750 px)</label>
                <div class="h-44 rounded-xl bg-slate-900 border border-white/10 overflow-hidden">
                    <img src="<?= e($about['image'] ?? '') ?>" alt="About Preview" class="w-full h-full object-cover">
                </div>
                <div>
                    <label class="block text-[11px] text-slate-400 mb-1">Upload New Image</label>
                    <input type="file" name="about_image_file" accept="image/*" class="w-full text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-[#e2ff3d] file:text-black file:font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] text-slate-400 mb-1">Or Image URL</label>
                    <input type="text" name="about_image_url" value="<?= e($about['image'] ?? '') ?>" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white">
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Capability Pillars -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6">
        <h3 class="text-base font-bold text-white mb-4">4 Capability Cards</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php foreach ($pillars as $idx => $pillar): ?>
                <div class="rounded-xl bg-neutral-800/70 border border-white/10 p-4 space-y-2.5">
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Title</label>
                        <input type="text" name="pillars[<?= (int) $idx ?>][title]" value="<?= e($pillar['title'] ?? '') ?>" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Short Text</label>
                        <input type="text" name="pillars[<?= (int) $idx ?>][text]" value="<?= e($pillar['text'] ?? '') ?>" class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</form>
