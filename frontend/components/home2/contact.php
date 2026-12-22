<?php
/**
 * Home V2 - Get a Quote / Contact Section Component
 */
?>
<section id="get-a-quote" class="w-full bg-gradient-to-b from-slate-950 via-[#070d1f] to-slate-950 text-white py-10 sm:py-16 relative overflow-hidden">
    <!-- Subtle Premium Ambient Glows -->
    <div class="pointer-events-none absolute -top-24 right-0 w-96 h-96 rounded-full bg-sky-500/15 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 left-0 w-96 h-96 rounded-full bg-blue-600/15 blur-3xl"></div>

    <div class="relative z-10 w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <!-- Left Info -->
            <div class="lg:col-span-5 space-y-6">
                <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight leading-tight">
                    Let&apos;s Build Something
                    <span class="bg-gradient-to-r from-sky-400 via-cyan-300 to-blue-400 bg-clip-text text-transparent">
                        Great Together
                    </span>
                </h2>

                <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                    We&apos;d love to hear from you! Whether you have a question, feedback, or just want to say hello, our team is always ready to help.
                </p>

                <div class="space-y-4 pt-2">
                    <a href="https://www.google.com/maps/search/?api=1&query=425,+4th+Floor+Tower+B,+Logix+Technova,+Sector+132,+Noida"
                       target="_blank" rel="noopener noreferrer"
                       class="group flex items-start gap-3.5 hover:opacity-95 transition-opacity">
                        <span class="w-10 h-10 rounded-xl bg-sky-500/10 border border-sky-400/20 flex items-center justify-center text-sky-400 shrink-0 group-hover:bg-sky-500/20 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs text-slate-400">Office</p>
                            <p class="text-sm font-semibold text-white group-hover:text-sky-300 transition-colors">425, 4th Floor Tower B, Logix Technova, Sector 132, Noida</p>
                        </div>
                    </a>

                    <a href="tel:+918789414340" class="group flex items-center gap-3.5 hover:opacity-95 transition-opacity">
                        <span class="w-10 h-10 rounded-xl bg-sky-500/10 border border-sky-400/20 flex items-center justify-center text-sky-400 shrink-0 group-hover:bg-sky-500/20 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs text-slate-400">Contact Us</p>
                            <p class="text-sm font-semibold text-white group-hover:text-sky-300 transition-colors">+91 8789414340</p>
                        </div>
                    </a>

                    <a href="mailto:info@addymize.in" class="group flex items-center gap-3.5 hover:opacity-95 transition-opacity">
                        <span class="w-10 h-10 rounded-xl bg-sky-500/10 border border-sky-400/20 flex items-center justify-center text-sky-400 shrink-0 group-hover:bg-sky-500/20 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs text-slate-400">Email</p>
                            <p class="text-sm font-semibold text-white group-hover:text-sky-300 transition-colors">info@addymize.in</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Right Inquiry Form -->
            <div class="lg:col-span-7">
                <div class="rounded-2xl bg-slate-900/75 backdrop-blur-md border border-white/10 p-6 sm:p-8 shadow-2xl">
                    <div id="quote-alert" class="hidden mb-5 rounded-xl px-4 py-3 text-xs sm:text-sm font-medium"></div>

                    <form id="quote-form" action="<?= e(url('backend/api/submit-lead.php')) ?>" method="POST" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="quote-name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Your Name *</label>
                                <input type="text" id="quote-name" name="name" required placeholder="John Doe" class="w-full rounded-xl bg-slate-950/70 border border-white/10 px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition-colors">
                            </div>
                            <div>
                                <label for="quote-email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Email Address *</label>
                                <input type="email" id="quote-email" name="email" required placeholder="you@company.com" class="w-full rounded-xl bg-slate-950/70 border border-white/10 px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition-colors">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="quote-phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Phone / WhatsApp</label>
                                <input type="text" id="quote-phone" name="phone" placeholder="+91 98765 43210" class="w-full rounded-xl bg-slate-950/70 border border-white/10 px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition-colors">
                            </div>
                            <div>
                                <label for="quote-interest" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Interested In</label>
                                <select id="quote-interest" name="interest" class="hidden">
                                    <option value="Custom Web Development">Custom Web Development</option>
                                    <option value="UI/UX & Brand Design">UI/UX &amp; Brand Design</option>
                                    <option value="Addymize CRM Pro">Addymize CRM Pro</option>
                                    <option value="E-Commerce Store Suite">E-Commerce Store Suite</option>
                                    <option value="SEO & Digital Marketing">SEO &amp; Digital Marketing</option>
                                </select>
                                <div class="relative" id="quote-interest-dd">
                                    <button type="button" id="quote-interest-trigger"
                                            class="w-full inline-flex items-center justify-between gap-2 rounded-xl bg-slate-950/70 border border-white/10 px-4 py-3 text-sm text-white hover:border-white/25 focus:outline-none focus:border-sky-400 transition-colors">
                                        <span id="quote-interest-label" class="truncate">Custom Web Development</span>
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    <div id="quote-interest-menu" class="hidden absolute left-0 right-0 top-full mt-1.5 max-h-56 overflow-y-auto rounded-xl bg-slate-900 border border-white/15 shadow-2xl p-1 z-40 space-y-0.5">
                                        <?php
                                        $quoteOpts = ['Custom Web Development', 'UI/UX & Brand Design', 'Addymize CRM Pro', 'E-Commerce Store Suite', 'SEO & Digital Marketing'];
                                        foreach ($quoteOpts as $qIdx => $qOpt):
                                        ?>
                                            <button type="button" data-quote-int-opt="<?= e($qOpt) ?>"
                                                    class="w-full text-left px-3 py-2 rounded-lg text-xs sm:text-sm transition-colors <?= $qIdx === 0 ? 'bg-white/10 text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
                                                <?= e($qOpt) ?>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="quote-message" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Project Details *</label>
                            <textarea id="quote-message" name="message" rows="4" required placeholder="Tell us about your project, timeline, and goals..." class="w-full rounded-xl bg-slate-950/70 border border-white/10 px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition-colors"></textarea>
                        </div>

                        <button
                            type="submit"
                            id="quote-submit-btn"
                            class="group inline-flex items-center gap-3 pl-6 pr-2 py-2.5 rounded-full bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white text-xs sm:text-sm font-bold uppercase tracking-wider transition-all shadow-lg shadow-sky-500/25"
                        >
                            <span id="quote-submit-label">Send Inquiry</span>
                            <span class="w-8 h-8 rounded-full bg-white text-blue-600 flex items-center justify-center group-hover:translate-x-0.5 transition-transform">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 12h14m-6-6l6 6-6 6" />
                                </svg>
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    (function () {
        const form = document.getElementById('quote-form');
        const alertBox = document.getElementById('quote-alert');
        const btn = document.getElementById('quote-submit-btn');
        const label = document.getElementById('quote-submit-label');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (btn) btn.disabled = true;
            if (label) label.textContent = 'Sending...';

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                });
                const data = await res.json();

                alertBox.classList.remove('hidden', 'bg-emerald-500/15', 'border-emerald-500/30', 'text-emerald-200', 'bg-red-500/15', 'border-red-500/30', 'text-red-200');
                if (data.success) {
                    alertBox.classList.add('bg-emerald-500/15', 'border', 'border-emerald-500/30', 'text-emerald-200');
                    form.reset();
                } else {
                    alertBox.classList.add('bg-red-500/15', 'border', 'border-red-500/30', 'text-red-200');
                }
                alertBox.textContent = data.message || 'Done.';
            } catch (err) {
                alertBox.classList.remove('hidden');
                alertBox.classList.add('bg-red-500/15', 'border', 'border-red-500/30', 'text-red-200');
                alertBox.textContent = 'Network error. Please try again.';
            } finally {
                if (btn) btn.disabled = false;
                if (label) label.textContent = 'Send Inquiry';
            }
        });

        const qSel = document.getElementById('quote-interest');
        const qTrig = document.getElementById('quote-interest-trigger');
        const qMenu = document.getElementById('quote-interest-menu');
        const qLbl = document.getElementById('quote-interest-label');
        const qOpts = Array.from(document.querySelectorAll('[data-quote-int-opt]'));

        qTrig?.addEventListener('click', (e) => {
            e.stopPropagation();
            qMenu?.classList.toggle('hidden');
        });
        qOpts.forEach((o) => {
            o.addEventListener('click', () => {
                const val = o.getAttribute('data-quote-int-opt') || '';
                if (qSel) qSel.value = val;
                if (qLbl) qLbl.textContent = val;
                qOpts.forEach((x) => {
                    const active = x === o;
                    x.className = 'w-full text-left px-3 py-2 rounded-lg text-xs sm:text-sm transition-colors ' +
                        (active ? 'bg-white/10 text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white');
                });
                qMenu?.classList.add('hidden');
            });
        });
        document.addEventListener('click', () => qMenu?.classList.add('hidden'));
    })();
</script>
