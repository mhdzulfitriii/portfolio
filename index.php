<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

$activePage = 'home';
$pageTitle = 'Muhammad Zul Fitri — Software Developer & Event Photographer';
$pageDescription = 'Personal portfolio of Muhammad Zul Fitri bin Mohd Zamri — Software Development student at UTeM, former Junior Software Developer at HeiTech Padu Berhad, and Event Photographer.';

$projects = query_items(load_dataset('project'), ['sort_by' => 'order', 'direction' => 'asc']);
$experiences = query_items(load_dataset('experience'), ['sort_by' => 'start_date', 'direction' => 'desc']);
$educationList = query_items(load_dataset('education'), ['sort_by' => 'start_date', 'direction' => 'desc']);
$photos = query_items(load_dataset('photography'), ['sort_by' => 'date', 'direction' => 'desc']);
$volunteerPrograms = query_items(load_dataset('volunteer'), ['sort_by' => 'program_date', 'direction' => 'desc']);
$organizations = query_items(load_dataset('organization'), ['sort_by' => 'start_date', 'direction' => 'desc']);

$featuredProjects = query_items($projects, ['featured' => true, 'limit' => 3]);
if (empty($featuredProjects)) {
    $featuredProjects = array_slice($projects, 0, 3);
}

$profileImage = null;
foreach (['asset/profile.webp', 'asset/profile.jpg', 'asset/profile.jpeg', 'asset/profile.png'] as $candidate) {
    if (local_asset_exists($candidate)) {
        $profileImage = $candidate;
        break;
    }
}

$hasResumePdf = local_asset_exists('asset/resume.pdf');

$contact = [
    'name' => 'Muhammad Zul Fitri bin Mohd Zamri',
    'location' => 'Bandar Saujana Putra, Selangor',
    'phone_display' => '+6018-2560 425',
    'phone_href' => 'tel:+60182560425',
    'email' => 'zul.ilhae@gmail.com',
    'linkedin_handle' => 'mhdzulfitri',
    'linkedin_url' => 'https://www.linkedin.com/in/mhdzulfitri',
];

$directoryEntries = [
    [
        'num' => '01',
        'title' => 'Projects',
        'href' => 'projects.php',
        'count' => count($projects) . ' systems',
        'description' => 'Enterprise .NET & Blazor web platforms, Laravel systems, and Python OpenCV computer vision.',
        'cover' => !empty($projects) ? resolve_cover_image($projects[0], 'Projects') : null,
    ],
    [
        'num' => '02',
        'title' => 'Experience',
        'href' => 'experience.php',
        'count' => count($experiences) . ' roles',
        'description' => 'Software engineering and internship work at HeiTech Padu Berhad.',
        'cover' => !empty($experiences) ? resolve_cover_image($experiences[0], 'Experience') : null,
    ],
    [
        'num' => '03',
        'title' => 'Education',
        'href' => 'education.php',
        'count' => count($educationList) . ' qualifications',
        'description' => 'B.Sc. Computer Science at UTeM (YBTM KPT – PCP Scholar) and Diploma in IT at PSMZA (CGPA 3.62).',
        'cover' => !empty($educationList) ? resolve_cover_image($educationList[0], 'Education') : null,
    ],
    [
        'num' => '04',
        'title' => 'Photography',
        'href' => 'photography.php',
        'count' => count($photos) . ' series',
        'description' => 'Event, national convention, ASEAN youth dialogue, and VIP protocol documentation.',
        'cover' => !empty($photos) ? resolve_cover_image($photos[0], 'Photography') : null,
    ],
    [
        'num' => '05',
        'title' => 'Volunteer & NGO',
        'href' => 'volunteer.php',
        'count' => count($volunteerPrograms) . ' programmes · ' . count($organizations) . ' orgs',
        'description' => 'Secretariat & media roles across ABIM, PKPIM, PEPIAS, and regional Malaysian / ASEAN programmes.',
        'cover' => !empty($organizations) ? resolve_cover_image($organizations[0], 'Volunteer') : (!empty($volunteerPrograms) ? resolve_cover_image($volunteerPrograms[0], 'Volunteer') : null),
    ],
];

include __DIR__ . '/header.php';
?>

