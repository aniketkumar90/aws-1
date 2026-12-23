<?php
if (!function_exists('renderComponent')) {
    require_once dirname(__DIR__, 2) . '/backend/config/config.php';
    require_once BACKEND_PATH . '/helpers/render.php';
}
require_once BACKEND_PATH . '/helpers/content.php';
require_once BACKEND_PATH . '/helpers/auth.php';

$blogData = getBlogPageContent();
$rawPosts = $blogData['posts'] ?? [];
$isAdmin  = function_exists('isAdminLoggedIn') && isAdminLoggedIn();
$allPosts = $isAdmin ? $rawPosts : getPublishedBlogPosts($blogData);
$slug     = trim($_GET['slug'] ?? '');

$post = null;
foreach ($allPosts as $p) {
    if (($p['id'] ?? '') === $slug) {
        $post = $p;
        break;
    }
}
$isDraftPreview = $post !== null && !isBlogPostPublished($post);

if (!$post) {
    http_response_code(404);
    $post = [
        'id'       => '',
        'category' => 'Blog',
        'title'    => 'Article Not Found',
        'excerpt'  => 'The requested article could not be found.',
        'content'  => 'Please browse all our latest articles on the Blog page.',
        'image'    => '',
        'author'   => APP_NAME,
        'date'     => date('M d, Y'),
        'readTime' => '2 min read',
    ];
}

$relatedPosts = array_values(array_filter(getPublishedBlogPosts($blogData), static fn (array $p): bool => ($p['id'] ?? '') !== ($post['id'] ?? '')));
$relatedPosts = array_slice($relatedPosts, 0, 4);

$shareUrl = getPublicBaseUrl() . '/blog/' . urlencode($post['id'] ?? '');

renderComponent('header', [
    'title'       => !empty($post['metaTitle']) ? $post['metaTitle'] : (($post['title'] ?? 'Blog') . ' - ' . APP_NAME),
    'description' => !empty($post['metaDescription']) ? $post['metaDescription'] : ($post['excerpt'] ?? ''),
    'keywords'    => $post['metaKeywords'] ?? '',
    'ogImage'     => $post['image'] ?? '',
    'ogType'      => 'article',
    'ogUrl'       => $shareUrl,
    'activePage'  => 'blog',
]);
?>

<!-- Article Hero Banner -->
<?php
$blogHero = $blogData['hero'] ?? [];
$bannerThemeClasses = [
    'sky'     => 'bg-gradient-to-br from-[#6eb2f7] via-[#94c9fc] to-[#d4ebff]',
    'royal'   => 'bg-gradient-to-br from-blue-700 via-blue-600 to-sky-500',
    'dark'    => 'bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950',
    'emerald' => 'bg-gradient-to-br from-emerald-700 via-teal-600 to-sky-500',
];
$selectedBannerTheme = $bannerThemeClasses[$blogHero['bgTheme'] ?? 'sky'] ?? $bannerThemeClasses['sky'];
$bannerBgImage       = trim($blogHero['bgImage'] ?? '');
?>
<section class="relative overflow-hidden <?= $bannerBgImage === '' ? $selectedBannerTheme : 'bg-slate-950' ?> pt-28 pb-16 sm:pb-20 text-white">
    <?php if ($bannerBgImage !== ''): ?>
        <img src="<?= e($bannerBgImage) ?>" alt="" class="pointer-events-none absolute inset-0 w-full h-full object-cover">
        <div class="pointer-events-none absolute inset-0 bg-slate-950/55"></div>
    <?php else: ?>
        <div class="pointer-events-none absolute -top-24 right-1/4 w-[420px] h-[420px] rounded-full bg-white/20 blur-3xl"></div>
    <?php endif; ?>

    <div class="relative z-10 w-full max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-10 space-y-5">
        <div class="flex flex-wrap items-center gap-2 text-xs font-medium text-white/85">
            <a href="<?= e(url('?page=home')) ?>" class="hover:text-white transition-colors">Home</a>
            <span>/</span>
            <a href="<?= e(url('blog')) ?>" class="hover:text-white transition-colors">Blog</a>
            <?php if (!empty($post['category'])): ?>
                <span>/</span>
                <span class="px-2.5 py-0.5 rounded-full bg-white/20 text-white font-semibold"><?= e($post['category']) ?></span>
            <?php endif; ?>
            <?php if (!empty($isDraftPreview)): ?>
                <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 font-bold uppercase tracking-wider text-[10px]">Draft Preview (Admin Only)</span>
            <?php endif; ?>
        </div>

        <h1 class="text-2xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight leading-tight max-w-4xl">
            <?= e($post['title'] ?? '') ?>
        </h1>

        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs sm:text-sm text-white/90">
            <?php if (!empty($post['author'])): ?>
                <span class="font-semibold"><?= e($post['author']) ?></span>
            <?php endif; ?>
            <?php if (!empty($post['date'])): ?>
                <span>· Published: <?= e($post['date']) ?></span>
            <?php endif; ?>
            <?php if (!empty($post['updatedDate']) && $post['updatedDate'] !== ($post['date'] ?? '')): ?>
                <span>· Updated: <?= e($post['updatedDate']) ?></span>
            <?php endif; ?>
            <?php if (!empty($post['readTime'])): ?>
                <span>· <?= e($post['readTime']) ?></span>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Main Editorial Body -->
