<?php
/**
 * Admin Tab: Leads & Quote Inquiries Manager (CRM View with Filters, Status & Assignment)
 *
 * @var array $leads
 */
$leads = $leads ?? [];

$statusOptions = [
    'new'       => 'New',
    'contacted' => 'Contacted',
    'qualified' => 'Qualified',
    'converted' => 'Converted',
    'closed'    => 'Closed',
];

$assigneeOptions = [
    ''           => 'Unassigned',
    'Aniket'     => 'Aniket',
    'Sales Team' => 'Sales Team',
    'Tech Team'  => 'Tech Team',
    'Support'    => 'Support',
];

$interestSet = [];
$statusCounts = ['new' => 0, 'contacted' => 0, 'qualified' => 0, 'converted' => 0, 'closed' => 0];
$unassignedCount = 0;

foreach ($leads as $l) {
    $st = $l['status'] ?? 'new';
    if (isset($statusCounts[$st])) {
        $statusCounts[$st]++;
    }
    if (empty($l['assigned_to'])) {
        $unassignedCount++;
    }
    if (!empty($l['interest'])) {
        $interestSet[$l['interest']] = true;
    }
}
$interestOptions = array_keys($interestSet);

$statusBadgeMap = [
    'new'       => 'bg-blue-500/15 text-blue-300 border-blue-500/30',
    'contacted' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
    'qualified' => 'bg-violet-500/15 text-violet-300 border-violet-500/30',
    'converted' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
    'closed'    => 'bg-slate-500/15 text-slate-300 border-slate-500/30',
];
?>
<div class="rounded-2xl bg-neutral-900 border border-white/10 p-3.5 sm:p-6 space-y-4 sm:space-y-5">
    <!-- Top Header + Summary Pills -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-white">Leads &amp; Quote Inquiries (<span id="leads-visible-count"><?= count($leads) ?></span>/<?= count($leads) ?>)</h2>
            <p class="text-xs text-slate-400 mt-0.5">Filter inquiries, assign team members, and track lead status.</p>
        </div>

        <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-semibold">
            <span class="px-2.5 py-1 rounded-full bg-blue-500/15 border border-blue-500/30 text-blue-300">New: <?= $statusCounts['new'] ?></span>
            <span class="px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-300">Contacted: <?= $statusCounts['contacted'] ?></span>
            <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300">Converted: <?= $statusCounts['converted'] ?></span>
            <span class="px-2.5 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-rose-300">Unassigned: <?= $unassignedCount ?></span>
        </div>
    </div>

    <!-- Compact Search & Auto-Fit Filter Bar -->
    <?php if (!empty($leads)): ?>
        <div id="leads-filter-bar" class="flex flex-wrap items-center gap-2 p-2.5 sm:p-3 rounded-xl bg-neutral-950/70 border border-white/10">
            <div class="relative flex-1 min-w-[180px]">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                </svg>
                <input
                    type="search"
                    id="leads-search-input"
                    placeholder="Search name, phone, email..."
                    class="w-full rounded-lg bg-neutral-900 border border-white/10 pl-8 pr-3 py-1.5 text-xs text-white placeholder-slate-500 focus:border-yellow-300 focus:outline-none"
                >
            </div>

            <!-- Custom Inline Dropdown: Status -->
            <div class="relative" data-lead-dropdown="status" data-default-label="Status: All">
                <button type="button" data-dd-trigger
                        class="inline-flex items-center gap-1.5 rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-white hover:border-white/25 transition-colors">
                    <span data-dd-label>Status: All</span>
                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div data-dd-menu class="hidden absolute left-0 top-full mt-1.5 min-w-[150px] max-h-56 overflow-y-auto rounded-xl bg-neutral-900 border border-white/15 shadow-2xl p-1 z-40 space-y-0.5">
                    <button type="button" data-dd-option="" data-dd-text="Status: All" class="w-full text-left px-2.5 py-1.5 rounded-lg text-xs text-white bg-white/10 font-semibold">All Status</button>
                    <?php foreach ($statusOptions as $sKey => $sLabel): ?>
                        <button type="button" data-dd-option="<?= e($sKey) ?>" data-dd-text="Status: <?= e($sLabel) ?>" class="w-full text-left px-2.5 py-1.5 rounded-lg text-xs text-slate-300 hover:bg-white/10 hover:text-white transition-colors">
                            <?= e($sLabel) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Custom Inline Dropdown: Assignee -->
            <div class="relative" data-lead-dropdown="assignee" data-default-label="Assignee: All">
                <button type="button" data-dd-trigger
                        class="inline-flex items-center gap-1.5 rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-white hover:border-white/25 transition-colors">
                    <span data-dd-label>Assignee: All</span>
                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div data-dd-menu class="hidden absolute left-0 top-full mt-1.5 min-w-[160px] max-h-56 overflow-y-auto rounded-xl bg-neutral-900 border border-white/15 shadow-2xl p-1 z-40 space-y-0.5">
                    <button type="button" data-dd-option="" data-dd-text="Assignee: All" class="w-full text-left px-2.5 py-1.5 rounded-lg text-xs text-white bg-white/10 font-semibold">All Assignees</button>
                    <button type="button" data-dd-option="__unassigned__" data-dd-text="Unassigned" class="w-full text-left px-2.5 py-1.5 rounded-lg text-xs text-slate-300 hover:bg-white/10 hover:text-white transition-colors">Unassigned</button>
                    <?php foreach ($assigneeOptions as $aKey => $aLabel): ?>
                        <?php if ($aKey !== ''): ?>
                            <button type="button" data-dd-option="<?= e($aKey) ?>" data-dd-text="<?= e($aLabel) ?>" class="w-full text-left px-2.5 py-1.5 rounded-lg text-xs text-slate-300 hover:bg-white/10 hover:text-white transition-colors">
                                <?= e($aLabel) ?>
                            </button>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Custom Inline Dropdown: Product / Service -->
            <div class="relative" data-lead-dropdown="interest" data-default-label="Product: All">
                <button type="button" data-dd-trigger
                        class="inline-flex items-center gap-1.5 rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-white hover:border-white/25 transition-colors max-w-[175px] sm:max-w-[220px]">
                    <span data-dd-label class="truncate">Product: All</span>
                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div data-dd-menu class="hidden absolute left-0 top-full mt-1.5 min-w-[190px] max-h-56 overflow-y-auto rounded-xl bg-neutral-900 border border-white/15 shadow-2xl p-1 z-40 space-y-0.5">
                    <button type="button" data-dd-option="" data-dd-text="Product: All" class="w-full text-left px-2.5 py-1.5 rounded-lg text-xs text-white bg-white/10 font-semibold">All Products / Services</button>
                    <?php foreach ($interestOptions as $intOpt): ?>
                        <button type="button" data-dd-option="<?= e($intOpt) ?>" data-dd-text="<?= e($intOpt) ?>" class="w-full text-left px-2.5 py-1.5 rounded-lg text-xs text-slate-300 hover:bg-white/10 hover:text-white transition-colors">
                            <?= e($intOpt) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="button" id="leads-filter-reset" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/15 text-[11px] font-semibold text-slate-200 transition-colors shrink-0">
                Reset
            </button>
        </div>
    <?php endif; ?>

    <?php if (empty($leads)): ?>
        <div class="rounded-xl bg-neutral-800/50 border border-white/10 p-8 text-center text-sm text-slate-400">
            No leads or quote inquiries received yet.
        </div>
    <?php else: ?>
        <div id="leads-list" class="space-y-3">
            <?php foreach ($leads as $lead):
                $leadStatus   = $lead['status'] ?? 'new';
                $leadAssignee = $lead['assigned_to'] ?? '';
                $leadInterest = $lead['interest'] ?? '';
                $leadPhone    = $lead['phone'] ?? '';
                $leadEmail    = $lead['email'] ?? '';
                $waDigits     = preg_replace('/\D+/', '', $leadPhone);
                $badgeCls     = $statusBadgeMap[$leadStatus] ?? $statusBadgeMap['new'];
                $searchBlob   = strtolower(trim(($lead['name'] ?? '') . ' ' . $leadEmail . ' ' . $leadPhone . ' ' . $leadInterest . ' ' . ($lead['message'] ?? '')));
            ?>
                <div
                    class="lead-item-card rounded-xl bg-neutral-800/70 border border-white/10 p-3.5 sm:p-5 space-y-3"
                    data-status="<?= e($leadStatus) ?>"
                    data-assignee="<?= e($leadAssignee === '' ? '__unassigned__' : $leadAssignee) ?>"
                    data-interest="<?= e($leadInterest) ?>"
                    data-search="<?= e($searchBlob) ?>"
                >
                    <!-- Top Row: Name, Badges, Time -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm sm:text-base font-bold text-white"><?= e($lead['name'] ?? '') ?></h3>
                            <?php if ($leadInterest !== ''): ?>
                                <span class="px-2.5 py-0.5 rounded-full bg-yellow-300 text-neutral-950 text-[10px] font-bold uppercase tracking-wider">
                                    <?= e($leadInterest) ?>
                                </span>
                            <?php endif; ?>
                            <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold uppercase tracking-wider <?= $badgeCls ?>">
                                <?= e($statusOptions[$leadStatus] ?? ucfirst($leadStatus)) ?>
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/5 border border-white/10 text-[10px] font-medium text-slate-300">
                                <?= $leadAssignee !== '' ? 'Assigned: ' . e($leadAssignee) : 'Unassigned' ?>
                            </span>
                        </div>
                        <span class="text-[11px] text-slate-400 shrink-0"><?= e($lead['created_at'] ?? '') ?></span>
                    </div>

                    <!-- Contact + Message -->
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">
                            <?php if ($leadEmail !== ''): ?>
                                <a href="mailto:<?= e($leadEmail) ?>" class="text-sky-400 hover:underline break-all"><?= e($leadEmail) ?></a>
                            <?php endif; ?>
                            <?php if ($leadPhone !== ''): ?>
                                <a href="tel:<?= e($leadPhone) ?>" class="text-slate-200 font-medium hover:underline"><?= e($leadPhone) ?></a>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($lead['message'])): ?>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                <?= e($lead['message']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Controls Row: Quick Contact + Status/Assign Form + Delete -->
                    <div class="pt-2.5 border-t border-white/10 flex flex-col md:flex-row md:items-center justify-between gap-2.5">
                        <!-- Quick Action Links (Mobile Friendly) -->
                        <div class="flex flex-wrap items-center gap-2">
                            <?php if ($leadPhone !== ''): ?>
                                <a href="tel:<?= e($leadPhone) ?>" class="px-3 py-1.5 rounded-lg bg-white/5 border border-white/10 text-[11px] font-semibold text-slate-200 hover:bg-white/10">
                                    Call
                                </a>
                            <?php endif; ?>
                            <?php if ($waDigits !== ''): ?>
                                <a href="https://wa.me/<?= e($waDigits) ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-[11px] font-semibold text-emerald-300 hover:bg-emerald-500/25">
                                    WhatsApp
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- Status + Assign + Delete -->
                        <div class="flex flex-wrap items-center gap-2">
                            <form method="POST" action="<?= e(url('?page=admin-dashboard&tab=leads')) ?>" class="flex flex-wrap items-center gap-2 flex-1 sm:flex-initial">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="update_lead_id" value="<?= e($lead['id'] ?? '') ?>">

                                <select name="lead_status" onchange="this.form.submit()" aria-label="Lead status"
                                        class="rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                                    <?php foreach ($statusOptions as $sKey => $sLabel): ?>
                                        <option value="<?= e($sKey) ?>" <?= $leadStatus === $sKey ? 'selected' : '' ?>><?= e($sLabel) ?></option>
                                    <?php endforeach; ?>
                                </select>

                                <select name="lead_assigned_to" onchange="this.form.submit()" aria-label="Assign lead"
                                        class="rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                                    <?php foreach ($assigneeOptions as $aKey => $aLabel): ?>
                                        <option value="<?= e($aKey) ?>" <?= $leadAssignee === $aKey ? 'selected' : '' ?>><?= e($aLabel) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>

                            <form method="POST" action="<?= e(url('?page=admin-dashboard&tab=leads')) ?>" onsubmit="return confirm('Delete this lead?');" class="shrink-0">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="delete_lead_id" value="<?= e($lead['id'] ?? '') ?>">
                                <button
                                    type="submit"
                                    class="px-3 py-1.5 rounded-lg bg-red-500/15 border border-red-500/30 text-xs font-semibold text-red-300 hover:bg-red-500/25 transition-colors"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="leads-empty-filter" class="hidden rounded-xl bg-neutral-800/50 border border-white/10 p-6 text-center text-xs sm:text-sm text-slate-400">
            No leads match the selected filter.
        </div>
    <?php endif; ?>
</div>

<script>
(function () {
    const searchEl  = document.getElementById('leads-search-input');
    const resetBtn  = document.getElementById('leads-filter-reset');
    const countEl   = document.getElementById('leads-visible-count');
    const emptyEl   = document.getElementById('leads-empty-filter');
    const filterBar = document.getElementById('leads-filter-bar');
    const cards     = Array.from(document.querySelectorAll('.lead-item-card'));
    const dropdowns = Array.from(document.querySelectorAll('[data-lead-dropdown]'));

    if (!cards.length) return;

    const filterState = { status: '', assignee: '', interest: '' };

    function closeAllDropdowns(except) {
        dropdowns.forEach((dd) => {
            if (dd !== except) {
                dd.querySelector('[data-dd-menu]')?.classList.add('hidden');
            }
        });
    }

    function alignMenuWithinBounds(menu) {
        if (!menu) return;
        menu.classList.remove('right-0');
        menu.classList.add('left-0');
        const menuRect = menu.getBoundingClientRect();
        const boundRight = filterBar ? filterBar.getBoundingClientRect().right - 4 : window.innerWidth - 12;
        if (menuRect.right > boundRight) {
            menu.classList.remove('left-0');
            menu.classList.add('right-0');
        }
    }

    function applyFilters() {
        const q     = (searchEl?.value || '').trim().toLowerCase();
        const st    = filterState.status;
        const as    = filterState.assignee;
        const inVal = filterState.interest;

        let visible = 0;
        cards.forEach((card) => {
            const matchQ  = !q || (card.getAttribute('data-search') || '').includes(q);
            const matchSt = !st || card.getAttribute('data-status') === st;
            const matchAs = !as || card.getAttribute('data-assignee') === as;
            const matchIn = !inVal || card.getAttribute('data-interest') === inVal;

            const show = matchQ && matchSt && matchAs && matchIn;
            card.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        if (countEl) countEl.textContent = String(visible);
        if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
    }

    dropdowns.forEach((dd) => {
        const key     = dd.getAttribute('data-lead-dropdown');
        const trigger = dd.querySelector('[data-dd-trigger]');
        const menu    = dd.querySelector('[data-dd-menu]');
        const labelEl = dd.querySelector('[data-dd-label]');
        const options = Array.from(dd.querySelectorAll('[data-dd-option]'));

        trigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !menu?.classList.contains('hidden');
            closeAllDropdowns(dd);
            menu?.classList.toggle('hidden', isOpen);
            if (!isOpen && menu) {
                alignMenuWithinBounds(menu);
            }
        });

        options.forEach((opt) => {
            opt.addEventListener('click', () => {
                const val  = opt.getAttribute('data-dd-option') || '';
                const text = opt.getAttribute('data-dd-text') || '';
                if (key) filterState[key] = val;
                if (labelEl) labelEl.textContent = text;

                options.forEach((o) => {
                    const active = o === opt;
                    o.classList.toggle('bg-white/10', active);
                    o.classList.toggle('text-white', active);
                    o.classList.toggle('font-semibold', active);
                    o.classList.toggle('text-slate-300', !active);
                });

                menu?.classList.add('hidden');
                applyFilters();
            });
        });
    });

    document.addEventListener('click', () => closeAllDropdowns(null));
    searchEl?.addEventListener('input', applyFilters);

    resetBtn?.addEventListener('click', () => {
        if (searchEl) searchEl.value = '';
        filterState.status = '';
        filterState.assignee = '';
        filterState.interest = '';

        dropdowns.forEach((dd) => {
            const defLabel = dd.getAttribute('data-default-label') || '';
            const labelEl  = dd.querySelector('[data-dd-label]');
            if (labelEl) labelEl.textContent = defLabel;
            const options = Array.from(dd.querySelectorAll('[data-dd-option]'));
            options.forEach((o, i) => {
                const active = i === 0;
                o.classList.toggle('bg-white/10', active);
                o.classList.toggle('text-white', active);
                o.classList.toggle('font-semibold', active);
                o.classList.toggle('text-slate-300', !active);
            });
        });

        applyFilters();
    });
})();
</script>
