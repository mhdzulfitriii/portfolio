<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

$activePage = 'experience';
$pageTitle = 'Experience — Muhammad Zul Fitri';
$pageDescription = 'Software engineering career at HeiTech Padu Berhad and industry software development experience by Muhammad Zul Fitri bin Mohd Zamri.';

$experiences = query_items(load_dataset('experience'), [
    'sort_by' => 'start_date',
    'direction' => 'desc',
]);
$experienceTypes = extract_field_values($experiences, 'type');

include __DIR__ . '/header.php';
?>

<main id="main-content">
    <!-- Page Masthead -->
    <section aria-labelledby="experience-page-heading" class="border-b border-rule py-12 dark:border-rule-dark sm:py-16">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted">
                <ol class="flex items-center gap-2">
                    <li><a href="index.php" class="transition-colors hover:text-rust focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:hover:text-coral dark:focus-visible:outline-coral">Overview</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-ink dark:text-chalk" aria-current="page">Experience</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-8">
                    <h1 id="experience-page-heading" class="font-serif text-4xl font-medium tracking-tight text-ink dark:text-chalk sm:text-5xl">
                        Work Experience
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-ink-soft dark:text-chalk-soft">
                        Industry software development experience building enterprise .NET, Blazor, Laravel, and computer vision systems at HeiTech Padu Berhad.
                    </p>
                </div>
                <div class="font-mono text-xs uppercase tracking-wider text-ink-muted dark:text-chalk-muted lg:col-span-4 lg:text-right">
                    Curriculum Vitae
                </div>
            </div>

            <?php if (count($experienceTypes) > 1): ?>
                <div class="mt-10 flex flex-wrap items-center gap-6 border-t border-rule pt-5 dark:border-rule-dark print:hidden" role="group" aria-label="Filter experience by type" data-filter-group="experience">
                    <button
                        type="button"
                        data-filter-value="all"
                        aria-pressed="true"
                        class="cursor-pointer border-b-2 border-rust pb-2 font-mono text-xs font-semibold uppercase tracking-wider text-ink transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:border-coral dark:text-chalk dark:focus-visible:outline-coral">
                        All (<?= e(count($experiences)) ?>)
                    </button>
                    <?php foreach ($experienceTypes as $type): ?>
                        <button
                            type="button"
                            data-filter-value="<?= e($type) ?>"
                            aria-pressed="false"
                            class="cursor-pointer border-b-2 border-transparent pb-2 font-mono text-xs font-normal uppercase tracking-wider text-ink-muted transition-colors hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-rust dark:text-chalk-muted dark:hover:text-chalk dark:focus-visible:outline-coral">
                            <?= e($type) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <p class="sr-only" aria-live="polite" data-filter-status="experience"></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Editorial CV Timeline -->
    <section aria-label="Experience timeline" class="py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <?php if (empty($experiences)): ?>
                <div class="border border-dashed border-rule p-12 text-center dark:border-rule-dark">
                    <p class="text-sm font-medium text-ink dark:text-chalk">No experience entries added yet.</p>
                    <p class="mt-1 font-mono text-xs text-ink-muted dark:text-chalk-muted">Add records to data/experience.json.</p>
                </div>
            <?php else: ?>
                <ol class="divide-y divide-rule dark:divide-rule-dark">
                    <?php foreach ($experiences as $index => $exp): ?>
                        <?php
                        $rowNum = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                        $role = (string) ($exp['role'] ?? '');
                        $org = (string) ($exp['organization'] ?? '');
                        $dateRange = format_date_range(
                            isset($exp['start_date']) ? (string) $exp['start_date'] : null,
                            isset($exp['end_date']) ? (string) $exp['end_date'] : null,
                            (bool) ($exp['is_current'] ?? false)
                        );
                        $cover = resolve_cover_image($exp, $role);
                        $gallery = resolve_item_gallery($exp, $role);
                        $highlights = is_array($exp['highlights'] ?? null) ? $exp['highlights'] : [];
                        $skills = is_array($exp['skills'] ?? null) ? $exp['skills'] : [];
                        $meta = implode(' · ', array_filter([$org, $dateRange, $exp['location'] ?? '']));
                        ?>
                        <li
                            data-lazy-card
                            data-filter-item="experience"
                            data-category="<?= e($exp['type'] ?? '') ?>"
                            class="py-10 first:pt-2 last:pb-2">
                            <?= render_card_skeleton('horizontal', 'aspect-[16/10]', count($gallery) > 1) ?>
                            <div data-lazy-content class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
                                <!-- Left Column: Period, Type, Visual Plate -->
                                <div class="lg:col-span-5">
                                    <div class="flex items-baseline justify-between gap-2 font-mono text-xs uppercase tracking-wider">
                                        <span class="font-medium text-ink dark:text-chalk"><?= e($dateRange) ?></span>
                                        <?php if (!empty($exp['type'])): ?>
                                            <span class="text-rust dark:text-coral"><?= e($exp['type']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($exp['location'])): ?>
                                        <p class="mt-1 font-mono text-[11px] text-ink-muted dark:text-chalk-muted">
                                            <?= e($rowNum) ?> &middot; <?= e($exp['location']) ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if ($cover !== null): ?>
                                        <?php $isLogoAsset = str_contains(strtolower($cover['src']), 'heitech') || str_contains(strtolower($cover['src']), 'logo'); ?>
                                        <button
                                            type="button"
                                            data-gallery-trigger
                                            data-gallery="<?= e(json_encode($gallery, JSON_UNESCAPED_SLASHES)) ?>"
                                            data-gallery-index="0"
                                            data-gallery-title="<?= e($role) ?>"
                                            data-gallery-meta="<?= e($meta) ?>"
                                            class="lazy-media-wrap group relative mt-4 block aspect-[16/10] w-full cursor-pointer border border-rule text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rust dark:border-rule-dark dark:focus-visible:outline-coral <?= $isLogoAsset ? 'bg-white! dark:bg-white!' : 'bg-paper-band dark:bg-obsidian-band' ?>">
                                            <?= render_media_skeleton() ?>
                                            <img
                                                src="<?= e($cover['src']) ?>"
                                                alt="<?= e($cover['alt']) ?>"
                                                data-lazy-img
                                                loading="lazy"
                                                decoding="async"
                                                class="h-full w-full transition-transform duration-500 motion-safe:group-hover:scale-[1.03] <?= $isLogoAsset ? 'object-contain p-5 sm:p-7' : 'object-cover' ?>">
                                            <span class="absolute right-2.5 bottom-2.5 bg-ink/85 px-2.5 py-1 font-mono text-[10px] uppercase tracking-wider text-paper backdrop-blur-xs">
                                                <?= count($gallery) > 1 ? e(count($gallery)) . ' frames' : 'Inspect' ?>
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
                                                        data-gallery-title="<?= e($role) ?>"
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

                                <!-- Right Column: Role Narrative -->
                                <div class="flex flex-col lg:col-span-7">
                                    <h2 class="font-serif text-2xl font-medium tracking-tight text-ink dark:text-chalk sm:text-3xl">
                                        <?= e($role) ?>
                                    </h2>
                                    <p class="mt-1.5 font-mono text-xs font-medium uppercase tracking-wider text-rust dark:text-coral">
                                        <?= e($org) ?>
                                    </p>

                                    <?php if (!empty($exp['summary'])): ?>
                                        <p class="mt-5 text-base leading-7 text-ink-soft dark:text-chalk-soft">
                                            <?= e($exp['summary']) ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($highlights)): ?>
                                        <ul class="mt-5 space-y-2.5 text-sm leading-6 text-ink-soft dark:text-chalk-soft">
                                            <?php foreach ($highlights as $bullet): ?>
                                                <li class="flex items-start gap-3">
                                                    <span class="mt-0.5 font-mono text-xs text-rust dark:text-coral" aria-hidden="true">&mdash;</span>
                                                    <span><?= e($bullet) ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>

                                    <?php if (!empty($skills)): ?>
                                        <div class="mt-6 border-t border-rule pt-4 dark:border-rule-dark">
                                            <p class="font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-chalk-muted" aria-label="Skills applied">
                                                <?= e(implode(' · ', $skills)) ?>
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include __DIR__ . '/footer.php'; ?>
