<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

$activePage = 'education';
$pageTitle = 'Education & Honors — Muhammad Zul Fitri';
$pageDescription = 'Academic qualifications, scholarship recognition, and polytechnic excellence awards earned by Muhammad Zul Fitri bin Mohd Zamri.';

$educationList = query_items(load_dataset('education'), [
    'sort_by' => 'start_date',
    'direction' => 'desc',
]);

// Flatten academic achievements across qualifications for the dedicated honors ledger
$allHonors = [];
foreach ($educationList as $edu) {
    if (!empty($edu['achievements']) && is_array($edu['achievements'])) {
        foreach ($edu['achievements'] as $award) {
            $allHonors[] = [
                'title' => (string) $award,
                'institution' => (string) ($edu['institution'] ?? ''),
            ];
        }
    }
}

include __DIR__ . '/header.php';
?>

<main id="main-content">
    <!-- Page Masthead -->
    <section aria-labelledby="education-page-heading" class="border-b border-rule py-12 dark:border-rule-dark sm:py-16">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">
                <ol class="flex items-center gap-2">
                    <li><a href="index.php" class="transition-colors hover:text-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:hover:text-coral dark:focus-visible:outline-coral">Overview</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-ink dark:text-chalk" aria-current="page">Education</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-8">
                    <h1 id="education-page-heading" class="font-serif text-4xl font-medium tracking-tight text-ink dark:text-chalk sm:text-5xl">
                        Education &amp; Academic Honors
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-ink-soft dark:text-chalk-soft">
                        Bachelor of Computer Science (Software Development) at UTeM following a Diploma in Digital Technology at PSMZA (CGPA 3.62) and institutional excellence awards.
                    </p>
                </div>
                <div class="font-mono text-xs uppercase tracking-wider text-ink-muted dark:text-chalk-muted lg:col-span-4 lg:text-right">
                    <?= e(count($educationList)) ?> <?= count($educationList) === 1 ? 'Qualification' : 'Qualifications' ?> &middot; <?= e(count($allHonors)) ?> Honors
                </div>
            </div>
        </div>
    </section>

    <!-- Qualifications Grid -->
    <section aria-label="Qualifications" class="py-14 sm:py-18">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <?php if (empty($educationList)): ?>
                <div class="border border-dashed border-rule p-12 text-center dark:border-rule-dark">
                    <p class="text-sm font-medium text-ink dark:text-chalk">No education entries added yet.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-2">
                    <?php foreach ($educationList as $index => $edu): ?>
                        <?php
                        $plateNum = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                        $degree = (string) ($edu['degree'] ?? '');
                        $institution = (string) ($edu['institution'] ?? '');
                        $dateRange = format_date_range(
                            isset($edu['start_date']) ? (string) $edu['start_date'] : null,
                            isset($edu['end_date']) ? (string) $edu['end_date'] : null,
                            (bool) ($edu['is_current'] ?? false)
                        );
                        $cover = resolve_cover_image($edu, $degree);
                        $gallery = resolve_item_gallery($edu, $degree);
                        $achievements = is_array($edu['achievements'] ?? null) ? $edu['achievements'] : [];
                        $coursework = is_array($edu['coursework'] ?? null) ? $edu['coursework'] : [];
                        $meta = implode(' · ', array_filter([$institution, $dateRange]));
                        ?>
                        <article data-lazy-card class="group flex flex-col border-t border-rule pt-6 dark:border-rule-dark">
                            <?= render_card_skeleton('card', 'aspect-video', count($gallery) > 1) ?>
                            <div data-lazy-content class="flex flex-1 flex-col">
                                <div class="mb-3 flex flex-wrap items-baseline justify-between gap-2 font-mono text-[11px] uppercase tracking-wider">
                                    <span class="text-ink-muted dark:text-chalk-muted"><?= e($plateNum) ?> &mdash; <?= e($dateRange) ?></span>
                                    <?php if (!empty($edu['grade'])): ?>
                                        <span class="border border-ink px-2 py-0.5 font-medium text-ink dark:border-chalk dark:text-chalk"><?= e($edu['grade']) ?></span>
                                    <?php elseif (!empty($edu['is_current'])): ?>
                                        <span class="text-rust dark:text-coral">In Progress</span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($cover !== null): ?>
                                    <button
                                        type="button"
                                        data-gallery-trigger
                                        data-gallery="<?= e(json_encode($gallery, JSON_UNESCAPED_SLASHES)) ?>"
                                        data-gallery-index="0"
                                        data-gallery-title="<?= e($degree) ?>"
                                        data-gallery-meta="<?= e($meta) ?>"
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
                                                    data-gallery-title="<?= e($degree) ?>"
                                                    data-gallery-meta="<?= e($meta) ?>"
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
                                        <?= e($degree) ?>
                                    </h2>
                                    <p class="mt-1.5 text-sm font-medium text-rust dark:text-coral"><?= e($institution) ?></p>
                                    <?php if (!empty($edu['location'])): ?>
                                        <p class="mt-0.5 font-mono text-[11px] text-ink-muted dark:text-chalk-muted"><?= e($edu['location']) ?></p>
                                    <?php endif; ?>

                                    <?php if (!empty($achievements)): ?>
                                        <div class="mt-6 border-t border-rule pt-4 dark:border-rule-dark">
                                            <p class="font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">Honors &amp; Scholarships</p>
                                            <ul class="mt-3 space-y-2 text-sm leading-6 text-ink-soft dark:text-chalk-soft">
                                                <?php foreach ($achievements as $award): ?>
                                                    <li class="flex items-start gap-2.5">
                                                        <span class="mt-0.5 font-mono text-xs text-rust dark:text-coral" aria-hidden="true">&mdash;</span>
                                                        <span><?= e($award) ?></span>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($coursework)): ?>
                                        <div class="mt-5 border-t border-rule pt-4 dark:border-rule-dark">
                                            <p class="font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">Coursework</p>
                                            <p class="mt-2 font-mono text-xs leading-6 text-ink-soft dark:text-chalk-soft">
                                                <?= e(implode(' · ', $coursework)) ?>
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Honors & Scholarships Ledger -->
    <?php if (!empty($allHonors)): ?>
        <section aria-labelledby="honors-heading" class="border-t border-rule bg-paper-band/55 py-16 dark:border-rule-dark dark:bg-obsidian-band sm:py-20">
            <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-4">
                        <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-rust dark:text-coral">Distinctions</p>
                        <h2 id="honors-heading" class="mt-1.5 font-serif text-3xl font-medium tracking-tight text-ink dark:text-chalk">
                            Scholarships &amp; Awards
                        </h2>
                    </div>

                    <ol class="divide-y divide-rule border-y border-rule dark:divide-rule-dark dark:border-rule-dark lg:col-span-8">
                        <?php foreach ($allHonors as $idx => $honor): ?>
                            <li class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-12 sm:items-baseline sm:gap-4">
                                <span class="font-mono text-xs text-rust dark:text-coral sm:col-span-1">
                                    <?= e(str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT)) ?>
                                </span>
                                <h3 class="text-sm font-medium text-ink dark:text-chalk sm:col-span-7">
                                    <?= e($honor['title']) ?>
                                </h3>
                                <p class="font-mono text-[11px] text-ink-muted dark:text-chalk-muted sm:col-span-4 sm:text-right">
                                    <?= e($honor['institution']) ?>
                                </p>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/footer.php'; ?>
