<?php
/**
 * Admin Content Save Handler (POST)
 */

function applyPageHeroPost(array $hero): array
{
    $hero['enabled']    = !empty($_POST['hero_enabled']);
    $hero['heading']    = trim($_POST['hero_heading'] ?? '');
    $hero['subheading'] = trim($_POST['hero_subheading'] ?? '');
    $hero['ctaText']    = trim($_POST['hero_cta_text'] ?? '');
    $hero['ctaUrl']     = trim($_POST['hero_cta_url'] ?? '#get-a-quote');
    $hero['bgTheme']    = trim($_POST['hero_bg_theme'] ?? 'sky');
    $bgUrl              = trim($_POST['hero_bg_url'] ?? '');
    $hero['bgImage']    = handleAdminImageUpload($_FILES['hero_bg_file'] ?? [], $bgUrl);
    return $hero;
}

function applyPageSeoPost(array $seo): array
{
    $seo['metaTitle']       = trim($_POST['seo_meta_title'] ?? '');
    $seo['metaKeywords']    = trim($_POST['seo_meta_keywords'] ?? '');
    $seo['metaDescription'] = trim($_POST['seo_meta_description'] ?? '');
    return $seo;
}

function processAdminContentPost(array $currentContent): array
{
    $flashSuccess = '';
    $flashError = '';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return [$currentContent, $flashSuccess, $flashError];
    }

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        return [$currentContent, '', 'Invalid session token. Please refresh and try again.'];
    }

    $section = $_POST['save_section'] ?? '';

    if ($section === 'overview') {
        $enabledPost = $_POST['sections'] ?? [];
        foreach (['banner', 'stats', 'about', 'products', 'services'] as $key) {
            $currentContent['sectionsEnabled'][$key] = !empty($enabledPost[$key]);
        }

        if (!empty($_POST['stats']) && is_array($_POST['stats'])) {
            foreach ($_POST['stats'] as $idx => $statInput) {
                if (!isset($currentContent['stats'][$idx])) {
                    continue;
                }
                $currentContent['stats'][$idx]['value'] = trim($statInput['value'] ?? '');
                $currentContent['stats'][$idx]['label'] = trim($statInput['label'] ?? '');
            }
        }

        if (saveHome2Content($currentContent)) {
            $flashSuccess = 'Section visibility & stats updated successfully!';
        } else {
            $flashError = 'Failed to save changes.';
        }
    } elseif ($section === 'hero') {
        $hero = $currentContent['hero'] ?? [];
        $hero['heading'] = trim($_POST['heading'] ?? '');
        $hero['subheading'] = trim($_POST['subheading'] ?? '');
        $hero['primaryCta']['label'] = trim($_POST['primary_label'] ?? '');
        $hero['primaryCta']['href'] = trim($_POST['primary_href'] ?? '#');
        $hero['secondaryCta']['label'] = trim($_POST['secondary_label'] ?? '');
        $hero['secondaryCta']['href'] = trim($_POST['secondary_href'] ?? '#');
        $allowedThemes = ['sky', 'royal', 'dark', 'emerald'];
        $postedTheme = $_POST['hero_bg_theme'] ?? ($hero['bgTheme'] ?? 'sky');
        $hero['bgTheme'] = in_array($postedTheme, $allowedThemes, true) ? $postedTheme : 'sky';

        $centerUrl = trim($_POST['center_image_url'] ?? ($hero['centerImage'] ?? ''));
        $hero['centerImage'] = handleAdminImageUpload($_FILES['center_image_file'] ?? [], $centerUrl);

        if (!empty($_POST['features']) && is_array($_POST['features'])) {
            foreach ($_POST['features'] as $idx => $featInput) {
                if (!isset($hero['features'][$idx])) {
                    continue;
                }
                $hero['features'][$idx]['title'] = trim($featInput['title'] ?? '');
                $hero['features'][$idx]['detail'] = trim($featInput['detail'] ?? '');
                $fallbackThumb = trim($featInput['thumb_url'] ?? ($hero['features'][$idx]['thumb'] ?? ''));

                $fileEntry = [];
                if (!empty($_FILES['feature_files']['name'][$idx])) {
                    $fileEntry = [
                        'name' => $_FILES['feature_files']['name'][$idx],
                        'type' => $_FILES['feature_files']['type'][$idx],
                        'tmp_name' => $_FILES['feature_files']['tmp_name'][$idx],
                        'error' => $_FILES['feature_files']['error'][$idx],
                        'size' => $_FILES['feature_files']['size'][$idx],
                    ];
                }
                $hero['features'][$idx]['thumb'] = handleAdminImageUpload($fileEntry, $fallbackThumb);
            }
        }

        $currentContent['hero'] = $hero;
        if (saveHome2Content($currentContent)) {
            $flashSuccess = 'Hero Banner & images updated successfully!';
        } else {
            $flashError = 'Failed to save Hero Banner.';
        }
    } elseif ($section === 'products' || $section === 'services') {
        $items = $currentContent[$section] ?? [];
        if (!empty($_POST['cards']) && is_array($_POST['cards'])) {
            foreach ($_POST['cards'] as $idx => $cardInput) {
                if (!isset($items[$idx])) {
                    continue;
                }
                $items[$idx]['tag'] = trim($cardInput['tag'] ?? '');
                $items[$idx]['title'] = trim($cardInput['title'] ?? '');
                $items[$idx]['description'] = trim($cardInput['description'] ?? '');
                $items[$idx]['href'] = trim($cardInput['href'] ?? '#');
                if (!empty($cardInput['cardBg'])) {
                    $items[$idx]['cardBg'] = trim($cardInput['cardBg']);
                }
            }
        }
        $currentContent[$section] = $items;
        if (saveHome2Content($currentContent)) {
            $flashSuccess = ucfirst($section) . ' updated successfully!';
        } else {
            $flashError = 'Failed to save ' . $section . '.';
        }
    } elseif ($section === 'about') {
        $about = $currentContent['about'] ?? [];
        $about['headingPrefix'] = trim($_POST['heading_prefix'] ?? '');
        $about['headingHighlight'] = trim($_POST['heading_highlight'] ?? '');
        $about['description'] = trim($_POST['description'] ?? '');
        $about['ctaText'] = trim($_POST['cta_text'] ?? '');
        $about['ctaUrl'] = trim($_POST['cta_url'] ?? '#');
        $about['badgeTitle'] = trim($_POST['badge_title'] ?? '');
        $about['badgeText'] = trim($_POST['badge_text'] ?? '');

        $aboutImgUrl = trim($_POST['about_image_url'] ?? ($about['image'] ?? ''));
        $about['image'] = handleAdminImageUpload($_FILES['about_image_file'] ?? [], $aboutImgUrl);

        if (!empty($_POST['pillars']) && is_array($_POST['pillars'])) {
            foreach ($_POST['pillars'] as $idx => $pillarInput) {
                if (!isset($about['pillars'][$idx])) {
                    continue;
                }
                $about['pillars'][$idx]['title'] = trim($pillarInput['title'] ?? '');
                $about['pillars'][$idx]['text'] = trim($pillarInput['text'] ?? '');
            }
        }

        $currentContent['about'] = $about;
        if (saveHome2Content($currentContent)) {
            $flashSuccess = 'About section & image updated successfully!';
        } else {
            $flashError = 'Failed to save About section.';
        }
    } elseif ($section === 'industries') {
        $ind = $currentContent['industries'] ?? (require BACKEND_PATH . '/data/home2-industries.php');
        $ind['headingPrefix']    = trim($_POST['heading_prefix'] ?? 'Fields We Have');
        $ind['headingHighlight'] = trim($_POST['heading_highlight'] ?? 'Worked In');

        if (!empty($_POST['industries']) && is_array($_POST['industries'])) {
            foreach ($_POST['industries'] as $idx => $indInput) {
                if (!isset($ind['industries'][$idx])) {
                    continue;
                }
                $ind['industries'][$idx]['title']     = trim($indInput['title'] ?? '');
                $ind['industries'][$idx]['text']      = trim($indInput['text'] ?? '');
                $ind['industries'][$idx]['cardTheme'] = trim($indInput['cardTheme'] ?? ($ind['industries'][$idx]['cardTheme'] ?? ''));

                $bgUrl = trim($indInput['bg_image_url'] ?? '');
                $fileArray = [
                    'name'     => $_FILES['industry_bg_file']['name'][$idx] ?? '',
                    'type'     => $_FILES['industry_bg_file']['type'][$idx] ?? '',
                    'tmp_name' => $_FILES['industry_bg_file']['tmp_name'][$idx] ?? '',
                    'error'    => $_FILES['industry_bg_file']['error'][$idx] ?? UPLOAD_ERR_NO_FILE,
                    'size'     => $_FILES['industry_bg_file']['size'][$idx] ?? 0,
                ];
                $ind['industries'][$idx]['bgImage'] = handleAdminImageUpload($fileArray, $bgUrl);
            }
        }

        $currentContent['industries'] = $ind;
        if (saveHome2Content($currentContent)) {
            $flashSuccess = 'Industries & background images updated successfully!';
        } else {
            $flashError = 'Failed to save Industries section.';
        }
    } elseif ($section === 'works') {
        $works = $currentContent['works'] ?? (require BACKEND_PATH . '/data/home2-works.php');
        $works['heading'] = trim($_POST['works_heading'] ?? ($works['heading'] ?? ''));

        if (!empty($_POST['categories']) && is_array($_POST['categories'])) {
            foreach ($_POST['categories'] as $cIdx => $catInput) {
                if (!isset($works['categories'][$cIdx])) {
                    continue;
                }
                $works['categories'][$cIdx]['label'] = trim($catInput['label'] ?? '');
                if (!empty($catInput['projects']) && is_array($catInput['projects'])) {
                    foreach ($catInput['projects'] as $pIdx => $projInput) {
                        if (!isset($works['categories'][$cIdx]['projects'][$pIdx])) {
                            continue;
                        }
                        $works['categories'][$cIdx]['projects'][$pIdx]['title'] = trim($projInput['title'] ?? '');
                        $works['categories'][$cIdx]['projects'][$pIdx]['href']  = trim($projInput['href'] ?? '#case-studies');

                        $imgUrl = trim($projInput['image_url'] ?? ($works['categories'][$cIdx]['projects'][$pIdx]['image'] ?? ''));
                        $fileArray = [
                            'name'     => $_FILES['works_proj_file']['name'][$cIdx][$pIdx] ?? '',
                            'type'     => $_FILES['works_proj_file']['type'][$cIdx][$pIdx] ?? '',
                            'tmp_name' => $_FILES['works_proj_file']['tmp_name'][$cIdx][$pIdx] ?? '',
                            'error'    => $_FILES['works_proj_file']['error'][$cIdx][$pIdx] ?? UPLOAD_ERR_NO_FILE,
                            'size'     => $_FILES['works_proj_file']['size'][$cIdx][$pIdx] ?? 0,
                        ];
                        $works['categories'][$cIdx]['projects'][$pIdx]['image'] = handleAdminImageUpload($fileArray, $imgUrl);
                    }
                }
            }
        }

        $currentContent['works'] = $works;
        if (saveHome2Content($currentContent)) {
            $flashSuccess = 'Case Studies updated successfully!';
        } else {
            $flashError = 'Failed to save Case Studies.';
        }
    } elseif ($section === 'page_products') {
        $productsPage = getProductsPageContent();
        $productsPage['hero'] = applyPageHeroPost($productsPage['hero'] ?? []);
        $productsPage['seo']  = applyPageSeoPost($productsPage['seo'] ?? []);

        if (!empty($_POST['products']) && is_array($_POST['products'])) {
            $updatedProducts = [];
            foreach ($_POST['products'] as $idx => $prodInput) {
                $existing = $productsPage['products'][$idx] ?? [];
                $title = trim($prodInput['title'] ?? '');
                if ($title === '' && empty($prodInput['description'])) {
                    continue;
                }

                $rawId = trim($prodInput['id'] ?? ($existing['id'] ?? ''));
                if ($rawId === '') {
                    $rawId = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
                    if ($rawId === '') {
                        $rawId = 'product-' . (count($updatedProducts) + 1);
                    }
                }

                $imgUrl = trim($prodInput['image_url'] ?? ($existing['image'] ?? ''));
                $fileArray = [
                    'name'     => $_FILES['product_image_file']['name'][$idx] ?? '',
                    'type'     => $_FILES['product_image_file']['type'][$idx] ?? '',
                    'tmp_name' => $_FILES['product_image_file']['tmp_name'][$idx] ?? '',
                    'error'    => $_FILES['product_image_file']['error'][$idx] ?? UPLOAD_ERR_NO_FILE,
                    'size'     => $_FILES['product_image_file']['size'][$idx] ?? 0,
                ];
                $finalImg = handleAdminImageUpload($fileArray, $imgUrl);
                if ($finalImg === '') {
                    $finalImg = 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1100&q=80';
                }

                $modules = [];
                if (!empty($prodInput['modules']) && is_array($prodInput['modules'])) {
                    foreach ($prodInput['modules'] as $modInput) {
                        $mTitle = trim($modInput['title'] ?? '');
                        $mText  = trim($modInput['text'] ?? '');
                        if ($mTitle === '' && $mText === '') {
                            continue;
                        }
                        $modules[] = [
                            'title' => $mTitle,
                            'text'  => $mText,
                        ];
                    }
                }

                $isOdd = (count($updatedProducts) % 2 === 1);
                $updatedProducts[] = [
                    'id'          => $rawId,
                    'badge'       => trim($prodInput['badge'] ?? ''),
                    'title'       => $title,
                    'description' => trim($prodInput['description'] ?? ''),
                    'image'       => $finalImg,
                    'accent'      => $existing['accent'] ?? ($isOdd ? 'text-emerald-700 bg-emerald-50 border-emerald-100' : 'text-blue-600 bg-blue-50 border-blue-100'),
                    'btnClass'    => $existing['btnClass'] ?? ($isOdd ? 'bg-slate-900 hover:bg-slate-800 text-white' : 'bg-blue-600 hover:bg-blue-700 text-white'),
                    'ctaText'     => trim($prodInput['ctaText'] ?? 'Request Live Demo'),
                    'modules'     => $modules,
                ];
            }
            $productsPage['products'] = $updatedProducts;
        }

        if (!empty($_POST['benefits']) && is_array($_POST['benefits'])) {
            foreach ($_POST['benefits'] as $bIdx => $benInput) {
                if (!isset($productsPage['benefits'][$bIdx])) {
                    continue;
                }
                $productsPage['benefits'][$bIdx]['title'] = trim($benInput['title'] ?? '');
                $productsPage['benefits'][$bIdx]['text']  = trim($benInput['text'] ?? '');
            }
        }

        if (isset($_POST['faqs']) && is_array($_POST['faqs'])) {
            $updatedFaqs = [];
            foreach ($_POST['faqs'] as $faqInput) {
                $q = trim($faqInput['q'] ?? '');
                $a = trim($faqInput['a'] ?? '');
                if ($q === '' && $a === '') {
                    continue;
                }
                $updatedFaqs[] = [
                    'q' => $q,
                    'a' => $a,
                ];
            }
            $productsPage['faqs'] = $updatedFaqs;
        }

        if (saveProductsPageContent($productsPage)) {
            $flashSuccess = 'Products page updated successfully!';
        } else {
            $flashError = 'Failed to save Products page.';
        }
    } elseif ($section === 'page_services') {
        $servicesPage = getServicesPageContent();
        $servicesPage['hero'] = applyPageHeroPost($servicesPage['hero'] ?? []);
        $servicesPage['seo']  = applyPageSeoPost($servicesPage['seo'] ?? []);

        $themeMap = [
            'blue'    => ['theme' => 'bg-blue-50/70 border-blue-200/80 hover:border-blue-400', 'dot' => 'bg-blue-600'],
            'emerald' => ['theme' => 'bg-emerald-50/70 border-emerald-200/80 hover:border-emerald-400', 'dot' => 'bg-emerald-600'],
            'amber'   => ['theme' => 'bg-amber-50/75 border-amber-200/80 hover:border-amber-400', 'dot' => 'bg-amber-600'],
            'rose'    => ['theme' => 'bg-rose-50/70 border-rose-200/80 hover:border-rose-400', 'dot' => 'bg-rose-600'],
            'violet'  => ['theme' => 'bg-violet-50/70 border-violet-200/80 hover:border-violet-400', 'dot' => 'bg-violet-600'],
            'cyan'    => ['theme' => 'bg-cyan-50/70 border-cyan-200/80 hover:border-cyan-400', 'dot' => 'bg-cyan-600'],
        ];

        if (!empty($_POST['services']) && is_array($_POST['services'])) {
            foreach ($_POST['services'] as $idx => $srvInput) {
                if (!isset($servicesPage['services'][$idx])) {
                    continue;
                }
                $servicesPage['services'][$idx]['title']       = trim($srvInput['title'] ?? '');
                $servicesPage['services'][$idx]['description'] = trim($srvInput['description'] ?? '');

                $delivRaw = trim($srvInput['deliverables'] ?? '');
                $delivLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $delivRaw))));
                $servicesPage['services'][$idx]['deliverables'] = $delivLines;

                $colorKey = $srvInput['color_key'] ?? '';
                if (isset($themeMap[$colorKey])) {
                    $servicesPage['services'][$idx]['theme'] = $themeMap[$colorKey]['theme'];
                    $servicesPage['services'][$idx]['dot']   = $themeMap[$colorKey]['dot'];
                }
            }
        }

        if (!empty($_POST['process']) && is_array($_POST['process'])) {
            foreach ($_POST['process'] as $pIdx => $procInput) {
                if (!isset($servicesPage['process'][$pIdx])) {
                    continue;
                }
                $servicesPage['process'][$pIdx]['title'] = trim($procInput['title'] ?? '');
                $servicesPage['process'][$pIdx]['text']  = trim($procInput['text'] ?? '');
            }
        }

        if (!empty($_POST['technologies']) && is_array($_POST['technologies'])) {
            foreach ($_POST['technologies'] as $catKey => $catInput) {
                if (!isset($servicesPage['technologies'][$catKey])) {
                    continue;
                }
                $servicesPage['technologies'][$catKey]['label'] = trim($catInput['label'] ?? $servicesPage['technologies'][$catKey]['label']);
                $techItems = [];
                if (!empty($catInput['items']) && is_array($catInput['items'])) {
                    foreach ($catInput['items'] as $tIdx => $itemInput) {
                        $tName = trim($itemInput['name'] ?? '');
                        $tIcon = trim($itemInput['icon'] ?? '');
                        if ($tName === '') {
                            continue;
                        }
                        $fileArray = [
                            'name'     => $_FILES['tech_icon_file']['name'][$catKey][$tIdx] ?? '',
                            'type'     => $_FILES['tech_icon_file']['type'][$catKey][$tIdx] ?? '',
                            'tmp_name' => $_FILES['tech_icon_file']['tmp_name'][$catKey][$tIdx] ?? '',
                            'error'    => $_FILES['tech_icon_file']['error'][$catKey][$tIdx] ?? UPLOAD_ERR_NO_FILE,
                            'size'     => $_FILES['tech_icon_file']['size'][$catKey][$tIdx] ?? 0,
                        ];
                        $finalIcon = handleAdminImageUpload($fileArray, $tIcon, true);
                        $techItems[] = [
                            'name' => $tName,
                            'icon' => $finalIcon,
                        ];
                    }
                }
                $servicesPage['technologies'][$catKey]['items'] = $techItems;
            }
        }

        if (isset($_POST['faqs']) && is_array($_POST['faqs'])) {
            $updatedFaqs = [];
            foreach ($_POST['faqs'] as $faqInput) {
                $q = trim($faqInput['q'] ?? '');
                $a = trim($faqInput['a'] ?? '');
                if ($q === '' && $a === '') {
                    continue;
                }
                $updatedFaqs[] = [
                    'q' => $q,
                    'a' => $a,
                ];
            }
            $servicesPage['faqs'] = $updatedFaqs;
        }

        if (saveServicesPageContent($servicesPage)) {
            $flashSuccess = 'Services page updated successfully!';
        } else {
            $flashError = 'Failed to save Services page.';
        }
    } elseif ($section === 'page_about') {
        $aboutPage = getAboutPageContent();
        $aboutPage['hero'] = applyPageHeroPost($aboutPage['hero'] ?? []);
        $aboutPage['seo']  = applyPageSeoPost($aboutPage['seo'] ?? []);

        if (!empty($_POST['intro_paragraphs']) && is_array($_POST['intro_paragraphs'])) {
            $aboutPage['intro']['paragraphs'] = array_values(array_filter(array_map('trim', $_POST['intro_paragraphs'])));
        }

        if (!empty($_POST['blocks']) && is_array($_POST['blocks'])) {
            foreach ($_POST['blocks'] as $bIdx => $bInput) {
                if (!isset($aboutPage['blocks'][$bIdx])) {
                    continue;
                }
                $aboutPage['blocks'][$bIdx]['title'] = trim($bInput['title'] ?? '');
                $paras = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', trim($bInput['paragraphs'] ?? '')))));
                $pts   = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', trim($bInput['points'] ?? '')))));
                $aboutPage['blocks'][$bIdx]['paragraphs'] = $paras;
                $aboutPage['blocks'][$bIdx]['points']     = $pts;

                $imgUrl = trim($bInput['image_url'] ?? ($aboutPage['blocks'][$bIdx]['image'] ?? ''));
                $fileArray = [
                    'name'     => $_FILES['block_image_file']['name'][$bIdx] ?? '',
                    'type'     => $_FILES['block_image_file']['type'][$bIdx] ?? '',
                    'tmp_name' => $_FILES['block_image_file']['tmp_name'][$bIdx] ?? '',
                    'error'    => $_FILES['block_image_file']['error'][$bIdx] ?? UPLOAD_ERR_NO_FILE,
                    'size'     => $_FILES['block_image_file']['size'][$bIdx] ?? 0,
                ];
                $aboutPage['blocks'][$bIdx]['image'] = handleAdminImageUpload($fileArray, $imgUrl);
            }
        }

        $aboutPage['whyChoose']['subheading'] = trim($_POST['why_subheading'] ?? '');
        foreach (['left', 'right'] as $side) {
            if (!empty($_POST['why_' . $side]) && is_array($_POST['why_' . $side])) {
                foreach ($_POST['why_' . $side] as $wIdx => $wInput) {
                    if (!isset($aboutPage['whyChoose'][$side][$wIdx])) {
                        continue;
                    }
                    $aboutPage['whyChoose'][$side][$wIdx]['title'] = trim($wInput['title'] ?? '');
                    $aboutPage['whyChoose'][$side][$wIdx]['text']  = trim($wInput['text'] ?? '');
                }
            }
        }

        $aboutPage['office']['title']   = trim($_POST['office_title'] ?? 'Registered Office');
        $aboutPage['office']['address'] = trim($_POST['office_address'] ?? '');
        $aboutPage['office']['email']   = trim($_POST['office_email'] ?? '');
        $aboutPage['office']['phone']   = trim($_POST['office_phone'] ?? '');

        if (saveAboutPageContent($aboutPage)) {
            $flashSuccess = 'About page updated successfully!';
        } else {
            $flashError = 'Failed to save About page.';
        }
    } elseif ($section === 'page_blog') {
        $blogPage = getBlogPageContent();
        $blogPage['hero'] = applyPageHeroPost($blogPage['hero'] ?? []);
        $blogPage['seo']  = applyPageSeoPost($blogPage['seo'] ?? []);

        if (isset($_POST['posts']) && is_array($_POST['posts'])) {
            $updatedPosts = [];
            $usedSlugs    = [];
            foreach ($_POST['posts'] as $idx => $pInput) {
                $title = trim($pInput['title'] ?? '');
                if ($title === '') {
                    continue;
                }
                $rawId = trim($pInput['id'] ?? '');
                $source = $rawId !== '' ? $rawId : $title;
                $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $source), '-'));
                if ($slug === '') {
                    $slug = 'post-' . (count($updatedPosts) + 1);
                }
                $baseSlug = $slug;
                $suffix = 2;
                while (in_array($slug, $usedSlugs, true)) {
                    $slug = $baseSlug . '-' . $suffix;
                    $suffix++;
                }
                $usedSlugs[] = $slug;
                $imgUrl = trim($pInput['image_url'] ?? ($blogPage['posts'][$idx]['image'] ?? ''));
                $fileArray = [
                    'name'     => $_FILES['blog_image_file']['name'][$idx] ?? '',
                    'type'     => $_FILES['blog_image_file']['type'][$idx] ?? '',
                    'tmp_name' => $_FILES['blog_image_file']['tmp_name'][$idx] ?? '',
                    'error'    => $_FILES['blog_image_file']['error'][$idx] ?? UPLOAD_ERR_NO_FILE,
                    'size'     => $_FILES['blog_image_file']['size'][$idx] ?? 0,
                ];
                $finalImg = handleAdminImageUpload($fileArray, $imgUrl);
                $existingPost = $blogPage['posts'][$idx] ?? null;
                $newExcerpt = trim($pInput['excerpt'] ?? '');
                $newContent = trim($pInput['content'] ?? '');
                $publishedDate = trim($pInput['date'] ?? date('M d, Y'));
                $updatedDate   = trim($pInput['updatedDate'] ?? '');
                if ($existingPost !== null && $updatedDate === ($existingPost['updatedDate'] ?? '')) {
                    $changed = ($title !== ($existingPost['title'] ?? ''))
                        || ($newExcerpt !== ($existingPost['excerpt'] ?? ''))
                        || ($newContent !== ($existingPost['content'] ?? ''))
                        || ($finalImg !== ($existingPost['image'] ?? ''));
                    if ($changed) {
                        $updatedDate = date('M d, Y');
                    }
                }
                $updatedPosts[] = [
                    'id'              => $slug,
                    'category'        => trim($pInput['category'] ?? 'General'),
                    'title'           => $title,
                    'excerpt'         => $newExcerpt,
                    'content'         => $newContent,
                    'image'           => $finalImg,
                    'author'          => trim($pInput['author'] ?? 'Addymize Editorial'),
                    'date'            => $publishedDate,
                    'updatedDate'     => $updatedDate,
                    'readTime'        => trim($pInput['readTime'] ?? '4 min read'),
                    'metaTitle'       => trim($pInput['metaTitle'] ?? ''),
                    'metaKeywords'    => trim($pInput['metaKeywords'] ?? ''),
                    'metaDescription' => trim($pInput['metaDescription'] ?? ''),
                ];
            }
            $blogPage['posts'] = $updatedPosts;
        }

        if (saveBlogPageContent($blogPage)) {
            $flashSuccess = 'Blog banner & SEO settings saved!';
        } else {
            $flashError = 'Failed to save Blog settings.';
        }
    } elseif ($section === 'page_blog_post_save') {
        $blogPage = getBlogPageContent();
        $posts    = array_values($blogPage['posts'] ?? []);
        $postIdx  = isset($_POST['post_index']) && $_POST['post_index'] !== '' ? (int) $_POST['post_index'] : -1;
        $title    = trim($_POST['title'] ?? '');

        if ($title === '') {
            $flashError = 'Article title is required.';
        } else {
            $existingPost = ($postIdx >= 0 && isset($posts[$postIdx])) ? $posts[$postIdx] : null;
            $rawSlug = trim($_POST['id'] ?? '');
            $source  = $rawSlug !== '' ? $rawSlug : $title;
            $slug    = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $source), '-'));
            if ($slug === '') {
                $slug = 'post-' . (count($posts) + 1);
            }

            $usedSlugs = [];
            foreach ($posts as $i => $p) {
                if ($i !== $postIdx && !empty($p['id'])) {
                    $usedSlugs[] = $p['id'];
                }
            }
            $baseSlug = $slug;
            $suffix   = 2;
            while (in_array($slug, $usedSlugs, true)) {
                $slug = $baseSlug . '-' . $suffix;
                $suffix++;
            }

            $imgUrl   = trim($_POST['image_url'] ?? ($existingPost['image'] ?? ''));
            $finalImg = handleAdminImageUpload($_FILES['blog_image_file'] ?? [], $imgUrl);
            if ($finalImg === '') {
                $finalImg = 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=1000&q=80';
            }

            $newExcerpt    = trim($_POST['excerpt'] ?? '');
            $newContent    = trim($_POST['content'] ?? '');
            $publishedDate = trim($_POST['date'] ?? date('M d, Y'));
            $updatedDate   = trim($_POST['updatedDate'] ?? '');

            if ($existingPost !== null && $updatedDate === ($existingPost['updatedDate'] ?? '')) {
                $changed = ($title !== ($existingPost['title'] ?? ''))
                    || ($newExcerpt !== ($existingPost['excerpt'] ?? ''))
                    || ($newContent !== ($existingPost['content'] ?? ''))
                    || ($finalImg !== ($existingPost['image'] ?? ''));
                if ($changed) {
                    $updatedDate = date('M d, Y');
                }
            }

            $postRecord = [
                'id'              => $slug,
                'status'          => in_array($_POST['status'] ?? 'published', ['published', 'draft'], true) ? $_POST['status'] : 'published',
                'category'        => trim($_POST['category'] ?? 'General'),
                'title'           => $title,
                'excerpt'         => $newExcerpt,
                'content'         => $newContent,
                'image'           => $finalImg,
                'author'          => trim($_POST['author'] ?? 'Addymize Editorial'),
                'date'            => $publishedDate !== '' ? $publishedDate : date('M d, Y'),
                'updatedDate'     => $updatedDate,
                'readTime'        => trim($_POST['readTime'] ?? '4 min read'),
                'metaTitle'       => trim($_POST['metaTitle'] ?? ''),
                'metaKeywords'    => trim($_POST['metaKeywords'] ?? ''),
                'metaDescription' => trim($_POST['metaDescription'] ?? ''),
            ];

            if ($existingPost !== null) {
                $posts[$postIdx] = $postRecord;
                $msg = $postRecord['status'] === 'draft' ? 'Blog post saved as Draft!' : 'Blog post updated successfully!';
            } else {
                array_unshift($posts, $postRecord);
                $msg = $postRecord['status'] === 'draft' ? 'New blog post saved as Draft!' : 'New blog post published successfully!';
            }

            $blogPage['posts'] = $posts;
            if (saveBlogPageContent($blogPage)) {
                $flashSuccess = $msg;
            } else {
                $flashError = 'Failed to save blog post.';
            }
        }
    } elseif ($section === 'page_blog_post_toggle_status') {
        $blogPage = getBlogPageContent();
        $posts    = array_values($blogPage['posts'] ?? []);
        $postIdx  = isset($_POST['post_index']) ? (int) $_POST['post_index'] : -1;
        if ($postIdx >= 0 && isset($posts[$postIdx])) {
            $curStatus = strtolower((string) ($posts[$postIdx]['status'] ?? 'published'));
            $newStatus = $curStatus === 'draft' ? 'published' : 'draft';
            $posts[$postIdx]['status'] = $newStatus;
            $blogPage['posts'] = $posts;
            if (saveBlogPageContent($blogPage)) {
                $flashSuccess = $newStatus === 'draft' ? 'Post moved to Draft.' : 'Post published live!';
            } else {
                $flashError = 'Failed to update post status.';
            }
        } else {
            $flashError = 'Blog post not found.';
        }
    } elseif ($section === 'page_blog_post_delete') {
        $blogPage = getBlogPageContent();
        $posts    = array_values($blogPage['posts'] ?? []);
        $postIdx  = isset($_POST['post_index']) ? (int) $_POST['post_index'] : -1;
        if ($postIdx >= 0 && isset($posts[$postIdx])) {
            array_splice($posts, $postIdx, 1);
            $blogPage['posts'] = $posts;
            if (saveBlogPageContent($blogPage)) {
                $flashSuccess = 'Blog post deleted successfully!';
            } else {
                $flashError = 'Failed to delete blog post.';
            }
        } else {
            $flashError = 'Blog post not found.';
        }
    } elseif ($section === 'popup_form') {
        $popup = getPopupFormSettings();
        $popup['enabled']       = !empty($_POST['popup_enabled']);
        $popup['autoOpenDelay'] = max(0, (int) ($_POST['auto_open_delay'] ?? 0));
        $popup['badge']         = trim($_POST['badge'] ?? '');
        $popup['heading']       = trim($_POST['heading'] ?? '');
        $popup['description']   = trim($_POST['description'] ?? '');
        $popup['ctaText']       = trim($_POST['cta_text'] ?? 'Send Request');
        $popup['email']         = trim($_POST['email'] ?? '');
        $popup['phone']         = trim($_POST['phone'] ?? '');

        $hlRaw = trim($_POST['highlights'] ?? '');
        $popup['highlights'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $hlRaw))));

        $intRaw = trim($_POST['interests'] ?? '');
        $popup['interests'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $intRaw))));

        $pagesPost = $_POST['enabled_pages'] ?? [];
        foreach (['home', 'products', 'services', 'about', 'blog', 'blog-post', 'privacy-policy', 'terms-of-service', 'refund-policy'] as $pKey) {
            $popup['enabledPages'][$pKey] = !empty($pagesPost[$pKey]);
        }

        $btnsPost = $_POST['enabled_buttons'] ?? [];
        foreach (['navbarContact', 'heroCta', 'cardCta', 'footerCta'] as $bKey) {
            $popup['enabledButtons'][$bKey] = !empty($btnsPost[$bKey]);
        }

        if (savePopupFormSettings($popup)) {
            $flashSuccess = 'Popup Form settings updated successfully!';
        } else {
            $flashError = 'Failed to save Popup Form settings.';
        }
    } elseif ($section === 'site_footer') {
        $footer = getFooterSettings();
        $footer['description']   = trim($_POST['description'] ?? '');
        $footer['address']       = trim($_POST['address'] ?? '');
        $footer['mapsUrl']       = trim($_POST['maps_url'] ?? '');
        $footer['phone']         = trim($_POST['phone'] ?? '');
        $footer['email']         = trim($_POST['email'] ?? '');
        $footer['facebook']      = trim($_POST['facebook'] ?? '#');
        $footer['linkedin']      = trim($_POST['linkedin'] ?? '#');
        $footer['instagram']     = trim($_POST['instagram'] ?? '#');
        $footer['productsTitle'] = trim($_POST['products_title'] ?? 'Products');
        $footer['servicesTitle'] = trim($_POST['services_title'] ?? 'Services');
        $footer['companyTitle']  = trim($_POST['company_title'] ?? 'Company');
        $footer['payTitle']      = trim($_POST['pay_title'] ?? 'Payments');
        $footer['payText']       = trim($_POST['pay_text'] ?? '');
        $footer['payButtonText'] = trim($_POST['pay_button_text'] ?? 'Pay Now');
        $footer['payButtonUrl']  = trim($_POST['pay_button_url'] ?? '#get-a-quote');
        $footer['copyright']     = trim($_POST['copyright'] ?? (APP_NAME . '. All rights reserved.'));

        $parseLinks = static function ($input): array {
            $out = [];
            if (is_array($input)) {
                foreach ($input as $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $label = trim($item['label'] ?? '');
                    $href  = trim($item['href'] ?? '#');
                    if ($label !== '') {
                        $out[] = ['label' => $label, 'href' => $href !== '' ? $href : '#'];
                    }
                }
                return $out;
            }
            foreach (preg_split('/\r\n|\r|\n/', trim((string) $input)) as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                $parts = explode('|', $line, 2);
                $label = trim($parts[0] ?? '');
                $href  = trim($parts[1] ?? '#');
                if ($label !== '') {
                    $out[] = ['label' => $label, 'href' => $href !== '' ? $href : '#'];
                }
            }
            return $out;
        };

        $footer['productsLinks'] = $parseLinks($_POST['products_links'] ?? []);
        $footer['servicesLinks'] = $parseLinks($_POST['services_links'] ?? []);
        $footer['companyLinks']  = $parseLinks($_POST['company_links'] ?? []);

        if (saveFooterSettings($footer)) {
            $flashSuccess = 'Footer settings saved successfully!';
        } else {
            $flashError = 'Failed to save Footer settings.';
        }
    } elseif ($section === 'legal_policy') {
        $policyKey = trim($_POST['policy_key'] ?? '');
        $allowedPolicies = ['privacy-policy', 'terms-of-service', 'refund-policy'];
        if (!in_array($policyKey, $allowedPolicies, true)) {
            $flashError = 'Invalid policy page.';
        } else {
            $legalPages = getLegalPagesContent();
            $editorMode = ($_POST['editor_mode'] ?? 'sections') === 'single' ? 'single' : 'sections';

            if ($editorMode === 'single') {
                $legalPages[$policyKey] = [
                    'title'    => trim($_POST['title'] ?? ''),
                    'content'  => trim($_POST['content'] ?? ''),
                    'intro'    => '',
                    'sections' => [],
                ];
            } else {
                $sections = [];
                if (!empty($_POST['sections']) && is_array($_POST['sections'])) {
                    foreach ($_POST['sections'] as $sec) {
                        if (!is_array($sec)) {
                            continue;
                        }
                        $heading = trim($sec['heading'] ?? '');
                        $body    = trim($sec['body'] ?? '');
                        $listRaw = trim($sec['list'] ?? '');
                        $listItems = [];
                        if ($listRaw !== '') {
                            foreach (preg_split('/\r\n|\r|\n/', $listRaw) as $line) {
                                $line = trim($line);
                                if ($line !== '') {
                                    $listItems[] = $line;
                                }
                            }
                        }
                        if ($heading === '' && $body === '' && empty($listItems)) {
                            continue;
                        }
                        $entry = [
                            'heading' => $heading,
                            'body'    => $body,
                        ];
                        if (!empty($listItems)) {
                            $entry['list'] = $listItems;
                        }
                        $sections[] = $entry;
                    }
                }

                $legalPages[$policyKey] = [
                    'title'    => trim($_POST['title'] ?? ''),
                    'intro'    => trim($_POST['intro'] ?? ''),
                    'sections' => $sections,
                ];
            }

            if (saveLegalPagesContent($legalPages)) {
                $flashSuccess = 'Policy page saved successfully!';
            } else {
                $flashError = 'Failed to save policy page.';
            }
        }
    } elseif ($section === 'payment_settings') {
        require_once BACKEND_PATH . '/helpers/payments.php';
        $ps = getPaymentSettings();
        $ps['razorpayEnabled'] = !empty($_POST['razorpay_enabled']);
        $ps['mode']            = ($_POST['mode'] ?? 'test') === 'live' ? 'live' : 'test';
        $ps['businessName']    = trim($_POST['business_name'] ?? APP_NAME);
        $ps['razorpayKeyId']   = trim($_POST['razorpay_key_id'] ?? '');
        $newSecret = trim($_POST['razorpay_key_secret'] ?? '');
        if ($newSecret !== '') {
            $ps['razorpayKeySecret'] = $newSecret;
        }
        if (savePaymentSettings($ps)) {
            $flashSuccess = 'Razorpay payment settings saved!';
        } else {
            $flashError = 'Failed to save payment settings.';
        }
    } elseif ($section === 'site_settings') {
        require_once BACKEND_PATH . '/helpers/mailer.php';

        $settings = getSiteSettings();
        $settings['metaDescription']   = trim($_POST['meta_description'] ?? '');
        $settings['metaKeywords']      = trim($_POST['meta_keywords'] ?? '');
        $settings['searchConsoleMeta'] = trim($_POST['search_console_meta'] ?? '');
        $settings['analyticsHeadCode'] = trim($_POST['analytics_head_code'] ?? '');
        $settings['customBodyCode']    = trim($_POST['custom_body_code'] ?? '');

        $settings['leadNotifyEnabled'] = !empty($_POST['lead_notify_enabled']);
        $settings['smtpEmail']         = trim($_POST['smtp_email'] ?? '');
        if (!empty($_POST['lead_notify_emails']) && is_array($_POST['lead_notify_emails'])) {
            $cleanEmails = array_values(array_unique(array_filter(array_map('trim', $_POST['lead_notify_emails']))));
            $settings['leadNotifyToEmail'] = implode(', ', $cleanEmails);
        } else {
            $settings['leadNotifyToEmail'] = trim($_POST['lead_notify_to_email'] ?? '');
        }

        if (isset($_POST['forgot_password_emails']) && is_array($_POST['forgot_password_emails'])) {
            $cleanForgot = array_values(array_unique(array_filter(array_map('trim', $_POST['forgot_password_emails']))));
            $settings['forgotPasswordEmails'] = implode(', ', $cleanForgot);
        } else {
            $settings['forgotPasswordEmails'] = trim($_POST['forgot_password_emails_text'] ?? '');
        }

        $newAppPass = trim($_POST['smtp_app_password'] ?? '');
        if ($newAppPass !== '') {
            $settings['smtpAppPassword'] = $newAppPass;
        }

        if (saveSiteSettings($settings)) {
            if (!empty($_POST['send_test_email'])) {
                $to = $settings['leadNotifyToEmail'] !== '' ? $settings['leadNotifyToEmail'] : $settings['smtpEmail'];
                $res = sendSmtpEmail(
                    $to,
                    'Test Lead Email - ' . APP_NAME,
                    '<p>Your Addymize Lead Email Notification is working properly!</p>',
                    $settings['smtpEmail'],
                    $settings['smtpAppPassword']
                );
                if ($res['success']) {
                    $flashSuccess = 'Settings saved & Test Email sent to ' . $to . '!';
                } else {
                    $flashError = 'Settings saved, but Test Email failed: ' . $res['error'];
                }
            } else {
                $flashSuccess = 'SEO, Search Console, Analytics & Lead Email settings saved!';
            }
        } else {
            $flashError = 'Failed to save Site Settings.';
        }
    }

    return [$currentContent, $flashSuccess, $flashError];
}