<section class="relative z-20 -mt-8 sm:-mt-10 w-full bg-white rounded-t-[28px] sm:rounded-t-[40px] shadow-[0_-12px_36px_-8px_rgba(15,23,42,0.10)] py-10 sm:py-14">
    <div class="w-full max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <!-- Left: Article Content -->
            <article class="lg:col-span-8 space-y-6">
                <?php if (!empty($post['image'])): ?>
                    <div class="rounded-3xl overflow-hidden bg-slate-100 border border-slate-200/80 shadow-md">
                        <img
                            src="<?= e($post['image']) ?>"
                            alt="<?= e($post['title'] ?? '') ?>"
                            class="w-full h-[240px] sm:h-[400px] object-cover"
                        >
                    </div>
                <?php endif; ?>

                <?php if (!empty($post['excerpt'])): ?>
                    <p class="text-base sm:text-lg font-semibold text-slate-800 leading-relaxed border-l-4 border-blue-600 pl-4 py-1 bg-blue-50/50 rounded-r-xl">
                        <?= e($post['excerpt']) ?>
                    </p>
                <?php endif; ?>

                <!-- Body Paragraphs (supports "## Heading" and "- Bullet" lines) -->
                <div class="space-y-4 text-sm sm:text-base text-slate-700 leading-[1.8]">
                    <?php
                    $lines = preg_split('/\r\n|\r|\n/', trim($post['content'] ?? ''));
                    foreach ($lines as $line) {
                        $trimmed = trim($line);
                        if ($trimmed === '') {
                            continue;
                        }
                        if (str_starts_with($trimmed, '## ')) {
                            echo '<h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 pt-3 tracking-tight">' . e(substr($trimmed, 3)) . '</h2>';
                        } elseif (str_starts_with($trimmed, '### ')) {
                            echo '<h3 class="text-lg font-bold text-slate-900 pt-2">' . e(substr($trimmed, 4)) . '</h3>';
                        } elseif (str_starts_with($trimmed, '- ')) {
                            echo '<div class="flex items-start gap-2.5 pl-1"><span class="w-1.5 h-1.5 rounded-full bg-blue-600 mt-2.5 shrink-0"></span><span>' . e(substr($trimmed, 2)) . '</span></div>';
                        } else {
                            echo '<p>' . e($trimmed) . '</p>';
                        }
                    }
                    ?>
                </div>

                <!-- Back Row -->
                <div class="pt-6 border-t border-slate-200 flex items-center">
                    <a href="<?= e(url('blog')) ?>" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-700 hover:text-blue-600 transition-colors">
                        <span>←</span>
                        <span>Back to All Articles</span>
                    </a>
                </div>
            </article>

            <!-- Right: Sticky Sidebar -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                <!-- Quote CTA Card -->
                <div class="rounded-3xl bg-gradient-to-br from-[#6eb2f7] via-[#3b82f6] to-[#1d4ed8] text-white p-6 space-y-4 shadow-lg">
                    <span class="inline-flex px-3 py-1 rounded-full bg-white/20 text-[10px] font-bold uppercase tracking-wider">
                        Free Consultation
                    </span>
                    <h3 class="text-xl font-extrabold leading-snug">
                        Want to Build a Solution Like This?
                    </h3>
                    <p class="text-xs sm:text-sm text-white/90 leading-relaxed">
                        Talk to our team about custom CRM, HRMS, fast websites, or growth marketing tailored for your business.
                    </p>
                    <a href="#get-a-quote" data-open-popup="<?= e($post['category'] ?? 'Addymize CRM') ?>"
                       class="group inline-flex items-center justify-between w-full pl-5 pr-2 py-2 rounded-full bg-white text-slate-900 text-xs font-bold uppercase tracking-wider shadow hover:bg-slate-50 transition-colors">
                        <span>Get a Free Quote</span>
                        <span class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center group-hover:translate-x-0.5 transition-transform">→</span>
                    </a>
                </div>

                <!-- Related / Recent Articles -->
                <?php if (!empty($relatedPosts)): ?>
                    <div class="rounded-3xl bg-slate-50 border border-slate-200/80 p-5 sm:p-6 space-y-4">
                        <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">Recent Articles</h3>
                        <div class="space-y-3.5">
                            <?php foreach ($relatedPosts as $rel): ?>
                                <a href="<?= e(url('blog/' . urlencode($rel['id'] ?? ''))) ?>" class="group flex items-start gap-3">
                                    <img src="<?= e($rel['image'] ?? '') ?>" alt="" class="w-16 h-14 rounded-xl object-cover shrink-0 bg-slate-200" loading="lazy">
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 group-hover:text-blue-600 transition-colors line-clamp-2 leading-snug">
                                            <?= e($rel['title'] ?? '') ?>
                                        </p>
                                        <p class="text-[11px] text-slate-400 mt-1"><?= e($rel['date'] ?? '') ?></p>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</section>

<?php renderComponent('home2/contact'); ?>
<?php renderComponent('footer'); ?>
