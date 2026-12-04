<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

$activePage = 'volunteer';
$pageTitle = 'Volunteer & Organizations — Muhammad Zul Fitri';
$pageDescription = 'Volunteer programmes, community contributions, and NGO / Persatuan leadership roles held by Muhammad Zul Fitri bin Mohd Zamri.';

$organizations = query_items(load_dataset('organization'), [
    'sort_by' => 'start_date',
    'direction' => 'desc',
]);

$programs = query_items(load_dataset('volunteer'), [
    'sort_by' => 'program_date',
    'direction' => 'desc',
]);
$programCategories = extract_categories($programs);

include __DIR__ . '/header.php';
?>

<main id="main-content">
    <!-- Page Masthead -->
    <section aria-labelledby="volunteer-page-heading" class="border-b border-rule py-12 dark:border-rule-dark sm:py-16">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">
                <ol class="flex items-center gap-2">
                    <li><a href="index.php" class="transition-colors hover:text-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:hover:text-coral dark:focus-visible:outline-coral">Overview</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-ink dark:text-chalk" aria-current="page">Volunteer &amp; NGO</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-8">
                    <h1 id="volunteer-page-heading" class="font-serif text-4xl font-medium tracking-tight text-ink dark:text-chalk sm:text-5xl">
                        Volunteer &amp; Civil Society
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-ink-soft dark:text-chalk-soft">
                        Secretariat leadership, media stewardship, and volunteer documentation across Malaysian student movements, NGOs, and ASEAN outreach programmes.
                    </p>
                </div>
                <div class="font-mono text-xs uppercase tracking-wider text-ink-muted dark:text-chalk-muted lg:col-span-4 lg:text-right">
                    <?= e(count($organizations)) ?> Organizations &middot; <?= e(count($programs)) ?> Programmes
                </div>
            </div>
        </div>
    </section>

    <!-- Organizations Joined (NGO / Persatuan) -->
    <section id="organizations" aria-labelledby="organizations-heading" class="scroll-mt-20 border-b border-rule py-14 dark:border-rule-dark sm:py-18">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="border-b border-rule pb-6 dark:border-rule-dark">
                <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-rust dark:text-coral">NGO &amp; Persatuan</p>
                <h2 id="organizations-heading" class="mt-1.5 font-serif text-3xl font-medium tracking-tight text-ink dark:text-chalk">
                    Organizations &amp; Leadership
                </h2>
            </div>

            <?php if (empty($organizations)): ?>
                <div class="mt-8 border border-dashed border-rule p-10 text-center dark:border-rule-dark">
                    <p class="text-sm font-medium text-ink dark:text-chalk">No organizations added yet.</p>
                    <p class="mt-1 font-mono text-xs text-ink-muted dark:text-chalk-muted">Add records to data/organization.json.</p>
                </div>
            <?php else: ?>
                <div class="divide-y divide-rule dark:divide-rule-dark">
                    <?php foreach ($organizations as $index => $org): ?>
                        <?php
                        $rowNum = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                        $orgName = (string) ($org['organization'] ?? '');
                        $position = (string) ($org['position'] ?? '');
                        $period = format_date_range(
                            isset($org['start_date']) ? (string) $org['start_date'] : null,
                            isset($org['end_date']) ? (string) $org['end_date'] : null,
                            (bool) ($org['is_current'] ?? false)
                        );
                        $cover = resolve_cover_image($org, $orgName);
                        $gallery = resolve_item_gallery($org, $orgName);
                        $meta = implode(' · ', array_filter([$position, $period, $org['place'] ?? '']));
                        ?>
                        <article data-lazy-card class="py-10 first:pt-8 last:pb-2">
                            <?= render_card_skeleton('horizontal', 'aspect-[16/10]', count($gallery) > 1) ?>
                            <div data-lazy-content class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-12">
                                <!-- Visual Plate -->
                                <div class="lg:col-span-5">
                                    <?php if ($cover !== null): ?>
                                        <button
                                            type="button"
                                            data-gallery-trigger
                                            data-gallery="<?= e(json_encode($gallery, JSON_UNESCAPED_SLASHES)) ?>"
                                            data-gallery-index="0"
                                            data-gallery-title="<?= e($orgName) ?>"
                                            data-gallery-meta="<?= e($meta) ?>"
                                            class="lazy-media-wrap group relative block aspect-[16/10] w-full cursor-pointer border border-rule bg-paper-band text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:bg-obsidian-band dark:focus-visible:outline-coral">
                                            <?= render_media_skeleton() ?>
                                            <img
                                                src="<?= e($cover['src']) ?>"
                                                alt="<?= e($cover['alt']) ?>"
                                                data-lazy-img
                                                loading="lazy"
                                                decoding="async"
                                                class="h-full w-full object-cover transition-transform duration-500 motion-safe:group-hover:scale-[1.03]">
                                            <span class="absolute right-2.5 bottom-2.5 bg-ink/85 px-2.5 py-1 font-mono text-[10px] uppercase tracking-wider text-paper backdrop-blur-xs">
                                                <?= count($gallery) > 1 ? e(count($gallery)) . ' photos' : 'Inspect' ?>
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
                                                        data-gallery-title="<?= e($orgName) ?>"
                                                        data-gallery-meta="<?= e($meta) ?>"
                                                        class="lazy-media-wrap h-11 w-16 shrink-0 cursor-pointer border border-rule transition-colors hover:border-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:hover:border-coral dark:focus-visible:outline-coral">
                                                        <?= render_media_skeleton() ?>
                                                        <img src="<?= e($slide['src']) ?>" alt="<?= e($slide['alt']) ?>" data-lazy-img loading="lazy" decoding="async" class="h-full w-full object-cover">
                                                    </button>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>

                                <!-- Organization Details -->
                                <div class="flex flex-col lg:col-span-7">
                                    <div class="flex flex-wrap items-baseline justify-between gap-2 font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">
                                        <span><?= e($rowNum) ?> &middot; <?= e($org['type'] ?? 'NGO / Persatuan') ?></span>
                                        <span class="text-ink dark:text-chalk"><?= e($period) ?><?php if (!empty($org['place'])): ?> &middot; <?= e($org['place']) ?><?php endif; ?></span>
                                    </div>

                                    <h3 class="mt-3 font-serif text-2xl font-medium tracking-tight text-ink dark:text-chalk sm:text-3xl">
                                        <?= e($orgName) ?>
                                    </h3>

                                    <p class="mt-1.5 font-mono text-xs font-medium uppercase tracking-wider text-rust dark:text-coral">
                                        <?= e($position) ?>
                                    </p>

                                    <?php if (!empty($org['summary'])): ?>
                                        <p class="mt-4 text-sm leading-6 text-ink-soft dark:text-chalk-soft sm:text-base sm:leading-7">
                                            <?= e($org['summary']) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Volunteer Programmes Archive -->
    <section id="programs" aria-labelledby="programs-heading" class="scroll-mt-20 bg-paper-band/55 py-14 dark:bg-obsidian-band sm:py-18">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-5 border-b border-rule pb-6 dark:border-rule-dark md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted dark:text-chalk-muted">Field Contributions</p>
                    <h2 id="programs-heading" class="mt-1.5 font-serif text-3xl font-medium tracking-tight text-ink dark:text-chalk">
                        Volunteer Programmes
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-ink-soft dark:text-chalk-soft">
                        Programme name, role, date, venue, and documentation archive for each contribution.
                    </p>
                </div>

                <?php if (!empty($programs)): ?>
                    <div class="w-full sm:w-64 print:hidden">
                        <label for="volunteer-search" class="sr-only">Search volunteer programmes</label>
                        <input
                            id="volunteer-search"
                            type="search"
                            data-filter-search="volunteer"
                            placeholder="Search programme or place..."
                            class="w-full border-b border-rule bg-transparent px-1 py-2 font-mono text-xs text-ink placeholder:text-ink-muted focus:border-ink focus:outline-none dark:border-rule-dark dark:text-chalk dark:placeholder:text-chalk-muted dark:focus:border-chalk">
                    </div>
                <?php endif; ?>
            </div>

            <?php if (count($programCategories) > 1): ?>
                <div class="mt-5 flex flex-wrap items-center gap-6 print:hidden" role="group" aria-label="Filter volunteer programmes by category" data-filter-group="volunteer">
                    <button
                        type="button"
                        data-filter-value="all"
                        aria-pressed="true"
                        class="cursor-pointer border-b-2 border-rust pb-2 font-mono text-xs font-semibold uppercase tracking-wider text-ink transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:border-coral dark:text-chalk dark:focus-visible:outline-coral">
                        All (<?= e(count($programs)) ?>)
                    </button>
                    <?php foreach ($programCategories as $cat): ?>
                        <button
                            type="button"
                            data-filter-value="<?= e($cat) ?>"
                            aria-pressed="false"
                            class="cursor-pointer border-b-2 border-transparent pb-2 font-mono text-xs font-normal uppercase tracking-wider text-ink-muted transition-colors hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:text-chalk-muted dark:hover:text-chalk dark:focus-visible:outline-coral">
                            <?= e($cat) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <p class="sr-only" aria-live="polite" data-filter-status="volunteer"></p>
            <?php endif; ?>

            <?php if (empty($programs)): ?>
                <div class="mt-8 border border-dashed border-rule p-12 text-center dark:border-rule-dark">
                    <p class="text-sm font-medium text-ink dark:text-chalk">No volunteer programmes added yet.</p>
                    <p class="mt-1 font-mono text-xs text-ink-muted dark:text-chalk-muted">Add records to data/volunteer.json.</p>
                </div>
            <?php else: ?>
                <div class="mt-10 grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($programs as $index => $prog): ?>
                        <?php
                        $progNum = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                        $progName = (string) ($prog['program_name'] ?? '');
                        $position = (string) ($prog['position'] ?? '');
                        $progDate = format_date_label(isset($prog['program_date']) ? (string) $prog['program_date'] : null);
                        $place = (string) ($prog['place'] ?? '');
                        $cover = resolve_cover_image($prog, $progName);
                        $gallery = resolve_item_gallery($prog, $progName);
                        $highlights = is_array($prog['highlights'] ?? null) ? $prog['highlights'] : [];
                        $meta = implode(' · ', array_filter([$position, $progDate, $place]));
                        $searchBlob = implode(' ', [$progName, $position, $progDate, $place, (string) ($prog['organizer'] ?? ''), (string) ($prog['category'] ?? '')]);
                        ?>
                        <article
                            data-lazy-card
                            data-filter-item="volunteer"
                            data-category="<?= e($prog['category'] ?? '') ?>"
                            data-search="<?= e($searchBlob) ?>"
                            class="group flex flex-col">
                            <?= render_card_skeleton('card', 'aspect-[4/3]', count($gallery) > 1) ?>
                            <div data-lazy-content class="flex flex-1 flex-col">
                                <?php if ($cover !== null): ?>
                                    <button
                                        type="button"
                                        data-gallery-trigger
                                        data-gallery="<?= e(json_encode($gallery, JSON_UNESCAPED_SLASHES)) ?>"
                                        data-gallery-index="0"
                                        data-gallery-title="<?= e($progName) ?>"
                                        data-gallery-meta="<?= e($meta) ?>"
                                        class="lazy-media-wrap relative aspect-[4/3] w-full cursor-pointer border border-rule bg-paper-raised text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:bg-obsidian-raised dark:focus-visible:outline-coral">
                                        <?= render_media_skeleton() ?>
                                        <img
                                            src="<?= e($cover['src']) ?>"
                                            alt="<?= e($cover['alt']) ?>"
                                            data-lazy-img
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-500 motion-safe:group-hover:scale-[1.03]">
                                        <span class="absolute right-2.5 bottom-2.5 bg-ink/85 px-2.5 py-1 font-mono text-[10px] uppercase tracking-wider text-paper backdrop-blur-xs">
                                            <?= count($gallery) > 1 ? e(count($gallery)) . ' photos' : 'Inspect' ?>
                                        </span>
                                        <span class="sr-only">Open image showcase for <?= e($progName) ?></span>
                                    </button>

                                    <?php if (count($gallery) > 1): ?>
                                        <div class="mt-2 flex gap-1.5 overflow-x-auto pb-1">
                                            <?php foreach ($gallery as $idx => $slide): ?>
                                                <button
                                                    type="button"
                                                    data-gallery-trigger
                                                    data-gallery="<?= e(json_encode($gallery, JSON_UNESCAPED_SLASHES)) ?>"
                                                    data-gallery-index="<?= e($idx) ?>"
                                                    data-gallery-title="<?= e($progName) ?>"
                                                    data-gallery-meta="<?= e($meta) ?>"
                                                    class="lazy-media-wrap h-10 w-14 shrink-0 cursor-pointer border border-rule transition-colors hover:border-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:hover:border-coral dark:focus-visible:outline-coral">
                                                    <?= render_media_skeleton() ?>
                                                    <img src="<?= e($slide['src']) ?>" alt="<?= e($slide['alt']) ?>" data-lazy-img loading="lazy" decoding="async" class="h-full w-full object-cover">
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <div class="mt-4 flex flex-1 flex-col">
                                    <div class="flex items-center justify-between gap-2 font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">
                                        <span><?= e($progNum) ?> &middot; <?= e($prog['category'] ?? 'Volunteer') ?></span>
                                        <span><?= e($progDate) ?></span>
                                    </div>

                                    <h3 class="mt-2 font-serif text-xl leading-snug font-medium text-ink dark:text-chalk">
                                        <?= e($progName) ?>
                                    </h3>

                                    <!-- Hairline Metadata Ledger -->
                                    <dl class="mt-3 divide-y divide-rule border-y border-rule text-xs dark:divide-rule-dark dark:border-rule-dark">
                                        <div class="flex items-baseline justify-between gap-3 py-1.5">
                                            <dt class="font-mono text-[10px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">Role</dt>
                                            <dd class="font-medium text-rust dark:text-coral"><?= e($position) ?></dd>
                                        </div>
                                        <div class="flex items-baseline justify-between gap-3 py-1.5">
                                            <dt class="font-mono text-[10px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">Venue</dt>
                                            <dd class="text-right text-ink dark:text-chalk"><?= e($place) ?></dd>
                                        </div>
                                    </dl>

                                    <?php if (!empty($prog['summary'])): ?>
                                        <p class="mt-3 text-sm leading-6 text-ink-soft dark:text-chalk-soft">
                                            <?= e($prog['summary']) ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($highlights)): ?>
                                        <ul class="mt-3 space-y-1.5 border-t border-rule pt-3 text-xs leading-5 text-ink-soft dark:border-rule-dark dark:text-chalk-soft">
                                            <?php foreach ($highlights as $point): ?>
                                                <li class="flex items-start gap-2">
                                                    <span class="font-mono text-[11px] text-rust dark:text-coral" aria-hidden="true">&mdash;</span>
                                                    <span><?= e($point) ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div data-filter-empty="volunteer" class="mt-8 hidden border border-dashed border-rule p-10 text-center dark:border-rule-dark">
                    <p class="text-sm font-medium text-ink dark:text-chalk">No volunteer programmes match your current filter.</p>
                    <p class="mt-1 font-mono text-xs text-ink-muted dark:text-chalk-muted">Clear the search field or switch back to All.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>
