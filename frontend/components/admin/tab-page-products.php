<?php
/**
 * Admin Tab: Products Page Manager (Controls ?page=products)
 *
 * @var array $productsPageData
 */
$hero     = $productsPageData['hero'] ?? [];
$products = $productsPageData['products'] ?? [];
$benefits = $productsPageData['benefits'] ?? [];
$faqs     = $productsPageData['faqs'] ?? [];
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=page-products')) ?>" enctype="multipart/form-data" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="page_products">

    <!-- Page Header Card -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-white">Products Page Manager</h2>
            <p class="text-xs text-slate-400 mt-1">Manage the Products page hero banner, product cards (add/edit/remove), modules, and benefits.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="<?= e(url('?page=products')) ?>" target="_blank" rel="noopener noreferrer"
               class="px-4 py-2 rounded-full border border-white/15 text-xs font-semibold text-slate-200 hover:bg-white/5 transition-colors">
                Open Page ↗
            </a>
            <button type="button" id="add-product-btn"
                    class="px-4 py-2 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-white hover:bg-white/15 transition-colors">
                + Add New Product
            </button>
            <button type="submit"
                    class="px-5 py-2 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                Save Products Page
            </button>
        </div>
    </div>

    <!-- Hero Banner Settings -->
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

    <!-- Products List Container -->
    <div id="products-list-container" class="space-y-6">
        <?php foreach ($products as $idx => $prod): ?>
            <div class="product-editor-card rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-5">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="product-card-heading text-sm font-bold text-white">Product #<?= $idx + 1 ?>: <?= e($prod['title'] ?? '') ?></h3>
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-slate-300">
                            <?= e($prod['id'] ?? 'product') ?>
                        </span>
                        <button type="button" class="remove-product-btn px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-[11px] font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors">
                            Remove
                        </button>
                    </div>
                </div>

                <input type="hidden" name="products[<?= $idx ?>][id]" value="<?= e($prod['id'] ?? '') ?>">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <div class="lg:col-span-2 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-slate-400 mb-1.5">Badge Label</label>
                                <input type="text" name="products[<?= $idx ?>][badge]" value="<?= e($prod['badge'] ?? '') ?>"
                                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs text-slate-400 mb-1.5">Product Title</label>
                                <input type="text" name="products[<?= $idx ?>][title]" value="<?= e($prod['title'] ?? '') ?>"
                                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">Description</label>
                            <textarea name="products[<?= $idx ?>][description]" rows="2"
                                      class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none"><?= e($prod['description'] ?? '') ?></textarea>
                        </div>

                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">CTA Button Text</label>
                            <input type="text" name="products[<?= $idx ?>][ctaText]" value="<?= e($prod['ctaText'] ?? '') ?>"
                                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
                        </div>

                        <!-- 4 Feature Modules -->
                        <div class="pt-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Feature Modules (4)</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <?php
                                $mods = $prod['modules'] ?? [];
                                for ($mIdx = 0; $mIdx < 4; $mIdx++):
                                    $mod = $mods[$mIdx] ?? ['title' => '', 'text' => ''];
                                ?>
                                    <div class="rounded-xl bg-neutral-950/70 border border-white/10 p-3 space-y-2">
                                        <input type="text" name="products[<?= $idx ?>][modules][<?= $mIdx ?>][title]" value="<?= e($mod['title'] ?? '') ?>"
                                               placeholder="Module title"
                                               class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs font-semibold text-white focus:border-yellow-300 focus:outline-none">
                                        <textarea name="products[<?= $idx ?>][modules][<?= $mIdx ?>][text]" rows="2"
                                                  placeholder="Module description"
                                                  class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"><?= e($mod['text'] ?? '') ?></textarea>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Product Image Upload/URL -->
                    <div class="space-y-3">
                        <label class="block text-xs text-slate-400">Product Image</label>
                        <div class="rounded-xl overflow-hidden border border-white/10 bg-neutral-950 aspect-video">
                            <img src="<?= e($prod['image'] ?? '') ?>" alt="<?= e($prod['title'] ?? '') ?>" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Upload New Image</label>
                            <input type="file" name="product_image_file[<?= $idx ?>]" accept="image/*"
                                   class="block w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-yellow-300 file:text-neutral-950 hover:file:bg-yellow-200">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Or Image URL</label>
                            <input type="text" name="products[<?= $idx ?>][image_url]" value="<?= e($prod['image'] ?? '') ?>"
                                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3 py-2 text-xs text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Bottom Add + Save Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-neutral-900 border border-white/10 px-6 py-4">
        <button type="button" id="add-product-btn-bottom"
                class="px-4 py-2 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-white hover:bg-white/15 transition-colors">
            + Add New Product
        </button>
        <button type="submit"
                class="px-6 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
            Save Products Page
        </button>
    </div>

    <!-- Benefits Row -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <h3 class="text-sm font-bold text-white">Why Choose Addymize (4 Benefits)</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ($benefits as $bIdx => $ben): ?>
                <div class="rounded-xl bg-neutral-950/70 border border-white/10 p-4 space-y-2.5">
                    <span class="text-[11px] font-bold text-yellow-300"><?= e($ben['step'] ?? '') ?></span>
                    <input type="text" name="benefits[<?= $bIdx ?>][title]" value="<?= e($ben['title'] ?? '') ?>"
                           class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs font-semibold text-white focus:border-yellow-300 focus:outline-none">
                    <textarea name="benefits[<?= $bIdx ?>][text]" rows="3"
                              class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"><?= e($ben['text'] ?? '') ?></textarea>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- FAQs Editor -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-white">Frequently Asked Questions (FAQs)</h3>
                <p class="text-xs text-slate-400 mt-0.5">Edit, add, or remove FAQs on the Products page.</p>
            </div>
            <button type="button" id="add-product-faq-btn"
                    class="px-4 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-white hover:bg-white/15 transition-colors self-start sm:self-auto">
                + Add FAQ
            </button>
        </div>

        <div id="product-faqs-list-container" class="space-y-3" data-next-index="<?= count($faqs) ?>">
            <?php foreach ($faqs as $fIdx => $faq): ?>
                <div class="product-faq-row rounded-xl bg-neutral-950/70 border border-white/10 p-4 space-y-2.5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-yellow-300">FAQ #<?= $fIdx + 1 ?></span>
                        <button type="button" class="remove-product-faq-btn px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-[11px] font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors">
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
</form>

