<?php
/**
 * Blog Page - Category Filter & Article Cards Grid (Links to dedicated /blog/<slug> pages)
 *
 * @var array $posts
 */
$posts = $posts ?? [];

$categories = ['All'];
foreach ($posts as $p) {
    $cat = trim($p['category'] ?? '');
    if ($cat !== '' && !in_array($cat, $categories, true)) {
        $categories[] = $cat;
    }
}
?>
<section class="relative z-20 -mt-8 sm:-mt-12 w-full bg-white rounded-t-[28px] sm:rounded-t-[40px] shadow-[0_-12px_36px_-8px_rgba(15,23,42,0.10)] pt-10 sm:pt-14 pb-12 sm:pb-16">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 space-y-8 sm:space-y-10">
        <!-- Category Filter Pills -->
        <div class="flex flex-wrap items-center justify-center gap-2">
            <?php foreach ($categories as $idx => $cat): ?>
                <button
                    type="button"
                    data-blog-filter="<?= e($cat) ?>"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-colors <?= $idx === 0 ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>"
                >
                    <?= e($cat) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Articles Grid -->
        <div id="blog-posts-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($posts as $post):
                $postUrl = url('blog/' . urlencode($post['id'] ?? ''));
            ?>
                <article
                    data-blog-card
                    data-category="<?= e($post['category'] ?? '') ?>"
                    class="group rounded-2xl bg-white border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between"
                >
                    <a href="<?= e($postUrl) ?>" class="block">
                        <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img
                                src="<?= e($post['image'] ?? '') ?>"
                                alt="<?= e($post['title'] ?? '') ?>"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                            >
                            <?php if (!empty($post['category'])): ?>
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 backdrop-blur-sm text-[10px] font-bold uppercase tracking-wider text-blue-600 shadow-sm">
                                    <?= e($post['category']) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="p-5 sm:p-6 space-y-2.5">
                            <div class="flex flex-wrap items-center gap-2 text-[11px] font-medium text-slate-400">
                                <span><?= e($post['date'] ?? '') ?></span>
                                <?php if (!empty($post['updatedDate']) && $post['updatedDate'] !== ($post['date'] ?? '')): ?>
                                    <span>·</span>
                                    <span class="text-blue-600 font-semibold">Updated <?= e($post['updatedDate']) ?></span>
                                <?php endif; ?>
                                <span>·</span>
                                <span><?= e($post['readTime'] ?? '3 min read') ?></span>
                            </div>

                            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 leading-snug group-hover:text-blue-600 transition-colors">
                                <?= e($post['title'] ?? '') ?>
                            </h2>

                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                <?= e($post['excerpt'] ?? '') ?>
                            </p>
                        </div>
                    </a>

                    <div class="px-5 sm:px-6 pb-5 sm:pb-6 pt-1">
                        <a
                            href="<?= e($postUrl) ?>"
                            class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-blue-600 hover:text-blue-700 transition-colors"
                        >
                            <span>Read Article</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
(function () {
    const filterBtns = Array.from(document.querySelectorAll('[data-blog-filter]'));
    const cards      = Array.from(document.querySelectorAll('[data-blog-card]'));

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.getAttribute('data-blog-filter');
            filterBtns.forEach((b) => {
                const act = b === btn;
                b.className = 'px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-colors ' +
                    (act ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200');
            });
            cards.forEach((c) => {
                const show = (cat === 'All') || (c.getAttribute('data-category') === cat);
                c.classList.toggle('hidden', !show);
            });
        });
    });
})();
</script>
