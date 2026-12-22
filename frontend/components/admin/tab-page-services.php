<?php
/**
 * Admin Tab: Services Page Manager (Controls ?page=services)
 *
 * @var array $servicesPageData
 */
$hero         = $servicesPageData['hero'] ?? [];
$services     = $servicesPageData['services'] ?? [];
$process      = $servicesPageData['process'] ?? [];
$technologies = $servicesPageData['technologies'] ?? [];
$faqs         = $servicesPageData['faqs'] ?? [];

$colorOptions = [
    'blue'    => 'Ocean Blue',
    'emerald' => 'Fresh Emerald',
    'amber'   => 'Warm Amber',
    'rose'    => 'Soft Rose',
    'violet'  => 'Royal Violet',
    'cyan'    => 'Sky Cyan',
];

$detectColorKey = static function (array $srv): string {
    $dot = $srv['dot'] ?? '';
    foreach (['blue', 'emerald', 'amber', 'rose', 'violet', 'cyan'] as $key) {
        if (str_contains($dot, $key)) {
            return $key;
        }
    }
    return 'blue';
};
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=page-services')) ?>" enctype="multipart/form-data" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="page_services">

    <!-- Page Header Card -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-white">Services Page Manager</h2>
            <p class="text-xs text-slate-400 mt-1">Manage the Services page hero banner, 6 service cards, deliverables, and process steps.</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="<?= e(url('?page=services')) ?>" target="_blank" rel="noopener noreferrer"
               class="px-4 py-2 rounded-full border border-white/15 text-xs font-semibold text-slate-200 hover:bg-white/5 transition-colors">
                Open Page ↗
            </a>
            <button type="submit"
                    class="px-5 py-2 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                Save Services Page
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
                <label class="block text-xs text-slate-400 mb-1.5">CTA Button Text</label>
                <input type="text" name="hero_cta_text" value="<?= e($hero['ctaText'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">CTA Button Link</label>
                <input type="text" name="hero_cta_url" value="<?= e($hero['ctaUrl'] ?? '#get-a-quote') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
        </div>
    </div>

    <!-- 6 Service Cards -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <h3 class="text-sm font-bold text-white">Service Cards (<?= count($services) ?> Cards)</h3>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <?php foreach ($services as $idx => $srv):
                $selectedColor = $detectColorKey($srv);
                $delivText = implode("\n", $srv['deliverables'] ?? []);
            ?>
                <div class="rounded-xl bg-neutral-950/70 border border-white/10 p-4 space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Service Title</label>
                            <input type="text" name="services[<?= $idx ?>][title]" value="<?= e($srv['title'] ?? '') ?>"
                                   class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Card Theme</label>
                            <select name="services[<?= $idx ?>][color_key]"
                                    class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white focus:border-yellow-300 focus:outline-none">
                                <?php foreach ($colorOptions as $cKey => $cLabel): ?>
                                    <option value="<?= e($cKey) ?>" <?= $selectedColor === $cKey ? 'selected' : '' ?>>
                                        <?= e($cLabel) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Description</label>
                        <textarea name="services[<?= $idx ?>][description]" rows="2"
                                  class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-white focus:border-yellow-300 focus:outline-none"><?= e($srv['description'] ?? '') ?></textarea>
                    </div>

                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Deliverables (one per line)</label>
                        <textarea name="services[<?= $idx ?>][deliverables]" rows="3"
                                  class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"><?= e($delivText) ?></textarea>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 4 Process Steps -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <h3 class="text-sm font-bold text-white">How We Work (Process Steps)</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ($process as $pIdx => $proc): ?>
                <div class="rounded-xl bg-neutral-950/70 border border-white/10 p-4 space-y-2.5">
                    <span class="text-[11px] font-bold text-yellow-300">STEP <?= e($proc['step'] ?? '') ?></span>
                    <input type="text" name="process[<?= $pIdx ?>][title]" value="<?= e($proc['title'] ?? '') ?>"
                           class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs font-semibold text-white focus:border-yellow-300 focus:outline-none">
                    <textarea name="process[<?= $pIdx ?>][text]" rows="3"
                              class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"><?= e($proc['text'] ?? '') ?></textarea>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Technologies Stack Editor -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-5">
        <div>
            <h3 class="text-sm font-bold text-white">Technologies We Work With</h3>
            <p class="text-xs text-slate-400 mt-0.5">Edit, add, or remove tech items (Name &amp; Icon SVG/PNG URL) for each category.</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <?php foreach ($technologies as $catKey => $catData):
                $catItems = $catData['items'] ?? [];
            ?>
                <div class="rounded-xl bg-neutral-950/70 border border-white/10 p-4 space-y-3" data-tech-cat="<?= e($catKey) ?>">
                    <div class="flex items-center justify-between gap-2">
                        <input type="text" name="technologies[<?= e($catKey) ?>][label]" value="<?= e($catData['label'] ?? ucfirst($catKey)) ?>"
                               class="rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs font-bold text-yellow-300 focus:border-yellow-300 focus:outline-none">
                        <button type="button" class="add-tech-item-btn px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-white hover:bg-white/15 transition-colors" data-cat="<?= e($catKey) ?>">
                            + Add Tech
                        </button>
                    </div>

                    <div class="tech-items-list space-y-2" data-next-index="<?= count($catItems) ?>">
                        <?php foreach ($catItems as $tIdx => $tItem): ?>
                            <div class="tech-item-row flex items-center gap-2">
                                <img src="<?= e($tItem['icon'] ?? '') ?>" alt="" class="tech-preview-img w-6 h-6 rounded bg-white p-0.5 object-contain shrink-0">
                                <input type="text" name="technologies[<?= e($catKey) ?>][items][<?= $tIdx ?>][name]" value="<?= e($tItem['name'] ?? '') ?>"
                                       placeholder="Tech name"
                                       class="w-24 sm:w-28 rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                                <input type="text" name="technologies[<?= e($catKey) ?>][items][<?= $tIdx ?>][icon]" value="<?= e($tItem['icon'] ?? '') ?>"
                                       placeholder="Icon URL"
                                       class="flex-1 min-w-0 rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none">
                                <label class="cursor-pointer px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/15 text-[11px] font-semibold text-slate-200 transition-colors shrink-0">
                                    Upload
                                    <input type="file" name="tech_icon_file[<?= e($catKey) ?>][<?= $tIdx ?>]" accept="image/*,.svg" class="hidden tech-file-input">
                                </label>
                                <button type="button" class="remove-row-btn px-2 py-1.5 rounded-lg bg-rose-500/15 text-rose-300 hover:bg-rose-500/25 text-[11px] font-semibold shrink-0" title="Remove">
                                    ✕
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- FAQs Editor -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-white">Frequently Asked Questions (FAQs)</h3>
                <p class="text-xs text-slate-400 mt-0.5">Edit, add, or remove questions and answers.</p>
            </div>
            <button type="button" id="add-faq-btn"
                    class="px-4 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-white hover:bg-white/15 transition-colors self-start sm:self-auto">
                + Add FAQ
            </button>
        </div>

        <div id="faqs-list-container" class="space-y-3" data-next-index="<?= count($faqs) ?>">
            <?php foreach ($faqs as $fIdx => $faq): ?>
                <div class="faq-item-row rounded-xl bg-neutral-950/70 border border-white/10 p-4 space-y-2.5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-yellow-300">FAQ #<?= $fIdx + 1 ?></span>
                        <button type="button" class="remove-faq-btn px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-[11px] font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors">
                            Remove
                        </button>
                    </div>
                    <input type="text" name="faqs[<?= $fIdx ?>][q]" value="<?= e($faq['q'] ?? '') ?>"
                           placeholder="Question"
                           class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs font-semibold text-white focus:border-yellow-300 focus:outline-none">
                    <textarea name="faqs[<?= $fIdx ?>][a]" rows="2"
                              placeholder="Answer"
                              class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"><?= e($faq['a'] ?? '') ?></textarea>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Bottom Save Bar -->
    <div class="flex justify-end">
        <button type="submit"
                class="px-6 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
            Save Services Page
        </button>
    </div>
