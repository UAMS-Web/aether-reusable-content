# Aether Reusable Content

A Statamic add-on for the reusable content UAMS sites share. Reusable content is the `reusable_content` collection and what it needs, packaged so any UAMS Statamic site can install it instead of carrying its own copy.

The add-on serves the `reusable_content` collection's two blueprints (`reusable_content_basic_page` and `reusable_content_landing_page`) under their existing handles, the two query scopes and the `reusable_content_entry` tag that serve them, and the page builder's Reusable Content block and Bard set with the views that render them. The block and set are registered with [`uams-web/aether-page-builder`](https://github.com/UAMS-Web/aether-page-builder) at boot, and the page builder's `blocks.disabled` and `sets.disabled` config lists can turn either off by handle. A view of the same name in the host's `resources/views` wins over the add-on's. The decision to give reusable content its own add-on is recorded in [`docs/DECISIONS.md`](docs/DECISIONS.md).

[Requirements](#requirements) | [Installation](#installation) | [Configuration](#configuration) | [Development](#development) | [License](#license)

## Requirements

- PHP 8.4 or later
- Statamic 6.43.2 or later
- [`uams-web/aether-page-builder`](https://github.com/UAMS-Web/aether-page-builder), which provides the `aether_page_builder` and `aether_article_with_sets` fieldtypes the blueprints use, and the registry the block and set register with. A page builder release that still ships the same block and set (v0.1.0 does, with identical fieldsets and views) keeps the handles, and this add-on registers its own copy only when the registry does not hold them.
- Suggested: [`uams-web/aether-tables`](https://github.com/UAMS-Web/aether-tables) v0.4.0 or later, [`uams-web/aether-clinical`](https://github.com/UAMS-Web/aether-clinical) v0.4.0 or later, [`uams-web/aether-map-embeds`](https://github.com/UAMS-Web/aether-map-embeds) and [`uams-web/aether-media-embeds`](https://github.com/UAMS-Web/aether-media-embeds). The blueprints offer whatever sets and blocks the page builder's registry holds. From page builder v0.10.0 the Map block and set come from `aether-map-embeds`, and from v0.11.0 the `youtube`, `vimeo`, `box` and `audio` sets and the `uamsweb_block_rss` block come from `aether-media-embeds`. From page builder v0.5.0 the `table` Bard set comes from `aether-tables`, and from v0.4.0 the `uamsweb_block_fad_clinical_resources`, `uamsweb_block_fad_expertise` and `uamsweb_block_fad_locations` blocks come from `aether-clinical`. A host whose reusable content entries hold that set or those blocks needs the matching add-on, or they leave the pickers and have nothing registered to render them.
- A host fieldset named `uamsweb_computed_content_usage`, which both blueprints import by that handle for their read-only `in_use` and `used_by` fields. It is shared with the `tables` and `calculators` collections and stays in the host. The add-on's tests use a stub copy under `tests/fixtures/host-fieldsets`.
- With `statamic/cms` before 6.45.0, the patch `statamic-blueprint-namespace-slash.patch` from [`uams-web/patches-statamic-cms`](https://github.com/UAMS-Web/patches-statamic-cms). 6.45.0 includes the fix (statamic/cms#15881). On an earlier version without the patch, listing the collection's blueprints from the add-on fails with "Undefined array key 0".

## Installation

```bash
composer require uams-web/aether-reusable-content
```

## Configuration

The add-on ships `config/aether-reusable-content.php`, which has no settings yet. The collection itself, its fields and its routes stay in the host's content and `config/statamic/` files. A host publishes it to its own `config/` directory with:

```bash
php artisan vendor:publish --tag=aether-reusable-content-config
```

## Development

- [`docs/DEVELOPMENT.md`](docs/DEVELOPMENT.md): the loop for exercising the add-on in a Statamic host, and the commands for the host-bound tests.
- [`docs/SUBMISSION.md`](docs/SUBMISSION.md): the Packagist and Statamic Marketplace checklist.
- [`CONTRIBUTING.md`](CONTRIBUTING.md): the path from an issue to a merged pull request.

`composer ci` runs the gate: the repository guards, Pint, Rector, Larastan and the Pest `Unit` and `Integration` suites.

## License

MIT. See [`LICENSE`](LICENSE).