<main id="main-content">
    <!-- Editorial Hero / Masthead -->
    <section id="about" aria-labelledby="hero-heading" class="scroll-mt-20 py-14 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-7 lg:pt-4">
                    <p class="font-mono text-xs uppercase tracking-[0.14em] text-rust dark:text-coral">
                        Software Developer &amp; Event Photographer &mdash; Malaysia
                    </p>

                    <h1 id="hero-heading" class="mt-6 font-serif text-4xl leading-[1.08] font-medium tracking-[-0.02em] text-ink dark:text-chalk sm:text-6xl">
                        Muhammad Zul Fitri
                        <span class="mt-1.5 block font-normal italic text-ink-soft dark:text-chalk-soft sm:text-5xl">
                            bin Mohd Zamri
                        </span>
                    </h1>

                    <div class="mt-8 max-w-xl space-y-4 border-l-2 border-rule pl-5 text-base leading-7 text-ink-soft dark:border-rule-dark dark:text-chalk-soft sm:text-[17px] sm:leading-8">
                        <p>
                            Bachelor in Computer Science (Software Development) student at Universiti Teknikal Malaysia Melaka (UTeM) with a focus on Web Development, particularly with the Laravel framework and enterprise .NET / Blazor systems.
                        </p>
                        <p>
                            Outside engineering, I document formal institutional gatherings, national youth conventions, and ASEAN leadership forums behind the lens.
                        </p>
                    </div>

                    <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-4">
                        <a
                            href="projects.php"
                            class="inline-flex min-h-11 items-center gap-2 border border-ink bg-ink px-6 py-2.5 font-mono text-xs font-medium uppercase tracking-wider text-paper transition-colors hover:border-rust hover:bg-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:border-chalk dark:bg-chalk dark:text-obsidian dark:hover:border-coral dark:hover:bg-coral dark:hover:text-chalk dark:focus-visible:outline-coral">
                            <span>Selected Projects</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>

                        <?php if ($hasResumePdf): ?>
                            <a
                                href="asset/resume.pdf"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-11 items-center gap-1.5 font-mono text-xs font-medium uppercase tracking-wider text-ink underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:text-chalk dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                                <span>Resume PDF</span>
                                <span aria-hidden="true">&nearr;</span>
                                <span class="sr-only">(opens in a new tab)</span>
                            </a>
                        <?php endif; ?>

                        <a
                            href="<?= e($contact['linkedin_url']) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-11 items-center gap-1.5 font-mono text-xs font-medium uppercase tracking-wider text-ink-soft underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:text-chalk-soft dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                            <span>LinkedIn</span>
                            <span aria-hidden="true">&nearr;</span>
                            <span class="sr-only">(opens in a new tab)</span>
                        </a>
                    </div>

                    <!-- Core Stack Ledger -->
                    <dl class="mt-12 grid grid-cols-2 gap-6 border-t border-rule pt-6 dark:border-rule-dark sm:grid-cols-3">
                        <div>
                            <dt class="font-mono text-[11px] uppercase tracking-widest text-ink-muted dark:text-chalk-muted">Based in</dt>
                            <dd class="mt-1 text-sm font-medium text-ink dark:text-chalk">Selangor &amp; Melaka</dd>
                        </div>
                        <div>
                            <dt class="font-mono text-[11px] uppercase tracking-widest text-ink-muted dark:text-chalk-muted">Primary Stack</dt>
                            <dd class="mt-1 font-mono text-xs leading-5 text-ink dark:text-chalk">Laravel &middot; .NET &middot; Blazor</dd>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <dt class="font-mono text-[11px] uppercase tracking-widest text-ink-muted dark:text-chalk-muted">Vision &amp; Tools</dt>
                            <dd class="mt-1 font-mono text-xs leading-5 text-ink dark:text-chalk">Python &middot; OpenCV &middot; Ultralytics</dd>
                        </div>
                    </dl>
                </div>

                <!-- Framed Portrait Plate -->
                <figure class="lg:col-span-5">
                    <?php if ($profileImage !== null): ?>
                        <div class="lazy-media-wrap aspect-[4/5] w-full border border-rule bg-paper-band dark:border-rule-dark dark:bg-obsidian-band">
                            <?= render_media_skeleton() ?>
                            <img
                                src="<?= e($profileImage) ?>"
                                alt="Portrait of Muhammad Zul Fitri bin Mohd Zamri"
                                data-lazy-img
                                decoding="async"
                                fetchpriority="high"
                                class="h-full w-full object-cover">
                        </div>
                    <?php else: ?>
                        <div
                            class="flex aspect-[4/5] w-full items-center justify-center border border-rule bg-paper-band font-serif text-5xl italic text-ink-muted dark:border-rule-dark dark:bg-obsidian-band dark:text-chalk-muted"
                            aria-hidden="true">
                            ZF
                        </div>
                    <?php endif; ?>
                    <figcaption class="mt-3 flex items-baseline justify-between gap-4 border-b border-rule pb-3 dark:border-rule-dark">
                        <span class="font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">
                            Fig. 01 &mdash; Portrait
                        </span>
                        <span class="text-right font-mono text-[11px] text-ink-soft dark:text-chalk-soft">
                            <?= e($contact['location']) ?>
                        </span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- Portfolio Index (Table of Contents) -->
    <section aria-labelledby="directory-heading" class="border-t border-rule bg-paper-band/55 py-16 dark:border-rule-dark dark:bg-obsidian-band sm:py-20">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted dark:text-chalk-muted">Index</p>
                    <h2 id="directory-heading" class="mt-1.5 font-serif text-3xl font-medium tracking-tight text-ink dark:text-chalk sm:text-4xl">
                        Archive &amp; Chapters
                    </h2>
                </div>
                <p class="max-w-md text-sm leading-6 text-ink-soft dark:text-chalk-soft">
                    Each section opens a dedicated page with full project write-ups, timelines, and multi-image galleries.
                </p>
            </div>

            <ol class="mt-10 divide-y divide-rule border-y border-rule dark:divide-rule-dark dark:border-rule-dark">
                <?php foreach ($directoryEntries as $entry): ?>
                    <li>
                        <a
                            href="<?= e($entry['href']) ?>"
                            class="group grid grid-cols-1 items-center gap-4 py-6 transition-colors hover:bg-paper-raised/70 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-rust dark:hover:bg-obsidian-raised/80 dark:focus-visible:outline-coral sm:grid-cols-12 sm:gap-6 sm:px-3">
                            <span class="font-mono text-xs text-rust dark:text-coral sm:col-span-1">
                                <?= e($entry['num']) ?>
                            </span>

                            <div class="sm:col-span-4 lg:col-span-3">
                                <h3 class="font-serif text-2xl font-medium tracking-tight text-ink transition-colors group-hover:text-rust dark:text-chalk dark:group-hover:text-coral">
                                    <?= e($entry['title']) ?>
                                </h3>
                                <p class="mt-0.5 font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">
                                    <?= e($entry['count']) ?>
                                </p>
                            </div>

                            <p class="text-sm leading-6 text-ink-soft dark:text-chalk-soft sm:col-span-5 lg:col-span-5">
                                <?= e($entry['description']) ?>
                            </p>

                            <div class="flex items-center justify-between gap-4 sm:col-span-2 sm:justify-end lg:col-span-3">
                                <?php if ($entry['cover'] !== null): ?>
                                    <?php $isLogoThumb = str_contains(strtolower($entry['cover']['src']), 'heitech') || str_contains(strtolower($entry['cover']['src']), 'logo'); ?>
                                    <div class="lazy-media-wrap hidden h-14 w-22 shrink-0 border border-rule lg:block dark:border-rule-dark <?= $isLogoThumb ? 'bg-white! dark:bg-white!' : '' ?>">
                                        <?= render_media_skeleton() ?>
                                        <img
                                            src="<?= e($entry['cover']['src']) ?>"
                                            alt=""
                                            aria-hidden="true"
                                            data-lazy-img
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full transition-transform duration-500 motion-safe:group-hover:scale-105 <?= $isLogoThumb ? 'object-contain p-1' : 'object-cover' ?>">
                                    </div>
                                <?php endif; ?>
                                <span class="font-mono text-sm text-ink transition-transform duration-200 motion-safe:group-hover:translate-x-1 group-hover:text-rust dark:text-chalk dark:group-hover:text-coral" aria-hidden="true">
                                    &rarr;
                                </span>
                            </div>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- Selected Projects Strip -->
    <section id="projects" aria-labelledby="featured-heading" class="scroll-mt-20 border-t border-rule py-16 dark:border-rule-dark sm:py-24">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 border-b border-rule pb-6 dark:border-rule-dark sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted dark:text-chalk-muted">Selected Work</p>
                    <h2 id="featured-heading" class="mt-1.5 font-serif text-3xl font-medium tracking-tight text-ink dark:text-chalk sm:text-4xl">
                        Recent Software Systems
                    </h2>
                </div>
                <a
                    href="projects.php"
                    class="inline-flex items-center gap-1.5 font-mono text-xs font-medium uppercase tracking-wider text-ink underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:text-chalk dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                    <span>All <?= e(count($projects)) ?> <?= count($projects) === 1 ? 'project' : 'projects' ?></span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <?php if (empty($featuredProjects)): ?>
                <div class="mt-10 border border-dashed border-rule p-10 text-center dark:border-rule-dark">
                    <p class="text-sm font-medium text-ink dark:text-chalk">No featured projects available yet.</p>
                    <p class="mt-1 font-mono text-xs text-ink-muted dark:text-chalk-muted">Add entries to data/project.json.</p>
                </div>
            <?php else: ?>
                <div class="mt-10 grid grid-cols-1 gap-x-8 gap-y-12 md:grid-cols-3">
                    <?php foreach ($featuredProjects as $index => $project): ?>
                        <?php
                        $plateNum = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                        $title = (string) ($project['title'] ?? 'Untitled Project');
                        $cover = resolve_cover_image($project, $title);
                        $gallery = resolve_item_gallery($project, $title);
                        $tags = is_array($project['tags'] ?? null) ? array_slice($project['tags'], 0, 4) : [];
                        $websiteUrl = safe_url(isset($project['website_url']) ? (string) $project['website_url'] : null);
                        $liveUrl = safe_url(isset($project['live_url']) ? (string) $project['live_url'] : null);
                        $primaryWebsiteUrl = $websiteUrl ?? $liveUrl;
                        $metaString = implode(' · ', array_filter([
                            $project['category'] ?? '',
                            $project['role'] ?? '',
                            $project['year'] ?? '',
                        ]));
                        ?>
                        <article data-lazy-card class="group flex flex-col">
                            <?= render_card_skeleton('card', 'aspect-[16/10]') ?>
                            <div data-lazy-content class="flex flex-1 flex-col">
                                <?php if ($cover !== null): ?>
                                    <button
                                        type="button"
                                        data-gallery-trigger
                                        data-gallery="<?= e(json_encode($gallery, JSON_UNESCAPED_SLASHES)) ?>"
                                        data-gallery-index="0"
                                        data-gallery-title="<?= e($title) ?>"
                                        data-gallery-meta="<?= e($metaString) ?>"
                                        data-gallery-url="<?= e($primaryWebsiteUrl ?? '') ?>"
                                        class="lazy-media-wrap relative aspect-[16/10] w-full cursor-pointer border border-rule bg-paper-band text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:bg-obsidian-band dark:focus-visible:outline-coral">
                                        <?= render_media_skeleton() ?>
                                        <img
                                            src="<?= e($cover['src']) ?>"
                                            alt="<?= e($cover['alt']) ?>"
                                            data-lazy-img
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-500 motion-safe:group-hover:scale-[1.03]">
                                        <span class="sr-only">Preview showcase for <?= e($title) ?></span>
                                    </button>
                                <?php endif; ?>

                                <div class="mt-4 flex items-center justify-between gap-2 font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">
                                    <span><?= e($plateNum) ?> &middot; <?= e($project['category'] ?? 'Project') ?></span>
                                    <span><?= e($project['year'] ?? '') ?></span>
                                </div>

                                <h3 class="mt-2 font-serif text-xl leading-snug font-medium text-ink dark:text-chalk">
                                    <?= e($title) ?>
                                </h3>

                                <?php if (!empty($project['role'])): ?>
                                    <p class="mt-1 text-xs font-medium text-rust dark:text-coral"><?= e($project['role']) ?></p>
                                <?php endif; ?>

                                <p class="mt-2.5 flex-1 text-sm leading-6 text-ink-soft dark:text-chalk-soft">
                                    <?= e($project['description'] ?? ($project['tagline'] ?? '')) ?>
                                </p>

                                <?php if (!empty($tags) || $primaryWebsiteUrl !== null): ?>
                                    <div class="mt-5 space-y-3 border-t border-rule pt-3.5 dark:border-rule-dark">
                                        <?php if (!empty($tags)): ?>
                                            <p class="font-mono text-[11px] leading-5 text-ink-muted dark:text-chalk-muted">
                                                <?= e(implode(' · ', $tags)) ?>
                                            </p>
                                        <?php endif; ?>

                                        <?php if ($primaryWebsiteUrl !== null): ?>
                                            <a
                                                href="<?= e($primaryWebsiteUrl) ?>"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 font-mono text-xs font-medium uppercase tracking-wider text-ink underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:text-chalk dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                                                <span><?= $websiteUrl !== null ? 'Visit Website' : 'Live Demo' ?></span>
                                                <span aria-hidden="true">&nearr;</span>
                                                <span class="sr-only">for <?= e($title) ?> (opens in a new tab)</span>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Contact Colophon -->
    <section id="contact" aria-labelledby="contact-heading" class="scroll-mt-20 border-t-2 border-ink bg-paper-band/55 py-16 dark:border-chalk/80 dark:bg-obsidian-band sm:py-20 lg:py-24">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-6">
                    <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-rust dark:text-coral">Colophon &amp; Contact</p>
                    <h2 id="contact-heading" class="mt-2 font-serif text-3xl font-medium tracking-tight text-ink dark:text-chalk sm:text-5xl">
                        Say hello.
                    </h2>
                    <p class="mt-4 max-w-md text-base leading-7 text-ink-soft dark:text-chalk-soft">
                        Available for software engineering collaborations, web system builds, and formal or institutional event photography across Malaysia and ASEAN.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3 print:hidden">
                        <a
                            href="mailto:<?= e($contact['email']) ?>"
                            class="inline-flex min-h-11 items-center justify-center border border-ink bg-ink px-5 py-2.5 font-mono text-xs font-medium uppercase tracking-wider text-paper transition-colors hover:border-rust hover:bg-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:border-chalk dark:bg-chalk dark:text-obsidian dark:hover:border-coral dark:hover:bg-coral dark:hover:text-chalk dark:focus-visible:outline-coral">
                            Send Email
                        </a>
                        <button
                            id="copy-email-btn"
                            type="button"
                            data-copy-email="<?= e($contact['email']) ?>"
                            class="inline-flex min-h-11 cursor-pointer items-center justify-center border border-rule bg-paper-raised px-5 py-2.5 font-mono text-xs font-medium uppercase tracking-wider text-ink transition-colors hover:border-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:border-rule-dark dark:bg-obsidian-raised dark:text-chalk dark:hover:border-chalk dark:focus-visible:outline-coral">
                            Copy Address
                        </button>
                        <span id="copy-email-status" class="sr-only" aria-live="polite"></span>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <dl class="divide-y divide-rule border-y border-rule dark:divide-rule-dark dark:border-rule-dark">
                        <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3 sm:items-baseline">
                            <dt class="font-mono text-[11px] uppercase tracking-widest text-ink-muted dark:text-chalk-muted">Email</dt>
                            <dd class="text-sm font-medium text-ink dark:text-chalk sm:col-span-2">
                                <a href="mailto:<?= e($contact['email']) ?>" class="break-all underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                                    <?= e($contact['email']) ?>
                                </a>
                            </dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3 sm:items-baseline">
                            <dt class="font-mono text-[11px] uppercase tracking-widest text-ink-muted dark:text-chalk-muted">Phone</dt>
                            <dd class="font-mono text-sm text-ink dark:text-chalk sm:col-span-2">
                                <a href="<?= e($contact['phone_href']) ?>" class="underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                                    <?= e($contact['phone_display']) ?>
                                </a>
                            </dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3 sm:items-baseline">
                            <dt class="font-mono text-[11px] uppercase tracking-widest text-ink-muted dark:text-chalk-muted">LinkedIn</dt>
                            <dd class="text-sm font-medium text-ink dark:text-chalk sm:col-span-2">
                                <a
                                    href="<?= e($contact['linkedin_url']) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                                    linkedin.com/in/<?= e($contact['linkedin_handle']) ?> &nearr;
                                    <span class="sr-only">(opens in a new tab)</span>
                                </a>
                            </dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-3 sm:items-baseline">
                            <dt class="font-mono text-[11px] uppercase tracking-widest text-ink-muted dark:text-chalk-muted">Location</dt>
                            <dd class="text-sm text-ink dark:text-chalk sm:col-span-2">
                                <?= e($contact['location']) ?>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>
