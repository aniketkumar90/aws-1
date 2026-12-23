<?php
/**
 * Global 2-Column Split Popup Inquiry Form Component
 * Controlled via Admin Panel -> Popup Form
 */
require_once BACKEND_PATH . '/helpers/content.php';

$popup = getPopupFormSettings();
if (empty($popup['enabled'])) {
    return;
}

$highlights     = $popup['highlights'] ?? [];
$interests      = $popup['interests'] ?? [];
$currentPage    = $_GET['page'] ?? 'home';
$enabledPages   = $popup['enabledPages'] ?? [
    'home'             => true,
    'products'         => true,
    'services'         => true,
    'about'            => true,
    'blog'             => true,
    'blog-post'        => true,
    'privacy-policy'   => false,
    'terms-of-service' => false,
    'refund-policy'    => false,
];
$enabledButtons = $popup['enabledButtons'] ?? ['navbarContact' => true, 'heroCta' => true, 'cardCta' => true, 'footerCta' => true];
$isLegalPage    = in_array($currentPage, ['privacy-policy', 'terms-of-service', 'refund-policy', 'pay'], true);
$allowAutoPage  = $isLegalPage ? !empty($enabledPages[$currentPage]) : (!isset($enabledPages[$currentPage]) || !empty($enabledPages[$currentPage]));
$autoDelay      = $allowAutoPage ? max(0, (int) ($popup['autoOpenDelay'] ?? 0)) : 0;
?>
<div
    id="addymize-popup-modal"
    data-auto-delay="<?= $autoDelay ?>"
    data-btn-rules="<?= e(json_encode($enabledButtons)) ?>"
    class="fixed inset-0 z-[100] hidden items-center justify-center p-3 sm:p-6 bg-slate-950/60 backdrop-blur-sm opacity-0 transition-opacity duration-300"
    role="dialog"
    aria-modal="true"
    aria-labelledby="popup-modal-heading"
