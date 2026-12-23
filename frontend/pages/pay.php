<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}
require_once BACKEND_PATH . '/helpers/payments.php';

$paySettings = getPaymentSettings();
$isReady     = !empty($paySettings['razorpayEnabled']) && trim($paySettings['razorpayKeyId']) !== '' && trim($paySettings['razorpayKeySecret']) !== '';

renderComponent('header', [
    'title'       => 'Pay Online - ' . APP_NAME,
    'description' => 'Fast and secure online payment via UPI, QR, Cards, and Netbanking.',
    'activePage'  => 'pay',
]);
?>

<section class="relative overflow-hidden bg-gradient-to-br from-[#6eb2f7] via-[#4a9af5] to-[#2563eb] pt-28 pb-16 sm:pb-20 text-white">
    <div class="pointer-events-none absolute -top-24 right-1/4 w-[420px] h-[420px] rounded-full bg-white/20 blur-3xl"></div>
    <div class="relative z-10 w-full max-w-3xl mx-auto px-4 sm:px-6 text-center space-y-3">
        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">Make a Payment</h1>
        <p class="text-sm sm:text-base text-white/90 max-w-xl mx-auto">
            Quick &amp; secure project or invoice payment via UPI, QR Code, Credit/Debit Cards, and Netbanking.
        </p>
    </div>
</section>

<section class="relative z-20 -mt-8 sm:-mt-10 w-full bg-white rounded-t-[28px] sm:rounded-t-[40px] shadow-[0_-12px_36px_-8px_rgba(15,23,42,0.10)] py-12 sm:py-16">
    <div class="w-full max-w-2xl mx-auto px-4 sm:px-6">
        <div class="rounded-3xl bg-white border border-slate-200 shadow-lg p-6 sm:p-8">
            <?php if (!$isReady): ?>
                <div class="mb-6 text-center">
                    <span class="inline-flex items-center px-5 py-2 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm font-bold uppercase tracking-wider">
                        Coming Soon
                    </span>
                </div>
            <?php endif; ?>

            <div id="pay-error-box" class="hidden mb-5 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs sm:text-sm text-rose-700 font-medium"></div>

            <!-- Payment Form -->
            <form id="razorpay-pay-form" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Full Name *</label>
                        <input type="text" name="name" required placeholder="Your full name"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Email Address *</label>
                        <input type="email" name="email" required placeholder="you@company.com"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Phone Number</label>
                        <input type="tel" name="phone" placeholder="+91 9876543210"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Invoice / Project Note</label>
                        <input type="text" name="project_ref" placeholder="e.g. Website Advance / INV-102"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Amount (INR ₹) *</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-bold">₹</span>
                        <input type="number" name="amount" min="1" step="0.01" required placeholder="Enter amount"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-4 py-3 text-base font-bold text-slate-900 focus:border-blue-600 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <button type="submit" id="pay-submit-btn" <?= $isReady ? '' : 'disabled' ?>
                        class="w-full py-3.5 px-6 rounded-xl bg-amber-500 hover:bg-amber-400 disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-sm font-bold uppercase tracking-wider shadow-md transition-colors flex items-center justify-center gap-2">
                    <span id="pay-btn-label">Pay Securely</span>
                    <span aria-hidden="true">→</span>
                </button>

                <p class="text-[11px] text-slate-400 text-center pt-1">
                    256-bit SSL encrypted checkout · UPI · Cards · Netbanking · Wallets
                </p>
            </form>

            <!-- Success Receipt -->
            <div id="pay-success-box" class="hidden text-center space-y-4 py-4">
                <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-2xl font-bold">✓</div>
                <h2 class="text-2xl font-extrabold text-slate-900">Payment Successful!</h2>
                <p class="text-sm text-slate-600">Thank you for your payment. Our team has recorded your transaction.</p>
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-left text-xs space-y-1.5 max-w-sm mx-auto">
                    <div class="flex justify-between gap-2"><span class="text-slate-500">Payment ID</span><span id="rec-pay-id" class="font-mono font-bold text-slate-900"></span></div>
                    <div class="flex justify-between gap-2"><span class="text-slate-500">Order ID</span><span id="rec-order-id" class="font-mono text-slate-700"></span></div>
                    <div class="flex justify-between gap-2"><span class="text-slate-500">Amount</span><span id="rec-amount" class="font-bold text-emerald-600"></span></div>
                </div>
                <button type="button" onclick="window.location.reload()" class="inline-flex items-center px-5 py-2 rounded-full bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition-colors">
                    Make Another Payment
                </button>
            </div>
        </div>
    </div>
