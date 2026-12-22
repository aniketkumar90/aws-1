<?php
/**
 * Admin Tab: About Page Manager (Controls ?page=about)
 *
 * @var array $aboutPageData
 */
$hero      = $aboutPageData['hero'] ?? [];
$intro     = $aboutPageData['intro'] ?? [];
$blocks    = $aboutPageData['blocks'] ?? [];
$whyChoose = $aboutPageData['whyChoose'] ?? [];
$office    = $aboutPageData['office'] ?? [];
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=page-about')) ?>" enctype="multipart/form-data" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="page_about">

    <!-- Header -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-white">About Page Manager</h2>
            <p class="text-xs text-slate-400 mt-1">Manage About Us intro, What We Stand For, Our Mission, Our Vision, Why Choose Addymize, and office info.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="<?= e(url('?page=about')) ?>" target="_blank" rel="noopener noreferrer"
               class="px-4 py-2 rounded-full border border-white/15 text-xs font-semibold text-slate-200 hover:bg-white/5 transition-colors">
                Open Page ↗
            </a>
            <button type="submit"
                    class="px-5 py-2 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                Save About Page
            </button>
        </div>
    </div>

    <!-- Hero Banner -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <h3 class="text-sm font-bold text-white">Hero Banner</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-xs text-slate-400 mb-1.5">Heading</label>
                <input type="text" name="hero_heading" value="<?= e($hero['heading'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs text-slate-400 mb-1.5">Subheading</label>
                <textarea name="hero_subheading" rows="2"
                          class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none"><?= e($hero['subheading'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">CTA Text</label>
                <input type="text" name="hero_cta_text" value="<?= e($hero['ctaText'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">CTA Link</label>
                <input type="text" name="hero_cta_url" value="<?= e($hero['ctaUrl'] ?? '#get-a-quote') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
        </div>
    </div>

    <!-- About Us Intro (3 Paragraphs) -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-3">
        <h3 class="text-sm font-bold text-white">About Us Intro (3 Paragraphs)</h3>
        <?php
        $introParas = $intro['paragraphs'] ?? ['', '', ''];
        for ($i = 0; $i < 3; $i++):
        ?>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Paragraph <?= $i + 1 ?></label>
                <textarea name="intro_paragraphs[<?= $i ?>]" rows="2"
                          class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none"><?= e($introParas[$i] ?? '') ?></textarea>
            </div>
        <?php endfor; ?>
    </div>

    <!-- What We Stand For, Our Mission, Our Vision -->
    <?php foreach ($blocks as $bIdx => $block): ?>
        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
            <h3 class="text-sm font-bold text-white"><?= e($block['title'] ?? 'Section #' . ($bIdx + 1)) ?></h3>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div class="lg:col-span-2 space-y-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Section Title</label>
                        <input type="text" name="blocks[<?= $bIdx ?>][title]" value="<?= e($block['title'] ?? '') ?>"
                               class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Paragraphs (one per line)</label>
                        <textarea name="blocks[<?= $bIdx ?>][paragraphs]" rows="4"
                                  class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-yellow-300 focus:outline-none"><?= e(implode("\n", $block['paragraphs'] ?? [])) ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Checklist Points (optional, one per line)</label>
                        <textarea name="blocks[<?= $bIdx ?>][points]" rows="3"
                                  class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"><?= e(implode("\n", $block['points'] ?? [])) ?></textarea>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-xs text-slate-400">Section Image</label>
                    <div class="rounded-xl overflow-hidden border border-white/10 bg-neutral-950 aspect-video">
                        <img src="<?= e($block['image'] ?? '') ?>" alt="<?= e($block['title'] ?? '') ?>" class="w-full h-full object-cover">
                    </div>
                    <input type="file" name="block_image_file[<?= $bIdx ?>]" accept="image/*"
                           class="block w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-yellow-300 file:text-neutral-950 hover:file:bg-yellow-200">
                    <input type="text" name="blocks[<?= $bIdx ?>][image_url]" value="<?= e($block['image'] ?? '') ?>"
                           placeholder="Or Image URL"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3 py-2 text-xs text-white focus:border-yellow-300 focus:outline-none">
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Why Choose Addymize -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <h3 class="text-sm font-bold text-white">Why Choose Addymize</h3>
        <div>
            <label class="block text-xs text-slate-400 mb-1">Subheading</label>
            <input type="text" name="why_subheading" value="<?= e($whyChoose['subheading'] ?? '') ?>"
                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php foreach (['left' => 'Left Cards', 'right' => 'Right Cards'] as $side => $sideLabel): ?>
                <?php foreach (($whyChoose[$side] ?? []) as $wIdx => $wItem): ?>
                    <div class="rounded-xl bg-neutral-950/70 border border-white/10 p-4 space-y-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-yellow-300"><?= e($sideLabel) ?> #<?= $wIdx + 1 ?></span>
                        <input type="text" name="why_<?= $side ?>[<?= $wIdx ?>][title]" value="<?= e($wItem['title'] ?? '') ?>"
                               class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs font-semibold text-white focus:border-yellow-300 focus:outline-none">
                        <textarea name="why_<?= $side ?>[<?= $wIdx ?>][text]" rows="2"
                                  class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"><?= e($wItem['text'] ?? '') ?></textarea>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Registered Office -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <h3 class="text-sm font-bold text-white">Registered Office</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-3">
                <label class="block text-xs text-slate-400 mb-1.5">Office Address</label>
                <input type="text" name="office_address" value="<?= e($office['address'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Office Title</label>
                <input type="text" name="office_title" value="<?= e($office['title'] ?? 'Registered Office') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Email</label>
                <input type="email" name="office_email" value="<?= e($office['email'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Phone</label>
                <input type="text" name="office_phone" value="<?= e($office['phone'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
        </div>
    </div>
</form>
