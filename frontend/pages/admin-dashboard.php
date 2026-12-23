<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}
require_once BACKEND_PATH . '/helpers/auth.php';
require_once BACKEND_PATH . '/helpers/content.php';
require_once BACKEND_PATH . '/helpers/leads.php';
require_once BACKEND_PATH . '/helpers/payments.php';
require_once BACKEND_PATH . '/handlers/admin-content-save.php';

if (($_GET['action'] ?? '') === 'logout') {
    logoutAdmin();
    header('Location: ' . url('?page=admin-login'));
    exit;
}

requireAdminAuth();

$allowedTabs = [
    'dashboard' => 'Dashboard',
    'overview' => 'Home — Sections & Stats',
    'hero' => 'Home — Hero Banner & Images',
    'products' => 'Home — Products Manager',
    'services' => 'Home — Services Manager',
    'about' => 'Home — About Section & Image',
    'industries' => 'Home — Industries & Fields',
    'works' => 'Home — Case Studies',
    'page-products' => 'Products Page Manager',
    'page-services' => 'Services Page Manager',
    'page-about' => 'About Page Manager',
    'page-blog' => 'Blog Page Manager',
    'popup-form' => 'Popup Form Controls',
    'leads' => 'Leads & Quotes',
    'payments' => 'Payments & Razorpay',
    'footer' => 'Footer & Legal — Settings',
    'policy-privacy' => 'Footer & Legal — Privacy Policy',
    'policy-terms' => 'Footer & Legal — Terms of Service',
    'policy-refund' => 'Footer & Legal — Refund Policy',
    'settings' => 'Site Settings',
];

$activeTab = $_GET['tab'] ?? 'dashboard';
if (!array_key_exists($activeTab, $allowedTabs)) {
    $activeTab = 'dashboard';
}

