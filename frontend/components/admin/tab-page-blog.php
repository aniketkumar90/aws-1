<?php
/**
 * Admin Tab: Blog Page Manager (Fast List View + Single Post Add/Edit Modal)
 *
 * @var array $blogPageData
 */
$hero  = $blogPageData['hero'] ?? [];
$posts = array_values($blogPageData['posts'] ?? []);
$today = date('M d, Y');
$isDbConnected = (getDb() instanceof PDO);
$publishedCount = count(array_filter($posts, static fn (array $p): bool => strtolower((string) ($p['status'] ?? 'published')) !== 'draft'));
$draftCount = count($posts) - $publishedCount;
?>
<div class="space-y-6">
    <!-- Top Header -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-base font-bold text-white">Blog Page Manager (<?= count($posts) ?> Posts)</h2>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider <?= $isDbConnected ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-300 border border-amber-500/30' ?>">
                    <span class="w-1.5 h-1.5 rounded-full <?= $isDbConnected ? 'bg-emerald-400' : 'bg-amber-400' ?>"></span>
                    <?= $isDbConnected ? 'MySQL Synced' : 'JSON Fallback' ?>
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Manage published &amp; draft articles stored in MySQL (`blog_page`). Click Edit to open the editor modal.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="<?= e(url('blog')) ?>" target="_blank" rel="noopener noreferrer"
               class="px-4 py-2 rounded-full border border-white/15 text-xs font-semibold text-slate-200 hover:bg-white/5 transition-colors">
                Open Page ↗
            </a>
            <button type="button" id="open-new-blog-modal-btn"
                    class="px-5 py-2 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                + Add Blog Post
            </button>
        </div>
    </div>

    <!-- Collapsible Banner & SEO Settings -->
    <details class="group rounded-2xl bg-neutral-900 border border-white/10 overflow-hidden">
        <summary class="flex items-center justify-between gap-3 px-5 sm:px-6 py-4 cursor-pointer list-none select-none hover:bg-white/[0.02] transition-colors">
            <div>
                <h3 class="text-sm font-bold text-white">Banner Theme &amp; Blog Page SEO</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Click to expand banner heading, gradient theme, background image, and meta tags.</p>
            </div>
            <span class="w-7 h-7 rounded-full bg-white/10 text-white flex items-center justify-center text-xs transition-transform group-open:rotate-180">▾</span>
        </summary>
        <form method="POST" action="<?= e(url('?page=admin-dashboard&tab=page-blog')) ?>" enctype="multipart/form-data" class="px-5 sm:px-6 pb-6 pt-2 space-y-5 border-t border-white/10">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="save_section" value="page_blog">

            <?php renderComponent('admin/partial-page-banner', ['hero' => $hero]); ?>
            <?php renderComponent('admin/partial-page-seo', ['seo' => $blogPageData['seo'] ?? []]); ?>

            <div class="flex justify-end">
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                    Save Banner &amp; SEO
                </button>
            </div>
        </form>
    </details>

    <!-- Compact Blog Posts List (Fast Render, Edit Opens Modal) -->
    <div class="rounded-2xl bg-neutral-900 border border-white/10 overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-white/10 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-status-filter="all"
                        class="blog-status-tab px-3.5 py-1.5 rounded-full text-xs font-bold bg-yellow-300 text-neutral-950 transition-colors">
                    All (<?= count($posts) ?>)
                </button>
                <button type="button" data-status-filter="published"
                        class="blog-status-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 text-slate-300 hover:bg-white/10 transition-colors">
                    Published (<?= $publishedCount ?>)
                </button>
                <button type="button" data-status-filter="draft"
                        class="blog-status-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 text-slate-300 hover:bg-white/10 transition-colors">
                    Drafts (<?= $draftCount ?>)
                </button>
            </div>
            <input type="search" id="blog-admin-search" placeholder="Search title, category, or slug..."
                   class="w-full md:w-64 rounded-full bg-neutral-950 border border-white/10 px-4 py-1.5 text-xs text-white placeholder-slate-500 focus:border-yellow-300 focus:outline-none">
        </div>

        <?php if (empty($posts)): ?>
            <div class="p-10 text-center space-y-3">
                <p class="text-sm text-slate-400">No blog posts yet.</p>
                <button type="button" id="empty-new-blog-modal-btn"
                        class="px-5 py-2 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                    + Publish First Post
                </button>
            </div>
        <?php else: ?>
            <div id="blog-admin-list" class="divide-y divide-white/10">
                <?php foreach ($posts as $idx => $post):
                    $slug = $post['id'] ?? '';
                    $postStatus = strtolower((string) ($post['status'] ?? 'published')) === 'draft' ? 'draft' : 'published';
                    $isDraft = $postStatus === 'draft';
                    $postJson = htmlspecialchars(json_encode([
                        'index'           => $idx,
                        'id'              => $slug,
                        'status'          => $postStatus,
                        'title'           => $post['title'] ?? '',
                        'category'        => $post['category'] ?? 'General',
                        'author'          => $post['author'] ?? 'Addymize Editorial',
                        'date'            => $post['date'] ?? $today,
                        'updatedDate'     => $post['updatedDate'] ?? '',
                        'readTime'        => $post['readTime'] ?? '4 min read',
                        'excerpt'         => $post['excerpt'] ?? '',
                        'content'         => $post['content'] ?? '',
                        'image'           => $post['image'] ?? '',
                        'metaTitle'       => $post['metaTitle'] ?? '',
                        'metaKeywords'    => $post['metaKeywords'] ?? '',
                        'metaDescription' => $post['metaDescription'] ?? '',
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8');
                ?>
                    <div class="blog-admin-row p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4 hover:bg-white/[0.02] transition-colors"
                         data-status="<?= e($postStatus) ?>"
                         data-search="<?= e(strtolower(($post['title'] ?? '') . ' ' . ($post['category'] ?? '') . ' ' . $slug)) ?>">
                        <img src="<?= e($post['image'] ?? '') ?>" alt="" loading="lazy"
                             class="w-full sm:w-28 h-36 sm:h-[70px] rounded-xl object-cover bg-neutral-950 border border-white/10 shrink-0 <?= $isDraft ? 'opacity-70' : '' ?>">

                        <div class="flex-1 min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider <?= $isDraft ? 'bg-amber-500/20 text-amber-300 border border-amber-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' ?>">
                                    <?= $isDraft ? 'Draft' : 'Published' ?>
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-[10px] font-bold uppercase tracking-wider text-yellow-300">
                                    <?= e($post['category'] ?? 'General') ?>
                                </span>
                                <span class="text-[11px] font-mono text-slate-400 truncate max-w-[260px]">/blog/<?= e($slug) ?></span>
                            </div>
                            <h4 class="text-sm font-bold text-white truncate"><?= e($post['title'] ?? '') ?></h4>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] text-slate-400">
                                <span><?= e($post['author'] ?? 'Addymize Editorial') ?></span>
                                <span>· Published: <?= e($post['date'] ?? '') ?></span>
                                <?php if (!empty($post['updatedDate']) && $post['updatedDate'] !== ($post['date'] ?? '')): ?>
                                    <span class="text-emerald-400 font-semibold">· Updated: <?= e($post['updatedDate']) ?></span>
                                <?php endif; ?>
                                <span>· <?= e($post['readTime'] ?? '4 min read') ?></span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <form method="POST" action="<?= e(url('?page=admin-dashboard&tab=page-blog')) ?>" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="save_section" value="page_blog_post_toggle_status">
                                <input type="hidden" name="post_index" value="<?= (int) $idx ?>">
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-full border text-xs font-semibold transition-colors <?= $isDraft ? 'border-emerald-500/40 text-emerald-300 hover:bg-emerald-500/15' : 'border-amber-500/40 text-amber-300 hover:bg-amber-500/15' ?>">
                                    <?= $isDraft ? 'Publish' : 'Draft' ?>
                                </button>
                            </form>
                            <?php if ($slug !== ''): ?>
                                <a href="<?= e(url('blog/' . urlencode($slug))) ?>" target="_blank" rel="noopener noreferrer"
                                   class="px-3.5 py-1.5 rounded-full border border-white/15 text-xs font-semibold text-slate-200 hover:bg-white/5 transition-colors">
                                    <?= $isDraft ? 'Preview ↗' : 'View ↗' ?>
                                </a>
                            <?php endif; ?>
                            <button type="button"
                                    class="edit-blog-post-btn px-4 py-1.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold hover:bg-yellow-200 transition-colors"
                                    data-post="<?= $postJson ?>">
                                Edit
                            </button>
                            <form method="POST" action="<?= e(url('?page=admin-dashboard&tab=page-blog')) ?>" onsubmit="return confirm('Delete this blog post permanently?');" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="save_section" value="page_blog_post_delete">
                                <input type="hidden" name="post_index" value="<?= (int) $idx ?>">
                                <button type="submit"
                                        class="px-3.5 py-1.5 rounded-full bg-rose-500/15 border border-rose-500/30 text-xs font-semibold text-rose-300 hover:bg-rose-500/25 transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Single Add / Edit Blog Post Modal -->
<div id="blog-post-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-3 sm:p-6 bg-black/75 backdrop-blur-sm">
    <div class="relative w-full max-w-4xl max-h-[92vh] overflow-y-auto rounded-2xl bg-neutral-900 border border-white/15 shadow-2xl">
        <div class="sticky top-0 z-10 flex items-center justify-between gap-3 px-5 sm:px-6 py-4 bg-neutral-900/95 backdrop-blur border-b border-white/10">
            <h3 id="blog-modal-heading" class="text-base font-bold text-white">Add New Blog Post</h3>
            <button type="button" id="close-blog-modal-btn" aria-label="Close modal"
                    class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-sm transition-colors">
                ✕
            </button>
        </div>

        <form id="blog-post-modal-form" method="POST" action="<?= e(url('?page=admin-dashboard&tab=page-blog')) ?>" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-5">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="save_section" value="page_blog_post_save">
            <input type="hidden" name="post_index" id="bm-index" value="-1">

            <!-- URL Slug & Status -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1">URL Slug <span class="text-slate-500">(auto-fills from title)</span></label>
                    <div class="flex items-center rounded-xl bg-neutral-950 border border-white/10 overflow-hidden focus-within:border-yellow-300">
                        <span class="px-3 py-2 text-xs text-slate-500 bg-white/[0.03] border-r border-white/10 shrink-0 select-none">/blog/</span>
                        <input type="text" name="id" id="bm-slug" placeholder="auto-generated-from-title"
                               class="w-full bg-transparent px-3 py-2 text-xs font-mono text-yellow-300 placeholder-slate-500 focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Status</label>
                    <select name="status" id="bm-status"
                            class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs font-semibold text-white focus:border-yellow-300 focus:outline-none">
                        <option value="published">Published (Live)</option>
                        <option value="draft">Draft (Hidden)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div class="lg:col-span-2 space-y-3.5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Title *</label>
                            <input type="text" name="title" id="bm-title" required placeholder="Article title..."
                                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Category</label>
                            <input type="text" name="category" id="bm-category" placeholder="e.g. CRM & HRMS"
                                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-sm text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Author</label>
                            <input type="text" name="author" id="bm-author"
                                   class="w-full rounded-lg bg-neutral-950 border border-white/10 px-3 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Published Date</label>
                            <input type="text" name="date" id="bm-date" placeholder="e.g. Dec 20, 2026"
                                   class="w-full rounded-lg bg-neutral-950 border border-white/10 px-3 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Updated Date</label>
                            <input type="text" name="updatedDate" id="bm-updated-date" placeholder="Auto on edit"
                                   class="w-full rounded-lg bg-neutral-950 border border-white/10 px-3 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Read Time</label>
                            <input type="text" name="readTime" id="bm-read-time" placeholder="4 min read"
                                   class="w-full rounded-lg bg-neutral-950 border border-white/10 px-3 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Short Excerpt</label>
                        <textarea name="excerpt" id="bm-excerpt" rows="2" placeholder="Short summary shown on cards..."
                                  class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs sm:text-sm text-white focus:border-yellow-300 focus:outline-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Full Article Content <span class="text-slate-500">(supports ## Heading, ### Subheading, - Bullet)</span></label>
                        <textarea name="content" id="bm-content" rows="7" placeholder="Write the full article..."
                                  class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2 text-xs sm:text-sm text-slate-200 focus:border-yellow-300 focus:outline-none"></textarea>
                    </div>

                    <div class="rounded-xl bg-neutral-950/70 border border-white/10 p-3.5 space-y-2.5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-yellow-300">SEO &amp; Social Share Meta</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <input type="text" name="metaTitle" id="bm-meta-title" placeholder="Meta Title (defaults to article title)"
                                   class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                            <input type="text" name="metaKeywords" id="bm-meta-keywords" placeholder="Meta Keywords (comma separated)"
                                   class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs text-white focus:border-yellow-300 focus:outline-none">
                        </div>
                        <textarea name="metaDescription" id="bm-meta-description" rows="2" placeholder="Meta Description (for Google, WhatsApp & LinkedIn preview)"
                                  class="w-full rounded-lg bg-neutral-900 border border-white/10 px-3 py-1.5 text-xs text-slate-300 focus:border-yellow-300 focus:outline-none"></textarea>
                    </div>
                </div>

                <!-- Cover Image -->
                <div class="space-y-3">
                    <label class="block text-xs text-slate-400">Cover Image (1000×650 px)</label>
                    <div class="rounded-xl overflow-hidden border border-white/10 bg-neutral-950 aspect-[16/10]">
                        <img id="bm-image-preview" src="" alt="Preview" class="w-full h-full object-cover">
                    </div>
                    <input type="file" name="blog_image_file" id="bm-image-file" accept="image/*"
                           class="block w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-yellow-300 file:text-neutral-950 hover:file:bg-yellow-200">
                    <input type="text" name="image_url" id="bm-image-url" placeholder="Or Cover Image URL"
                           class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3 py-2 text-xs text-white focus:border-yellow-300 focus:outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/10">
                <button type="button" id="cancel-blog-modal-btn"
                        class="px-5 py-2 rounded-full border border-white/15 text-xs font-semibold text-slate-300 hover:bg-white/5 transition-colors">
                    Cancel
                </button>
                <button type="submit" id="bm-submit-btn"
                        class="px-6 py-2.5 rounded-full bg-yellow-300 text-neutral-950 text-xs font-bold uppercase tracking-wider hover:bg-yellow-200 transition-colors">
                    Save Post
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('blog-post-modal');
    if (!modal) return;

    const heading = document.getElementById('blog-modal-heading');
    const submitBtn = document.getElementById('bm-submit-btn');
    const fIndex = document.getElementById('bm-index');
    const fSlug = document.getElementById('bm-slug');
    const fStatus = document.getElementById('bm-status');
    const fTitle = document.getElementById('bm-title');
    const fCat = document.getElementById('bm-category');
    const fAuthor = document.getElementById('bm-author');
    const fDate = document.getElementById('bm-date');
    const fUpdated = document.getElementById('bm-updated-date');
    const fRead = document.getElementById('bm-read-time');
    const fExcerpt = document.getElementById('bm-excerpt');
    const fContent = document.getElementById('bm-content');
    const fMetaTitle = document.getElementById('bm-meta-title');
    const fMetaKeys = document.getElementById('bm-meta-keywords');
    const fMetaDesc = document.getElementById('bm-meta-description');
    const fImgUrl = document.getElementById('bm-image-url');
    const fImgFile = document.getElementById('bm-image-file');
    const imgPreview = document.getElementById('bm-image-preview');

    const defaultImg = 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=1000&q=80';
    const todayStr = <?= json_encode($today) ?>;
    let manualSlug = false;

    function openModal(post) {
        fImgFile.value = '';
        if (post) {
            heading.textContent = 'Edit Blog Post';
            submitBtn.textContent = 'Update Post';
            fIndex.value = String(post.index);
            fSlug.value = post.id || '';
            fStatus.value = post.status === 'draft' ? 'draft' : 'published';
            fTitle.value = post.title || '';
            fCat.value = post.category || 'General';
            fAuthor.value = post.author || 'Addymize Editorial';
            fDate.value = post.date || todayStr;
            fUpdated.value = post.updatedDate || '';
            fRead.value = post.readTime || '4 min read';
            fExcerpt.value = post.excerpt || '';
            fContent.value = post.content || '';
            fMetaTitle.value = post.metaTitle || '';
            fMetaKeys.value = post.metaKeywords || '';
            fMetaDesc.value = post.metaDescription || '';
            fImgUrl.value = post.image || '';
            imgPreview.src = post.image || defaultImg;
            manualSlug = true;
        } else {
            heading.textContent = 'Add New Blog Post';
            submitBtn.textContent = 'Publish Post';
            fIndex.value = '-1';
            fSlug.value = '';
            fStatus.value = 'published';
            fTitle.value = '';
            fCat.value = 'Web Development';
            fAuthor.value = 'Addymize Editorial';
            fDate.value = todayStr;
            fUpdated.value = '';
            fRead.value = '4 min read';
            fExcerpt.value = '';
            fContent.value = '';
            fMetaTitle.value = '';
            fMetaKeys.value = '';
            fMetaDesc.value = '';
            fImgUrl.value = defaultImg;
            imgPreview.src = defaultImg;
            manualSlug = false;
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        setTimeout(() => fTitle.focus(), 50);
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.getElementById('open-new-blog-modal-btn')?.addEventListener('click', () => openModal(null));
    document.getElementById('empty-new-blog-modal-btn')?.addEventListener('click', () => openModal(null));
    document.getElementById('close-blog-modal-btn')?.addEventListener('click', closeModal);
    document.getElementById('cancel-blog-modal-btn')?.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });

    document.querySelectorAll('.edit-blog-post-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            try {
                openModal(JSON.parse(btn.getAttribute('data-post') || '{}'));
            } catch (err) {}
        });
    });

    fSlug.addEventListener('input', () => { manualSlug = true; });
    fTitle.addEventListener('input', () => {
        if (!manualSlug) {
            fSlug.value = fTitle.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    });
    fImgUrl.addEventListener('input', () => {
        if (fImgUrl.value.trim()) imgPreview.src = fImgUrl.value.trim();
    });

    // Instant client-side search & status filter
    const searchInput = document.getElementById('blog-admin-search');
    const statusTabs = Array.from(document.querySelectorAll('.blog-status-tab'));
    const rows = Array.from(document.querySelectorAll('.blog-admin-row'));
    let activeStatus = 'all';

    function applyBlogFilters() {
        const q = (searchInput?.value || '').toLowerCase().trim();
        rows.forEach((row) => {
            const hay = row.getAttribute('data-search') || '';
            const st = row.getAttribute('data-status') || 'published';
            const matchSearch = q === '' || hay.includes(q);
            const matchStatus = activeStatus === 'all' || st === activeStatus;
            row.classList.toggle('hidden', !(matchSearch && matchStatus));
        });
    }

    searchInput?.addEventListener('input', applyBlogFilters);
    statusTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            activeStatus = tab.getAttribute('data-status-filter') || 'all';
            statusTabs.forEach((t) => {
                const act = t === tab;
                t.className = 'blog-status-tab px-3.5 py-1.5 rounded-full text-xs transition-colors ' +
                    (act ? 'font-bold bg-yellow-300 text-neutral-950' : 'font-semibold bg-white/5 text-slate-300 hover:bg-white/10');
            });
            applyBlogFilters();
        });
    });
})();
</script>
