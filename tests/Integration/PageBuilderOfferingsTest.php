<?php

declare(strict_types=1);

use Statamic\Facades\Blueprint;
use Statamic\Facades\Fieldset;
use Statamic\Fields\Blueprint as StatamicBlueprint;
use Statamic\Fields\Field;
use Statamic\Fields\Fields;
use Statamic\Fields\FieldsetRecursionStack;
use Statamic\Fields\Fieldtype;
use UAMSWeb\Aether\Geography\ServiceProvider as GeographyServiceProvider;
use UAMSWeb\Aether\PageBuilder\BlockRegistry;
use UAMSWeb\Aether\PageBuilder\DefaultRegistrations;
use UAMSWeb\Aether\PageBuilder\Fieldtypes\ArticleWithSets;
use UAMSWeb\Aether\PageBuilder\Fieldtypes\PageBuilder;
use UAMSWeb\Aether\Shared\ServiceProvider as SharedServiceProvider;

/**
 * The sets a blueprint field offers in its picker, keyed by handle.
 *
 * `aether_article_with_sets` and `aether_page_builder` take their `sets` from the page
 * builder's registry when the config is read, grouped as `group => ['sets' => [handle => ...]]`.
 *
 * @param  string  $blueprint  The `reusable_content` blueprint handle.
 * @param  string  $field  The field handle.
 * @return array<string, mixed> The offered sets' config.
 */
function offeredSets(string $blueprint, string $field): array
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

    // Flatten the groups into one list of sets
    $groups = $fieldtype->config('sets');
    $offered = [];
    foreach (is_array($groups) ? $groups : [] as $group) {
        $sets = is_array($group) && is_array($group['sets'] ?? null) ? $group['sets'] : [];
        foreach ($sets as $handle => $set) {
            $offered[(string) $handle] = $set;
        }
    }

    ksort($offered);

    return $offered;
}

/**
 * The handles of the offered sets that load no fields, because a fieldset they name is missing.
 *
 * @param  array<string, mixed>  $sets  The offered sets, as {@see offeredSets()} returns them.
 * @return array<string, string> Each failing handle with the reason.
 */
function unresolvedSets(array $sets): array
{
    $failures = [];
    foreach ($sets as $handle => $set) {
        $fields = is_array($set) && is_array($set['fields'] ?? null) ? $set['fields'] : [];

        // A failed load leaves its imports on Statamic's recursion stack, which would report a later set as recursive
        app()->forgetInstance(FieldsetRecursionStack::class);

        // Loading the fields follows every import, and throws on a fieldset that is not found
        try {
            if (new Fields($fields)->all()->isEmpty()) {
                $failures[$handle] = 'no fields';
            }
        } catch (Exception $exception) {
            $failures[$handle] = $exception->getMessage();
        }
    }

    return $failures;
}

/**
 * Pins the Bard sets and page-builder blocks the two `reusable_content` blueprints offer.
 *
 * Both fields take their picker entries from `uams-web/aether-page-builder`'s registry, so a
 * page-builder release can add or remove one with no change here. From page-builder v0.4.0
 * the three `uamsweb_block_fad_*` blocks are registered by `aether-clinical` v0.4.0 or later,
 * and from v0.5.0 the `table` set by `aether-tables` v0.4.0 or later. From v0.10.0 the Map
 * block and set come from `aether-map-embeds`, and from v0.11.0 the `youtube`, `vimeo`, `box` and
 * `audio` sets and the RSS block from `aether-media-embeds`. None of those add-ons is installed
 * here, so with page-builder v0.13.0 locked the lists hold none of them, and hold the two
 * embedded-form blocks page-builder v0.13.0 registers. A lock move that changes either list
 * fails here and is updated on purpose.
 *
 * @command  vendor/bin/pest tests/Integration/PageBuilderOfferingsTest.php
 */
beforeEach(function (): void {
    // Give the blueprints and sets the host fieldsets they import by their host handles
    Fieldset::setDirectory(__DIR__.'/../fixtures/host-fieldsets');

    // Serve the fieldsets of the add-ons the sets import from, as a host's add-on discovery does
    foreach (['aether-shared' => SharedServiceProvider::class, 'aether-geography' => GeographyServiceProvider::class] as $namespace => $provider) {
        $root = dirname((string) new ReflectionClass($provider)->getFileName(), 2);
        Fieldset::addNamespace($namespace, $root.'/resources/fieldsets');
    }

    // Do what the page builder's bootAddon() does in a host, which Testbench skips for a
    // dependency: register its two fieldtypes and fill the shared registry with its shipped entries
    ArticleWithSets::register();
    PageBuilder::register();
    DefaultRegistrations::register(app(BlockRegistry::class));
});

it('offers exactly these Bard sets in the basic page content field', function (): void {
    // Expect the page builder's sets plus this add-on's own `reusable_content`
    expect(array_keys(offeredSets('reusable_content_basic_page', 'content')))->toBe([
        'calculator', 'file', 'form', 'gallery', 'image', 'portrait',
        'portrait_wide', 'pull_quote', 'reusable_content',
    ]);
});

it('offers exactly these blocks in the landing page builder field', function (): void {
    // Expect the page builder's blocks plus this add-on's own landing page block
    expect(array_keys(offeredSets('reusable_content_landing_page', 'page_builder')))->toBe([
        'uamsweb_block_action_bar', 'uamsweb_block_bio', 'uamsweb_block_button', 'uamsweb_block_call_out',
        'uamsweb_block_content', 'uamsweb_block_counter', 'uamsweb_block_cta', 'uamsweb_block_embedded_form', 'uamsweb_block_embedded_form_module', 'uamsweb_block_form', 'uamsweb_block_gallery', 'uamsweb_block_image_side_by_side',
        'uamsweb_block_link_list', 'uamsweb_block_livewhale', 'uamsweb_block_overlay',
        'uamsweb_block_reusable_content_landing_page', 'uamsweb_block_stacked',
        'uamsweb_block_table_of_contents', 'uamsweb_block_timeline',
    ]);
});

it('loads the fields of every set and block the two blueprints offer', function (string $blueprint, string $field): void {
    // Expect every offered set to resolve the fieldsets it names
    $sets = offeredSets($blueprint, $field);

    expect($sets)->not->toBeEmpty()
        ->and(unresolvedSets($sets))->toBe([]);
})->with([
    'basic page Bard sets' => ['reusable_content_basic_page', 'content'],
    'landing page blocks' => ['reusable_content_landing_page', 'page_builder'],
]);
