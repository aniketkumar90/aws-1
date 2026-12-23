<?php
$activePage = $activePage ?? 'home';
$isBannerBg = in_array($activePage, ['home', 'services', 'products', 'about', 'blog'], true);

$navItems = [
    'home' => [
        'label' => 'Home',
        'href' => url('?page=home'),
    ],
    'products' => [
        'label' => 'Products',
        'href' => url('?page=products'),
    ],
    'services' => [
        'label' => 'Services',
        'href' => url('?page=services'),
    ],
    'about' => [
        'label' => 'About',
        'href' => url('?page=about'),
    ],
    'blog' => [
        'label' => 'Blog',
        'href' => url('?page=blog'),
    ],
];
?>
<header id="main-navbar" data-banner-bg="<?= $isBannerBg ? 'true' : 'false' ?>" class="fixed top-0 left-0 right-0 z-50 bg-transparent transition-all duration-300">
    <div class="w-full max-w-[1600px] mx-auto px-3 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-2">
            <!-- Left: Brand Logo (Addymize) -->
            <a href="<?= e(url('?page=home')) ?>" class="flex items-center group shrink-0">
                <img
                    src="<?= e(url('frontend/assets/images/addymize-logo.svg')) ?>"
                    alt="<?= e(APP_NAME) ?>"
                    class="h-7 sm:h-8 w-auto object-contain"
                >
            </a>

            <!-- Center: Dark Charcoal Pill Navigation (Sliding Active Pill) -->
            <nav id="desktop-nav-bar" class="relative hidden md:flex items-center gap-1 bg-neutral-800/90 border border-white/5 rounded-full px-2 py-1.5">
                <span
                    id="desktop-nav-slider"
                    aria-hidden="true"
                    class="absolute rounded-full bg-white/15 pointer-events-none z-0 opacity-0"
                    style="transition: left 260ms cubic-bezier(0.22,1,0.36,1), width 260ms cubic-bezier(0.22,1,0.36,1);"
                ></span>
                <?php foreach ($navItems as $key => $item): ?>
                    <?php $isActive = $activePage === $key; ?>
                    <a
                        href="<?= e($item['href']) ?>"
                        data-nav-key="<?= e($key) ?>"
                        data-desktop-nav-link
                        class="relative z-10 px-4 py-1.5 rounded-full text-xs font-medium tracking-wide transition-colors <?= $isActive ? 'text-white' : 'text-neutral-200 hover:text-white' ?>"
                    >
                        <?= e($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- Right: Neon-Lime Pill CTA with Black Circle Arrow -->
            <div class="hidden md:flex items-center">
                <a
                    href="<?= e(url('?page=home')) ?>#get-a-quote"
                    class="group inline-flex items-center gap-3 pl-5 pr-1.5 py-1.5 rounded-full bg-[#e2ff3d] text-black text-xs font-semibold tracking-wide hover:bg-[#d8f52e] transition-colors"
                >
                    <span>Contact</span>
                    <span class="w-7 h-7 rounded-full bg-black text-white flex items-center justify-center group-hover:translate-x-0.5 transition-transform">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6" />
                        </svg>
                    </span>
                </a>
            </div>

            <!-- Mobile Single-Line Unified Pill: Scrollable (Home, Products, Services, ›, About) + Fixed Yellow Contact -->
            <nav id="mobile-nav-bar" class="relative md:hidden inline-flex items-center gap-1 bg-neutral-800/90 border border-white/5 rounded-full p-1 max-w-[calc(100vw-138px)]">
                <div id="mobile-nav-scroll" class="relative flex items-center gap-0.5 overflow-x-auto min-w-0">
                    <span
                        id="mobile-nav-slider"
                        aria-hidden="true"
                        class="absolute rounded-full bg-white/15 pointer-events-none z-0 opacity-0"
                        style="transition: left 260ms cubic-bezier(0.22,1,0.36,1), width 260ms cubic-bezier(0.22,1,0.36,1);"
                    ></span>
                    <a
                        href="<?= e($navItems['home']['href']) ?>"
                        data-nav-key="home"
                        data-mobile-nav-link
                        aria-label="Home"
                        class="relative z-10 w-7 h-7 flex items-center justify-center rounded-full text-neutral-200 hover:text-white transition-colors shrink-0"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </a>
                    <?php foreach (['products', 'services'] as $key): ?>
                        <?php $item = $navItems[$key]; ?>
                        <a
                            href="<?= e($item['href']) ?>"
                            data-nav-key="<?= e($key) ?>"
                            data-mobile-nav-link
                            class="relative z-10 px-2 py-1 rounded-full text-[11px] font-medium text-neutral-200 hover:text-white transition-colors whitespace-nowrap shrink-0"
                        >
                            <?= e($item['label']) ?>
                        </a>
                    <?php endforeach; ?>
                    <button type="button" id="mobile-nav-more-hint" aria-label="Scroll to About" class="relative z-10 -ml-0.5 w-4 h-6 flex items-center justify-center text-white/75 hover:text-white shrink-0">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <a
                        href="<?= e($navItems['about']['href']) ?>"
                        data-nav-key="about"
                        data-mobile-nav-link
                        class="relative z-10 px-2 py-1 rounded-full text-[11px] font-medium text-neutral-200 hover:text-white transition-colors whitespace-nowrap shrink-0"
                    >
                        About
                    </a>
                    <a
                        href="<?= e($navItems['blog']['href']) ?>"
                        data-nav-key="blog"
                        data-mobile-nav-link
                        class="relative z-10 px-2 py-1 rounded-full text-[11px] font-medium text-neutral-200 hover:text-white transition-colors whitespace-nowrap shrink-0"
                    >
                        Blog
                    </a>
                </div>

                <a
                    href="<?= e(url('?page=home')) ?>#get-a-quote"
                    class="inline-flex items-center gap-1 pl-2.5 pr-1 py-1 rounded-full bg-[#e2ff3d] text-black text-[11px] font-semibold tracking-wide shrink-0"
                >
                    <span>Contact</span>
                    <span class="w-5 h-5 rounded-full bg-black text-white flex items-center justify-center">
                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6l6 6-6 6" />
                        </svg>
                    </span>
                </a>
            </nav>
        </div>
    </div>
</header>

<script>
    (function () {
        const navbar = document.getElementById('main-navbar');
        const isBannerBg = navbar?.dataset.bannerBg === 'true';
        const brandSoft = document.querySelectorAll('[data-brand-soft]');
        const brandSolid = document.querySelector('[data-brand-solid]');
        const brandTitle = document.querySelector('[data-brand-title]');
        const brandSub = document.querySelector('[data-brand-sub]');

        function updateNavbarOnScroll() {
            if (!navbar) return;
            const scrolled = window.scrollY > 20;

            if (scrolled) {
                navbar.classList.remove('bg-transparent');
                navbar.classList.add('bg-white/95', 'backdrop-blur-md', 'shadow-sm', 'border-b', 'border-slate-200/70');

                if (isBannerBg) {
                    brandSoft.forEach((el) => {
                        el.classList.remove('bg-white/80');
                        el.classList.add('bg-slate-900/70');
                    });
                    brandSolid?.classList.remove('bg-white');
                    brandSolid?.classList.add('bg-slate-900');
                    brandTitle?.classList.remove('text-white');
                    brandTitle?.classList.add('text-slate-900');
                    brandSub?.classList.remove('text-white/80');
                    brandSub?.classList.add('text-slate-500');
                }
            } else {
                navbar.classList.add('bg-transparent');
                navbar.classList.remove('bg-white/95', 'backdrop-blur-md', 'shadow-sm', 'border-b', 'border-slate-200/70');

                if (isBannerBg) {
                    brandSoft.forEach((el) => {
                        el.classList.add('bg-white/80');
                        el.classList.remove('bg-slate-900/70');
                    });
                    brandSolid?.classList.add('bg-white');
                    brandSolid?.classList.remove('bg-slate-900');
                    brandTitle?.classList.add('text-white');
                    brandTitle?.classList.remove('text-slate-900');
                    brandSub?.classList.add('text-white/80');
                    brandSub?.classList.remove('text-slate-500');
                }
            }
        }

        window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
        updateNavbarOnScroll();

        // Smooth sliding active pill (with cross-page glide and zero vibration)
        const desktopSlider = document.getElementById('desktop-nav-slider');
        const desktopLinks = Array.from(document.querySelectorAll('[data-desktop-nav-link]'));
        const mobileSlider = document.getElementById('mobile-nav-slider');
        const mobileLinks = Array.from(document.querySelectorAll('[data-mobile-nav-link]'));
        const mobileScrollBox = document.getElementById('mobile-nav-scroll');
        const mobileMoreHint = document.getElementById('mobile-nav-more-hint');

        let activeKey = '<?= e($activePage) ?>';
        let arrowHidden = mobileMoreHint ? mobileMoreHint.classList.contains('hidden') : false;

        function syncMobileSliderInstant() {
            const rect = getLinkRect(mobileLinks, activeKey);
            if (rect) applyRect(mobileSlider, rect, true);
        }

        function toggleMobileArrow() {
            if (!mobileScrollBox || !mobileMoreHint) return;
            const sl = mobileScrollBox.scrollLeft;
            // Hysteresis prevents rapid show/hide loop (vibration) when the 16px arrow collapses
            const shouldHide = arrowHidden ? (sl > 2) : (sl > 18);
            if (shouldHide !== arrowHidden) {
                arrowHidden = shouldHide;
                mobileMoreHint.classList.toggle('hidden', shouldHide);
                syncMobileSliderInstant();
            }
        }
        mobileScrollBox?.addEventListener('scroll', toggleMobileArrow, { passive: true });
        mobileMoreHint?.addEventListener('click', () => {
            if (!mobileScrollBox) return;
            const maxScroll = mobileScrollBox.scrollWidth - mobileScrollBox.clientWidth;
            smoothScrollMobileBox(mobileScrollBox.scrollLeft, maxScroll, 0);
        });

        function applyRect(slider, rect, instant) {
            if (!slider || !rect) return;
            if (instant) {
                slider.style.transition = 'none';
            } else {
                slider.style.transition = 'left 260ms cubic-bezier(0.22,1,0.36,1), width 260ms cubic-bezier(0.22,1,0.36,1)';
            }
            slider.classList.remove('opacity-0');
            // Always snap top/height without transition so pill never bounces vertically
            slider.style.top = `${rect.top}px`;
            slider.style.height = `${rect.height}px`;
            slider.style.left = `${rect.left}px`;
            slider.style.width = `${rect.width}px`;
            if (instant) {
                slider.offsetHeight; // force reflow before re-enabling transition
                slider.style.transition = 'left 260ms cubic-bezier(0.22,1,0.36,1), width 260ms cubic-bezier(0.22,1,0.36,1)';
            }
        }

        function getLinkRect(links, key) {
            const target = links.find((el) => el.getAttribute('data-nav-key') === key);
            if (!target) return null;
            return {
                left: target.offsetLeft,
                top: target.offsetTop,
                width: target.offsetWidth,
                height: target.offsetHeight,
            };
        }

        function updateLinkColors(links, key) {
            links.forEach((el) => {
                const isAct = el.getAttribute('data-nav-key') === key;
                el.classList.toggle('text-white', isAct);
                el.classList.toggle('text-neutral-200', !isAct);
            });
        }

        function initNavSlider(slider, links, key, storageKey, hideIfMissing) {
            if (!slider || !links.length) return;
            const targetRect = getLinkRect(links, key);
            if (!targetRect) {
                if (hideIfMissing) slider.classList.add('opacity-0');
                return;
            }

            let prevRect = null;
            try {
                const saved = sessionStorage.getItem(storageKey);
                if (saved) {
                    prevRect = JSON.parse(saved);
                    sessionStorage.removeItem(storageKey);
                }
            } catch (e) {}

            updateLinkColors(links, key);

            // Only glide from prevRect if it's reasonably different and positive (prevents jitter on identical clicks)
            if (prevRect && typeof prevRect.left === 'number' && Math.abs(prevRect.left - targetRect.left) > 1) {
                applyRect(slider, prevRect, true);
                requestAnimationFrame(() => applyRect(slider, targetRect, false));
            } else {
                applyRect(slider, targetRect, true);
            }
        }

        function saveCurrentRect(links, key, storageKey) {
            const rect = getLinkRect(links, key);
            if (!rect) return;
            try {
                sessionStorage.setItem(storageKey, JSON.stringify(rect));
            } catch (e) {}
        }

        [...desktopLinks, ...mobileLinks].forEach((link) => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href') || '';
                const hashIndex = href.indexOf('#');
                if (hashIndex !== -1) {
                    const targetEl = document.getElementById(href.slice(hashIndex + 1));
                    if (targetEl) {
                        e.preventDefault();
                        const key = link.getAttribute('data-nav-key');
                        if (key) {
                            activeKey = key;
                            applyRect(desktopSlider, getLinkRect(desktopLinks, key), false);
                            applyRect(mobileSlider, getLinkRect(mobileLinks, key), false);
                            updateLinkColors(desktopLinks, key);
                            updateLinkColors(mobileLinks, key);
                        }
                        targetEl.scrollIntoView({ behavior: 'smooth' });
                        return;
                    }
                }

                // Store current pill position & scroll position so the next page glides smoothly from here
                saveCurrentRect(desktopLinks, activeKey, 'nav_prev_desktop');
                saveCurrentRect(mobileLinks, activeKey, 'nav_prev_mobile');
                try {
                    sessionStorage.setItem('nav_prev_key', activeKey);
                    if (mobileScrollBox) {
                        sessionStorage.setItem('nav_prev_scroll_left', String(mobileScrollBox.scrollLeft));
                    }
                } catch (e) {}
            });
        });

        let prevNavKey = '';
        let prevScrollLeft = 0;
        try {
            prevNavKey = sessionStorage.getItem('nav_prev_key') || '';
            prevScrollLeft = parseFloat(sessionStorage.getItem('nav_prev_scroll_left') || '0') || 0;
            sessionStorage.removeItem('nav_prev_key');
            sessionStorage.removeItem('nav_prev_scroll_left');
        } catch (e) {}

        initNavSlider(desktopSlider, desktopLinks, activeKey, 'nav_prev_desktop', false);

        let mobileScrollRaf = 0;
        let mobileScrollTimer = 0;
        function smoothScrollMobileBox(fromLeft, toLeft, delayMs) {
            if (!mobileScrollBox) return;
            if (mobileScrollRaf) cancelAnimationFrame(mobileScrollRaf);
            if (mobileScrollTimer) clearTimeout(mobileScrollTimer);
            const clampedFrom = Math.max(0, fromLeft);
            const targetMax = Math.max(0, mobileScrollBox.scrollWidth - mobileScrollBox.clientWidth);
            const clampedTo = Math.min(Math.max(0, toLeft), targetMax);
            if (Math.abs(clampedTo - clampedFrom) < 2) return;

            mobileScrollBox.scrollLeft = clampedFrom;
            const startDelay = typeof delayMs === 'number' ? delayMs : 60;
            mobileScrollTimer = setTimeout(() => {
                const duration = 360;
                const startTime = performance.now();
                function step(now) {
                    const t = Math.min(1, (now - startTime) / duration);
                    const ease = 1 - Math.pow(1 - t, 3);
                    mobileScrollBox.scrollLeft = clampedFrom + (clampedTo - clampedFrom) * ease;
                    if (t < 1) {
                        mobileScrollRaf = requestAnimationFrame(step);
                    } else {
                        mobileScrollRaf = 0;
                        toggleMobileArrow();
                        syncMobileSliderInstant();
                    }
                }
                mobileScrollRaf = requestAnimationFrame(step);
            }, startDelay);
        }

        if (mobileScrollBox) {
            const maxScroll = Math.max(0, mobileScrollBox.scrollWidth - mobileScrollBox.clientWidth);
            const startPos = Math.min(prevScrollLeft, maxScroll);
            mobileScrollBox.scrollLeft = startPos;
            toggleMobileArrow();
            initNavSlider(mobileSlider, mobileLinks, activeKey, 'nav_prev_mobile', true);

            if ((activeKey === 'about' || activeKey === 'blog') && startPos < maxScroll) {
                smoothScrollMobileBox(startPos, maxScroll, 60);
            } else if (activeKey === 'services') {
                const targetPos = (prevNavKey === 'about') ? 0 : maxScroll;
                if (Math.abs(targetPos - startPos) > 2) {
                    smoothScrollMobileBox(startPos, targetPos, 80);
                }
            } else if ((activeKey === 'home' || activeKey === 'products') && startPos > 2) {
                smoothScrollMobileBox(startPos, 0, 60);
            }
        } else {
            initNavSlider(mobileSlider, mobileLinks, activeKey, 'nav_prev_mobile', true);
        }

        // If already on Services page and user taps Services on mobile, toggle scroll direction
        mobileLinks.forEach((link) => {
            if (link.getAttribute('data-nav-key') === 'services') {
                link.addEventListener('click', (e) => {
                    if (activeKey === 'services' && mobileScrollBox) {
                        e.preventDefault();
                        const maxScroll = mobileScrollBox.scrollWidth - mobileScrollBox.clientWidth;
                        if (maxScroll > 0) {
                            const cur = mobileScrollBox.scrollLeft;
                            const target = cur > (maxScroll / 2) ? 0 : maxScroll;
                            smoothScrollMobileBox(cur, target);
                        }
                    }
                });
            }
        });

        window.addEventListener('resize', () => {
            applyRect(desktopSlider, getLinkRect(desktopLinks, activeKey), true);
            applyRect(mobileSlider, getLinkRect(mobileLinks, activeKey), true);
        });
    })();
</script>
