<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/lazy.php';

$siteBaseUrl = 'https://mhdzulfitriii.github.io/portfolio/';
$siteName = 'Muhammad Zul Fitri — Portfolio';
$pageTitle = $pageTitle ?? 'Muhammad Zul Fitri — Software Developer & Event Photographer';
$pageDescription = $pageDescription ?? 'Personal portfolio of Muhammad Zul Fitri bin Mohd Zamri — Software Development student at UTeM, former Junior Software Developer at HeiTech Padu Berhad, and Event Photographer.';
$pageKeywords = $pageKeywords ?? 'Muhammad Zul Fitri, Muhammad Zul Fitri bin Mohd Zamri, ZulFitri, Software Developer Malaysia, Event Photographer Malaysia, UTeM Software Development, HeiTech Padu, .NET, Blazor, Laravel, Python OpenCV, PKPIM, Portfolio';

$activePage = $activePage ?? pathinfo((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'), PATHINFO_FILENAME);
if ($activePage === 'index') {
    $activePage = 'home';
}

$canonicalMap = [
    'home'        => '',
    'projects'    => 'projects.html',
    'experience'  => 'experience.html',
    'education'   => 'education.html',
    'photography' => 'photography.html',
    'volunteer'   => 'volunteer.html',
];
$canonicalPath = $canonicalMap[$activePage] ?? '';
$canonicalUrl = $siteBaseUrl . $canonicalPath;

$ogImageUrl = $siteBaseUrl . 'asset/og-image.jpg';
$ogImageAlt = 'Muhammad Zul Fitri bin Mohd Zamri — Software Developer & Event Photographer Portfolio';
$ogType = $activePage === 'home' ? 'profile' : 'website';

$hasResumePdf = local_asset_exists('asset/resume.pdf');

$navItems = [
    ['id' => 'home', 'href' => 'index.php', 'label' => 'Overview'],
    ['id' => 'projects', 'href' => 'projects.php', 'label' => 'Projects'],
    ['id' => 'experience', 'href' => 'experience.php', 'label' => 'Experience'],
    ['id' => 'education', 'href' => 'education.php', 'label' => 'Education'],
    ['id' => 'photography', 'href' => 'photography.php', 'label' => 'Photography'],
    ['id' => 'volunteer', 'href' => 'volunteer.php', 'label' => 'Volunteer'],
    ['id' => 'contact', 'href' => 'index.php#contact', 'label' => 'Contact'],
];

// Build JSON-LD structured data for rich search results
$jsonLdGraph = [
    [
        '@type' => 'Person',
        '@id' => $siteBaseUrl . '#person',
        'name' => 'Muhammad Zul Fitri bin Mohd Zamri',
        'alternateName' => 'ZulFitri',
        'url' => $siteBaseUrl,
        'image' => $siteBaseUrl . 'asset/profile.jpg',
        'jobTitle' => 'Software Developer & Event Photographer',
        'email' => 'mailto:zul.ilhae@gmail.com',
        'telephone' => '+6018-2560 425',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Bandar Saujana Putra',
            'addressRegion' => 'Selangor',
            'addressCountry' => 'MY',
        ],
        'alumniOf' => [
            [
                '@type' => 'CollegeOrUniversity',
                'name' => 'Universiti Teknikal Malaysia Melaka (UTeM)',
            ],
            [
                '@type' => 'EducationalOrganization',
                'name' => 'Politeknik Sultan Mizan Zainal Abidin (PSMZA)',
            ],
        ],
        'memberOf' => [
            [
                '@type' => 'Organization',
                'name' => 'Persatuan Kebangsaan Pelajar Islam Malaysia (PKPIM)',
            ],
        ],
        'knowsAbout' => [
            'Software Development',
            '.NET',
            'Blazor',
            'Laravel',
            'Python',
            'OpenCV',
            'Ultralytics',
            'Event Photography',
            'Documentary Photography',
        ],
        'sameAs' => [
            'https://www.linkedin.com/in/mhdzulfitri',
            'https://github.com/mhdzulfitriii',
        ],
    ],
    [
        '@type' => 'WebSite',
        '@id' => $siteBaseUrl . '#website',
        'url' => $siteBaseUrl,
        'name' => $siteName,
        'description' => $pageDescription,
        'publisher' => ['@id' => $siteBaseUrl . '#person'],
        'inLanguage' => 'en-MY',
    ],
    [
        '@type' => $activePage === 'home' ? 'ProfilePage' : 'CollectionPage',
        '@id' => $canonicalUrl . '#webpage',
        'url' => $canonicalUrl,
        'name' => $pageTitle,
        'description' => $pageDescription,
        'isPartOf' => ['@id' => $siteBaseUrl . '#website'],
        'about' => ['@id' => $siteBaseUrl . '#person'],
        'primaryImageOfPage' => [
            '@type' => 'ImageObject',
            'url' => $ogImageUrl,
            'width' => 1200,
            'height' => 630,
        ],
        'inLanguage' => 'en-MY',
    ],
];

if ($activePage !== 'home') {
    $pageLabel = ucfirst($activePage);
    $jsonLdGraph[] = [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => $siteBaseUrl,
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $pageLabel,
                'item' => $canonicalUrl,
            ],
        ],
    ];
}

