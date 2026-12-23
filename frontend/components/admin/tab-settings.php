<?php
/**
 * Admin Tab: Site Settings (SEO, Search Console, Analytics & Sitemap/RSS)
 *
 * @var array $siteSettings
 */
$siteSettings = $siteSettings ?? [];
?>
<form method="POST" action="<?= e(url('?page=admin-dashboard&tab=settings')) ?>" class="space-y-6">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="save_section" value="site_settings">

    <!-- Header -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-white">SEO, Search Console &amp; Analytics Settings</h2>
            <p class="text-xs text-slate-400 mt-1">Configure Google Search Console verification, Analytics header code, and SEO meta tags.</p>
        </div>
        <button type="submit"
                class="px-5 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors shrink-0">
            Save Settings
        </button>
    </div>

    <!-- Live Sitemap, RSS & Robots Links -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-3">
        <h3 class="text-sm font-bold text-white">Auto-Generated SEO Files</h3>
        <p class="text-xs text-slate-400">These files update automatically with your website pages, products, and services:</p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
            <a href="<?= e(url('sitemap.xml')) ?>" target="_blank" rel="noopener noreferrer"
               class="flex items-center justify-between px-4 py-3 rounded-xl bg-neutral-950 border border-white/10 hover:border-yellow-300/40 transition-colors">
                <div>
                    <p class="text-xs font-bold text-white">XML Sitemap</p>
                    <p class="text-[11px] text-slate-400">/sitemap.xml</p>
                </div>
                <span class="text-xs text-yellow-300 font-semibold">Open ↗</span>
            </a>
            <a href="<?= e(url('rss.xml')) ?>" target="_blank" rel="noopener noreferrer"
               class="flex items-center justify-between px-4 py-3 rounded-xl bg-neutral-950 border border-white/10 hover:border-yellow-300/40 transition-colors">
                <div>
                    <p class="text-xs font-bold text-white">RSS Feed</p>
                    <p class="text-[11px] text-slate-400">/rss.xml</p>
                </div>
                <span class="text-xs text-yellow-300 font-semibold">Open ↗</span>
            </a>
            <a href="<?= e(url('robots.txt')) ?>" target="_blank" rel="noopener noreferrer"
               class="flex items-center justify-between px-4 py-3 rounded-xl bg-neutral-950 border border-white/10 hover:border-yellow-300/40 transition-colors">
                <div>
                    <p class="text-xs font-bold text-white">Robots.txt</p>
                    <p class="text-[11px] text-slate-400">/robots.txt</p>
                </div>
                <span class="text-xs text-yellow-300 font-semibold">Open ↗</span>
            </a>
        </div>
    </div>

    <!-- Lead Email Notifications (Gmail + Locked App Password) -->
    <?php
    $notifyOn = !empty($siteSettings['leadNotifyEnabled']);
    $hasAppPass = !empty($siteSettings['smtpAppPassword']);
    ?>
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-white">Lead Email Notifications (Self Mail)</h3>
                <p class="text-xs text-slate-400 mt-0.5">Receive instant Gmail alerts when a new lead arrives. The App Password locks automatically once saved.</p>
            </div>
            <label class="inline-flex items-center gap-3 cursor-pointer px-3.5 py-1.5 rounded-full bg-neutral-950 border border-white/10 self-start sm:self-auto">
                <span class="text-xs font-semibold <?= $notifyOn ? 'text-emerald-400' : 'text-slate-400' ?>" id="lead-mail-status">
                    <?= $notifyOn ? 'Email ON' : 'Email OFF' ?>
                </span>
                <span class="relative inline-flex items-center">
                    <input type="checkbox" name="lead_notify_enabled" value="1" id="lead-mail-toggle" class="sr-only peer" <?= $notifyOn ? 'checked' : '' ?>>
                    <span class="w-10 h-5 bg-slate-700 rounded-full peer peer-checked:bg-emerald-500 transition-colors"></span>
                    <span class="absolute left-0.5 top-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></span>
                </span>
            </label>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Sender Gmail Address (outgoing email)</label>
                <input type="email" name="smtp_email" value="<?= e($siteSettings['smtpEmail'] ?? '') ?>"
                       placeholder="yourname@gmail.com"
                       class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs text-slate-400">Gmail App Password (16-digit)</label>
                    <?php if ($hasAppPass): ?>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-[10px] font-bold text-emerald-300">
                            Saved &amp; Locked
                        </span>
                    <?php endif; ?>
                </div>
                <div class="flex items-center gap-2">
                    <input type="password" name="smtp_app_password" id="smtp-app-pass-input"
                           value=""
                           placeholder="<?= $hasAppPass ? '•••••••••••••••• (Locked)' : 'xxxx xxxx xxxx xxxx' ?>"
                           <?= $hasAppPass ? 'disabled' : '' ?>
                           autocomplete="new-password"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed">
                    <?php if ($hasAppPass): ?>
                        <button type="button" id="unlock-app-pass-btn"
                                class="px-3 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-xs font-semibold text-slate-200 transition-colors shrink-0">
                            Change
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <?php
            $notifyEmailsRaw = trim($siteSettings['leadNotifyToEmail'] ?? '');
            $notifyEmails = $notifyEmailsRaw !== ''
                ? array_values(array_filter(array_map('trim', preg_split('/[\s,;]+/', $notifyEmailsRaw) ?: [])))
                : [''];
            if (empty($notifyEmails)) {
                $notifyEmails = [''];
            }
            ?>
            <div class="md:col-span-2 space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label class="block text-xs text-slate-400">Receive Leads On Emails (defaults to Sender Gmail if blank)</label>
                    <button type="button" id="add-notify-email-btn"
                            class="px-3 py-1 rounded-full bg-white/10 border border-white/15 hover:bg-white/15 text-[11px] font-semibold text-white transition-colors">
                        + Add Email
                    </button>
                </div>

                <div id="notify-emails-list" class="space-y-2">
                    <?php foreach ($notifyEmails as $nEmail): ?>
                        <div class="notify-email-row flex items-center gap-2">
                            <input type="email" name="lead_notify_emails[]" value="<?= e($nEmail) ?>"
                                   placeholder="leads@addymize.in"
                                   class="flex-1 min-w-0 rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
                            <button type="button" class="remove-notify-email-btn px-2.5 py-2.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-xs font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors shrink-0" title="Remove">
                                ✕
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="pt-1 flex justify-end">
                    <button type="submit" name="send_test_email" value="1"
                            class="px-4 py-2.5 rounded-xl bg-white/10 border border-white/15 hover:bg-white/15 text-xs font-semibold text-white transition-colors shrink-0">
                        Save &amp; Send Test Mail
                    </button>
                </div>
            </div>

            <?php
            $forgotEmailsRaw = trim($siteSettings['forgotPasswordEmails'] ?? '');
            $forgotEmails = $forgotEmailsRaw !== ''
                ? array_values(array_filter(array_map('trim', preg_split('/[\s,;]+/', $forgotEmailsRaw) ?: [])))
                : [''];
            if (empty($forgotEmails)) {
                $forgotEmails = [''];
            }
            ?>
            <div class="md:col-span-2 pt-3 border-t border-white/10 space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-white">Forgot Password Recovery Emails (OTP Receivers)</label>
                        <p class="text-[11px] text-slate-400 mt-0.5">OTP emails will be sent ONLY to these saved addresses. Uses Gmail SMTP if set, or server PHP <code>mail()</code> fallback on live hosting.</p>
                    </div>
                    <button type="button" id="add-forgot-email-btn"
                            class="px-3 py-1 rounded-full bg-white/10 border border-white/15 hover:bg-white/15 text-[11px] font-semibold text-white transition-colors">
                        + Add Email
                    </button>
                </div>

                <div id="forgot-emails-list" class="space-y-2">
                    <?php foreach ($forgotEmails as $fEmail): ?>
                        <div class="forgot-email-row flex items-center gap-2">
                            <input type="email" name="forgot_password_emails[]" value="<?= e($fEmail) ?>"
                                   placeholder="owner@addymize.in"
                                   class="flex-1 min-w-0 rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
                            <button type="button" class="remove-forgot-email-btn px-2.5 py-2.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-xs font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors shrink-0" title="Remove">
                                ✕
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Google Search Console & Analytics -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <h3 class="text-sm font-bold text-white">Google Search Console &amp; Analytics</h3>

        <div>
            <label class="block text-xs text-slate-400 mb-1.5">
                Google Search Console Verification (Paste full &lt;meta name="google-site-verification" ...&gt; tag or verification code)
            </label>
            <input type="text" name="search_console_meta" value="<?= e($siteSettings['searchConsoleMeta'] ?? '') ?>"
                   placeholder='<meta name="google-site-verification" content="your-code-here" />'
                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-xs sm:text-sm font-mono text-white focus:border-yellow-300 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs text-slate-400 mb-1.5">
                Google Analytics / Tag Manager / Meta Pixel Code (Injected into the website &lt;head&gt; tag)
            </label>
            <textarea name="analytics_head_code" rows="6"
                      placeholder="<!-- Paste GA4 / GTM / Pixel script here -->"
                      class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-xs font-mono text-white focus:border-yellow-300 focus:outline-none"><?= e($siteSettings['analyticsHeadCode'] ?? '') ?></textarea>
        </div>

        <div>
            <label class="block text-xs text-slate-400 mb-1.5">
                Optional Body End Scripts (e.g. GTM noscript / Chat Widget — injected before &lt;/body&gt;)
            </label>
            <textarea name="custom_body_code" rows="3"
                      placeholder="<!-- Optional script before </body> -->"
                      class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-xs font-mono text-white focus:border-yellow-300 focus:outline-none"><?= e($siteSettings['customBodyCode'] ?? '') ?></textarea>
        </div>
    </div>

    <!-- Default Meta Tags -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
        <h3 class="text-sm font-bold text-white">Default SEO Meta Tags</h3>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Meta Description</label>
            <textarea name="meta_description" rows="2"
                      class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none"><?= e($siteSettings['metaDescription'] ?? '') ?></textarea>
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Meta Keywords (comma separated)</label>
            <input type="text" name="meta_keywords" value="<?= e($siteSettings['metaKeywords'] ?? '') ?>"
                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
        </div>
    </div>
