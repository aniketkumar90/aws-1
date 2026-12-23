<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}
require_once BACKEND_PATH . '/helpers/auth.php';

if (isAdminLoggedIn()) {
    header('Location: ' . url('?page=admin-dashboard'));
    exit;
}

$error = '';
$emailValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailValue = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $token = $_POST['csrf_token'] ?? '';
    $isAjax = !empty($_POST['ajax']);

    $success = false;
    if (!verifyCsrfToken($token)) {
        $error = 'Invalid session token. Please refresh and try again.';
    } elseif ($emailValue === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } elseif (attemptAdminLogin($emailValue, $password)) {
        $success = true;
    } else {
        $error = 'Invalid email or password.';
    }

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $success,
            'message' => $error,
            'redirect' => url('?page=admin-dashboard'),
        ]);
        exit;
    }

    if ($success) {
        header('Location: ' . url('?page=admin-dashboard'));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?= e(APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes tickPop {
            0% { transform: scale(0.4); opacity: 0; }
            60% { transform: scale(1.2); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }
        .animate-tick-pop {
            animation: tickPop 0.35s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        @keyframes dotSlideDrop {
            0% {
                transform: translate(0px, 0px);
                opacity: 1;
            }
            20% {
                transform: translate(6px, 12px);
                opacity: 1;
            }
            75% {
                transform: translate(var(--slide-x, 220px), var(--slide-y, 38px));
                opacity: 1;
            }
            100% {
                transform: translate(calc(var(--slide-x, 220px) + 28px), calc(var(--slide-y, 38px) + 52px));
                opacity: 0;
            }
        }
        .dot-sliding {
            animation: dotSlideDrop 0.85s cubic-bezier(0.4, 0, 0.85, 0.65) forwards;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center p-4 relative overflow-hidden antialiased">
    <!-- Ambient Background Glows -->
    <div class="pointer-events-none absolute -top-28 -left-24 w-96 h-96 rounded-full bg-sky-500/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-28 -right-24 w-96 h-96 rounded-full bg-[#e2ff3d]/10 blur-3xl"></div>

    <div class="relative z-10 w-full max-w-md">
        <!-- Brand Header -->
        <div class="text-center mb-8">
            <a href="<?= e(url('?page=home')) ?>" class="inline-flex items-center gap-2.5 mb-3">
                <span class="flex items-center gap-0.5" aria-hidden="true">
                    <span class="w-1.5 h-3.5 rounded-full bg-white/80"></span>
                    <span class="w-3.5 h-3.5 rounded-full bg-white"></span>
                    <span class="w-1.5 h-3.5 rounded-full bg-white/80"></span>
                </span>
                <span class="text-xl font-bold tracking-tight text-white">Addymize</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
                Admin Panel Login
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1.5">
                Sign in to manage products, services, and leads.
            </p>
        </div>

        <!-- Login Card -->
        <div id="login-card" class="rounded-2xl bg-neutral-900/90 backdrop-blur-md border border-white/10 p-6 sm:p-8 shadow-2xl transition-colors duration-300">
            <div
                id="login-error"
                class="<?= $error !== '' ? '' : 'hidden' ?> mb-5 rounded-xl bg-red-500/15 border border-red-500/30 px-4 py-3 text-xs sm:text-sm text-red-200"
            >
                <?= e($error) ?>
            </div>

            <form id="admin-login-form" method="POST" action="<?= e(url('?page=admin-login')) ?>" class="space-y-5" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                        Email Address
                    </label>
                    <div class="relative">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= e($emailValue) ?>"
                            placeholder="addymize@admin.com"
                            required
                            class="w-full rounded-xl bg-neutral-800/90 border border-white/10 px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#e2ff3d] focus:ring-1 focus:ring-[#e2ff3d] transition-colors"
                        >
                    </div>
                </div>

                <!-- Password (with Sagging Red Curve & Sliding Dots) -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">
                            Password
                        </label>
                        <button type="button" id="open-forgot-modal-btn" class="text-[11px] font-semibold text-[#e2ff3d] hover:underline">
                            Forgot Password?
                        </button>
                    </div>
                    <div id="password-box" class="relative overflow-visible">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            class="w-full rounded-xl bg-neutral-800/90 border border-white/10 px-4 py-3 pr-20 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#e2ff3d] focus:ring-1 focus:ring-[#e2ff3d] transition-colors"
                        >

                        <!-- Rolling Dots Overlay -->
                        <div
                            id="password-dots-overlay"
                            class="hidden pointer-events-none absolute inset-y-0 left-4 right-14 flex items-center gap-1.5 overflow-visible z-20"
                        ></div>

                        <!-- Sagging Curved Red Bottom Border SVG -->
                        <svg
                            id="password-curve-svg"
                            class="pointer-events-none absolute left-0 right-0 -bottom-4 w-full h-5 overflow-visible opacity-0 transition-all duration-300 origin-left z-30"
                            viewBox="0 0 360 20"
                            preserveAspectRatio="none"
                            aria-hidden="true"
                        >
                            <path
                                id="password-curve-path"
                                d="M 2 2 Q 180 2 358 2"
                                fill="none"
                                stroke="#ef4444"
                                stroke-width="2"
                                stroke-linecap="round"
                            />
                        </svg>

                        <span
                            id="password-tick"
                            class="hidden absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full bg-emerald-500 text-black items-center justify-center shadow-lg z-30"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.8" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <button
                            type="button"
                            id="toggle-password"
                            aria-label="Toggle password visibility"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white p-1 transition-colors"
                        >
                            <svg id="eye-open-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eye-closed-icon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    <p id="password-inline-error" class="hidden mt-3 text-xs text-red-400 font-medium"></p>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button
                        type="submit"
                        id="submit-btn"
                        class="group w-full flex items-center justify-between pl-6 pr-2 py-2.5 rounded-full bg-[#e2ff3d] text-black text-xs sm:text-sm font-bold uppercase tracking-wider hover:bg-[#d8f52e] transition-colors shadow-lg"
                    >
                        <span id="submit-label">Sign In to Dashboard</span>
                        <span class="w-8 h-8 rounded-full bg-black text-white flex items-center justify-center group-hover:translate-x-0.5 transition-transform">
                            →
                        </span>
                    </button>
                </div>
            </form>

            <!-- Security Info -->
            <div class="mt-6 pt-5 border-t border-white/10 text-center text-[11px] text-slate-500">
                <p>Protected Admin Session · Auto-expires after 2 hours of inactivity.</p>
            </div>
        </div>

        <!-- Forgot Password Modal (2-Step OTP Reset) -->
        <div id="forgot-pwd-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
            <div class="w-full max-w-sm rounded-2xl bg-neutral-900 border border-white/15 p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-white">Reset Admin Password</h2>
                    <button type="button" id="close-forgot-modal-btn" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs">✕</button>
                </div>

                <div id="fp-alert" class="hidden rounded-xl px-3.5 py-2.5 text-xs font-medium"></div>

                <!-- Step 1: Request OTP -->
                <div id="fp-step-1" class="space-y-3">
                    <p class="text-xs text-slate-400">Enter your admin email to receive a 6-digit OTP via your configured SMTP Gmail.</p>
                    <input type="email" id="fp-email" value="addymize@admin.com" placeholder="addymize@admin.com"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-[#e2ff3d] focus:outline-none">
                    <button type="button" id="fp-send-otp-btn"
                            class="w-full py-2.5 rounded-full bg-[#e2ff3d] text-black text-xs font-bold uppercase tracking-wider hover:bg-[#d8f52e] transition-colors">
                        Send OTP
                    </button>
                </div>

                <!-- Step 2: Verify OTP & Set New Password -->
                <div id="fp-step-2" class="hidden space-y-3">
                    <input type="text" id="fp-otp" maxlength="6" placeholder="6-digit OTP"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-center font-mono tracking-[0.4em] text-[#e2ff3d] focus:border-[#e2ff3d] focus:outline-none">
                    <input type="password" id="fp-new-pass" placeholder="New password (min 6 chars)"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-[#e2ff3d] focus:outline-none">
                    <input type="password" id="fp-confirm-pass" placeholder="Confirm new password"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-[#e2ff3d] focus:outline-none">
                    <button type="button" id="fp-reset-btn"
                            class="w-full py-2.5 rounded-full bg-[#e2ff3d] text-black text-xs font-bold uppercase tracking-wider hover:bg-[#d8f52e] transition-colors">
                        Verify &amp; Reset Password
                    </button>
                </div>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="<?= e(url('?page=home')) ?>" class="text-xs font-medium text-slate-400 hover:text-white transition-colors">
                ← Back to Website
            </a>
        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('admin-login-form');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('toggle-password');
            const errorBox = document.getElementById('login-error');
            const loginCard = document.getElementById('login-card');

            const submitBtn = document.getElementById('submit-btn');
            const submitLabel = document.getElementById('submit-label');
            const passwordTick = document.getElementById('password-tick');

            const dotsOverlay = document.getElementById('password-dots-overlay');
            const curveSvg = document.getElementById('password-curve-svg');
            const curvePath = document.getElementById('password-curve-path');
            const inlineError = document.getElementById('password-inline-error');
            const eyeOpen = document.getElementById('eye-open-icon');
            const eyeClosed = document.getElementById('eye-closed-icon');
            const passwordBox = document.getElementById('password-box');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', () => {
                    const isPwd = passwordInput.type === 'password';
                    passwordInput.type = isPwd ? 'text' : 'password';
                    eyeOpen?.classList.toggle('hidden', isPwd);
                    eyeClosed?.classList.toggle('hidden', !isPwd);
                });
            }

            function showSuccessTicks(redirectUrl) {
                errorBox.classList.add('hidden');
                loginCard.classList.remove('border-red-500/40');
                loginCard.classList.add('border-emerald-400/50');

                emailInput.classList.remove('border-white/10', 'border-red-500', 'border-red-500/60');
                emailInput.classList.add('border-emerald-400', 'bg-emerald-500/10');

                passwordInput.classList.remove('border-white/10', 'border-red-500', 'text-white');
                passwordInput.classList.add('border-b-transparent', 'text-transparent');

                if (curveSvg && curvePath) {
                    curvePath.setAttribute('stroke', '#22c55e');
                    curvePath.setAttribute('d', 'M 2 2 Q 180 2 358 2');
                    curveSvg.classList.remove('opacity-0', 'rotate-[7deg]');
                    curveSvg.classList.add('opacity-100', 'rotate-0');
                }

                if (inlineError) {
                    inlineError.textContent = 'Verified! Logging you in...';
                    inlineError.classList.remove('hidden', 'text-red-400');
                    inlineError.classList.add('text-emerald-400');
                }

                if (passwordTick) {
                    passwordTick.classList.remove('hidden');
                    passwordTick.classList.add('flex', 'animate-tick-pop');
                }

                if (submitLabel) submitLabel.textContent = 'Verified! Redirecting...';
                submitBtn.disabled = true;

                setTimeout(() => {
                    window.location.href = redirectUrl;
                }, 850);
            }

            function triggerTrapdoorSlide(message) {
                const msg = message || 'Invalid email or password.';
                errorBox.classList.add('hidden');
                if (inlineError) {
                    inlineError.textContent = msg;
                    inlineError.classList.remove('hidden', 'text-emerald-400');
                    inlineError.classList.add('text-red-400');
                }
                loginCard.classList.add('border-red-500/40');

                const dotCount = Math.min(Math.max(passwordInput.value.length, 6), 16);
                const boxWidth = passwordBox ? passwordBox.offsetWidth : 300;

                // Clear real password & show rolling dots
                passwordInput.value = '';
                passwordInput.classList.add('border-b-transparent');
                emailInput.classList.add('border-red-500/60');

                // Bend the red bottom line into a sagging hammock curve, then tilt
                curvePath.setAttribute('stroke', '#ef4444');
                curveSvg.classList.remove('opacity-0', 'rotate-0');
                curveSvg.classList.add('opacity-100');
                curvePath.setAttribute('d', 'M 2 2 Q 180 24 358 2');

                setTimeout(() => {
                    curveSvg.classList.add('rotate-[7deg]');
                }, 140);

                // Spawn white dots that follow the curve and roll off
                dotsOverlay.innerHTML = '';
                dotsOverlay.classList.remove('hidden');

                for (let i = 0; i < dotCount; i++) {
                    const dot = document.createElement('span');
                    dot.className = 'w-2 h-2 rounded-full bg-white shrink-0 dot-sliding';
                    const startX = i * 12;
                    const travelX = Math.max(120, boxWidth - startX - 40);
                    const travelY = Math.round(travelX * Math.tan((7 * Math.PI) / 180)) + 16;
                    dot.style.setProperty('--slide-x', `${travelX}px`);
                    dot.style.setProperty('--slide-y', `${travelY}px`);
                    dot.style.animationDelay = `${(dotCount - 1 - i) * 35}ms`;
                    dotsOverlay.appendChild(dot);
                }

                submitBtn.disabled = true;

                // Snap curve back up after dots fall off
                setTimeout(() => {
                    curveSvg.classList.remove('opacity-100', 'rotate-[7deg]');
                    curveSvg.classList.add('opacity-0', 'rotate-0');
                    curvePath.setAttribute('d', 'M 2 2 Q 180 2 358 2');
                    passwordInput.classList.remove('border-b-transparent');
                    dotsOverlay.classList.add('hidden');
                    dotsOverlay.innerHTML = '';
                    submitBtn.disabled = false;
                }, 1150);
            }

            if (form) {
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    const formData = new FormData(form);
                    formData.append('ajax', '1');

                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                        });
                        const data = await res.json();

                        if (data.success) {
                            showSuccessTicks(data.redirect);
                        } else {
                            triggerTrapdoorSlide(data.message);
                        }
                    } catch (err) {
                        triggerTrapdoorSlide('Something went wrong. Please try again.');
                    }
                });
            }

            // Forgot Password Modal Logic
            const fpModal = document.getElementById('forgot-pwd-modal');
            const fpAlert = document.getElementById('fp-alert');
            const fpStep1 = document.getElementById('fp-step-1');
            const fpStep2 = document.getElementById('fp-step-2');
            const fpSendBtn = document.getElementById('fp-send-otp-btn');
            const fpResetBtn = document.getElementById('fp-reset-btn');
            const csrfVal = form?.querySelector('input[name="csrf_token"]')?.value || '';
            const fpEndpoint = <?= json_encode(url('backend/api/admin-forgot-password.php')) ?>;

            function showFpAlert(msg, ok) {
                if (!fpAlert) return;
                fpAlert.textContent = msg;
                fpAlert.className = 'rounded-xl px-3.5 py-2.5 text-xs font-medium ' +
                    (ok ? 'bg-emerald-500/15 border border-emerald-500/30 text-emerald-200' : 'bg-red-500/15 border border-red-500/30 text-red-200');
            }

            document.getElementById('open-forgot-modal-btn')?.addEventListener('click', () => {
                fpAlert?.classList.add('hidden');
                fpStep1?.classList.remove('hidden');
                fpStep2?.classList.add('hidden');
                fpModal?.classList.remove('hidden');
                fpModal?.classList.add('flex');
            });
            document.getElementById('close-forgot-modal-btn')?.addEventListener('click', () => {
                fpModal?.classList.add('hidden');
                fpModal?.classList.remove('flex');
            });
            fpModal?.addEventListener('click', (e) => {
                if (e.target === fpModal) {
                    fpModal.classList.add('hidden');
                    fpModal.classList.remove('flex');
                }
            });

            fpSendBtn?.addEventListener('click', async () => {
                const email = document.getElementById('fp-email')?.value.trim() || '';
                fpSendBtn.disabled = true;
                fpSendBtn.textContent = 'Sending OTP...';
                const fd = new FormData();
                fd.append('csrf_token', csrfVal);
                fd.append('action', 'request_otp');
                fd.append('email', email);
                try {
                    const res = await fetch(fpEndpoint, { method: 'POST', body: fd });
                    const data = await res.json();
                    showFpAlert(data.message, data.success);
                    if (data.success) {
                        fpStep1?.classList.add('hidden');
                        fpStep2?.classList.remove('hidden');
                    }
                } catch (err) {
                    showFpAlert('Network error while sending OTP.', false);
                } finally {
                    fpSendBtn.disabled = false;
                    fpSendBtn.textContent = 'Send OTP';
                }
            });

            fpResetBtn?.addEventListener('click', async () => {
                fpResetBtn.disabled = true;
                fpResetBtn.textContent = 'Updating...';
                const fd = new FormData();
                fd.append('csrf_token', csrfVal);
                fd.append('action', 'reset_password');
                fd.append('otp', document.getElementById('fp-otp')?.value.trim() || '');
                fd.append('new_password', document.getElementById('fp-new-pass')?.value || '');
                fd.append('confirm_password', document.getElementById('fp-confirm-pass')?.value || '');
                try {
                    const res = await fetch(fpEndpoint, { method: 'POST', body: fd });
                    const data = await res.json();
                    showFpAlert(data.message, data.success);
                    if (data.success) {
                        fpStep2?.classList.add('hidden');
                        setTimeout(() => {
                            fpModal?.classList.add('hidden');
                            fpModal?.classList.remove('flex');
                        }, 1400);
                    }
                } catch (err) {
                    showFpAlert('Network error while resetting password.', false);
                } finally {
                    fpResetBtn.disabled = false;
                    fpResetBtn.textContent = 'Verify & Reset Password';
                }
            });
        })();
    </script>
</body>
</html>
