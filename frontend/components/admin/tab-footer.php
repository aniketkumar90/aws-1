<?php
/**
 * Admin Tab: Footer Controller (MySQL-synced)
 *
 * @var array $footerData
 */
$f = $footerData ?? [];
$isDbConnected = (getDb() instanceof PDO);

$formatLinks = static function (array $links): string {
    $lines = [];
    foreach ($links as $item) {
        $label = trim($item['label'] ?? '');
        $href  = trim($item['href'] ?? '#');
        if ($label !== '') {
            $lines[] = $label . ' | ' . $href;
        }
    }
    return implode("\n", $lines);
};
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=footer')) ?>" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="site_footer">

    <!-- Header -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-base font-bold text-white">Footer Controller</h2>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider <?= $isDbConnected ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-300 border border-amber-500/30' ?>">
                    <span class="w-1.5 h-1.5 rounded-full <?= $isDbConnected ? 'bg-emerald-400' : 'bg-amber-400' ?>"></span>
                    <?= $isDbConnected ? 'MySQL Synced' : 'JSON Fallback' ?>
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Manage brand info, clickable contact details, social links, footer columns, and the Pay Now button.</p>
        </div>
        <button type="submit"
                class="px-6 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors shrink-0">
            Save Footer
        </button>
    </div>

    <!-- Brand & Contact Info -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 sm:p-6 space-y-4">
        <h3 class="text-sm font-bold text-white">Brand &amp; Contact Details</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-xs text-slate-400 mb-1">Brand Description</label>
                <textarea name="description" rows="2"
                          class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none"><?= e($f['description'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Office Address</label>
                <input type="text" name="address" value="<?= e($f['address'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Google Maps Link</label>
                <input type="text" name="maps_url" value="<?= e($f['mapsUrl'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Phone Number</label>
                <input type="text" name="phone" value="<?= e($f['phone'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Email Address</label>
                <input type="email" name="email" value="<?= e($f['email'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
        </div>
    </div>

    <!-- Social Links & Payments Button -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 sm:p-6 space-y-4">
            <h3 class="text-sm font-bold text-white">Social Media Links</h3>
            <div class="space-y-3">
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Facebook URL</label>
                    <input type="text" name="facebook" value="<?= e($f['facebook'] ?? '#facebook') ?>"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-yellow-300 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">LinkedIn URL</label>
                    <input type="text" name="linkedin" value="<?= e($f['linkedin'] ?? '#linkedin') ?>"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-yellow-300 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Instagram URL</label>
                    <input type="text" name="instagram" value="<?= e($f['instagram'] ?? '#instagram') ?>"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-yellow-300 focus:outline-none">
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 sm:p-6 space-y-4">
            <h3 class="text-sm font-bold text-white">Payments / Pay Now Button</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Column Title</label>
                    <input type="text" name="pay_title" value="<?= e($f['payTitle'] ?? 'Payments') ?>"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Button Text</label>
                    <input type="text" name="pay_button_text" value="<?= e($f['payButtonText'] ?? 'Pay Now') ?>"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1">Short Description</label>
                    <input type="text" name="pay_text" value="<?= e($f['payText'] ?? '') ?>"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1">Payment Link / URL (Razorpay, Stripe, UPI link, etc.)</label>
                    <input type="text" name="pay_button_url" value="<?= e($f['payButtonUrl'] ?? '#get-a-quote') ?>"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Link Columns (Visual Name + URL Rows) -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 sm:p-6 space-y-5">
        <div>
            <h3 class="text-sm font-bold text-white">Footer Link Columns</h3>
            <p class="text-xs text-slate-400 mt-0.5">Add, edit, or remove links using the Name and URL fields below.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <?php
            $columns = [
                ['key' => 'products', 'titleName' => 'products_title', 'titleVal' => $f['productsTitle'] ?? 'Products', 'links' => $f['productsLinks'] ?? []],
                ['key' => 'services', 'titleName' => 'services_title', 'titleVal' => $f['servicesTitle'] ?? 'Services', 'links' => $f['servicesLinks'] ?? []],
                ['key' => 'company',  'titleName' => 'company_title',  'titleVal' => $f['companyTitle'] ?? 'Company',   'links' => $f['companyLinks'] ?? []],
            ];
            foreach ($columns as $col):
                $ck = $col['key'];
            ?>
                <div class="rounded-xl bg-neutral-950/60 border border-white/10 p-4 space-y-3" data-footer-col="<?= e($ck) ?>">
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Column Title</label>
                        <input type="text" name="<?= e($col['titleName']) ?>" value="<?= e($col['titleVal']) ?>"
                               class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-2 text-xs font-bold text-yellow-300 focus:border-yellow-300 focus:outline-none">
                    </div>

                    <div class="footer-links-list space-y-2.5" data-col-key="<?= e($ck) ?>">
                        <?php foreach ($col['links'] as $li => $lnk): ?>
                            <div class="footer-link-row flex items-start gap-2">
                                <div class="flex-1 grid grid-cols-1 gap-1.5">
                                    <input type="text" name="<?= e($ck) ?>_links[<?= (int) $li ?>][label]" value="<?= e($lnk['label'] ?? '') ?>"
                                           placeholder="Link Name"
                                           class="w-full rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-white placeholder-slate-500 focus:border-yellow-300 focus:outline-none">
                                    <input type="text" name="<?= e($ck) ?>_links[<?= (int) $li ?>][href]" value="<?= e($lnk['href'] ?? '') ?>"
                                           placeholder="URL (e.g. ?page=about or https://...)"
                                           class="w-full rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-[11px] font-mono text-slate-300 placeholder-slate-500 focus:border-yellow-300 focus:outline-none">
                                </div>
                                <button type="button" class="remove-footer-link-btn mt-1 w-7 h-7 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-300 hover:bg-rose-500/25 flex items-center justify-center text-xs shrink-0 transition-colors" title="Remove link">
                                    ✕
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button type="button"
                            class="add-footer-link-btn w-full py-2 rounded-lg border border-dashed border-white/20 text-xs font-semibold text-slate-300 hover:text-white hover:border-yellow-300/60 hover:bg-white/[0.03] transition-colors"
                            data-col-key="<?= e($ck) ?>">
                        + Add Link
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Copyright Bar -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="flex-1">
            <label class="block text-xs text-slate-400 mb-1">Copyright Text (displayed after <code>&copy; <?= date('Y') ?></code>)</label>
            <input type="text" name="copyright" value="<?= e($f['copyright'] ?? (APP_NAME . '. All rights reserved.')) ?>"
                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
        </div>
        <button type="submit"
                class="px-6 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors shrink-0">
            Save Footer
        </button>
    </div>