</form>

<script>
(function () {
    const mailToggle = document.getElementById('lead-mail-toggle');
    const mailStatus = document.getElementById('lead-mail-status');
    mailToggle?.addEventListener('change', function () {
        if (!mailStatus) return;
        mailStatus.textContent = mailToggle.checked ? 'Email ON' : 'Email OFF';
        mailStatus.classList.toggle('text-emerald-400', mailToggle.checked);
        mailStatus.classList.toggle('text-slate-400', !mailToggle.checked);
    });

    const unlockBtn = document.getElementById('unlock-app-pass-btn');
    const passInput = document.getElementById('smtp-app-pass-input');
    unlockBtn?.addEventListener('click', function () {
        if (!passInput) return;
        passInput.disabled = false;
        passInput.placeholder = 'Enter new 16-digit App Password';
        passInput.focus();
        unlockBtn.remove();
    });

    const emailList = document.getElementById('notify-emails-list');
    document.getElementById('add-notify-email-btn')?.addEventListener('click', function () {
        if (!emailList) return;
        const row = document.createElement('div');
        row.className = 'notify-email-row flex items-center gap-2';
        row.innerHTML = `
            <input type="email" name="lead_notify_emails[]" value=""
                   placeholder="another@addymize.in"
                   class="flex-1 min-w-0 rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            <button type="button" class="remove-notify-email-btn px-2.5 py-2.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-xs font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors shrink-0" title="Remove">
                ✕
            </button>
        `;
        emailList.appendChild(row);
        row.querySelector('input')?.focus();
    });

    emailList?.addEventListener('click', function (e) {
        const rm = e.target.closest('.remove-notify-email-btn');
        if (!rm) return;
        const rows = emailList.querySelectorAll('.notify-email-row');
        if (rows.length <= 1) {
            const inp = rows[0]?.querySelector('input');
            if (inp) inp.value = '';
            return;
        }
        rm.closest('.notify-email-row')?.remove();
    });
    document.getElementById('add-forgot-email-btn')?.addEventListener('click', () => {
        const list = document.getElementById('forgot-emails-list');
        if (!list) return;
        const row = document.createElement('div');
        row.className = 'forgot-email-row flex items-center gap-2';
        row.innerHTML = `
            <input type="email" name="forgot_password_emails[]" value="" placeholder="owner@addymize.in"
                   class="flex-1 min-w-0 rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
            <button type="button" class="remove-forgot-email-btn px-2.5 py-2.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-xs font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors shrink-0" title="Remove">✕</button>
        `;
        list.appendChild(row);
        row.querySelector('input')?.focus();
    });
    document.addEventListener('click', (e) => {
        const rm = e.target.closest('.remove-forgot-email-btn');
        if (rm) {
            const list = document.getElementById('forgot-emails-list');
            const rows = list ? list.querySelectorAll('.forgot-email-row') : [];
            if (rows.length > 1) {
                rm.closest('.forgot-email-row')?.remove();
            } else {
                const inp = rm.closest('.forgot-email-row')?.querySelector('input');
                if (inp) inp.value = '';
            }
        }
    });
})();
</script>