</section>

<?php if ($isReady): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    const form = document.getElementById('razorpay-pay-form');
    const errBox = document.getElementById('pay-error-box');
    const okBox = document.getElementById('pay-success-box');
    const btn = document.getElementById('pay-submit-btn');
    const btnLabel = document.getElementById('pay-btn-label');

    function showError(msg) {
        errBox.textContent = msg;
        errBox.classList.remove('hidden');
    }

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        errBox.classList.add('hidden');
        btn.disabled = true;
        btnLabel.textContent = 'Creating Order...';

        const fd = new FormData(form);
        const amountVal = parseFloat(fd.get('amount') || '0');

        try {
            const res = await fetch(<?= json_encode(url('backend/api/payment-create-order.php')) ?>, {
                method: 'POST',
                body: fd,
            });
            const data = await res.json();
            if (!data.success) {
                showError(data.message || 'Could not initiate payment.');
                btn.disabled = false;
                btnLabel.textContent = 'Pay Securely';
                return;
            }

            const options = {
                key: data.key_id,
                amount: data.amount,
                currency: data.currency,
                name: data.business,
                description: data.description,
                order_id: data.order_id,
                prefill: data.prefill,
                theme: { color: '#2563eb' },
                handler: async function (response) {
                    const vfd = new FormData();
                    vfd.append('razorpay_order_id', response.razorpay_order_id);
                    vfd.append('razorpay_payment_id', response.razorpay_payment_id);
                    vfd.append('razorpay_signature', response.razorpay_signature);
                    const vRes = await fetch(<?= json_encode(url('backend/api/payment-verify.php')) ?>, {
                        method: 'POST',
                        body: vfd,
                    });
                    const vData = await vRes.json();
                    if (vData.success) {
                        form.classList.add('hidden');
                        document.getElementById('rec-pay-id').textContent = response.razorpay_payment_id;
                        document.getElementById('rec-order-id').textContent = response.razorpay_order_id;
                        document.getElementById('rec-amount').textContent = '₹' + amountVal.toLocaleString('en-IN');
                        okBox.classList.remove('hidden');
                    } else {
                        showError(vData.message || 'Verification failed.');
                        btn.disabled = false;
                        btnLabel.textContent = 'Pay Securely';
                    }
                },
                modal: {
                    ondismiss: function () {
                        btn.disabled = false;
                        btnLabel.textContent = 'Pay Securely';
                    }
                }
            };

            const rzp = new Razorpay(options);
            rzp.on('payment.failed', function (resp) {
                const ffd = new FormData();
                ffd.append('razorpay_order_id', data.order_id);
                ffd.append('razorpay_payment_id', resp.error?.metadata?.payment_id || '');
                ffd.append('failed', '1');
                fetch(<?= json_encode(url('backend/api/payment-verify.php')) ?>, { method: 'POST', body: ffd });
                showError(resp.error?.description || 'Payment failed. Please try again.');
                btn.disabled = false;
                btnLabel.textContent = 'Pay Securely';
            });
            rzp.open();
        } catch (err) {
            showError('Network error while connecting to payment gateway.');
            btn.disabled = false;
            btnLabel.textContent = 'Pay Securely';
        }
    });
})();
</script>
<?php endif; ?>

<?php renderComponent('footer'); ?>
