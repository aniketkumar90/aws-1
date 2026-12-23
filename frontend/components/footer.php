</main>
<?php
$footer = function_exists('getFooterSettings') ? getFooterSettings() : [];
$resolveFooterHref = static function (string $href): string {
    $href = trim($href);
    if ($href === '' || str_starts_with($href, '#') || str_starts_with($href, 'http://') || str_starts_with($href, 'https://') || str_starts_with($href, 'mailto:') || str_starts_with($href, 'tel:')) {
        return $href !== '' ? $href : '#';
    }
    return url($href);
};
$footerPhone = trim($footer['phone'] ?? '+91 8789414340');
$footerPhoneTel = preg_replace('/[^0-9+]/', '', $footerPhone);
$footerEmail = trim($footer['email'] ?? 'info@addymize.in');
?>

<footer class="bg-slate-950 text-slate-400 border-t border-white/10 mt-auto">
    <!-- Upper 5-Column Footer -->
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-14 sm:py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10">
            <!-- Column 1: Brand & Socials -->
            <div class="lg:col-span-4 space-y-4">
                <a href="<?= e(url('?page=home')) ?>" class="inline-flex items-center">
                    <img
                        src="<?= e(url('frontend/assets/images/addymize-logo.svg')) ?>"
                        alt="<?= e(APP_NAME) ?>"
                        class="h-9 sm:h-10 w-auto object-contain rounded-lg"
                    >
                </a>

                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed max-w-xs">
                    <?= e($footer['description'] ?? 'At Addymize, we create brands, drive engagement, and transform clicks into profitable business outcomes.') ?>
                </p>

                <div class="space-y-1.5 text-xs text-slate-400">
                    <a href="<?= e($footer['mapsUrl'] ?? 'https://www.google.com/maps/search/?api=1&query=425,+4th+Floor+Tower+B,+Logix+Technova,+Sector+132,+Noida') ?>" target="_blank" rel="noopener noreferrer" class="block hover:text-white transition-colors">
                        <?= e($footer['address'] ?? '425, 4th Floor Tower B, Logix Technova, Sector 132, Noida') ?>
                    </a>
                    <a href="tel:<?= e($footerPhoneTel) ?>" class="block hover:text-white transition-colors"><?= e($footerPhone) ?></a>
                    <a href="mailto:<?= e($footerEmail) ?>" class="block hover:text-white transition-colors"><?= e($footerEmail) ?></a>
                </div>

                <!-- Social Icons -->
                <div class="flex items-center gap-4 pt-1">
                    <?php if (!empty($footer['facebook'])): ?>
                        <a href="<?= e($footer['facebook']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="text-slate-400 hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z" />
                            </svg>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($footer['linkedin'])): ?>
                        <a href="<?= e($footer['linkedin']) ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="text-slate-400 hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z" />
                                <circle cx="4" cy="4" r="2" />
                            </svg>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($footer['instagram'])): ?>
                        <a href="<?= e($footer['instagram']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="text-slate-400 hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" />
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Column 2: Products -->
            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-sm font-bold text-white tracking-wide"><?= e($footer['productsTitle'] ?? 'Products') ?></h3>
                <ul class="space-y-2.5 text-xs sm:text-sm">
                    <?php foreach (($footer['productsLinks'] ?? []) as $lnk): ?>
                        <li><a href="<?= e($resolveFooterHref($lnk['href'] ?? '#')) ?>" class="hover:text-white transition-colors"><?= e($lnk['label'] ?? '') ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Column 3: Services -->
            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-sm font-bold text-white tracking-wide"><?= e($footer['servicesTitle'] ?? 'Services') ?></h3>
                <ul class="space-y-2.5 text-xs sm:text-sm">
                    <?php foreach (($footer['servicesLinks'] ?? []) as $lnk): ?>
                        <li><a href="<?= e($resolveFooterHref($lnk['href'] ?? '#')) ?>" class="hover:text-white transition-colors"><?= e($lnk['label'] ?? '') ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Column 4: Company -->
            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-sm font-bold text-white tracking-wide"><?= e($footer['companyTitle'] ?? 'Company') ?></h3>
                <ul class="space-y-2.5 text-xs sm:text-sm">
                    <?php foreach (($footer['companyLinks'] ?? []) as $lnk): ?>
                        <li><a href="<?= e($resolveFooterHref($lnk['href'] ?? '#')) ?>" class="hover:text-white transition-colors"><?= e($lnk['label'] ?? '') ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Column 5: Quick Pay -->
            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-sm font-bold text-white tracking-wide"><?= e($footer['payTitle'] ?? 'Payments') ?></h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    <?= e($footer['payText'] ?? 'Quick & secure project or invoice payment.') ?>
                </p>
                <?php
                $payBtnUrlRaw = trim((string) ($footer['payButtonUrl'] ?? 'pay'));
                $payBtnUrl = ($payBtnUrlRaw === '' || $payBtnUrlRaw === '#get-a-quote') ? url('pay') : $resolveFooterHref($payBtnUrlRaw);
                ?>
                <a
                    href="<?= e($payBtnUrl) ?>"
                    class="inline-flex items-center justify-center w-full py-2.5 px-5 rounded-lg bg-amber-500 hover:bg-amber-400 text-white text-xs sm:text-sm font-semibold transition-colors shadow-sm"
                >
                    <?= e($footer['payButtonText'] ?? 'Pay Now') ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Bottom Copyright & Policy Bar -->
    <div class="border-t border-white/10">
        <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-6">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs sm:text-sm">
                <p>&copy; <?= date('Y') ?> <?= e($footer['copyright'] ?? (APP_NAME . '. All rights reserved.')) ?></p>
                <div class="flex flex-wrap items-center gap-6">
                    <a href="<?= e(url('?page=privacy-policy')) ?>" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="<?= e(url('?page=terms-of-service')) ?>" class="hover:text-white transition-colors">Terms of Service</a>
                    <a href="<?= e(url('?page=refund-policy')) ?>" class="hover:text-white transition-colors">Refund Policy</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php renderComponent('popup-form'); ?>

<script>
    // Mobile navbar toggle
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }
</script>
<?php
if (function_exists('getSiteSettings')) {
    $__bodyCode = trim(getSiteSettings()['customBodyCode'] ?? '');
    if ($__bodyCode !== '') {
        echo $__bodyCode . "\n";
    }
}
?>
</body>
</html>
