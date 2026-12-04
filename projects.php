<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

$activePage = 'projects';
$pageTitle = 'Projects — Muhammad Zul Fitri';
$pageDescription = 'Software engineering and computer vision projects built by Muhammad Zul Fitri using .NET, Blazor, Laravel, Python, OpenCV, and Ultralytics.';

$projects = query_items(load_dataset('project'), [
    'sort_by' => 'order',
    'direction' => 'asc',
]);
$projectCategories = extract_categories($projects);

include __DIR__ . '/header.php';
?>

<main id="main-content">
    <!-- Page Masthead -->
    <section aria-labelledby="projects-page-heading" class="border-b border-rule py-12 dark:border-rule-dark sm:py-16">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">
                <ol class="flex items-center gap-2">
                    <li><a href="index.php" class="transition-colors hover:text-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:hover:text-coral dark:focus-visible:outline-coral">Overview</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-ink dark:text-chalk" aria-current="page">Projects</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-8">
                    <h1 id="projects-page-heading" class="font-serif text-4xl font-medium tracking-tight text-ink dark:text-chalk sm:text-5xl">
                        Projects &amp; Systems
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-ink-soft dark:text-chalk-soft">
                        Customer-facing enterprise systems, full-stack smart mobility platforms, and computer vision pipelines. Select any plate to inspect it in full frame.
                    </p>
                </div>
                <div class="font-mono text-xs uppercase tracking-wider text-ink-muted dark:text-chalk-muted lg:col-span-4 lg:text-right">
                    <?= e(count($projects)) ?> catalogued <?= count($projects) === 1 ? 'system' : 'systems' ?>
                </div>
            </div>

            <!-- Filter Tabs & Search -->
            <?php if (!empty($projects)): ?>
                <div class="mt-10 flex flex-col gap-5 border-t border-rule pt-5 dark:border-rule-dark sm:flex-row sm:items-end sm:justify-between print:hidden">
                    <div class="flex flex-wrap items-center gap-6" role="group" aria-label="Filter projects by category" data-filter-group="projects">
                        <button
                            type="button"
                            data-filter-value="all"
                            aria-pressed="true"
                            class="cursor-pointer border-b-2 border-rust pb-2 font-mono text-xs font-semibold uppercase tracking-wider text-ink transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:border-coral dark:text-chalk dark:focus-visible:outline-coral">
                            All (<?= e(count($projects)) ?>)
                        </button>
                        <?php foreach ($projectCategories as $cat): ?>
                            <button
                                type="button"
                                data-filter-value="<?= e($cat) ?>"
                                aria-pressed="false"
                                class="cursor-pointer border-b-2 border-transparent pb-2 font-mono text-xs font-normal uppercase tracking-wider text-ink-muted transition-colors hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:text-chalk-muted dark:hover:text-chalk dark:focus-visible:outline-coral">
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
                            placeholder="Filter by stack or title..."
                            class="w-full border-b border-rule bg-transparent px-1 py-2 font-mono text-xs text-ink placeholder:text-ink-muted focus:border-ink focus:outline-none dark:border-rule-dark dark:text-chalk dark:placeholder:text-chalk-muted dark:focus:border-chalk">
                    </div>
                </div>
                <p class="sr-only" aria-live="polite" data-filter-status="projects"></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Exhibition Grid -->
    <section aria-label="Project list" class="py-14 sm:py-18">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <?php if (empty($projects)): ?>
                <div class="border border-dashed border-rule p-12 text-center dark:border-rule-dark">
                    <p class="text-sm font-medium text-ink dark:text-chalk">No projects added yet.</p>
                    <p class="mt-1 font-mono text-xs text-ink-muted dark:text-chalk-muted">Add entries to data/project.json.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 gap-x-10 gap-y-14 lg:grid-cols-2">
                    <?php foreach ($projects as $index => $project): ?>
                        <?php
                        $plateNum = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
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
                            class="group flex flex-col border-t border-rule pt-6 dark:border-rule-dark">
                            <?= render_card_skeleton('card', 'aspect-video', count($gallery) > 1) ?>
                            <div data-lazy-content class="flex flex-1 flex-col">
                                <div class="mb-3 flex items-baseline justify-between gap-3 font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">
                                    <span><?= e($plateNum) ?> &mdash; <?= e($project['category'] ?? 'Project') ?></span>
                                    <span><?= e($project['year'] ?? '') ?></span>
                                </div>

                                <?php if ($cover !== null): ?>
                                    <button
                                        type="button"
                                        data-gallery-trigger
                                        data-gallery="<?= e(json_encode($gallery, JSON_UNESCAPED_SLASHES)) ?>"
                                        data-gallery-index="0"
                                        data-gallery-title="<?= e($title) ?>"
                                        data-gallery-meta="<?= e($meta) ?>"
                                        data-gallery-url="<?= e($primaryWebsiteUrl ?? '') ?>"
                                        class="lazy-media-wrap relative aspect-video w-full cursor-pointer border border-rule bg-paper-band text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:bg-obsidian-band dark:focus-visible:outline-coral">
                                        <?= render_media_skeleton() ?>
                                        <img
                                            src="<?= e($cover['src']) ?>"
                                            alt="<?= e($cover['alt']) ?>"
                                            data-lazy-img
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-500 motion-safe:group-hover:scale-[1.03]">
                                        <span class="absolute right-2.5 bottom-2.5 bg-ink/85 px-2.5 py-1 font-mono text-[10px] uppercase tracking-wider text-paper backdrop-blur-xs">
                                            <?= count($gallery) > 1 ? e(count($gallery)) . ' plates' : 'Inspect' ?>
                                        </span>
                                    </button>

                                    <?php if (count($gallery) > 1): ?>
                                        <div class="mt-2 flex gap-2 overflow-x-auto pb-1">
                                            <?php foreach ($gallery as $idx => $slide): ?>
                                                <button
                                                    type="button"
                                                    data-gallery-trigger
                                                    data-gallery="<?= e(json_encode($gallery, JSON_UNESCAPED_SLASHES)) ?>"
                                                    data-gallery-index="<?= e($idx) ?>"
                                                    data-gallery-title="<?= e($title) ?>"
                                                    data-gallery-meta="<?= e($meta) ?>"
                                                    data-gallery-url="<?= e($primaryWebsiteUrl ?? '') ?>"
                                                    class="lazy-media-wrap h-11 w-16 shrink-0 cursor-pointer border border-rule transition-colors hover:border-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:hover:border-coral dark:focus-visible:outline-coral">
                                                    <?= render_media_skeleton() ?>
                                                    <img src="<?= e($slide['src']) ?>" alt="<?= e($slide['alt']) ?>" data-lazy-img loading="lazy" decoding="async" class="h-full w-full object-cover">
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <div class="mt-5 flex flex-1 flex-col">
                                    <h2 class="font-serif text-2xl leading-snug font-medium text-ink dark:text-chalk">
                                        <?= e($title) ?>
                                    </h2>
                                    <?php if (!empty($project['role'])): ?>
                                        <p class="mt-1 font-mono text-xs text-rust dark:text-coral"><?= e($project['role']) ?></p>
                                    <?php endif; ?>

                                    <p class="mt-3 text-sm leading-6 text-ink-soft dark:text-chalk-soft">
                                        <?= e($project['description'] ?? ($project['tagline'] ?? '')) ?>
                                    </p>

                                    <?php if (!empty($highlights)): ?>
                                        <ul class="mt-4 space-y-1.5 text-sm leading-6 text-ink-soft dark:text-chalk-soft">
                                            <?php foreach ($highlights as $point): ?>
                                                <li class="flex items-start gap-2.5">
                                                    <span class="mt-0.5 font-mono text-xs text-rust dark:text-coral" aria-hidden="true">&mdash;</span>
                                                    <span><?= e($point) ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>

                                    <div class="mt-auto pt-5">
                                        <?php if (!empty($tags)): ?>
                                            <p class="font-mono text-[11px] leading-5 text-ink-muted dark:text-chalk-muted" aria-label="Technologies used">
                                                <?= e(implode(' · ', $tags)) ?>
                                            </p>
                                        <?php endif; ?>

                                        <?php if ($primaryWebsiteUrl || $repoUrl || $caseUrl): ?>
                                            <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-rule pt-4 dark:border-rule-dark">
                                                <?php if ($primaryWebsiteUrl): ?>
                                                    <a
                                                        href="<?= e($primaryWebsiteUrl) ?>"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex min-h-10 items-center gap-1.5 border border-ink bg-ink px-4 py-2 font-mono text-xs font-medium uppercase tracking-wider text-paper transition-colors hover:border-rust hover:bg-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-chalk dark:bg-chalk dark:text-obsidian dark:hover:border-coral dark:hover:bg-coral dark:hover:text-chalk dark:focus-visible:outline-coral">
                                                        <span><?= $websiteUrl !== null ? 'Visit Website' : 'Live Demo' ?></span>
                                                        <span aria-hidden="true">&nearr;</span>
                                                        <span class="sr-only">for <?= e($title) ?> (opens in a new tab)</span>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($showSeparateLiveUrl): ?>
                                                    <a
                                                        href="<?= e($liveUrl) ?>"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex min-h-10 items-center gap-1 font-mono text-xs font-medium uppercase tracking-wider text-ink underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:text-chalk dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                                                        <span>Live Demo</span>
                                                        <span aria-hidden="true">&nearr;</span>
                                                        <span class="sr-only">for <?= e($title) ?> (opens in a new tab)</span>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($repoUrl): ?>
                                                    <a
                                                        href="<?= e($repoUrl) ?>"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex min-h-10 items-center gap-1 font-mono text-xs font-medium uppercase tracking-wider text-ink underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:text-chalk dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                                                        <span>Source Code</span>
                                                        <span aria-hidden="true">&nearr;</span>
                                                        <span class="sr-only">for <?= e($title) ?> (opens in a new tab)</span>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($caseUrl): ?>
                                                    <a
                                                        href="<?= e($caseUrl) ?>"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex min-h-10 items-center gap-1 font-mono text-xs font-medium uppercase tracking-wider text-ink underline decoration-rule underline-offset-4 transition-colors hover:text-rust hover:decoration-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:text-chalk dark:decoration-rule-dark dark:hover:text-coral dark:hover:decoration-coral dark:focus-visible:outline-coral">
                                                        <span>Case Study</span>
                                                        <span aria-hidden="true">&nearr;</span>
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

                <div data-filter-empty="projects" class="hidden border border-dashed border-rule p-10 text-center dark:border-rule-dark">
                    <p class="text-sm font-medium text-ink dark:text-chalk">No projects match your current filter.</p>
                    <p class="mt-1 font-mono text-xs text-ink-muted dark:text-chalk-muted">Clear the search field or switch back to All.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>
