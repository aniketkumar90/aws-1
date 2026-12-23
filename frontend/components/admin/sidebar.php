<?php
/**
 * Reusable Admin Panel Sidebar Component
 *
 * Expected variable:
 * @var string $activeTab
 */
$activeTab = $activeTab ?? 'dashboard';

$homeSubTabs = [
    'overview' => [
        'label' => 'Sections & Stats',
        'href'  => url('?page=admin-dashboard&tab=overview'),
        'icon'  => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>',
    ],
    'hero' => [
        'label' => 'Hero Banner',
        'href'  => url('?page=admin-dashboard&tab=hero'),
        'icon'  => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>',
    ],
    'products' => [
        'label' => 'Products',
        'href'  => url('?page=admin-dashboard&tab=products'),
        'icon'  => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>',
    ],
    'services' => [
        'label' => 'Services',
        'href'  => url('?page=admin-dashboard&tab=services'),
        'icon'  => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>',
    ],
    'about' => [
        'label' => 'About Us',
        'href'  => url('?page=admin-dashboard&tab=about'),
        'icon'  => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
    ],
    'industries' => [
        'label' => 'Industries',
        'href'  => url('?page=admin-dashboard&tab=industries'),
        'icon'  => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>',
    ],
    'works' => [
        'label' => 'Case Studies',
        'href'  => url('?page=admin-dashboard&tab=works'),
        'icon'  => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>',
    ],
];

$footerSubTabs = [
    'footer' => [
        'label' => 'Footer Settings',
        'href'  => url('?page=admin-dashboard&tab=footer'),
        'icon'  => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 10h16"/></svg>',
    ],
    'policy-privacy' => [
        'label' => 'Privacy Policy',
        'href'  => url('?page=admin-dashboard&tab=policy-privacy'),
        'icon'  => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>',
    ],
    'policy-terms' => [
        'label' => 'Terms of Service',
        'href'  => url('?page=admin-dashboard&tab=policy-terms'),
        'icon'  => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
    ],
    'policy-refund' => [
        'label' => 'Refund Policy',
        'href'  => url('?page=admin-dashboard&tab=policy-refund'),
        'icon'  => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>',
    ],
];

$isHomeSection   = array_key_exists($activeTab, $homeSubTabs);
$isFooterSection = array_key_exists($activeTab, $footerSubTabs);

$primaryMenuItems = [
    'dashboard' => [
        'label'  => 'Dashboard',
        'href'   => url('?page=admin-dashboard&tab=dashboard'),
        'active' => $activeTab === 'dashboard',
        'icon'   => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
    ],
    'home' => [
        'label'  => 'Home',
        'href'   => url('?page=admin-dashboard&tab=overview'),
        'active' => $isHomeSection,
        'icon'   => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>',
    ],
    'page-products' => [
        'label'  => 'Products',
        'href'   => url('?page=admin-dashboard&tab=page-products'),
        'active' => $activeTab === 'page-products',
        'icon'   => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>',
    ],
    'page-services' => [
        'label'  => 'Services',
        'href'   => url('?page=admin-dashboard&tab=page-services'),
        'active' => $activeTab === 'page-services',
        'icon'   => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>',
    ],
    'page-about' => [
        'label'  => 'About',
        'href'   => url('?page=admin-dashboard&tab=page-about'),
        'active' => $activeTab === 'page-about',
        'icon'   => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
    ],
    'page-blog' => [
        'label'  => 'Blog',
        'href'   => url('?page=admin-dashboard&tab=page-blog'),
        'active' => $activeTab === 'page-blog',
        'icon'   => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>',
    ],
    'popup-form' => [
        'label'  => 'Popup Form',
        'href'   => url('?page=admin-dashboard&tab=popup-form'),
        'active' => $activeTab === 'popup-form',
        'icon'   => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>',
    ],
    'leads' => [
        'label'  => 'Leads',
        'href'   => url('?page=admin-dashboard&tab=leads'),
        'active' => $activeTab === 'leads',
        'icon'   => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>',
    ],
    'payments' => [
        'label'  => 'Payments',
        'href'   => url('?page=admin-dashboard&tab=payments'),
        'active' => $activeTab === 'payments',
        'icon'   => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>',
    ],
    'footer' => [
        'label'  => 'Footer',
        'href'   => url('?page=admin-dashboard&tab=footer'),
        'active' => $isFooterSection,
        'icon'   => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 10h16"/></svg>',
    ],
    'settings' => [
        'label'  => 'Settings',
        'href'   => url('?page=admin-dashboard&tab=settings'),
        'active' => $activeTab === 'settings',
        'icon'   => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
    ],
];
?>
<!-- Mobile backdrop -->
<div id="admin-sidebar-backdrop" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden lg:hidden" aria-hidden="true"></div>

