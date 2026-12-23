<?php
/**
 * Admin Tab: Popup Form Controls (ON/OFF Toggle & Content Editor)
 *
 * @var array $popupData
 */
$enabled        = !empty($popupData['enabled']);
$highlights     = implode("\n", $popupData['highlights'] ?? []);
$interests      = implode("\n", $popupData['interests'] ?? []);
$enabledPages   = $popupData['enabledPages'] ?? ['home' => true, 'products' => true, 'services' => true, 'about' => true, 'blog' => true, 'blog-post' => true];
$enabledButtons = $popupData['enabledButtons'] ?? ['navbarContact' => true, 'heroCta' => true, 'cardCta' => true, 'footerCta' => true];
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=popup-form')) ?>" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="popup_form">

    <!-- Header & ON/OFF Toggle Card -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-white">Popup Inquiry Form Controls</h2>
            <p class="text-xs text-slate-400 mt-1">Toggle the 2-column popup form ON/OFF and customize its content.</p>
        </div>

        <div class="flex flex-wrap items-center gap-4 shrink-0">
            <!-- Toggle Switch -->
            <label class="inline-flex items-center gap-3 cursor-pointer px-4 py-2 rounded-full bg-neutral-950 border border-white/10">
                <span class="text-xs font-semibold <?= $enabled ? 'text-emerald-400' : 'text-slate-400' ?>" id="popup-status-text">
                    <?= $enabled ? 'Popup ON' : 'Popup OFF' ?>
                </span>
                <span class="relative inline-flex items-center">
                    <input type="checkbox" name="popup_enabled" value="1" id="popup-toggle-checkbox" class="sr-only peer" <?= $enabled ? 'checked' : '' ?>>
                    <span class="w-11 h-6 bg-slate-700 rounded-full peer peer-checked:bg-emerald-500 transition-colors"></span>
                    <span class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></span>
                </span>
            </label>

            <button type="submit"
                    class="px-5 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                Save Popup Settings
            </button>
        </div>
    </div>

    <!-- Popup Timing & Left Panel Content -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <h3 class="text-sm font-bold text-white">Left Panel Content &amp; Timing</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Badge Label</label>
                <input type="text" name="badge" value="<?= e($popupData['badge'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Auto-Open Delay (seconds, 0 = only on button click)</label>
                <input type="number" min="0" max="120" name="auto_open_delay" value="<?= (int) ($popupData['autoOpenDelay'] ?? 5) ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs text-slate-400 mb-1.5">Heading</label>
                <input type="text" name="heading" value="<?= e($popupData['heading'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs text-slate-400 mb-1.5">Description</label>
                <textarea name="description" rows="2"
                          class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none"><?= e($popupData['description'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Contact Email</label>
                <input type="email" name="email" value="<?= e($popupData['email'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Contact Phone / WhatsApp</label>
                <input type="text" name="phone" value="<?= e($popupData['phone'] ?? '') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Submit Button Text</label>
                <input type="text" name="cta_text" value="<?= e($popupData['ctaText'] ?? 'Send Request') ?>"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>
        </div>
    </div>

    <!-- Page & Button Trigger Controls -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-3">
            <div>
                <h3 class="text-sm font-bold text-white">Auto-Open On Pages</h3>
                <p class="text-xs text-slate-400 mt-0.5">Choose which pages can auto-open the popup after the delay.</p>
            </div>
            <div class="grid grid-cols-2 gap-2.5 pt-1">
                <?php
                $pageLabels = [
                    'home'             => 'Home Page',
                    'products'         => 'Products Page',
                    'services'         => 'Services Page',
                    'about'            => 'About Page',
                    'blog'             => 'Blog Listing Page',
                    'blog-post'        => 'Blog Article Page',
                    'privacy-policy'   => 'Privacy Policy Page',
                    'terms-of-service' => 'Terms of Service Page',
                    'refund-policy'    => 'Refund Policy Page',
                ];
                foreach ($pageLabels as $pKey => $pLabel):
                    $pChecked = !empty($enabledPages[$pKey]);
                ?>
                    <label class="flex items-center justify-between gap-2 rounded-xl bg-neutral-950/70 border border-white/10 px-3.5 py-2.5 cursor-pointer hover:border-white/25">
                        <span class="text-xs font-semibold text-white"><?= e($pLabel) ?></span>
                        <input type="checkbox" name="enabled_pages[<?= e($pKey) ?>]" value="1" <?= $pChecked ? 'checked' : '' ?> class="w-4 h-4 accent-[#e2ff3d] rounded cursor-pointer">
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-3">
            <div>
                <h3 class="text-sm font-bold text-white">Buttons That Open Popup</h3>
                <p class="text-xs text-slate-400 mt-0.5">Uncheck any button group to scroll to the quote section instead of opening the popup.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                <?php
                $btnLabels = [
                    'navbarContact' => 'Navbar "Contact" Button',
                    'heroCta'       => 'Hero Banner CTA Buttons',
                    'cardCta'       => 'Product / Service Card Buttons',
                    'footerCta'     => 'Footer Contact & Pay Now',
                ];
                foreach ($btnLabels as $bKey => $bLabel):
                    $bChecked = !empty($enabledButtons[$bKey]);
                ?>
                    <label class="flex items-center justify-between gap-2 rounded-xl bg-neutral-950/70 border border-white/10 px-3.5 py-2.5 cursor-pointer hover:border-white/25">
                        <span class="text-xs font-semibold text-white"><?= e($bLabel) ?></span>
                        <input type="checkbox" name="enabled_buttons[<?= e($bKey) ?>]" value="1" <?= $bChecked ? 'checked' : '' ?> class="w-4 h-4 accent-[#e2ff3d] rounded cursor-pointer">
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Highlights & Dropdown Options -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-3">
            <h3 class="text-sm font-bold text-white">Trust Highlights (one per line)</h3>
            <textarea name="highlights" rows="5"
                      class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none"><?= e($highlights) ?></textarea>
        </div>

        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-3">
            <h3 class="text-sm font-bold text-white">Service / Product Dropdown Options (one per line)</h3>
            <textarea name="interests" rows="5"
                      class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none"><?= e($interests) ?></textarea>
        </div>
    </div>
</form>

<script>
(function () {
    const cb = document.getElementById('popup-toggle-checkbox');
    const lbl = document.getElementById('popup-status-text');
    if (!cb || !lbl) return;
    cb.addEventListener('change', function () {
        lbl.textContent = cb.checked ? 'Popup ON' : 'Popup OFF';
        lbl.classList.toggle('text-emerald-400', cb.checked);
        lbl.classList.toggle('text-slate-400', !cb.checked);
    });
})();
</script>
