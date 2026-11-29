<?php

declare(strict_types=1);

use Illuminate\Support\Facades\View;
use Statamic\Facades\Addon;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Fieldset;
use Statamic\Facades\Scope;
use Statamic\Fields\Blueprint as StatamicBlueprint;
use Statamic\Fields\Field;
use UAMSWeb\Aether\PageBuilder\BlockRegistry;
use UAMSWeb\Aether\ReusableContent\ServiceProvider;

/**
 * One of the collection's blueprints, as Statamic serves it.
 *
 * @param  string  $handle  The blueprint handle.
 * @return StatamicBlueprint The blueprint.
 */
function reusableContentBlueprint(string $handle): StatamicBlueprint
{
    $blueprint = Blueprint::in('collections/reusable_content')->get($handle);

    return $blueprint instanceof StatamicBlueprint ? $blueprint : throw new LogicException("Blueprint {$handle} was not served.");
}

/**
 * The fieldtype handle of one of a blueprint's fields.
 *
 * @param  StatamicBlueprint  $blueprint  The blueprint to read.
 * @param  string  $handle  The field handle.
 * @return string The field's `type`.
 */
function reusableContentFieldType(StatamicBlueprint $blueprint, string $handle): string
{
    $field = $blueprint->field($handle);

    $type = $field instanceof Field ? $field->type() : null;

    return is_string($type) ? $type : throw new LogicException("Field {$handle} is not on the blueprint.");
}

/**
 * The add-on boots inside a minimal Statamic.
 *
 * @command  vendor/bin/pest tests/Integration/ServiceProviderTest.php
 */
it('is discovered by Statamic as an add-on', function (): void {
    // Expect the add-on among those Statamic booted
    expect(Addon::all()->map->package()->all())->toContain('uams-web/aether-reusable-content');
});

it('publishes its config file under the tag the README names', function (): void {
    // Read the paths published under the config tag
    $paths = ServiceProvider::pathsToPublish(null, 'aether-reusable-content-config');

    // Expect the package config to publish to the app's config directory
    expect(array_map(realpath(...), array_keys($paths)))->toBe([realpath(__DIR__.'/../../config/aether-reusable-content.php')])
        ->and(array_values($paths))->toBe([config_path('aether-reusable-content.php')]);
});

it('serves both blueprints as the reusable_content collection own, handles unchanged', function (): void {
    // Read the blueprints the collection lists, which needs the statamic/cms namespace patch
    $handles = Blueprint::in('collections/reusable_content')->keys()->sort()->values()->all();

    // Expect the two blueprint handles the site used
    expect($handles)->toBe(['reusable_content_basic_page', 'reusable_content_landing_page']);
});

it('points each blueprint at the page builder fields by their namespaced handles', function (): void {
    // Give the blueprints the one host fieldset they import by its host handle
    Fieldset::setDirectory(__DIR__.'/../fixtures/host-fieldsets');

    // Read the two blueprints' fields
    $basic = reusableContentBlueprint('reusable_content_basic_page');
    $landing = reusableContentBlueprint('reusable_content_landing_page');

    // Expect the Bard field and the replicator to come from the page builder add-on
    expect(reusableContentFieldType($basic, 'content'))->toBe('aether_article_with_sets')
        ->and(reusableContentFieldType($landing, 'page_builder'))->toBe('aether_page_builder');
});

it('offers the reusable content block and set in the booted application', function (): void {
    // Read what the page builder's shared registry holds after every add-on booted
    $registry = app(BlockRegistry::class);

    // Expect the block and the set, whichever add-on registered them
    expect($registry->handles(BlockRegistry::BLOCK))->toContain('uamsweb_block_reusable_content_landing_page')
        ->and($registry->handles(BlockRegistry::SET))->toContain('reusable_content');
});

it('registers the block and set on a registry that does not hold them', function (): void {
    // Register on an empty registry
    $registry = new BlockRegistry;
    app(ServiceProvider::class, ['app' => app()])->registerWithPageBuilder($registry);

    // Expect each handle, under this add-on's fieldset
    expect($registry->handles(BlockRegistry::BLOCK))->toBe(['uamsweb_block_reusable_content_landing_page'])
        ->and($registry->handles(BlockRegistry::SET))->toBe(['reusable_content'])
        ->and(json_encode($registry->grouped(BlockRegistry::BLOCK)))->toContain('aether-reusable-content::uamsweb_block_reusable_content_landing_page')
        ->and(json_encode($registry->grouped(BlockRegistry::SET)))->toContain('aether-reusable-content::uamsweb_set_reusable_content_basic_page');
});

it('leaves the handles with a page builder that already registered them, without a refusal', function (): void {
    // Register the page builder's own copy first, as v0.1.0 does
    $registry = new BlockRegistry;
    $registry->registerBlock('uamsweb_block_reusable_content_landing_page', 'aether-page-builder::uamsweb_block_reusable_content_landing_page');
    $registry->registerSet('reusable_content', 'aether-page-builder::uamsweb_set_reusable_content_basic_page');

    app(ServiceProvider::class, ['app' => app()])->registerWithPageBuilder($registry);

    // Expect one entry each, still the page builder's
    expect($registry->handles(BlockRegistry::BLOCK))->toBe(['uamsweb_block_reusable_content_landing_page'])
        ->and($registry->handles(BlockRegistry::SET))->toBe(['reusable_content'])
        ->and(json_encode($registry->grouped(BlockRegistry::BLOCK)))->toContain('aether-page-builder::uamsweb_block_reusable_content_landing_page')
        ->and(json_encode($registry->grouped(BlockRegistry::SET)))->not->toContain('aether-reusable-content::');
});

it('serves the block and set fieldsets under its own namespace', function (): void {
    // Find each fieldset by its namespaced handle
    foreach (['uamsweb_block_reusable_content_landing_page', 'uamsweb_set_reusable_content_basic_page'] as $handle) {
        // Expect the fieldset to resolve
        expect(Fieldset::find('aether-reusable-content::'.$handle))->not->toBeNull();
    }
});

it('serves the two views under the names the templates call', function (): void {
    // Expect each view to resolve from this add-on's directory
    expect(View::exists('page_builder._uamsweb_block_reusable_content_landing_page'))->toBeTrue()
        ->and(View::exists('sets._reusable_content'))->toBeTrue();
});

it('registers the two scopes and the tag under the handles the fieldsets name', function (): void {
    // Expect the query scopes and the tag Statamic discovered
    expect(Scope::find('reusable_content_basic_page_only'))->not->toBeNull()
        ->and(Scope::find('reusable_content_landing_page_only'))->not->toBeNull()
        ->and(app('statamic.tags')->has('reusable_content_entry'))->toBeTrue();
});
