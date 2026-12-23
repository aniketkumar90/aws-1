<?php
/**
 * Reusable Admin Partial: Page SEO Meta Controls (Meta Title, Keywords & Description)
 *
 * @var array $seo
 */
$seo = $seo ?? [];
?>
<div class="rounded-2xl bg-neutral-900 border border-white/10 p-6 space-y-4">
    <div>
        <h3 class="text-sm font-bold text-white">SEO &amp; Social Share Meta Tags</h3>
        <p class="text-xs text-slate-400 mt-0.5">Customize how this page appears on Google Search, WhatsApp, and LinkedIn shares.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Meta Title</label>
            <input type="text" name="seo_meta_title" value="<?= e($seo['metaTitle'] ?? '') ?>"
                   placeholder="Leave blank to use default page title"
                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs text-slate-400 mb-1.5">Meta Keywords (comma separated)</label>
            <input type="text" name="seo_meta_keywords" value="<?= e($seo['metaKeywords'] ?? '') ?>"
                   placeholder="e.g. CRM, HRMS, Web Development"
                   class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs text-slate-400 mb-1.5">Meta Description</label>
            <textarea name="seo_meta_description" rows="2"
                      placeholder="Short summary for search engines & WhatsApp/LinkedIn preview..."
                      class="w-full rounded-xl bg-neutral-950 border border-white/10 px-3.5 py-2.5 text-sm text-white focus:border-yellow-300 focus:outline-none"><?= e($seo['metaDescription'] ?? '') ?></textarea>
        </div>
    </div>
</div>
