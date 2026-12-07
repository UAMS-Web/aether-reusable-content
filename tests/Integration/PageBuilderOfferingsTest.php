<?php

declare(strict_types=1);

use Statamic\Facades\Blueprint;
use Statamic\Facades\Fieldset;
use Statamic\Fields\Blueprint as StatamicBlueprint;
use Statamic\Fields\Field;
use Statamic\Fields\Fieldtype;
use UAMSWeb\Aether\PageBuilder\BlockRegistry;
use UAMSWeb\Aether\PageBuilder\DefaultRegistrations;
use UAMSWeb\Aether\PageBuilder\Fieldtypes\ArticleWithSets;
use UAMSWeb\Aether\PageBuilder\Fieldtypes\PageBuilder;

/**
 * The handles a blueprint field offers in its picker, sorted.
 *
 * `aether_article_with_sets` and `aether_page_builder` take their `sets` from the page
 * builder's registry when the config is read, grouped as `group => ['sets' => [handle => ...]]`.
 *
 * @param  string  $blueprint  The `reusable_content` blueprint handle.
 * @param  string  $field  The field handle.
 * @return list<string> The offered handles.
 */
function offeredHandles(string $blueprint, string $field): array
{
    // Read the field the blueprint serves
    $served = Blueprint::in('collections/reusable_content')->get($blueprint);
    $found = $served instanceof StatamicBlueprint ? $served->field($field) : null;
    if (! $found instanceof Field) {
        throw new LogicException("Field {$field} is not on blueprint {$blueprint}.");
    }

    // Read the sets the field's fieldtype serves
    $fieldtype = $found->fieldtype();
    if (! $fieldtype instanceof Fieldtype) {
        throw new LogicException("Field {$field} on blueprint {$blueprint} has no fieldtype.");
    }

    // Flatten the groups into one sorted list of handles
    $groups = $fieldtype->config('sets');
    $handles = [];
    foreach (is_array($groups) ? $groups : [] as $group) {
        $sets = is_array($group) && is_array($group['sets'] ?? null) ? $group['sets'] : [];
        foreach (array_keys($sets) as $handle) {
            $handles[] = (string) $handle;
        }
    }

    sort($handles);

    return $handles;
}

/**
 * Pins the Bard sets and page-builder blocks the two `reusable_content` blueprints offer.
 *
 * Both fields take their picker entries from `uams-web/aether-page-builder`'s registry, so a
 * page-builder release can add or remove one with no change here. From page-builder v0.4.0
 * the three `uamsweb_block_fad_*` blocks are registered by `aether-clinical` v0.4.0 or later,
 * and from v0.5.0 the `table` set by `aether-tables` v0.4.0 or later; with the page builder
 * locked here, both still come from it. A lock move that changes either list fails here and
 * is updated on purpose.
 *
 * @command  vendor/bin/pest tests/Integration/PageBuilderOfferingsTest.php
 */
beforeEach(function (): void {
    // Give the blueprints the one host fieldset they import by its host handle
    Fieldset::setDirectory(__DIR__.'/../fixtures/host-fieldsets');

    // Do what the page builder's bootAddon() does in a host, which Testbench skips for a
    // dependency: register its two fieldtypes and fill the shared registry with its shipped entries
    ArticleWithSets::register();
    PageBuilder::register();
    DefaultRegistrations::register(app(BlockRegistry::class));
});

it('offers exactly these Bard sets in the basic page content field', function (): void {
    // Expect the page builder's sets plus this add-on's own `reusable_content`
    expect(offeredHandles('reusable_content_basic_page', 'content'))->toBe([
        'audio', 'box', 'calculator', 'file', 'form', 'gallery', 'image', 'map', 'portrait',
        'portrait_wide', 'pull_quote', 'reusable_content', 'table', 'vimeo', 'youtube',
    ]);
});

it('offers exactly these blocks in the landing page builder field', function (): void {
    // Expect the page builder's blocks plus this add-on's own landing page block
    expect(offeredHandles('reusable_content_landing_page', 'page_builder'))->toBe([
        'uamsweb_block_action_bar', 'uamsweb_block_bio', 'uamsweb_block_button', 'uamsweb_block_call_out',
        'uamsweb_block_content', 'uamsweb_block_counter', 'uamsweb_block_cta',
        'uamsweb_block_fad_clinical_resources', 'uamsweb_block_fad_expertise', 'uamsweb_block_fad_locations',
        'uamsweb_block_form', 'uamsweb_block_gallery', 'uamsweb_block_image_side_by_side',
        'uamsweb_block_link_list', 'uamsweb_block_livewhale', 'uamsweb_block_map', 'uamsweb_block_overlay',
        'uamsweb_block_reusable_content_landing_page', 'uamsweb_block_rss', 'uamsweb_block_stacked',
        'uamsweb_block_table_of_contents',
    ]);
});