$siteContent = getHome2Content();
[$siteContent, $flashSuccess, $flashError] = processAdminContentPost($siteContent);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['delete_lead_id'])) {
    if (verifyCsrfToken($_POST['csrf_token'] ?? '') && deleteLeadById($_POST['delete_lead_id'])) {
        $flashSuccess = 'Lead deleted successfully.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['update_lead_id'])) {
    if (verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $ok = updateLeadById($_POST['update_lead_id'], [
            'status' => $_POST['lead_status'] ?? 'new',
            'assigned_to' => $_POST['lead_assigned_to'] ?? '',
        ]);
        if ($ok) {
            $flashSuccess = 'Lead status & assignment updated.';
        } else {
            $flashError = 'Could not update lead.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['delete_payment_id'])) {
    if (verifyCsrfToken($_POST['csrf_token'] ?? '') && deletePaymentById($_POST['delete_payment_id'])) {
        $flashSuccess = 'Payment record deleted.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['refund_payment_id'])) {
    if (verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $refRes = refundPaymentByRecordId($_POST['refund_payment_id']);
        if ($refRes['success']) {
            $flashSuccess = $refRes['message'];
        } else {
            $flashError = $refRes['error'];
        }
    }
}

$leads = ($activeTab === 'leads' || $activeTab === 'dashboard') ? getLeads() : [];
$pageHeading = $allowedTabs[$activeTab];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageHeading) ?> - <?= e(APP_NAME) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        (function () {
            try {
                if (localStorage.getItem('addymize_admin_theme') === 'light') {
                    document.documentElement.classList.add('admin-light');
                }
            } catch (e) {}
        })();
    </script>
    <style>
        * {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        *::-webkit-scrollbar {
            display: none;
        }
        /* Landing-page Light Theme for Admin Panel */
        html.admin-light body {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
        }
        html.admin-light .bg-slate-950 {
            background-color: #f1f5f9 !important;
        }
        html.admin-light .bg-neutral-900,
        html.admin-light .bg-neutral-900\/75,
        html.admin-light .bg-neutral-900\/60 {
            background-color: #ffffff !important;
        }
        html.admin-light .bg-neutral-950,
        html.admin-light .bg-neutral-950\/70,
        html.admin-light .bg-neutral-800,
        html.admin-light .bg-neutral-800\/50,
        html.admin-light .bg-neutral-800\/60,
        html.admin-light .bg-neutral-800\/70,
        html.admin-light .bg-slate-900 {
            background-color: #f8fafc !important;
        }
        html.admin-light input.bg-neutral-800,
        html.admin-light textarea.bg-neutral-800,
        html.admin-light select.bg-neutral-800,
        html.admin-light input.bg-neutral-950,
        html.admin-light textarea.bg-neutral-950,
        html.admin-light select.bg-neutral-950,
        html.admin-light input.bg-neutral-900,
        html.admin-light textarea.bg-neutral-900,
        html.admin-light select.bg-neutral-900 {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }
        html.admin-light input[type="checkbox"] {
            accent-color: #2563eb !important;
        }
        html.admin-light .hover\:border-white\/25:hover {
            border-color: #93c5fd !important;
        }
        html.admin-light .bg-white\/5,
        html.admin-light .bg-white\/10 {
            background-color: #f1f5f9 !important;
        }
        html.admin-light .hover\:bg-white\/5:hover,
        html.admin-light .hover\:bg-white\/10:hover,
        html.admin-light .hover\:bg-white\/15:hover {
            background-color: #e2e8f0 !important;
        }
        html.admin-light .border-white\/10,
        html.admin-light .border-white\/15 {
            border-color: #e2e8f0 !important;
        }
        html.admin-light .text-white {
            color: #0f172a !important;
        }
        html.admin-light .text-slate-200,
        html.admin-light .text-slate-300 {
            color: #334155 !important;
        }
        html.admin-light .text-slate-400,
        html.admin-light .text-slate-500 {
            color: #64748b !important;
        }
        html.admin-light .hover\:text-white:hover {
            color: #0f172a !important;
        }
        /* Primary Accent -> Landing Page Royal Blue */
        html.admin-light .bg-yellow-300,
        html.admin-light .bg-\[\#e2ff3d\] {
            background-color: #2563eb !important;
            color: #ffffff !important;
        }
        html.admin-light .bg-yellow-300 *,
        html.admin-light .bg-\[\#e2ff3d\] * {
            color: #ffffff !important;
        }
        html.admin-light .hover\:bg-yellow-200:hover,
        html.admin-light .hover\:bg-\[\#d8f52e\]:hover {
            background-color: #1d4ed8 !important;
        }
        html.admin-light .bg-yellow-300\/15 {
            background-color: #eff6ff !important;
        }
        html.admin-light .border-yellow-300\/30 {
            border-color: #bfdbfe !important;
        }
        html.admin-light .text-yellow-300 {
            color: #2563eb !important;
        }
        html.admin-light .hover\:text-yellow-200:hover {
            color: #1d4ed8 !important;
        }
        html.admin-light .hover\:border-yellow-300\/40:hover,
        html.admin-light .focus\:border-yellow-300:focus,
        html.admin-light .focus\:border-\[\#e2ff3d\]:focus {
            border-color: #2563eb !important;
        }
        html.admin-light input[type="file"]::file-selector-button {
            background-color: #2563eb !important;
            color: #ffffff !important;
        }
        html.admin-light .text-rose-400,
        html.admin-light .text-rose-300 {
            color: #e11d48 !important;
        }
        html.admin-light .bg-emerald-500\/15 {
            background-color: #ecfdf5 !important;
            border-color: #a7f3d0 !important;
        }
        html.admin-light .text-emerald-200,
        html.admin-light .text-emerald-100 {
            color: #065f46 !important;
        }
        html.admin-light .bg-red-500\/15 {
            background-color: #fef2f2 !important;
            border-color: #fecaca !important;
        }
        html.admin-light .text-red-200 {
            color: #991b1b !important;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        @media (max-width: 639px) {
            main > form > .rounded-2xl,
            main > .space-y-6 > .rounded-2xl,
            main > .rounded-2xl {
                padding: 0.875rem !important;
                border-radius: 0.875rem !important;
            }
        }
        html.admin-light #mobile-home-capsule {
            background-color: #e2e8f0 !important;
            border-color: #cbd5e1 !important;
        }
        html.admin-light #mobile-home-slider-pill {
            background-color: #ffffff !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12) !important;
        }
        html.admin-light [data-mobile-home-tab="active"] {
            color: #2563eb !important;
        }
        html.admin-light [data-mobile-home-tab="idle"] {
            color: #475569 !important;
        }
    </style>
</head>
<body class="h-screen overflow-hidden bg-slate-950 text-white antialiased flex">
    <?php renderComponent('admin/sidebar', ['activeTab' => $activeTab]); ?>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
        <!-- Top Bar -->
        <header class="h-16 shrink-0 px-4 sm:px-6 lg:px-8 bg-neutral-900/60 backdrop-blur-md flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    id="admin-sidebar-open"
                    class="lg:hidden p-2 rounded-lg bg-white/10 text-white hover:bg-white/15"
                    aria-label="Open sidebar"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-base sm:text-lg font-bold tracking-tight text-white">
                    <?= e($pageHeading) ?>
                </h1>
            </div>

            <div class="flex items-center gap-2.5 sm:gap-3">
                <button
                    type="button"
                    id="admin-theme-toggle"
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs font-semibold text-slate-200 hover:bg-white/10 transition-colors"
                    title="Switch Dark / Light Mode"
                >
                    <span id="theme-icon-sun" class="hidden">
                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </span>
                    <span id="theme-icon-moon">
                        <svg class="w-3.5 h-3.5 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </span>
                    <span id="theme-toggle-label">Light</span>
                </button>
                <span class="hidden sm:inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs text-slate-300">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <?= e($_SESSION['admin_email'] ?? '') ?>
                </span>
            </div>
        </header>

        <!-- Page Body -->
        <?php
        $homeMobileTabs = [
            'overview'   => 'Sections & Stats',
            'hero'       => 'Hero Banner',
            'products'   => 'Products',
            'services'   => 'Services',
            'about'      => 'About Us',
            'industries' => 'Industries',
            'works'      => 'Case Studies',
        ];
        $footerMobileTabs = [
            'footer'         => 'Footer',
            'policy-privacy' => 'Privacy Policy',
            'policy-terms'   => 'Terms',
            'policy-refund'  => 'Refund Policy',
        ];
        if (array_key_exists($activeTab, $homeMobileTabs) || array_key_exists($activeTab, $footerMobileTabs)):
            $mobileCapsuleTabs = array_key_exists($activeTab, $homeMobileTabs) ? $homeMobileTabs : $footerMobileTabs;
        ?>
            <div class="lg:hidden sticky top-16 z-20 bg-slate-950/90 backdrop-blur-md px-2.5 py-2">
                <div class="overflow-x-auto no-scrollbar">
                    <div id="mobile-home-capsule" class="relative inline-flex items-center p-1 rounded-full bg-neutral-900 border border-white/10">
                        <span id="mobile-home-slider-pill" class="absolute top-1 bottom-1 rounded-full bg-white/15 transition-all duration-300 ease-out pointer-events-none"></span>
                        <?php foreach ($mobileCapsuleTabs as $mKey => $mLabel):
                            $mActive = ($activeTab === $mKey);
                        ?>
                            <a href="<?= e(url('?page=admin-dashboard&tab=' . $mKey)) ?>"
                               data-mobile-home-tab="<?= $mActive ? 'active' : 'idle' ?>"
                               class="relative z-10 shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold transition-colors whitespace-nowrap <?= $mActive ? 'text-white' : 'text-neutral-400 hover:text-white' ?>">
                                <?= e($mLabel) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <main class="flex-1 p-2.5 sm:p-6 lg:p-8 space-y-4 sm:space-y-6">
            <?php if ($flashSuccess !== ''): ?>
                <div class="rounded-xl bg-emerald-500/15 border border-emerald-500/30 px-4 py-3 text-xs sm:text-sm text-emerald-200 flex items-center justify-between">
                    <span><?= e($flashSuccess) ?></span>
                    <a href="<?= e(url('?page=home')) ?>" target="_blank" class="underline font-semibold text-emerald-100 ml-3">Preview Site ↗</a>
                </div>
            <?php endif; ?>

            <?php if ($flashError !== ''): ?>
                <div class="rounded-xl bg-red-500/15 border border-red-500/30 px-4 py-3 text-xs sm:text-sm text-red-200">
                    <?= e($flashError) ?>
                </div>
            <?php endif; ?>

            <?php
            if ($activeTab === 'dashboard') {
                $productsRaw   = $siteContent['products'] ?? [];
                $servicesRaw   = $siteContent['services'] ?? [];
                $productsCount = count($productsRaw['items'] ?? $productsRaw);
                $servicesCount = count($servicesRaw['items'] ?? $servicesRaw);
                $leadsCount    = count($leads);
                $sectionsMap   = $siteContent['sectionsEnabled'] ?? ($siteContent['sections'] ?? []);
                $activeSections = 0;
                foreach ($sectionsMap as $secEnabled) {
                    if (!empty($secEnabled)) {
                        $activeSections++;
                    }
                }
                $blogAllPosts  = getBlogPageContent()['posts'] ?? [];
                $blogPubCount  = count(array_filter($blogAllPosts, 'isBlogPostPublished'));
                $blogDraftCnt  = count($blogAllPosts) - $blogPubCount;
                ?>
                <div class="space-y-6">
                    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-bold text-white">Welcome to Addymize Admin</h2>
                            <p class="text-sm text-slate-400 mt-1">Manage your Home page sections, products, services, and incoming client leads.</p>
                        </div>
                        <a href="<?= e(url('?page=admin-dashboard&tab=overview')) ?>"
                           class="inline-flex items-center gap-2 rounded-full bg-yellow-300 px-5 py-2.5 text-xs font-bold text-neutral-950 hover:bg-yellow-200 transition-colors shrink-0">
                            <span>Edit Home Page</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                        <a href="<?= e(url('?page=admin-dashboard&tab=overview')) ?>" class="rounded-2xl bg-neutral-900 border border-white/10 p-5 hover:border-yellow-300/40 transition-colors">
                            <p class="text-xs uppercase tracking-wider text-slate-400">Active Home Sections</p>
                            <p class="text-3xl font-bold text-white mt-2"><?= $activeSections ?></p>
                            <p class="text-xs text-yellow-300 mt-3">Manage Sections →</p>
                        </a>
                        <a href="<?= e(url('?page=admin-dashboard&tab=products')) ?>" class="rounded-2xl bg-neutral-900 border border-white/10 p-5 hover:border-yellow-300/40 transition-colors">
                            <p class="text-xs uppercase tracking-wider text-slate-400">Home Product Cards</p>
                            <p class="text-3xl font-bold text-white mt-2"><?= $productsCount ?></p>
                            <p class="text-xs text-yellow-300 mt-3">Edit Products →</p>
                        </a>
                        <a href="<?= e(url('?page=admin-dashboard&tab=services')) ?>" class="rounded-2xl bg-neutral-900 border border-white/10 p-5 hover:border-yellow-300/40 transition-colors">
                            <p class="text-xs uppercase tracking-wider text-slate-400">Home Service Cards</p>
                            <p class="text-3xl font-bold text-white mt-2"><?= $servicesCount ?></p>
                            <p class="text-xs text-yellow-300 mt-3">Edit Services →</p>
                        </a>
                        <a href="<?= e(url('?page=admin-dashboard&tab=leads')) ?>" class="rounded-2xl bg-neutral-900 border border-white/10 p-5 hover:border-yellow-300/40 transition-colors">
                            <p class="text-xs uppercase tracking-wider text-slate-400">Total Leads</p>
                            <p class="text-3xl font-bold text-white mt-2"><?= $leadsCount ?></p>
                            <p class="text-xs text-yellow-300 mt-3">View Leads →</p>
                        </a>
                    </div>
                </div>
                <?php
            } elseif ($activeTab === 'overview') {
                renderComponent('admin/tab-overview', ['siteContent' => $siteContent]);
            } elseif ($activeTab === 'hero') {
                renderComponent('admin/tab-hero', ['siteContent' => $siteContent]);
            } elseif ($activeTab === 'products' || $activeTab === 'services') {
                renderComponent('admin/tab-cards', ['siteContent' => $siteContent, 'cardType' => $activeTab]);
            } elseif ($activeTab === 'about') {
                renderComponent('admin/tab-about', ['siteContent' => $siteContent]);
            } elseif ($activeTab === 'industries') {
                renderComponent('admin/tab-industries', ['siteContent' => $siteContent]);
            } elseif ($activeTab === 'works') {
                renderComponent('admin/tab-works', ['siteContent' => $siteContent]);
            } elseif ($activeTab === 'page-products') {
                renderComponent('admin/tab-page-products', ['productsPageData' => getProductsPageContent()]);
            } elseif ($activeTab === 'page-services') {
                renderComponent('admin/tab-page-services', ['servicesPageData' => getServicesPageContent()]);
            } elseif ($activeTab === 'page-about') {
                renderComponent('admin/tab-page-about', ['aboutPageData' => getAboutPageContent()]);
            } elseif ($activeTab === 'page-blog') {
                renderComponent('admin/tab-page-blog', ['blogPageData' => getBlogPageContent()]);
            } elseif ($activeTab === 'popup-form') {
                renderComponent('admin/tab-popup-form', ['popupData' => getPopupFormSettings()]);
            } elseif ($activeTab === 'leads') {
                renderComponent('admin/tab-leads', ['leads' => $leads]);
            } elseif ($activeTab === 'payments') {
                renderComponent('admin/tab-payments', [
                    'paymentSettings' => getPaymentSettings(),
                    'payments'        => getPayments(),
                ]);
            } elseif ($activeTab === 'footer') {
                renderComponent('admin/tab-footer', ['footerData' => getFooterSettings()]);
            } elseif (in_array($activeTab, ['policy-privacy', 'policy-terms', 'policy-refund'], true)) {
                $policyMap = [
                    'policy-privacy' => 'privacy-policy',
                    'policy-terms'   => 'terms-of-service',
                    'policy-refund'  => 'refund-policy',
                ];
                $pKey = $policyMap[$activeTab];
                $allLegal = getLegalPagesContent();
                renderComponent('admin/tab-policy', [
                    'policyKey'  => $pKey,
                    'tabKey'     => $activeTab,
                    'policyData' => $allLegal[$pKey] ?? [],
                ]);
            } elseif ($activeTab === 'settings') {
                renderComponent('admin/tab-settings', ['siteSettings' => getSiteSettings()]);
            } else {
                echo '<div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 text-sm text-slate-400">' . e($pageHeading) . ' module coming soon.</div>';
            }
            ?>
        </main>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const openBtn = document.getElementById('admin-sidebar-open');
            const closeBtn = document.getElementById('admin-sidebar-close');

            function openSidebar() {
                sidebar?.classList.remove('-translate-x-full');
                backdrop?.classList.remove('hidden');
            }

            function closeSidebar() {
                sidebar?.classList.add('-translate-x-full');
                backdrop?.classList.add('hidden');
            }

            openBtn?.addEventListener('click', openSidebar);
            closeBtn?.addEventListener('click', closeSidebar);
            backdrop?.addEventListener('click', closeSidebar);

            const themeBtn = document.getElementById('admin-theme-toggle');
            const sunIcon = document.getElementById('theme-icon-sun');
            const moonIcon = document.getElementById('theme-icon-moon');
            const themeLabel = document.getElementById('theme-toggle-label');

            function syncThemeUI() {
                const isLight = document.documentElement.classList.contains('admin-light');
                if (sunIcon) sunIcon.classList.toggle('hidden', !isLight);
                if (moonIcon) moonIcon.classList.toggle('hidden', isLight);
                if (themeLabel) themeLabel.textContent = isLight ? 'Dark' : 'Light';
            }

            syncThemeUI();

            themeBtn?.addEventListener('click', function () {
                const isLight = document.documentElement.classList.toggle('admin-light');
                try {
                    localStorage.setItem('addymize_admin_theme', isLight ? 'light' : 'dark');
                } catch (e) {}
                syncThemeUI();
            });

            const mobilePill = document.getElementById('mobile-home-slider-pill');
            const activeMobileTab = document.querySelector('[data-mobile-home-tab="active"]');
            function positionMobilePill(el) {
                if (!mobilePill || !el) return;
                mobilePill.style.left = el.offsetLeft + 'px';
                mobilePill.style.width = el.offsetWidth + 'px';
            }
            if (activeMobileTab) {
                positionMobilePill(activeMobileTab);
                activeMobileTab.scrollIntoView({ inline: 'center', block: 'nearest' });
                window.addEventListener('resize', function () {
                    positionMobilePill(activeMobileTab);
                });
            }
            document.querySelectorAll('[data-mobile-home-tab]').forEach(function (tab) {
                tab.addEventListener('click', function () {
                    positionMobilePill(tab);
                });
            });

            // Upgrade all native <select> elements in Admin Panel to custom floating dropdowns
            const enhancedMenus = [];
            function closeEnhancedMenus(except) {
                enhancedMenus.forEach(function (m) {
                    if (m !== except) m.classList.add('hidden');
                });
            }
            document.querySelectorAll('main select').forEach(function (sel) {
                if (sel.dataset.enhanced === '1') return;
                sel.dataset.enhanced = '1';
                sel.classList.add('hidden');

                const isFull = sel.classList.contains('w-full');
                const wrap = document.createElement('div');
                wrap.className = 'relative ' + (isFull ? 'w-full' : 'inline-block');

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = (isFull ? 'w-full justify-between ' : 'justify-between gap-2 ') +
                    'inline-flex items-center rounded-lg bg-neutral-900 border border-white/10 px-2.5 py-1.5 text-xs text-white hover:border-white/25 transition-colors';

                const lbl = document.createElement('span');
                lbl.className = 'truncate';
                lbl.textContent = sel.options[sel.selectedIndex]?.text || '';

                const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                icon.setAttribute('class', 'w-3.5 h-3.5 text-slate-400 shrink-0');
                icon.setAttribute('fill', 'none');
                icon.setAttribute('stroke', 'currentColor');
                icon.setAttribute('stroke-width', '2');
                icon.setAttribute('viewBox', '0 0 24 24');
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>';

                btn.appendChild(lbl);
                btn.appendChild(icon);

                const menu = document.createElement('div');
                menu.className = 'hidden absolute left-0 top-full mt-1.5 min-w-full w-max max-w-[240px] max-h-56 overflow-y-auto rounded-xl bg-neutral-900 border border-white/15 shadow-2xl p-1 z-40 space-y-0.5';
                enhancedMenus.push(menu);

                function renderOpts() {
                    menu.innerHTML = '';
                    Array.from(sel.options).forEach(function (opt) {
                        const oBtn = document.createElement('button');
                        oBtn.type = 'button';
                        const active = opt.value === sel.value;
                        oBtn.className = 'w-full text-left px-2.5 py-1.5 rounded-lg text-xs transition-colors ' +
                            (active ? 'bg-white/10 text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white');
                        oBtn.textContent = opt.text;
                        oBtn.addEventListener('click', function () {
                            sel.value = opt.value;
                            lbl.textContent = opt.text;
                            menu.classList.add('hidden');
                            renderOpts();
                            sel.dispatchEvent(new Event('change', { bubbles: true }));
                        });
                        menu.appendChild(oBtn);
                    });
                }
                renderOpts();

                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const wasOpen = !menu.classList.contains('hidden');
                    closeEnhancedMenus(menu);
                    menu.classList.toggle('hidden', wasOpen);
                    if (!wasOpen) {
                        menu.classList.remove('right-0');
                        menu.classList.add('left-0');
                        const rect = menu.getBoundingClientRect();
                        if (rect.right > window.innerWidth - 12) {
                            menu.classList.remove('left-0');
                            menu.classList.add('right-0');
                        }
                    }
                });

                wrap.appendChild(btn);
                wrap.appendChild(menu);
                sel.parentNode.insertBefore(wrap, sel.nextSibling);
            });
            document.addEventListener('click', function () {
                closeEnhancedMenus(null);
            });
        })();
    </script>
</body>
</html>