<!-- Primary + Secondary Mini-Sidebar Drawer Wrapper -->
<div id="admin-sidebar" class="fixed lg:static inset-y-0 left-0 z-50 flex items-stretch h-screen -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shrink-0">
    <!-- Primary Sidebar -->
    <aside class="w-56 h-full bg-neutral-900 border-r border-white/10 flex flex-col justify-between shrink-0">
        <div>
            <!-- Brand Header -->
            <div class="h-16 shrink-0 px-4 flex items-center justify-between">
                <a href="<?= e(url('?page=admin-dashboard&tab=dashboard')) ?>" class="flex items-center gap-2">
                    <img src="<?= e(url('frontend/assets/images/addymize-logo.svg')) ?>" alt="<?= e(APP_NAME) ?>" class="h-7 w-auto object-contain">
                </a>
                <button type="button" id="admin-sidebar-close" class="lg:hidden text-slate-400 hover:text-white p-1" aria-label="Close sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Primary Nav Links -->
            <div class="px-3.5 pt-4 pb-1">
                <p class="px-2.5 text-[10px] font-semibold uppercase tracking-widest text-slate-500">Workspace</p>
            </div>
            <nav class="px-3 pb-3 space-y-1">
                <?php foreach ($primaryMenuItems as $key => $item):
                    $isActive = $item['active'];
                ?>
                    <a href="<?= e($item['href']) ?>"
                       class="flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors <?= $isActive ? 'bg-yellow-300 text-neutral-950 font-semibold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/5' ?>">
                        <span class="flex items-center gap-2.5">
                            <?= $item['icon'] ?>
                            <span><?= e($item['label']) ?></span>
                        </span>
                        <?php if ($key === 'home' || $key === 'footer'): ?>
                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <!-- Bottom Actions -->
        <div class="p-3 border-t border-white/10 space-y-1.5">
            <a href="<?= e(url('?page=home')) ?>" target="_blank" rel="noopener noreferrer"
               class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">
                <span>View Website</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
            <a href="<?= e(url('?page=admin-dashboard&action=logout')) ?>"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <?php if ($isHomeSection): ?>
    <!-- Secondary Mini-Sidebar for Home Page Settings -->
    <aside class="hidden lg:flex w-56 self-start h-fit bg-neutral-900/75 backdrop-blur-md border-r border-b border-white/10 rounded-br-2xl flex-col shrink-0">
        <div class="h-16 shrink-0 px-4 flex items-center justify-between">
            <span class="text-sm font-bold text-white tracking-tight">Home Page</span>
            <a href="<?= e(url('?page=home')) ?>" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1 text-xs font-semibold text-yellow-300 hover:text-yellow-200 transition-colors">
                <span>Open</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>

        <nav class="p-3 space-y-1">
            <?php foreach ($homeSubTabs as $subKey => $subItem):
                $subActive = ($activeTab === $subKey);
            ?>
                <a href="<?= e($subItem['href']) ?>"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium transition-colors <?= $subActive ? 'bg-yellow-300/15 text-yellow-300 border border-yellow-300/30 font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/5 border border-transparent' ?>">
                    <?= $subItem['icon'] ?>
                    <span><?= e($subItem['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>
    <?php elseif ($isFooterSection): ?>
    <!-- Secondary Mini-Sidebar for Footer & Policy Pages -->
    <aside class="hidden lg:flex w-56 self-start h-fit bg-neutral-900/75 backdrop-blur-md border-r border-b border-white/10 rounded-br-2xl flex-col shrink-0">
        <div class="h-16 shrink-0 px-4 flex items-center justify-between">
            <span class="text-sm font-bold text-white tracking-tight">Footer &amp; Legal</span>
            <a href="<?= e(url('?page=home')) ?>" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1 text-xs font-semibold text-yellow-300 hover:text-yellow-200 transition-colors">
                <span>Open</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>

        <nav class="p-3 space-y-1">
            <?php foreach ($footerSubTabs as $subKey => $subItem):
                $subActive = ($activeTab === $subKey);
            ?>
                <a href="<?= e($subItem['href']) ?>"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium transition-colors <?= $subActive ? 'bg-yellow-300/15 text-yellow-300 border border-yellow-300/30 font-semibold' : 'text-slate-300 hover:text-white hover:bg-white/5 border border-transparent' ?>">
                    <?= $subItem['icon'] ?>
                    <span><?= e($subItem['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>
    <?php endif; ?>
</div>