</form>

<script>
(function () {
    document.querySelectorAll('.add-tech-item-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const cat = btn.getAttribute('data-cat');
            const box = btn.closest('[data-tech-cat]')?.querySelector('.tech-items-list');
            if (!box) return;
            const idx = parseInt(box.getAttribute('data-next-index') || '0', 10);
            box.setAttribute('data-next-index', String(idx + 1));

            const row = document.createElement('div');
            row.className = 'tech-item-row flex items-center gap-2';
            row.innerHTML = `
                <img src="" alt="" class="tech-preview-img w-6 h-6 rounded bg-white/10 p-0.5 object-contain shrink-0">
                <input type="text" name="technologies[${cat}][items][${idx}][name]" value=""
                       placeholder="Tech name"
                       class="w-24 sm:w-28 rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                <input type="text" name="technologies[${cat}][items][${idx}][icon]" value=""
                       placeholder="Icon SVG/PNG URL"
                       class="flex-1 min-w-0 rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none">
                <label class="cursor-pointer px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/15 text-[11px] font-semibold text-slate-200 transition-colors shrink-0">
                    Upload
                    <input type="file" name="tech_icon_file[${cat}][${idx}]" accept="image/*,.svg" class="hidden tech-file-input">
                </label>
                <button type="button" class="remove-row-btn px-2 py-1.5 rounded-lg bg-rose-500/15 text-rose-300 hover:bg-rose-500/25 text-[11px] font-semibold shrink-0" title="Remove">
                    ✕
                </button>
            `;
            box.appendChild(row);
        });
    });

    document.addEventListener('change', function (e) {
        const input = e.target.closest('.tech-file-input');
        if (!input || !input.files || !input.files[0]) return;
        const row = input.closest('.tech-item-row');
        const img = row?.querySelector('.tech-preview-img');
        if (img) {
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('bg-white/10');
            img.classList.add('bg-white');
        }
    });

    document.addEventListener('click', function (e) {
        const rmTech = e.target.closest('.remove-row-btn');
        if (rmTech) {
            rmTech.closest('.tech-item-row')?.remove();
            return;
        }
        const rmFaq = e.target.closest('.remove-faq-btn');
        if (rmFaq) {
            rmFaq.closest('.faq-item-row')?.remove();
        }
    });

    const faqContainer = document.getElementById('faqs-list-container');
    document.getElementById('add-faq-btn')?.addEventListener('click', function () {
        if (!faqContainer) return;
        const idx = parseInt(faqContainer.getAttribute('data-next-index') || '0', 10);
        faqContainer.setAttribute('data-next-index', String(idx + 1));

        const card = document.createElement('div');
        card.className = 'faq-item-row rounded-xl bg-neutral-950/70 border border-yellow-300/30 p-4 space-y-2.5';
        card.innerHTML = `
            <div class="flex items-center justify-between gap-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-yellow-300">New FAQ #${idx + 1}</span>
                <button type="button" class="remove-faq-btn px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-[11px] font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors">
                    Remove
                </button>
            </div>
            <input type="text" name="faqs[${idx}][q]" value=""
                   placeholder="Enter question..."
                   class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs font-semibold text-white focus:border-yellow-300 focus:outline-none">
            <textarea name="faqs[${idx}][a]" rows="2"
                      placeholder="Enter answer..."
                      class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"></textarea>
        `;
        faqContainer.appendChild(card);
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
})();
</script>
</form>
