<?php
/**
 * Admin Tab: Home Case Studies / Our Works Manager
 *
 * @var array $siteContent
 */
$works      = $siteContent['works'] ?? (require BACKEND_PATH . '/data/home2-works.php');
$categories = $works['categories'] ?? [];
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=works')) ?>" enctype="multipart/form-data" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="works">

    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-white">Case Studies Manager</h2>
            <p class="text-xs text-slate-400 mt-1">Manage Case Studies heading, category tabs, project titles, links, and project images (1000×650 px).</p>
        </div>
        <button type="submit"
                class="px-5 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors shrink-0">
            Save Case Studies
        </button>
    </div>

    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6">
        <label class="block text-xs text-slate-400 mb-1.5">Section Heading</label>
        <input type="text" name="works_heading" value="<?= e($works['heading'] ?? '') ?>"
               class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
    </div>

    <?php foreach ($categories as $cIdx => $cat): ?>
        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h3 class="text-sm font-bold text-white">Category: <?= e($cat['label'] ?? '') ?></h3>
                <div class="w-full sm:w-56">
                    <input type="text" name="categories[<?= $cIdx ?>][label]" value="<?= e($cat['label'] ?? '') ?>"
                           placeholder="Tab Label"
                           class="w-full rounded-lg bg-neutral-950 border border-white/10 px-3 py-1.5 text-xs font-semibold text-yellow-300 focus:border-yellow-300 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <?php foreach (($cat['projects'] ?? []) as $pIdx => $proj): ?>
                    <div class="rounded-xl bg-neutral-950/70 border border-white/10 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Project #<?= $pIdx + 1 ?></span>
                            <img src="<?= e($proj['image'] ?? '') ?>" alt="" class="w-12 h-8 rounded object-cover border border-white/10">
                        </div>
                        <input type="text" name="categories[<?= $cIdx ?>][projects][<?= $pIdx ?>][title]" value="<?= e($proj['title'] ?? '') ?>"
                               placeholder="Project Title"
                               class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs font-semibold text-white focus:border-yellow-300 focus:outline-none">
                        <input type="text" name="categories[<?= $cIdx ?>][projects][<?= $pIdx ?>][href]" value="<?= e($proj['href'] ?? '#case-studies') ?>"
                               placeholder="Project Link"
                               class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none">
                        <div class="flex flex-col sm:flex-row gap-2">
                            <input type="file" name="works_proj_file[<?= $cIdx ?>][<?= $pIdx ?>]" accept="image/*"
                                   class="block w-full sm:w-40 text-xs text-slate-400 file:mr-2 file:py-1 file:px-2.5 file:rounded-full file:border-0 file:text-[11px] file:font-semibold file:bg-yellow-300 file:text-neutral-950 hover:file:bg-yellow-200 shrink-0">
                            <input type="text" name="categories[<?= $cIdx ?>][projects][<?= $pIdx ?>][image_url]" value="<?= e($proj['image'] ?? '') ?>"
                                   placeholder="Image URL"
                                   class="flex-1 min-w-0 rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</form>
