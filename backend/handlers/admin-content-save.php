<?php
/**
 * Admin Content Save Handler (POST)
 */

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
        $productsPage['hero']['heading']    = trim($_POST['hero_heading'] ?? '');
        $productsPage['hero']['subheading'] = trim($_POST['hero_subheading'] ?? '');
        $productsPage['hero']['ctaText']    = trim($_POST['hero_cta_text'] ?? '');
        $productsPage['hero']['ctaUrl']     = trim($_POST['hero_cta_url'] ?? '#get-a-quote');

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
        $servicesPage['hero']['heading']    = trim($_POST['hero_heading'] ?? '');
        $servicesPage['hero']['subheading'] = trim($_POST['hero_subheading'] ?? '');
        $servicesPage['hero']['ctaText']    = trim($_POST['hero_cta_text'] ?? '');
        $servicesPage['hero']['ctaUrl']     = trim($_POST['hero_cta_url'] ?? '#get-a-quote');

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
        $aboutPage['hero']['heading']    = trim($_POST['hero_heading'] ?? '');
        $aboutPage['hero']['subheading'] = trim($_POST['hero_subheading'] ?? '');
        $aboutPage['hero']['ctaText']    = trim($_POST['hero_cta_text'] ?? '');
        $aboutPage['hero']['ctaUrl']     = trim($_POST['hero_cta_url'] ?? '#get-a-quote');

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

        if (savePopupFormSettings($popup)) {
            $flashSuccess = 'Popup Form settings updated successfully!';
        } else {
            $flashError = 'Failed to save Popup Form settings.';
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
