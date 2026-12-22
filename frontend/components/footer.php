</main>

<footer class="bg-slate-950 text-slate-400 border-t border-white/10 mt-auto">
    <!-- Upper 4-Column Footer -->
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-14 sm:py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10">
            <!-- Column 1: Brand & Socials -->
            <div class="lg:col-span-4 space-y-4">
                <a href="<?= e(url('?page=home')) ?>" class="inline-flex items-center gap-2.5">
                    <span class="flex items-center gap-0.5" aria-hidden="true">
                        <span class="w-1.5 h-3.5 rounded-full bg-white/80"></span>
                        <span class="w-3.5 h-3.5 rounded-full bg-[#e2ff3d]"></span>
                        <span class="w-1.5 h-3.5 rounded-full bg-white/80"></span>
                    </span>
                    <span class="text-lg font-extrabold tracking-wide text-white uppercase">
                        ADDYMIZE
                    </span>
                </a>

                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed max-w-xs">
                    At Addymize, we create brands, drive engagement, and transform clicks into profitable business outcomes.
                </p>

                <!-- Social Icons -->
                <div class="flex items-center gap-4 pt-1">
                    <a href="#facebook" aria-label="Facebook" class="text-slate-400 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z" />
                        </svg>
                    </a>
                    <a href="#linkedin" aria-label="LinkedIn" class="text-slate-400 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z" />
                            <circle cx="4" cy="4" r="2" />
                        </svg>
                    </a>
                    <a href="#instagram" aria-label="Instagram" class="text-slate-400 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                            <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" />
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Column 2: Services -->
            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-sm font-bold text-white tracking-wide">Services</h3>
                <ul class="space-y-2.5 text-xs sm:text-sm">
                    <li><a href="#services" class="hover:text-white transition-colors">Digital Marketing</a></li>
                    <li><a href="#services" class="hover:text-white transition-colors">Web Development</a></li>
                    <li><a href="#services" class="hover:text-white transition-colors">App Development</a></li>
                    <li><a href="#services" class="hover:text-white transition-colors">Branding</a></li>
                    <li><a href="#services" class="hover:text-white transition-colors">IT Solutions</a></li>
                </ul>
            </div>

            <!-- Column 3: Company -->
            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-sm font-bold text-white tracking-wide">Company</h3>
                <ul class="space-y-2.5 text-xs sm:text-sm">
                    <li><a href="#about" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="#about" class="hover:text-white transition-colors">Our Team</a></li>
                    <li><a href="#industries" class="hover:text-white transition-colors">Careers</a></li>
                    <li><a href="#case-studies" class="hover:text-white transition-colors">Blog</a></li>
                    <li><a href="#get-a-quote" class="hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>

            <!-- Column 4: Newsletter -->
            <div class="lg:col-span-4 space-y-4">
                <h3 class="text-sm font-bold text-white tracking-wide">Newsletter</h3>
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                    Subscribe to our newsletter for the latest updates and offers.
                </p>

                <form onsubmit="event.preventDefault(); this.reset();" class="flex items-stretch rounded-lg overflow-hidden bg-slate-900 border border-white/10">
                    <input
                        type="email"
                        required
                        placeholder="Your email"
                        class="w-full bg-transparent px-4 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none"
                    >
                    <button
                        type="submit"
                        aria-label="Subscribe"
                        class="px-4 bg-amber-500 hover:bg-amber-400 text-white flex items-center justify-center transition-colors shrink-0"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                    </button>
                </form>

                <a
                    href="#get-a-quote"
                    class="block w-full text-center py-2.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-white text-xs sm:text-sm font-semibold transition-colors shadow-sm"
                >
                    Pay Now
                </a>
            </div>
        </div>
    </div>

    <!-- Bottom Copyright & Policy Bar -->
    <div class="border-t border-white/10">
        <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-6">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs sm:text-sm">
                <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.</p>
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
