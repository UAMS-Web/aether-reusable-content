<?php

declare(strict_types=1);

namespace UAMSWeb\Aether\ReusableContent;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\View;
use Statamic\Facades\Blueprint;
use Statamic\Providers\AddonServiceProvider;
use UAMSWeb\Aether\PageBuilder\BlockRegistry;

/**
 * Service provider for the add-on.
 *
 * The host application discovers it through `extra.laravel.providers` in
 * `composer.json`. Statamic finds the `Scopes` and `Tags` classes under this
 * namespace by itself, and serves `resources/fieldsets/` as
 * `aether-reusable-content::<handle>`. `bootAddon()` serves the collection's
 * blueprints, its views, and registers its block and set with the page builder.
 */
class ServiceProvider extends AddonServiceProvider
{
    /**
     * The handle of the collection this add-on serves blueprints for.
     */
    public const string COLLECTION = 'reusable_content';

    /**
     * The block this add-on adds to the page builder replicator, and the fieldset that defines it.
     */
    public const string BLOCK = 'uamsweb_block_reusable_content_landing_page';

    /**
     * The Bard set this add-on adds to the page builder's article field, and the fieldset that defines it.
     */
    public const string SET = 'reusable_content';

    /**
     * The Vite build of the Control Panel assets. `input` and `publicDirectory`
     * must match `vite.config.js`; the built files are committed under
     * `resources/dist`.
     *
     * Set in the constructor, because a property default holds no executable
     * line and coverage would report each item as uncovered.
     *
     * @var array{input: list<string>, publicDirectory: string}
     */
    protected $vite;

    /**
     * Set the Vite build of the Control Panel assets.
     *
     * @param  Application  $app  The application the provider is registered on.
     */
    public function __construct($app)
    {
        parent::__construct($app);

        // Entry files and public directory, as `vite.config.js` declares them; tests/Unit/ViteBuildTest.php pins the whole array
        $this->vite = [
            'input' => [
                'resources/js/cp.js',
                'resources/css/cp.css',
            ],
            'publicDirectory' => 'resources/dist',
        ];
    }

    /**
     * Boot the add-on once Statamic has booted.
     */
    public function bootAddon(): void
    {
        // Serve the blueprints as the collection's own, with their handles unchanged
        Blueprint::addNamespace('collections.'.self::COLLECTION, self::collectionBlueprintPath());

        // Serve the block and set views under the names the templates call, after the host's views:
        // a host that still carries a copy keeps its copy
        View::addLocation(__DIR__.'/../resources/views');

        // Offer the reusable content block and set in the page builder, once every add-on has booted:
        // the page builder release that still ships both registers them in its own boot, and a handle
        // held with another fieldset is refused, so this add-on looks after that boot has run
        $this->app->booted(fn () => $this->registerWithPageBuilder($this->app->make(BlockRegistry::class)));
    }

    /**
     * The directory holding the collection's blueprints in this add-on.
     *
     * The blueprints are read from here in place of the host's
     * `resources/blueprints/collections/reusable_content/`, which Statamic then no
     * longer reads. Saving one in the Control Panel writes an override to the host's
     * `resources/blueprints/vendor/collections/reusable_content/`, which wins.
     *
     * Listing them needs the `statamic/cms` patch UAMS-Web/patches-statamic-cms#6 adds:
     * unpatched, a collection listing its blueprints from an added namespace fails with
     * "Undefined array key 0".
     */
    public static function collectionBlueprintPath(): string
    {
        return __DIR__.'/../resources/collection-blueprints/'.self::COLLECTION;
    }

    /**
     * Register the block and the set on the page builder's registry, each unless it already holds the handle.
     *
     * A page builder release that still ships the block and set registers them with its own
     * copy of the same fieldsets and views, so the handle is left with it, and this add-on's
     * registration takes over once the page builder drops them.
     *
     * @param  BlockRegistry  $registry  The registry the page builder binds.
     */
    public function registerWithPageBuilder(BlockRegistry $registry): void
    {
        // The landing page block, in the page builder's Reusable Content group
        if (! in_array(self::BLOCK, $registry->handles(BlockRegistry::BLOCK), true)) {
            $registry->registerBlock(self::BLOCK, 'aether-reusable-content::'.self::BLOCK, [
                'display' => 'Reusable Content',
                'instructions' => 'Add a reusable content block.',
                'icon' => 'content-book-open',
                'group' => 'reusable_content',
                'order' => 10,
            ]);
        }

        // The basic page set, in the same group
        if (! in_array(self::SET, $registry->handles(BlockRegistry::SET), true)) {
            $registry->registerSet(self::SET, 'aether-reusable-content::uamsweb_set_reusable_content_basic_page', [
                // The registry's default display for the handle `reusable_content` is this same text, so removing the entry changes nothing a caller can see
                // @pest-mutate-ignore: RemoveArrayItem
                'display' => 'Reusable Content',
                'instructions' => 'Add a reusable content block.',
                'icon' => 'content-book-open',
                'group' => 'reusable_content',
                'order' => 10,
            ]);
        }
    }
}
