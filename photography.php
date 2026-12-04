<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

$activePage = 'photography';
$pageTitle = 'Photography — Muhammad Zul Fitri';
$pageDescription = 'Event, regional ASEAN, international outreach, and VIP documentary photography showcase by Muhammad Zul Fitri bin Mohd Zamri.';

$photos = query_items(load_dataset('photography'), [
    'sort_by' => 'date',
    'direction' => 'desc',
]);
$photoCategories = extract_categories($photos);
$spotlight = !empty($photos) ? $photos[0] : null;

include __DIR__ . '/header.php';
?>

<main id="main-content">
    <!-- Page Masthead -->
    <section aria-labelledby="photography-page-heading" class="border-b border-rule py-12 dark:border-rule-dark sm:py-16">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">
                <ol class="flex items-center gap-2">
                    <li><a href="index.php" class="transition-colors hover:text-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:hover:text-coral dark:focus-visible:outline-coral">Overview</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-ink dark:text-chalk" aria-current="page">Photography</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-8">
                    <h1 id="photography-page-heading" class="font-serif text-4xl font-medium tracking-tight text-ink dark:text-chalk sm:text-5xl">
                        Event &amp; Documentary Photography
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-ink-soft dark:text-chalk-soft">
                        Candid and formal protocol coverage spanning national conventions, ASEAN youth dialogues, international outreach in Jakarta, and institutional forums. Select any frame to inspect in darkroom view.
                    </p>
                </div>
                <div class="font-mono text-xs uppercase tracking-wider text-ink-muted dark:text-chalk-muted lg:col-span-4 lg:text-right">
                    Contact Sheet &middot; <?= e(count($photos)) ?> Series
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Series Spread -->
    <?php if ($spotlight !== null): ?>
        <?php
        $spotTitle = (string) ($spotlight['title'] ?? '');
        $spotCover = resolve_cover_image($spotlight, $spotTitle);
        $spotGallery = resolve_item_gallery($spotlight, $spotTitle);
        $spotMeta = implode(' · ', array_filter([
            $spotlight['category'] ?? '',
            $spotlight['location'] ?? '',
            format_date_label(isset($spotlight['date']) ? (string) $spotlight['date'] : null),
        ]));
        ?>
        <section aria-labelledby="spotlight-heading" class="border-b border-rule bg-paper-band/55 py-14 dark:border-rule-dark dark:bg-obsidian-band sm:py-16">
            <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
                <div data-lazy-card>
                    <?= render_card_skeleton('spotlight') ?>
                    <div data-lazy-content class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-12">
                        <div class="lg:col-span-7">
                            <?php if ($spotCover !== null): ?>
                                <button
                                    type="button"
                                    data-gallery-trigger
                                    data-gallery="<?= e(json_encode($spotGallery, JSON_UNESCAPED_SLASHES)) ?>"
                                    data-gallery-index="0"
                                    data-gallery-title="<?= e($spotTitle) ?>"
                                    data-gallery-meta="<?= e($spotMeta) ?>"
                                    class="lazy-media-wrap group relative block aspect-[16/10] w-full cursor-pointer border border-rule bg-paper-band text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:bg-obsidian-band dark:focus-visible:outline-coral">
                                    <?= render_media_skeleton() ?>
                                    <img
                                        src="<?= e($spotCover['src']) ?>"
                                        alt="<?= e($spotCover['alt']) ?>"
                                        data-lazy-img
                                        decoding="async"
                                        fetchpriority="high"
                                        class="h-full w-full object-cover transition-transform duration-500 motion-safe:group-hover:scale-[1.03]">
                                    <span class="absolute right-3 bottom-3 bg-ink/85 px-3 py-1 font-mono text-[10px] uppercase tracking-wider text-paper backdrop-blur-xs">
                                        Open Series (<?= e(count($spotGallery)) ?>)
                                    </span>
                                </button>
                            <?php endif; ?>
                        </div>
                        <div class="flex flex-col lg:col-span-5">
                            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-rust dark:text-coral">
                                Featured Series
                            </p>
                            <h2 id="spotlight-heading" class="mt-3 font-serif text-3xl leading-snug font-medium tracking-tight text-ink dark:text-chalk">
                                <?= e($spotTitle) ?>
                            </h2>
                            <p class="mt-4 text-sm leading-6 text-ink-soft dark:text-chalk-soft">
                                <?= e($spotlight['caption'] ?? '') ?>
                            </p>
                            <p class="mt-6 border-t border-rule pt-4 font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:border-rule-dark dark:text-chalk-muted">
                                <?= e($spotMeta) ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Contact Sheet Archive -->
    <section aria-label="All photography assignments" class="py-14 sm:py-18">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <?php if (!empty($photos)): ?>
                <div class="mb-10 flex flex-col gap-5 border-b border-rule pb-5 dark:border-rule-dark sm:flex-row sm:items-end sm:justify-between print:hidden">
                    <div class="flex flex-wrap items-center gap-6" role="group" aria-label="Filter photography by category" data-filter-group="photography">
                        <button
                            type="button"
                            data-filter-value="all"
                            aria-pressed="true"
                            class="cursor-pointer border-b-2 border-rust pb-2 font-mono text-xs font-semibold uppercase tracking-wider text-ink transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:border-coral dark:text-chalk dark:focus-visible:outline-coral">
                            All (<?= e(count($photos)) ?>)
                        </button>
                        <?php foreach ($photoCategories as $cat): ?>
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
                        <label for="photography-search" class="sr-only">Search photography events</label>
                        <input
                            id="photography-search"
                            type="search"
                            data-filter-search="photography"
                            placeholder="Search events or places..."
                            class="w-full border-b border-rule bg-transparent px-1 py-2 font-mono text-xs text-ink placeholder:text-ink-muted focus:border-ink focus:outline-none dark:border-rule-dark dark:text-chalk dark:placeholder:text-chalk-muted dark:focus:border-chalk">
                    </div>
                </div>
                <p class="sr-only" aria-live="polite" data-filter-status="photography"></p>

                <div class="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($photos as $index => $photo): ?>
                        <?php
                        $seriesNum = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                        $title = (string) ($photo['title'] ?? '');
                        $cover = resolve_cover_image($photo, $title);
                        $gallery = resolve_item_gallery($photo, $title);
                        $metaString = implode(' · ', array_filter([
                            $photo['location'] ?? '',
                            format_date_label(isset($photo['date']) ? (string) $photo['date'] : null),
                        ]));
                        $searchBlob = implode(' ', [
                            $title,
                            (string) ($photo['caption'] ?? ''),
                            (string) ($photo['category'] ?? ''),
                            (string) ($photo['location'] ?? ''),
                        ]);
                        ?>
                        <article
                            data-lazy-card
                            data-filter-item="photography"
                            data-category="<?= e($photo['category'] ?? '') ?>"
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
                                        data-gallery-title="<?= e($title) ?>"
                                        data-gallery-meta="<?= e($metaString) ?>"
                                        class="lazy-media-wrap relative aspect-[4/3] w-full cursor-pointer border border-rule bg-paper-band text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:bg-obsidian-band dark:focus-visible:outline-coral">
                                        <?= render_media_skeleton() ?>
                                        <img
                                            src="<?= e($cover['src']) ?>"
                                            alt="<?= e($cover['alt']) ?>"
                                            data-lazy-img
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-500 motion-safe:group-hover:scale-[1.03]">
                                        <span class="absolute right-2.5 bottom-2.5 bg-ink/85 px-2.5 py-1 font-mono text-[10px] uppercase tracking-wider text-paper backdrop-blur-xs">
                                            <?= count($gallery) > 1 ? e(count($gallery)) . ' frames' : 'Inspect' ?>
                                        </span>
                                        <span class="sr-only">Open photo showcase for <?= e($title) ?></span>
                                    </button>

                                    <?php if (count($gallery) > 1): ?>
                                        <div class="mt-2 flex gap-1.5 overflow-x-auto pb-1">
                                            <?php foreach ($gallery as $idx => $slide): ?>
                                                <button
                                                    type="button"
                                                    data-gallery-trigger
                                                    data-gallery="<?= e(json_encode($gallery, JSON_UNESCAPED_SLASHES)) ?>"
                                                    data-gallery-index="<?= e($idx) ?>"
                                                    data-gallery-title="<?= e($title) ?>"
                                                    data-gallery-meta="<?= e($metaString) ?>"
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
                                        <span><?= e($seriesNum) ?> &middot; <?= e($photo['category'] ?? 'Event') ?></span>
                                        <span><?= e(format_date_label(isset($photo['date']) ? (string) $photo['date'] : null)) ?></span>
                                    </div>

                                    <h2 class="mt-2 font-serif text-xl leading-snug font-medium text-ink dark:text-chalk">
                                        <?= e($title) ?>
                                    </h2>
                                    <?php if (!empty($photo['caption'])): ?>
                                        <p class="mt-2 flex-1 text-sm leading-6 text-ink-soft dark:text-chalk-soft">
                                            <?= e($photo['caption']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <?php if ($metaString !== ''): ?>
                                        <p class="mt-4 border-t border-rule pt-3 font-mono text-[11px] text-ink-muted dark:border-rule-dark dark:text-chalk-muted">
                                            <?= e($metaString) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div data-filter-empty="photography" class="hidden border border-dashed border-rule p-10 text-center dark:border-rule-dark">
                    <p class="text-sm font-medium text-ink dark:text-chalk">No photography events match your current filter.</p>
                    <p class="mt-1 font-mono text-xs text-ink-muted dark:text-chalk-muted">Clear the search field or switch back to All.</p>
                </div>
            <?php else: ?>
                <div class="border border-dashed border-rule p-12 text-center dark:border-rule-dark">
                    <p class="text-sm font-medium text-ink dark:text-chalk">No photography items added yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>