$jsonLdPayload = json_encode(
    ['@context' => 'https://schema.org', '@graph' => $jsonLdGraph],
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth motion-reduce:scroll-auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="keywords" content="<?= e($pageKeywords) ?>">
    <meta name="author" content="Muhammad Zul Fitri bin Mohd Zamri">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#f6f4ef">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">

    <!-- Icons -->
    <link rel="icon" type="image/svg+xml" href="asset/favicon.svg">
    <link rel="apple-touch-icon" sizes="180x180" href="asset/apple-touch-icon.png">

    <!-- Open Graph / WhatsApp / Facebook / LinkedIn -->
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:locale" content="en_MY">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:image" content="<?= e($ogImageUrl) ?>">
    <meta property="og:image:secure_url" content="<?= e($ogImageUrl) ?>">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= e($ogImageAlt) ?>">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?= e($canonicalUrl) ?>">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImageUrl) ?>">
    <meta name="twitter:image:alt" content="<?= e($ogImageAlt) ?>">

    <!-- Curated Editorial Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&family=IBM+Plex+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400..500&display=swap" rel="stylesheet">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json"><?= $jsonLdPayload ?></script>

    <!-- Enable progressive skeleton lazy-loading & saved theme before first paint -->
    <script>
        (function () {
            document.documentElement.classList.add('js-lazy');
            try {
                const saved = localStorage.getItem('portfolio-theme');
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                const isDark = saved === 'dark' || (saved === null && prefersDark);
                document.documentElement.classList.toggle('dark', isDark);
                document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
            } catch (e) {}
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @custom-variant dark (&:where(.dark, .dark *));

        @theme {
            --font-serif: "Newsreader", Georgia, "Times New Roman", serif;
            --font-sans: "DM Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --font-mono: "IBM Plex Mono", ui-monospace, SFMono-Regular, Menlo, monospace;

            --color-paper: #f6f4ef;
            --color-paper-raised: #fdfcf9;
            --color-paper-band: #ede9df;
            --color-ink: #161614;
            --color-ink-soft: #4a4842;
            --color-ink-muted: #68655d;
            --color-rule: #dad5c8;
            --color-rust: #b53d20;
            --color-rust-dark: #8f2d15;
            --color-rust-tint: #f5e6e1;

            --color-obsidian: #121210;
            --color-obsidian-raised: #1a1916;
            --color-obsidian-band: #161512;
            --color-chalk: #f2efe9;
            --color-chalk-soft: #b8b3a8;
            --color-chalk-muted: #938e83;
            --color-rule-dark: #2c2a25;
            --color-coral: #e46c4e;
            --color-coral-light: #ef856a;
        }
    </style>

    <style>
        :root {
            --bg-canvas: #f6f4ef;
            --bg-surface: #fdfcf9;
            --bg-band: #ede9df;
            --ink-primary: #161614;
            --ink-secondary: #4a4842;
            --ink-muted: #68655d;
            --border-rule: #dad5c8;
            --accent: #b53d20;
            --accent-hover: #8f2d15;
        }

        .dark {
            --bg-canvas: #121210;
            --bg-surface: #1a1916;
            --bg-band: #161512;
            --ink-primary: #f2efe9;
            --ink-secondary: #b8b3a8;
            --ink-muted: #938e83;
            --border-rule: #2c2a25;
            --accent: #e46c4e;
            --accent-hover: #ef856a;
        }

        @keyframes skeleton-shimmer {
            0% {
                background-position: 200% 0;
            }
            100% {
                background-position: -200% 0;
            }
        }

        .skeleton-block {
            background-color: #e6e1d6;
            background-image: linear-gradient(90deg, #e6e1d6 0%, #f1ede4 45%, #e6e1d6 90%);
            background-size: 200% 100%;
            animation: skeleton-shimmer 1.55s ease-in-out infinite;
        }

        .dark .skeleton-block,
        .skeleton-block-dark {
            background-color: #21201c;
            background-image: linear-gradient(90deg, #21201c 0%, #2d2b26 45%, #21201c 90%);
            background-size: 200% 100%;
            animation: skeleton-shimmer 1.55s ease-in-out infinite;
        }

        /* Progressive enhancement: hide skeletons when JS is unavailable */
        html:not(.js-lazy) [data-lazy-skeleton],
        html:not(.js-lazy) .lazy-media-skeleton {
            display: none;
        }

        /* Card-level lazy reveal with zero layout shift */
        .js-lazy [data-lazy-card] {
            position: relative;
        }

        .js-lazy [data-lazy-card]:not([data-lazy-loaded="true"]) > [data-lazy-content] {
            opacity: 0;
            pointer-events: none;
        }

        .js-lazy [data-lazy-card][data-lazy-loaded="true"] > [data-lazy-content] {
            opacity: 1;
            transition: opacity 360ms ease-out;
        }

        .js-lazy [data-lazy-card] > [data-lazy-skeleton] {
            position: absolute;
            inset: 0;
            z-index: 20;
            pointer-events: none;
            opacity: 1;
            transition: opacity 300ms ease-out, visibility 300ms ease-out;
        }

        .js-lazy [data-lazy-card][data-lazy-loaded="true"] > [data-lazy-skeleton] {
            opacity: 0;
            visibility: hidden;
        }

        /* Individual image shimmer + quiet fade-in + subtle plate boundary */
        .lazy-media-wrap {
            position: relative;
            overflow: hidden;
            background-color: #ebe7dc;
        }

        .lazy-media-wrap::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 5;
            box-shadow: inset 0 0 0 1px rgba(22, 22, 20, 0.09);
            border-radius: inherit;
        }

        .dark .lazy-media-wrap {
            background-color: #161512;
        }

        .dark .lazy-media-wrap::after {
            box-shadow: inset 0 0 0 1px rgba(242, 239, 233, 0.08);
        }

        .lazy-media-skeleton {
            position: absolute;
            inset: 0;
            z-index: 10;
            pointer-events: none;
            opacity: 1;
            transition: opacity 280ms ease-out, visibility 280ms ease-out;
        }

        .lazy-media-wrap[data-img-loaded="true"] > .lazy-media-skeleton {
            opacity: 0;
            visibility: hidden;
        }

        .js-lazy img[data-lazy-img]:not([data-img-ready="true"]) {
            opacity: 0;
        }

        .js-lazy img[data-lazy-img][data-img-ready="true"] {
            opacity: 1;
            transition: opacity 340ms ease-out;
        }

        @media (prefers-reduced-motion: reduce) {
            .skeleton-block,
            .skeleton-block-dark {
                animation: none;
                background-image: none;
            }

            .js-lazy [data-lazy-card] > [data-lazy-content],
            .js-lazy [data-lazy-card] > [data-lazy-skeleton],
            .lazy-media-skeleton,
            .js-lazy img[data-lazy-img] {
                transition: none !important;
            }
        }

        @media print {
            [data-lazy-skeleton],
            .lazy-media-skeleton {
                display: none !important;
            }

            [data-lazy-content],
            img[data-lazy-img] {
                opacity: 1 !important;
                visibility: visible !important;
            }
        }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased transition-colors duration-200 selection:bg-rust-tint selection:text-ink dark:bg-obsidian dark:text-chalk dark:selection:bg-coral/25 dark:selection:text-chalk motion-reduce:transition-none">
    <!-- Accessible Skip Navigation Link -->
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:border focus:border-ink focus:bg-ink focus:px-4 focus:py-2 focus:font-mono focus:text-xs focus:uppercase focus:tracking-wider focus:text-paper focus:outline-2 focus:outline-offset-2 focus:outline-rust dark:focus:border-chalk dark:focus:bg-chalk dark:focus:text-obsidian dark:focus:outline-coral">
        Skip to main content
    </a>

    <header class="sticky top-0 z-50 w-full border-b border-rule bg-paper/95 backdrop-blur-sm transition-colors duration-200 dark:border-rule-dark dark:bg-obsidian/95 motion-reduce:transition-none print:hidden">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-4 sm:px-6 lg:px-8">
            <!-- Editorial Wordmark -->
            <a
                href="index.php"
                class="group inline-flex items-baseline gap-1 font-serif text-xl font-medium tracking-tight text-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:text-chalk dark:focus-visible:outline-coral">
                <span>Zul Fitri</span>
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-rust transition-transform duration-200 motion-safe:group-hover:scale-125 dark:bg-coral" aria-hidden="true"></span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden items-center gap-6 md:flex" aria-label="Main Navigation">
                <?php foreach ($navItems as $nav): ?>
                    <?php $isCurrent = ($activePage === $nav['id']); ?>
                    <a
                        href="<?= e($nav['href']) ?>"
                        <?= $isCurrent ? 'aria-current="page"' : '' ?>
                        class="relative py-1 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:focus-visible:outline-coral <?= $isCurrent ? 'font-semibold text-ink after:absolute after:right-0 after:bottom-0 after:left-0 after:h-[1.5px] after:bg-rust dark:text-chalk dark:after:bg-coral' : 'font-normal text-ink-soft hover:text-ink dark:text-chalk-soft dark:hover:text-chalk' ?>">
                        <?= e($nav['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- Desktop Utility Controls -->
            <div class="hidden items-center gap-4 md:flex">
                <?php if ($hasResumePdf): ?>
                    <a
                        href="asset/resume.pdf"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1 font-mono text-xs font-medium uppercase tracking-wider text-ink-soft underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:text-chalk-soft dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                        <span>CV / PDF</span>
                        <span aria-hidden="true">&nearr;</span>
                        <span class="sr-only">(opens PDF in a new tab)</span>
                    </a>
                <?php else: ?>
                    <button
                        type="button"
                        data-print-cv
                        class="cursor-pointer font-mono text-xs font-medium uppercase tracking-wider text-ink-soft underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:text-chalk-soft dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                        Print CV
                    </button>
                <?php endif; ?>

                <button
                    type="button"
                    data-theme-toggle
                    aria-pressed="false"
                    aria-label="Switch to night mode"
                    title="Toggle darkroom mode"
                    class="inline-flex h-9 cursor-pointer items-center gap-1.5 border border-rule bg-paper-raised px-2.5 font-mono text-[11px] uppercase tracking-wider text-ink-soft transition-colors hover:border-ink hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:bg-obsidian-raised dark:text-chalk-soft dark:hover:border-chalk dark:hover:text-chalk dark:focus-visible:outline-coral">
                    <svg data-theme-icon-moon class="h-3.5 w-3.5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                    <svg data-theme-icon-sun class="hidden h-3.5 w-3.5 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                    </svg>
                    <span class="dark:hidden">Dark</span>
                    <span class="hidden dark:inline">Light</span>
                </button>
            </div>

            <!-- Mobile Theme Toggle & Menu Button -->
            <div class="flex items-center gap-2 md:hidden">
                <button
                    type="button"
                    data-theme-toggle
                    aria-pressed="false"
                    aria-label="Switch to night mode"
                    title="Toggle darkroom mode"
                    class="inline-flex h-11 w-11 cursor-pointer items-center justify-center border border-rule bg-paper-raised text-ink-soft transition-colors hover:border-ink hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:bg-obsidian-raised dark:text-chalk-soft dark:hover:border-chalk dark:hover:text-chalk dark:focus-visible:outline-coral">
                    <svg data-theme-icon-moon class="h-4.5 w-4.5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                    </svg>
                    <svg data-theme-icon-sun class="hidden h-4.5 w-4.5 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                    </svg>
                </button>
                <button
                    id="mobile-menu-btn"
                    type="button"
                    class="inline-flex h-11 w-11 cursor-pointer items-center justify-center border border-rule bg-paper-raised text-ink transition-colors hover:border-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:bg-obsidian-raised dark:text-chalk dark:hover:border-chalk dark:focus-visible:outline-coral"
                    aria-controls="mobile-menu"
                    aria-expanded="false">
                    <span class="sr-only">Toggle main navigation menu</span>
                    <svg id="icon-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5h16.5M3.75 16.5h16.5" />
                    </svg>
                    <svg id="icon-close" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
        <span id="theme-status" class="sr-only" aria-live="polite"></span>

        <!-- Mobile Navigation Sheet -->
        <div id="mobile-menu" class="hidden border-t border-rule bg-paper dark:border-rule-dark dark:bg-obsidian md:hidden">
            <nav aria-label="Mobile Navigation" class="divide-y divide-rule px-5 py-2 dark:divide-rule-dark">
                <?php foreach ($navItems as $idx => $nav): ?>
                    <?php $isCurrent = ($activePage === $nav['id']); ?>
                    <a
                        href="<?= e($nav['href']) ?>"
                        data-mobile-nav-link
                        <?= $isCurrent ? 'aria-current="page"' : '' ?>
                        class="flex items-center justify-between py-3.5 text-base transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:focus-visible:outline-coral <?= $isCurrent ? 'font-semibold text-rust dark:text-coral' : 'text-ink hover:text-rust dark:text-chalk dark:hover:text-coral' ?>">
                        <span><?= e($nav['label']) ?></span>
                        <span class="font-mono text-xs text-ink-muted dark:text-chalk-muted"><?= e(str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                    </a>
                <?php endforeach; ?>
                <div class="flex items-center gap-3 py-4">
                    <?php if ($hasResumePdf): ?>
                        <a
                            href="asset/resume.pdf"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex-1 border border-ink bg-ink px-4 py-2.5 text-center font-mono text-xs font-medium uppercase tracking-wider text-paper transition-colors hover:bg-rust hover:border-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-chalk dark:bg-chalk dark:text-obsidian dark:hover:border-coral dark:hover:bg-coral dark:focus-visible:outline-coral">
                            Resume PDF &nearr;
                        </a>
                    <?php else: ?>
                        <button
                            type="button"
                            data-print-cv
                            class="flex-1 cursor-pointer border border-ink bg-ink px-4 py-2.5 text-center font-mono text-xs font-medium uppercase tracking-wider text-paper transition-colors hover:bg-rust hover:border-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-chalk dark:bg-chalk dark:text-obsidian dark:hover:border-coral dark:hover:bg-coral dark:focus-visible:outline-coral">
                            Print Page
                        </button>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