<script>
(function () {
    const container = document.getElementById('products-list-container');
    if (!container) return;

    let nextIndex = container.querySelectorAll('.product-editor-card').length;

    function createProductCard(idx) {
        const defaultImg = 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1100&q=80';
        const wrapper = document.createElement('div');
        wrapper.className = 'product-editor-card rounded-2xl bg-neutral-900 border border-yellow-300/30 p-6 space-y-5';

        let modulesHtml = '';
        for (let m = 0; m < 4; m++) {
            modulesHtml += `
                <div class="rounded-xl bg-neutral-950/70 border border-white/10 p-3 space-y-2">
                    <input type="text" name="products[${idx}][modules][${m}][title]" value=""
                           placeholder="Module title"
                           class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs font-semibold text-white focus:border-yellow-300 focus:outline-none">
                    <textarea name="products[${idx}][modules][${m}][text]" rows="2"
                              placeholder="Module description"
                              class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"></textarea>
                </div>
            `;
        }

        wrapper.innerHTML = `
            <div class="flex items-center justify-between gap-3">
                <h3 class="product-card-heading text-sm font-bold text-yellow-300">New Product #${idx + 1}</h3>
                <button type="button" class="remove-product-btn px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-[11px] font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors">
                    Remove
                </button>
            </div>
            <input type="hidden" name="products[${idx}][id]" value="">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div class="lg:col-span-2 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">Badge Label</label>
                            <input type="text" name="products[${idx}][badge]" value="" placeholder="e.g. Inventory & Billing"
                                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">Product Title</label>
                            <input type="text" name="products[${idx}][title]" value="" placeholder="e.g. Addymize ERP" required
                                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1.5">Description</label>
                        <textarea name="products[${idx}][description]" rows="2" placeholder="Describe what this product does..."
                                  class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1.5">CTA Button Text</label>
                        <input type="text" name="products[${idx}][ctaText]" value="Request Live Demo"
                               class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
                    </div>
                    <div class="pt-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Feature Modules (4)</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">${modulesHtml}</div>
                    </div>
                </div>
                <div class="space-y-3">
                    <label class="block text-xs text-slate-400">Product Image</label>
                    <div class="rounded-xl overflow-hidden border border-white/10 bg-neutral-950 aspect-video">
                        <img src="${defaultImg}" alt="New Product" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Upload New Image</label>
                        <input type="file" name="product_image_file[${idx}]" accept="image/*"
                               class="block w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-yellow-300 file:text-neutral-950 hover:file:bg-yellow-200">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Or Image URL</label>
                        <input type="text" name="products[${idx}][image_url]" value="${defaultImg}"
                               class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3 py-2 text-xs text-white focus:border-yellow-300 focus:outline-none">
                    </div>
                </div>
            </div>
        `;
        return wrapper;
    }

    function addProduct() {
        const card = createProductCard(nextIndex++);
        container.appendChild(card);
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    document.getElementById('add-product-btn')?.addEventListener('click', addProduct);
    document.getElementById('add-product-btn-bottom')?.addEventListener('click', addProduct);

    container.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-product-btn');
        if (!btn) return;
        const cards = container.querySelectorAll('.product-editor-card');
        if (cards.length <= 1) {
            alert('At least 1 product is required.');
            return;
        }
        btn.closest('.product-editor-card')?.remove();
    });

    const faqContainer = document.getElementById('product-faqs-list-container');
    document.getElementById('add-product-faq-btn')?.addEventListener('click', function () {
        if (!faqContainer) return;
        const idx = parseInt(faqContainer.getAttribute('data-next-index') || '0', 10);
        faqContainer.setAttribute('data-next-index', String(idx + 1));

        const card = document.createElement('div');
        card.className = 'product-faq-row rounded-xl bg-neutral-950/70 border border-yellow-300/30 p-4 space-y-2.5';
        card.innerHTML = `
            <div class="flex items-center justify-between gap-3">
                <span class="text-[11px] font-bold uppercase tracking-wider text-yellow-300">New FAQ #${idx + 1}</span>
                <button type="button" class="remove-product-faq-btn px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-[11px] font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors">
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

    faqContainer?.addEventListener('click', function (e) {
        const rm = e.target.closest('.remove-product-faq-btn');
        if (rm) rm.closest('.product-faq-row')?.remove();
    });
})();
</script>
