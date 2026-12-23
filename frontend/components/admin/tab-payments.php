<?php
/**
 * Admin Tab: Payments & Razorpay Gateway Manager
 *
 * @var array $paymentSettings
 * @var array $payments
 */
$ps = $paymentSettings ?? [];
$payments = $payments ?? [];
$isDbConnected = (getDb() instanceof PDO);
$hasSecret = trim((string) ($ps['razorpayKeySecret'] ?? '')) !== '';
$isEnabled = !empty($ps['razorpayEnabled']);

$totalPaid = 0.0;
$paidCount = 0;
$otherCount = 0;
foreach ($payments as $p) {
    if (($p['status'] ?? '') === 'paid') {
        $totalPaid += (float) ($p['amount_inr'] ?? 0);
        $paidCount++;
    } else {
        $otherCount++;
    }
}
?>
<div class="space-y-6">
    <!-- Header -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-base font-bold text-white">Payments &amp; Razorpay Gateway</h2>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider <?= $isDbConnected ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-300 border border-amber-500/30' ?>">
                    <span class="w-1.5 h-1.5 rounded-full <?= $isDbConnected ? 'bg-emerald-400' : 'bg-amber-400' ?>"></span>
                    <?= $isDbConnected ? 'MySQL Synced' : 'JSON Fallback' ?>
                </span>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider <?= $isEnabled ? 'bg-blue-500/20 text-blue-300 border border-blue-500/30' : 'bg-white/10 text-slate-400' ?>">
                    <?= $isEnabled ? strtoupper($ps['mode'] ?? 'test') . ' MODE' : 'Disabled' ?>
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Configure Razorpay keys and track all client transactions from <code class="text-yellow-300">/pay</code>.</p>
        </div>
        <a href="<?= e(url('pay')) ?>" target="_blank" rel="noopener noreferrer"
           class="px-4 py-2 rounded-full border border-white/15 text-xs font-semibold text-slate-200 hover:bg-white/5 transition-colors shrink-0">
            Open /pay Page ↗
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5">
            <p class="text-xs uppercase tracking-wider text-slate-400">Total Collected</p>
            <p class="text-3xl font-bold text-emerald-400 mt-2">₹<?= number_format($totalPaid, 2) ?></p>
        </div>
        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5">
            <p class="text-xs uppercase tracking-wider text-slate-400">Paid Transactions</p>
            <p class="text-3xl font-bold text-white mt-2"><?= $paidCount ?></p>
        </div>
        <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5">
            <p class="text-xs uppercase tracking-wider text-slate-400">Pending / Failed</p>
            <p class="text-3xl font-bold text-amber-300 mt-2"><?= $otherCount ?></p>
        </div>
    </div>

    <!-- Collapsible Razorpay Settings -->
    <details class="group rounded-2xl bg-neutral-900 border border-white/10 overflow-hidden" <?= !$hasSecret ? 'open' : '' ?>>
        <summary class="flex items-center justify-between gap-3 px-5 sm:px-6 py-4 cursor-pointer list-none select-none hover:bg-white/[0.02] transition-colors">
            <div>
                <h3 class="text-sm font-bold text-white">Razorpay API Configuration</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Add your Key ID &amp; Key Secret from Razorpay Dashboard → Settings → API Keys.</p>
            </div>
            <span class="w-7 h-7 rounded-full bg-white/10 text-white flex items-center justify-center text-xs transition-transform group-open:rotate-180">▾</span>
        </summary>
        <form method="POST" action="<?= e(url('?page=admin-dashboard&tab=payments')) ?>" class="px-5 sm:px-6 pb-6 pt-3 space-y-4 border-t border-white/10">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="save_section" value="payment_settings">

            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-neutral-950/60 border border-white/10 px-4 py-3">
                <div>
                    <p class="text-xs font-bold text-white">Enable Online Payments (/pay)</p>
                    <p class="text-[11px] text-slate-400">When OFF, visitors see a setup pending notice instead of checkout.</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="razorpay_enabled" value="1" class="sr-only peer" <?= $isEnabled ? 'checked' : '' ?>>
                    <span class="w-11 h-6 bg-slate-700 rounded-full peer peer-checked:bg-emerald-500 transition-colors"></span>
                    <span class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Mode</label>
                    <select name="mode" class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
                        <option value="test" <?= ($ps['mode'] ?? 'test') === 'test' ? 'selected' : '' ?>>Test Mode (rzp_test_...)</option>
                        <option value="live" <?= ($ps['mode'] ?? 'test') === 'live' ? 'selected' : '' ?>>Live Mode (rzp_live_...)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Business Name on Checkout</label>
                    <input type="text" name="business_name" value="<?= e($ps['businessName'] ?? APP_NAME) ?>"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Razorpay Key ID</label>
                    <input type="text" name="razorpay_key_id" value="<?= e($ps['razorpayKeyId'] ?? '') ?>" placeholder="rzp_test_xxxxxxxxxxxx"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm font-mono text-white focus:border-yellow-300 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Razorpay Key Secret <?= $hasSecret ? '<span class="text-emerald-400">(Locked)</span>' : '' ?></label>
                    <?php if ($hasSecret): ?>
                        <div class="flex items-center gap-2">
                            <input type="password" value="••••••••••••••••" disabled
                                   class="flex-1 rounded-xl bg-neutral-950/60 border border-white/10 px-3.5 py-2.5 text-sm text-slate-500">
                            <button type="button" id="unlock-rzp-secret-btn"
                                    class="px-3.5 py-2.5 rounded-xl border border-white/15 text-xs font-semibold text-slate-200 hover:bg-white/5">
                                Change
                            </button>
                        </div>
                        <input type="password" name="razorpay_key_secret" id="rzp-secret-input" placeholder="Enter new Key Secret"
                               class="hidden mt-2 w-full rounded-xl bg-neutral-950 border border-yellow-300/60 px-3.5 py-2.5 text-sm font-mono text-white focus:outline-none">
                    <?php else: ?>
                        <input type="password" name="razorpay_key_secret" placeholder="Paste your Razorpay Key Secret"
                               class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm font-mono text-white focus:border-yellow-300 focus:outline-none">
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                <p class="text-[11px] text-slate-400">Tip: In <strong>Footer → Payments</strong>, set Button URL to <code class="text-yellow-300">pay</code> to link directly to this checkout page.</p>
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                    Save Payment Settings
                </button>
            </div>
        </form>
    </details>

    <!-- Payments History Table -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h3 class="text-sm font-bold text-white">Transaction History (<?= count($payments) ?>)</h3>
            <input type="search" id="payments-admin-search" placeholder="Search name, email, order ID..."
                   class="w-full sm:w-64 rounded-full bg-neutral-950 border border-white/10 px-4 py-1.5 text-xs text-white placeholder-slate-500 focus:border-yellow-300 focus:outline-none">
        </div>

        <?php if (empty($payments)): ?>
            <div class="p-10 text-center text-sm text-slate-400">No payments recorded yet.</div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-neutral-950/60 text-slate-400 uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="px-5 py-3">Client</th>
                            <th class="px-5 py-3">Note / Ref</th>
                            <th class="px-5 py-3">Order / Payment ID</th>
                            <th class="px-5 py-3">Amount</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Date</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        <?php foreach ($payments as $row):
                            $st = strtolower((string) ($row['status'] ?? 'pending'));
                            $stClass = match ($st) {
                                'paid'     => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                'refunded' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                'failed'   => 'bg-rose-500/20 text-rose-300 border-rose-500/30',
                                default    => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                            };
                        ?>
                            <tr class="payment-admin-row hover:bg-white/[0.02]"
                                data-search="<?= e(strtolower(($row['name'] ?? '') . ' ' . ($row['email'] ?? '') . ' ' . ($row['order_id'] ?? '') . ' ' . ($row['payment_id'] ?? ''))) ?>">
                                <td class="px-5 py-3.5">
                                    <p class="font-bold text-white"><?= e($row['name'] ?? '') ?></p>
                                    <p class="text-slate-400"><?= e($row['email'] ?? '') ?></p>
                                </td>
                                <td class="px-5 py-3.5 text-slate-300"><?= e($row['project_ref'] ?: '—') ?></td>
                                <td class="px-5 py-3.5 font-mono text-[11px] text-slate-300">
                                    <div><?= e($row['order_id'] ?? '') ?></div>
                                    <?php if (!empty($row['payment_id'])): ?>
                                        <div class="text-emerald-400"><?= e($row['payment_id']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3.5 font-bold text-white">₹<?= number_format((float) ($row['amount_inr'] ?? 0), 2) ?></td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold uppercase tracking-wider <?= $stClass ?>">
                                        <?= e($st) ?>
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-400 whitespace-nowrap"><?= e($row['created_at'] ?? '') ?></td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1.5">
                                    <?php if ($st === 'paid' && !empty($row['payment_id'])): ?>
                                        <form method="POST" action="<?= e(url('?page=admin-dashboard&tab=payments')) ?>" onsubmit="return confirm('Refund ₹<?= number_format((float) ($row['amount_inr'] ?? 0), 2) ?> back to client via Razorpay?');" class="inline">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                            <input type="hidden" name="refund_payment_id" value="<?= e($row['id'] ?? '') ?>">
                                            <button type="submit" class="px-3 py-1 rounded-full bg-blue-500/15 border border-blue-500/30 text-[11px] font-semibold text-blue-300 hover:bg-blue-500/25">
                                                Refund
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="<?= e(url('?page=admin-dashboard&tab=payments')) ?>" onsubmit="return confirm('Delete this payment record?');" class="inline">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                        <input type="hidden" name="delete_payment_id" value="<?= e($row['id'] ?? '') ?>">
                                        <button type="submit" class="px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-[11px] font-semibold text-rose-300 hover:bg-rose-500/25">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
(function () {
    const unlockBtn = document.getElementById('unlock-rzp-secret-btn');
    const secretInput = document.getElementById('rzp-secret-input');
    unlockBtn?.addEventListener('click', () => {
        secretInput?.classList.toggle('hidden');
        secretInput?.focus();
    });

    const search = document.getElementById('payments-admin-search');
    const rows = Array.from(document.querySelectorAll('.payment-admin-row'));
    search?.addEventListener('input', () => {
        const q = search.value.toLowerCase().trim();
        rows.forEach((r) => {
            const hay = r.getAttribute('data-search') || '';
            r.classList.toggle('hidden', q !== '' && !hay.includes(q));
        });
    });
})();
</script>