</form>

<script>
(function () {
    document.querySelectorAll('.add-footer-link-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const key = btn.getAttribute('data-col-key');
            const list = btn.closest('[data-footer-col]')?.querySelector('.footer-links-list');
            if (!list || !key) return;
            const idx = Date.now() + Math.floor(Math.random() * 1000);
            const row = document.createElement('div');
            row.className = 'footer-link-row flex items-start gap-2';
            row.innerHTML = `
                <div class="flex-1 grid grid-cols-1 gap-1.5">
                    <input type="text" name="${key}_links[${idx}][label]" value="" placeholder="Link Name"
                           class="w-full rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-white placeholder-slate-500 focus:border-yellow-300 focus:outline-none">
                    <input type="text" name="${key}_links[${idx}][href]" value="" placeholder="URL (e.g. ?page=about or https://...)"
                           class="w-full rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-[11px] font-mono text-slate-300 placeholder-slate-500 focus:border-yellow-300 focus:outline-none">
                </div>
                <button type="button" class="remove-footer-link-btn mt-1 w-7 h-7 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-300 hover:bg-rose-500/25 flex items-center justify-center text-xs shrink-0 transition-colors" title="Remove link">
                    ✕
                </button>
            `;
            list.appendChild(row);
            row.querySelector('input')?.focus();
        });
    });

    document.addEventListener('click', (e) => {
        const rm = e.target.closest('.remove-footer-link-btn');
        if (rm) {
            rm.closest('.footer-link-row')?.remove();
        }
    });
})();
</script>
