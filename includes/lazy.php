<?php
declare(strict_types=1);

/**
 * Reusable skeleton placeholder markup for lazy-loaded media and editorial plates.
 * All skeleton layers are marked aria-hidden="true" so assistive technologies
 * ignore purely decorative loading placeholders.
 */

/**
 * Render an inline shimmer overlay for a single lazy-loaded image container.
 * Must be placed inside a container with class "lazy-media-wrap".
 */
function render_media_skeleton(string $roundedClass = ''): string
{
    $extra = $roundedClass !== '' ? ' ' . e($roundedClass) : '';
    return '<span class="lazy-media-skeleton skeleton-block' . $extra . '" aria-hidden="true"></span>';
}

/**
 * Render a matching skeleton overlay placed as a direct child of
 * a [data-lazy-card] element.
 *
 * Supported variants:
 * - 'card'       : Standard editorial vertical plate (media + meta + serif heading + body)
 * - 'horizontal' : 12-col editorial spread (left media + right details)
 * - 'spotlight'  : 12-col wide monograph spread
 * - 'compact'    : Minimal ruled text row
 */
function render_card_skeleton(
    string $variant = 'card',
    string $aspectClass = 'aspect-[4/3]',
    bool $hasThumbStrip = false
): string {
    if ($variant === 'compact') {
        return <<<HTML
<div data-lazy-skeleton aria-hidden="true" class="flex flex-col bg-paper py-4 dark:bg-obsidian">
    <div class="skeleton-block h-4 w-4/5"></div>
    <div class="skeleton-block mt-2 h-3 w-3/5"></div>
</div>
HTML;
    }

    if ($variant === 'spotlight') {
        return <<<HTML
<div data-lazy-skeleton aria-hidden="true" class="grid grid-cols-1 bg-paper dark:bg-obsidian lg:grid-cols-12 lg:gap-10">
    <div class="lg:col-span-7">
        <div class="skeleton-block aspect-[16/10] h-full w-full"></div>
    </div>
    <div class="flex flex-col justify-center py-6 lg:col-span-5">
        <div class="skeleton-block h-3 w-32"></div>
        <div class="skeleton-block mt-4 h-7 w-5/6"></div>
        <div class="skeleton-block mt-2 h-7 w-2/3"></div>
        <div class="mt-4 space-y-2.5">
            <div class="skeleton-block h-3.5 w-full"></div>
            <div class="skeleton-block h-3.5 w-11/12"></div>
            <div class="skeleton-block h-3.5 w-3/4"></div>
        </div>
        <div class="skeleton-block mt-6 h-3 w-44"></div>
    </div>
</div>
HTML;
    }

    if ($variant === 'horizontal') {
        $thumbHtml = $hasThumbStrip
            ? '<div class="mt-2.5 flex gap-2">'
                . '<div class="skeleton-block h-11 w-16 shrink-0"></div>'
                . '<div class="skeleton-block h-11 w-16 shrink-0"></div>'
                . '<div class="skeleton-block h-11 w-16 shrink-0"></div>'
                . '</div>'
            : '';

        return <<<HTML
<div data-lazy-skeleton aria-hidden="true" class="grid grid-cols-1 gap-8 bg-paper py-8 dark:bg-obsidian lg:grid-cols-12">
    <div class="lg:col-span-5">
        <div class="skeleton-block aspect-[16/10] w-full"></div>
        {$thumbHtml}
    </div>
    <div class="flex flex-col lg:col-span-7">
        <div class="flex items-center justify-between gap-3">
            <div class="skeleton-block h-3.5 w-36"></div>
            <div class="skeleton-block h-3.5 w-24"></div>
        </div>
        <div class="skeleton-block mt-4 h-6 w-3/4"></div>
        <div class="skeleton-block mt-2 h-4 w-1/2"></div>
        <div class="mt-5 space-y-2.5">
            <div class="skeleton-block h-3.5 w-full"></div>
            <div class="skeleton-block h-3.5 w-11/12"></div>
            <div class="skeleton-block h-3.5 w-5/6"></div>
        </div>
    </div>
</div>
HTML;
    }

    // Default vertical 'card' variant
    $safeAspect = e($aspectClass);
    $thumbHtml = $hasThumbStrip
        ? '<div class="mt-2 flex gap-1.5">'
            . '<div class="skeleton-block h-10 w-14 shrink-0"></div>'
            . '<div class="skeleton-block h-10 w-14 shrink-0"></div>'
            . '<div class="skeleton-block h-10 w-14 shrink-0"></div>'
            . '</div>'
        : '';

    return <<<HTML
<div data-lazy-skeleton aria-hidden="true" class="flex flex-col bg-paper dark:bg-obsidian">
    <div class="skeleton-block {$safeAspect} w-full shrink-0"></div>
    {$thumbHtml}
    <div class="flex flex-1 flex-col pt-4">
        <div class="flex items-center justify-between gap-2">
            <div class="skeleton-block h-3 w-28"></div>
            <div class="skeleton-block h-3 w-12"></div>
        </div>
        <div class="skeleton-block mt-3 h-5 w-4/5"></div>
        <div class="mt-3 space-y-2">
            <div class="skeleton-block h-3.5 w-full"></div>
            <div class="skeleton-block h-3.5 w-11/12"></div>
            <div class="skeleton-block h-3.5 w-3/4"></div>
        </div>
    </div>
</div>
HTML;
}
