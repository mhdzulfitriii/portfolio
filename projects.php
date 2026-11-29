<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

$activePage = 'projects';
$pageTitle = 'Projects Showcase — Muhammad Zul Fitri';
$pageDescription = 'Software engineering and computer vision projects built by Muhammad Zul Fitri using .NET, Blazor, Laravel, Python, OpenCV, and Ultralytics.';

$projects = query_items(load_dataset('project'), [
    'sort_by' => 'order',
    'direction' => 'asc',
]);
$projectCategories = extract_categories($projects);

include __DIR__ . '/header.php';
?>

<main id="main-content">
    <!-- Page Header -->
    <section aria-labelledby="projects-page-heading" class="border-b border-slate-200/80 bg-slate-50 py-12 dark:border-slate-800/80 dark:bg-slate-900/60 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-medium text-slate-500 dark:text-slate-400">
                <ol class="flex items-center gap-2">
                    <li><a href="index.php" class="hover:text-indigo-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:hover:text-indigo-400 dark:focus-visible:outline-indigo-400">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-slate-900 dark:text-slate-100" aria-current="page">Projects</li>
                </ol>
            </nav>

            <div class="max-w-3xl">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Engineering Portfolio</p>
                <h1 id="projects-page-heading" class="mt-2 text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                    Projects &amp; Technical Showcase
                </h1>
                <p class="mt-3 text-base leading-relaxed text-slate-600 dark:text-slate-300">
                    Customer-facing enterprise systems, full-stack smart mobility platforms, and computer vision applications. Click any showcase image to inspect it in full view.
                </p>
            </div>

            <!-- Filter & Search Controls -->
            <?php if (!empty($projects)): ?>
                <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between print:hidden">
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter projects by category" data-filter-group="projects">
                        <button
                            type="button"
                            data-filter-value="all"
                            aria-pressed="true"
                            class="cursor-pointer rounded-full border border-indigo-600 bg-indigo-600 px-3.5 py-1.5 text-xs font-medium text-white transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:border-indigo-500 dark:bg-indigo-500 dark:focus-visible:outline-indigo-400">
                            All (<?= e(count($projects)) ?>)
                        </button>
                        <?php foreach ($projectCategories as $cat): ?>
                            <button
                                type="button"
                                data-filter-value="<?= e($cat) ?>"
                                aria-pressed="false"
                                class="cursor-pointer rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-medium text-slate-700 transition-colors hover:border-indigo-300 hover:text-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-indigo-400/60 dark:hover:text-indigo-300 dark:focus-visible:outline-indigo-400">
                                <?= e($cat) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="w-full sm:w-64">
                        <label for="projects-search" class="sr-only">Search projects</label>
                        <input
                            id="projects-search"
                            type="search"
                            data-filter-search="projects"
                            placeholder="Search technologies or titles..."
                            class="w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-2 focus:outline-offset-0 focus:outline-indigo-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-indigo-400 dark:focus:outline-indigo-400">
                    </div>
                </div>
                <p class="sr-only" aria-live="polite" data-filter-status="projects"></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Projects Showcase Grid -->
    <section aria-label="Project list" class="bg-white py-14 dark:bg-slate-950 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <?php if (empty($projects)): ?>
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/60 p-12 text-center dark:border-slate-700 dark:bg-slate-900/60">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-200">No projects added yet.</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Add entries to <code class="rounded bg-slate-200/70 px-1.5 py-0.5 text-xs text-slate-800 dark:bg-slate-800 dark:text-slate-200">data/project.json</code>.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <?php foreach ($projects as $project): ?>
                        <?php
                        $title = (string) ($project['title'] ?? 'Untitled Project');
                        $cover = resolve_cover_image($project, $title);
                        $gallery = resolve_item_gallery($project, $title);
                        $tags = is_array($project['tags'] ?? null) ? $project['tags'] : [];
                        $highlights = is_array($project['highlights'] ?? null) ? $project['highlights'] : [];
                        $websiteUrl = safe_url(isset($project['website_url']) ? (string) $project['website_url'] : null);
                        $liveUrl = safe_url(isset($project['live_url']) ? (string) $project['live_url'] : null);
                        $repoUrl = safe_url(isset($project['repo_url']) ? (string) $project['repo_url'] : null);
                        $caseUrl = safe_url(isset($project['case_study_url']) ? (string) $project['case_study_url'] : null);
                        $primaryWebsiteUrl = $websiteUrl ?? $liveUrl;
                        $showSeparateLiveUrl = $liveUrl !== null && $websiteUrl !== null && $liveUrl !== $websiteUrl;
                        $meta = implode(' · ', array_filter([$project['category'] ?? '', $project['role'] ?? '', $project['year'] ?? '']));
                        $searchBlob = implode(' ', array_merge([$title, (string) ($project['description'] ?? ''), (string) ($project['category'] ?? '')], $tags));
                        ?>
                        <article
                            data-lazy-card
                            data-filter-item="projects"
                            data-category="<?= e($project['category'] ?? '') ?>"
                            data-search="<?= e($searchBlob) ?>"
                            class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-md shadow-slate-900/10 ring-1 ring-slate-900/5 transition-all hover:shadow-xl hover:shadow-slate-900/15 dark:border-slate-800 dark:bg-slate-900 dark:shadow-lg dark:shadow-black/40 dark:ring-white/10 dark:hover:shadow-xl dark:hover:shadow-black/50">
                            <?= render_card_skeleton('card', 'aspect-video', count($gallery) > 1) ?>
                            <div data-lazy-content class="flex flex-1 flex-col">
                                <?php if ($cover !== null): ?>
                                    <button
                                        type="button"
                                        data-gallery-trigger
                                        data-gallery="<?= e(json_encode($gallery, JSON_UNESCAPED_SLASHES)) ?>"
                                        data-gallery-index="0"
                                        data-gallery-title="<?= e($title) ?>"
                                        data-gallery-meta="<?= e($meta) ?>"
                                        data-gallery-url="<?= e($primaryWebsiteUrl ?? '') ?>"
                                        class="lazy-media-wrap relative aspect-video w-full cursor-pointer overflow-hidden border-b border-slate-200/80 bg-slate-100 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:border-slate-800 dark:bg-slate-950 dark:focus-visible:outline-indigo-400">
                                        <?= render_media_skeleton() ?>
                                        <img
                                            src="<?= e($cover['src']) ?>"
                                            alt="<?= e($cover['alt']) ?>"
                                            data-lazy-img
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-300 motion-safe:group-hover:scale-105">
                                        <span class="absolute right-3 bottom-3 inline-flex items-center gap-1.5 rounded-full bg-slate-900/75 px-3 py-1 text-xs font-medium text-white backdrop-blur-xs">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6" />
                                            </svg>
                                            <span><?= count($gallery) > 1 ? e(count($gallery)) . ' Images' : 'View Showcase' ?></span>
                                        </span>
                                    </button>

                                    <?php if (count($gallery) > 1): ?>
                                        <div class="flex gap-2 overflow-x-auto border-b border-slate-100 bg-slate-50 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-950/60">
                                            <?php foreach ($gallery as $idx => $slide): ?>
                                                <button
                                                    type="button"
                                                    data-gallery-trigger
                                                    data-gallery="<?= e(json_encode($gallery, JSON_UNESCAPED_SLASHES)) ?>"
                                                    data-gallery-index="<?= e($idx) ?>"
                                                    data-gallery-title="<?= e($title) ?>"
                                                    data-gallery-meta="<?= e($meta) ?>"
                                                    data-gallery-url="<?= e($primaryWebsiteUrl ?? '') ?>"
                                                    class="lazy-media-wrap h-12 w-18 shrink-0 cursor-pointer overflow-hidden rounded-lg border border-slate-200 bg-white transition-all hover:border-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:border-slate-700 dark:bg-slate-900 dark:hover:border-indigo-400 dark:focus-visible:outline-indigo-400">
                                                    <?= render_media_skeleton('rounded-lg') ?>
                                                    <img src="<?= e($slide['src']) ?>" alt="<?= e($slide['alt']) ?>" data-lazy-img loading="lazy" decoding="async" class="h-full w-full object-cover">
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <div class="flex flex-1 flex-col p-6">
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 font-semibold text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                                            <?= e($project['category'] ?? 'Project') ?>
                                        </span>
                                        <span class="font-medium text-slate-500 dark:text-slate-400"><?= e($project['year'] ?? '') ?></span>
                                    </div>

                                    <h2 class="mt-3 text-xl font-semibold text-slate-900 dark:text-white"><?= e($title) ?></h2>
                                    <?php if (!empty($project['role'])): ?>
                                        <p class="mt-1 text-xs font-medium text-slate-500 dark:text-slate-400"><?= e($project['role']) ?></p>
                                    <?php endif; ?>

                                    <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">
                                        <?= e($project['description'] ?? ($project['tagline'] ?? '')) ?>
                                    </p>

                                    <?php if (!empty($highlights)): ?>
                                        <ul class="mt-4 space-y-1.5 text-sm leading-6 text-slate-600 dark:text-slate-300">
                                            <?php foreach ($highlights as $point): ?>
                                                <li class="flex items-start gap-2">
                                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-600 dark:bg-indigo-400" aria-hidden="true"></span>
                                                    <span><?= e($point) ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>

                                    <div class="mt-auto pt-5">
                                        <?php if (!empty($tags)): ?>
                                            <ul class="flex flex-wrap gap-1.5" aria-label="Technologies used">
                                                <?php foreach ($tags as $tag): ?>
                                                    <li class="rounded-md bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300"><?= e($tag) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>

                                        <?php if ($primaryWebsiteUrl || $repoUrl || $caseUrl): ?>
                                            <div class="mt-4 flex flex-wrap items-center gap-2.5 border-t border-slate-100 pt-4 dark:border-slate-800">
                                                <?php if ($primaryWebsiteUrl): ?>
                                                    <a
                                                        href="<?= e($primaryWebsiteUrl) ?>"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex min-h-10 items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition-colors hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:bg-indigo-500 dark:hover:bg-indigo-400 dark:focus-visible:outline-indigo-400">
                                                        <span><?= $websiteUrl !== null ? 'Visit Website' : 'Live Demo' ?></span>
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                                        </svg>
                                                        <span class="sr-only">for <?= e($title) ?> (opens in a new tab)</span>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($showSeparateLiveUrl): ?>
                                                    <a
                                                        href="<?= e($liveUrl) ?>"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex min-h-10 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition-colors hover:border-indigo-300 hover:bg-slate-50 hover:text-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-indigo-400/60 dark:hover:bg-slate-700 dark:hover:text-indigo-300 dark:focus-visible:outline-indigo-400">
                                                        <span>Live Demo</span>
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                                        </svg>
                                                        <span class="sr-only">for <?= e($title) ?> (opens in a new tab)</span>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($repoUrl): ?>
                                                    <a
                                                        href="<?= e($repoUrl) ?>"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex min-h-10 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition-colors hover:border-indigo-300 hover:bg-slate-50 hover:text-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-indigo-400/60 dark:hover:bg-slate-700 dark:hover:text-indigo-300 dark:focus-visible:outline-indigo-400">
                                                        <span>Source Code</span>
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                                        </svg>
                                                        <span class="sr-only">for <?= e($title) ?> (opens in a new tab)</span>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($caseUrl): ?>
                                                    <a
                                                        href="<?= e($caseUrl) ?>"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex min-h-10 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition-colors hover:border-indigo-300 hover:bg-slate-50 hover:text-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-indigo-400/60 dark:hover:bg-slate-700 dark:hover:text-indigo-300 dark:focus-visible:outline-indigo-400">
                                                        <span>Case Study</span>
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                                        </svg>
                                                        <span class="sr-only">for <?= e($title) ?> (opens in a new tab)</span>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div data-filter-empty="projects" class="hidden rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center dark:border-slate-700 dark:bg-slate-900">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-200">No projects match your current filter.</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Try clearing the search box or switching back to All categories.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>