>
    <div id="addymize-popup-card" class="relative w-full max-w-3xl rounded-2xl md:rounded-3xl overflow-hidden bg-white shadow-2xl grid grid-cols-1 md:grid-cols-12 transform scale-95 transition-transform duration-300 max-h-[90vh] overflow-y-auto">
        <!-- Global Close Button -->
        <button
            type="button"
            id="addymize-popup-close"
            aria-label="Close popup"
            class="absolute top-3 right-3 md:top-4 md:right-4 z-20 w-8 h-8 rounded-full bg-white/20 text-white hover:bg-white/30 md:bg-slate-100 md:text-slate-500 md:hover:bg-slate-200 md:hover:text-slate-900 flex items-center justify-center transition-colors"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <!-- Left Sky-to-Royal Blue Column (Compact banner on mobile, full panel on desktop) -->
        <div class="md:col-span-5 bg-gradient-to-br from-[#6eb2f7] via-[#3b82f6] to-[#1d4ed8] text-white px-4 py-3.5 md:p-8 flex flex-col justify-between gap-2 md:gap-6 pr-12 md:pr-8">
            <div class="space-y-1.5 md:space-y-4">
                <?php if (!empty($popup['badge'])): ?>
                    <span class="inline-flex items-center px-2.5 py-0.5 md:px-3 md:py-1 rounded-full bg-white/20 backdrop-blur-sm text-[10px] md:text-[11px] font-bold uppercase tracking-wider text-white">
                        <?= e($popup['badge']) ?>
                    </span>
                <?php endif; ?>

                <h2 id="popup-modal-heading" class="text-lg md:text-[26px] font-extrabold leading-snug md:leading-tight tracking-tight">
                    <?= e($popup['heading'] ?? "Let's Build Something Great Together") ?>
                </h2>

                <?php if (!empty($popup['description'])): ?>
                    <p class="hidden md:block text-sm text-white/90 leading-relaxed">
                        <?= e($popup['description']) ?>
                    </p>
                <?php endif; ?>

                <?php if (!empty($highlights)): ?>
                    <ul class="hidden md:block space-y-2.5 pt-2">
                        <?php foreach ($highlights as $hl): ?>
                            <li class="flex items-center gap-2.5 text-sm font-medium text-white">
                                <span class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <span><?= e($hl) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="hidden md:block pt-4 border-t border-white/20 space-y-1.5 text-xs text-white/90">
                <?php if (!empty($popup['email'])): ?>
                    <p class="font-semibold"><?= e($popup['email']) ?></p>
                <?php endif; ?>
                <?php if (!empty($popup['phone'])): ?>
                    <p class="font-medium"><?= e($popup['phone']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right White Form Column -->
        <div class="md:col-span-7 p-4 md:p-8 bg-white relative">
            <!-- Success State -->
            <div id="popup-success-box" class="hidden py-8 md:py-10 text-center space-y-3">
                <div class="w-12 h-12 md:w-14 md:h-14 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h3 class="text-lg md:text-xl font-extrabold text-slate-900">Request Received!</h3>
                <p class="text-xs sm:text-sm text-slate-600 max-w-xs mx-auto">
                    Thank you for reaching out. Our team will contact you within 24 hours.
                </p>
                <button type="button" id="popup-submit-another" class="mt-2 px-6 py-2 rounded-full bg-blue-600 text-white text-xs font-bold uppercase tracking-wider hover:bg-blue-700 transition-colors">
                    Submit Another
                </button>
            </div>

            <!-- Form -->
            <form id="addymize-popup-form" action="<?= e(url('backend/api/submit-lead.php')) ?>" method="POST" class="space-y-2.5 md:space-y-3.5">
                <div class="hidden md:block mb-2">
                    <h3 class="text-lg font-extrabold text-slate-900">Get a Free Quote</h3>
                    <p class="text-xs text-slate-500">Fill in your details below and we&apos;ll get right back.</p>
                </div>

                <div id="popup-form-error" class="hidden rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2 text-xs font-medium text-rose-700"></div>

                <div class="grid grid-cols-2 gap-2.5 md:gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Full Name *</label>
                        <input type="text" name="name" required placeholder="Your name"
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 md:px-3.5 md:py-2.5 text-xs md:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Phone *</label>
                        <input type="tel" name="phone" required placeholder="+91 8789414340"
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 md:px-3.5 md:py-2.5 text-xs md:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 md:gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="you@company.com"
                               class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 md:px-3.5 md:py-2.5 text-xs md:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Service / Product</label>
                        <select id="popup-interest-select" name="interest" class="hidden">
                            <?php foreach ($interests as $intOpt): ?>
                                <option value="<?= e($intOpt) ?>"><?= e($intOpt) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="relative" id="popup-interest-dd">
                            <button type="button" id="popup-interest-trigger"
                                    class="w-full inline-flex items-center justify-between gap-2 rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 md:py-2.5 text-xs md:text-sm text-slate-900 hover:border-slate-300 focus:bg-white focus:border-blue-600 focus:outline-none">
                                <span id="popup-interest-label" class="truncate"><?= e($interests[0] ?? 'Select') ?></span>
                                <svg id="popup-interest-chevron" class="w-3.5 h-3.5 text-slate-400 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div id="popup-interest-menu" class="hidden absolute right-0 top-full mt-2 min-w-full w-max max-w-[260px] max-h-60 overflow-y-auto rounded-2xl bg-white border border-slate-200/90 shadow-[0_18px_40px_-12px_rgba(15,23,42,0.25)] ring-1 ring-slate-900/5 p-1.5 z-40 space-y-0.5">
                                <?php foreach ($interests as $iIdx => $intOpt): ?>
                                    <button type="button" data-popup-int-opt="<?= e($intOpt) ?>"
                                            class="w-full flex items-center justify-between gap-3 text-left px-3 py-2 rounded-xl text-xs transition-colors <?= $iIdx === 0 ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-700 hover:bg-slate-100/80' ?>">
                                        <span class="truncate"><?= e($intOpt) ?></span>
                                        <svg data-opt-check class="w-3.5 h-3.5 text-blue-600 shrink-0 <?= $iIdx === 0 ? '' : 'hidden' ?>" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Project Brief <span class="font-normal text-slate-400">(Optional)</span></label>
                    <textarea name="message" rows="2" placeholder="Tell us briefly about your requirement..."
                              class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3 py-1.5 md:px-3.5 md:py-2 text-xs md:text-sm text-slate-900 focus:bg-white focus:border-blue-600 focus:outline-none"></textarea>
                </div>

                <button
                    type="submit"
                    id="popup-submit-btn"
                    class="group w-full inline-flex items-center justify-between pl-5 md:pl-6 pr-2 py-1.5 md:py-2 rounded-full bg-blue-600 text-white text-xs md:text-sm font-bold uppercase tracking-wider shadow-md hover:bg-blue-700 transition-all duration-300"
                >
                    <span><?= e($popup['ctaText'] ?? 'Send Request') ?></span>
                    <span class="w-7 h-7 md:w-8 md:h-8 rounded-full bg-white text-blue-600 flex items-center justify-center group-hover:translate-x-0.5 transition-transform">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 12h14m-6-6l6 6-6 6" />
                        </svg>
                    </span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('addymize-popup-modal');
    const card = document.getElementById('addymize-popup-card');
    const closeBtn = document.getElementById('addymize-popup-close');
    const submitAnotherBtn = document.getElementById('popup-submit-another');
    const form = document.getElementById('addymize-popup-form');
    const successBox = document.getElementById('popup-success-box');
    const errorBox = document.getElementById('popup-form-error');
    const interestSelect = document.getElementById('popup-interest-select');
    const interestTrigger = document.getElementById('popup-interest-trigger');
    const interestMenu = document.getElementById('popup-interest-menu');
    const interestLabel = document.getElementById('popup-interest-label');
    const interestChevron = document.getElementById('popup-interest-chevron');
    const interestOpts = Array.from(document.querySelectorAll('[data-popup-int-opt]'));
    const submitBtn = document.getElementById('popup-submit-btn');

    if (!modal || !card) return;

    function syncPopupInterestUI(val) {
        if (interestLabel) interestLabel.textContent = val;
        interestOpts.forEach((o) => {
            const active = o.getAttribute('data-popup-int-opt') === val;
            o.className = 'w-full flex items-center justify-between gap-3 text-left px-3 py-2 rounded-xl text-xs transition-colors ' +
                (active ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-700 hover:bg-slate-100/80');
            o.querySelector('[data-opt-check]')?.classList.toggle('hidden', !active);
        });
    }

    function setInterestMenuOpen(open) {
        interestMenu?.classList.toggle('hidden', !open);
        interestChevron?.classList.toggle('rotate-180', open);
    }

    interestTrigger?.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = interestMenu?.classList.contains('hidden');
        setInterestMenuOpen(Boolean(isHidden));
    });
    interestOpts.forEach((o) => {
        o.addEventListener('click', () => {
            const val = o.getAttribute('data-popup-int-opt') || '';
            if (interestSelect) interestSelect.value = val;
            syncPopupInterestUI(val);
            setInterestMenuOpen(false);
        });
    });
    document.addEventListener('click', () => setInterestMenuOpen(false));

    function openPopup(preselect) {
        if (preselect && interestSelect) {
            const needle = preselect.toLowerCase();
            Array.from(interestSelect.options).forEach((opt) => {
                if (opt.value.toLowerCase().includes(needle) || needle.includes(opt.value.toLowerCase())) {
                    interestSelect.value = opt.value;
                    syncPopupInterestUI(opt.value);
                }
            });
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            card.classList.remove('scale-95');
        });
        document.body.style.overflow = 'hidden';
    }

    function closePopup() {
        modal.classList.add('opacity-0');
        card.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }, 250);
    }

    closeBtn?.addEventListener('click', closePopup);
    submitAnotherBtn?.addEventListener('click', () => {
        successBox?.classList.add('hidden');
        errorBox?.classList.add('hidden');
        form?.classList.remove('hidden');
    });
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closePopup();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closePopup();
    });

    // Open popup on #get-a-quote links / [data-open-popup] according to Admin button rules
    let btnRules = {};
    try {
        btnRules = JSON.parse(modal.getAttribute('data-btn-rules') || '{}');
    } catch (e) {}

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('a[href$="#get-a-quote"], [data-open-popup]');
        if (!trigger) return;

        let ruleKey = 'cardCta';
        if (trigger.closest('#main-navbar')) {
            ruleKey = 'navbarContact';
        } else if (trigger.closest('footer')) {
            ruleKey = 'footerCta';
        } else {
            const sec = trigger.closest('section');
            if (sec && sec.querySelector('h1')) {
                ruleKey = 'heroCta';
            }
        }
        if (btnRules[ruleKey] === false) {
            return;
        }

        e.preventDefault();
        let hint = trigger.getAttribute('data-open-popup') || '';
        if (!hint) {
            const cardEl = trigger.closest('div');
            const h = cardEl?.querySelector('h2, h3');
            if (h) hint = h.textContent.trim();
        }
        openPopup(hint);
    });

    // Auto-open timer when enabled in Admin (skips only if already submitted in this session)
    const autoDelay = parseInt(modal.getAttribute('data-auto-delay') || '0', 10);
    if (autoDelay > 0) {
        let alreadySubmitted = false;
        try {
            alreadySubmitted = sessionStorage.getItem('addymize_popup_submitted') === '1';
        } catch (e) {}

        if (!alreadySubmitted) {
            setTimeout(() => {
                if (modal.classList.contains('hidden')) {
                    openPopup('');
                }
            }, autoDelay * 1000);
        }
    }

    // AJAX form submit
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox?.classList.add('hidden');
        if (submitBtn) submitBtn.disabled = true;

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
            });
            const data = await res.json();
            if (data.success) {
                try { sessionStorage.setItem('addymize_popup_submitted', '1'); } catch (e) {}
                form.classList.add('hidden');
                successBox?.classList.remove('hidden');
                form.reset();
            } else {
                if (errorBox) {
                    errorBox.textContent = data.message || 'Please check your details and try again.';
                    errorBox.classList.remove('hidden');
                }
            }
        } catch (err) {
            if (errorBox) {
                errorBox.textContent = 'Network error. Please try again.';
                errorBox.classList.remove('hidden');
            }
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    });
})();
</script>
