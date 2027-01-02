What the add-on provides, by handle. The add-on has no settings yet: `config/aether-reusable-content.php` holds none, and the collection itself, its fields and its routes stay in the host site's content and `config/statamic/` files.

## Collection and blueprints

The add-on serves two blueprints for the host's `reusable_content` collection, under their existing handles.

| Handle | Title | Holds |
| --- | --- | --- |
| `reusable_content_basic_page` | Reusable Basic Page Content | A title, an article with sets (`content`), a slug, and the Computed tab. |
| `reusable_content_landing_page` | Reusable Landing Page Content | A title, the page builder's blocks (`page_builder`), a slug, and the Computed tab. |

Both import the host fieldset `uamsweb_computed_content_usage` for their read-only `in_use` and `used_by` fields. A copy saved in the Control Panel is written to the host's `resources/blueprints/vendor/collections/reusable_content/` and wins over the add-on's.

## Query scopes

| Handle | Selects |
| --- | --- |
| `reusable_content_basic_page_only` | Entries in `reusable_content` that use the `reusable_content_basic_page` blueprint. |
| `reusable_content_landing_page_only` | Entries in `reusable_content` that use the `reusable_content_landing_page` blueprint. |

## Page builder block and set

| Kind | Handle | Display | Field |
| --- | --- | --- | --- |
| Block | `uamsweb_block_reusable_content_landing_page` | Reusable Content | One landing page entry. |
| Bard set | `reusable_content` | Reusable Content | One basic page entry. |

Both sit in the page builder's `reusable_content` group. The add-on registers each at boot unless the page builder already holds the handle, so a page builder release that still ships them keeps them. The page builder's `blocks.disabled` and `sets.disabled` config lists turn either off by handle.

The two blueprints' `content` and `page_builder` fields offer every set and block the page builder's registry holds, not only these two. From page builder v0.5.0 the `table` Bard set is registered by `uams-web/aether-tables` v0.4.0 or later, and from v0.4.0 the `uamsweb_block_fad_clinical_resources`, `uamsweb_block_fad_expertise` and `uamsweb_block_fad_locations` blocks by `uams-web/aether-clinical` v0.4.0 or later. A host whose reusable content entries hold that set or those blocks installs the matching add-on; this add-on suggests both and requires neither. The same holds for the Map block and set (`uams-web/aether-map-embeds`, from page builder v0.10.0) and for the `youtube`, `vimeo`, `box` and `audio` sets and the `uamsweb_block_rss` block (`uams-web/aether-media-embeds`, from page builder v0.11.0): both add-ons are suggested, and a host that keeps entries holding them installs them. Page builder v0.13.0 also registers the `uamsweb_block_embedded_form` and `uamsweb_block_embedded_form_module` blocks, which the landing page blueprint offers.

## Tag

`{{ reusable_content_entry :entry="content" }}` takes an entry in the `entry` parameter and returns two values, each `null` when empty:

- `reusable_sets`: the entry's Bard sets (its `content` field).
- `reusable_blocks`: the entry's page builder blocks (its `page_builder` field).

The views loop the entry inside the tag, so the entry's own values stay in reach of the inner partials.

## Views

| View | Renders |
| --- | --- |
| `page_builder/_uamsweb_block_reusable_content_landing_page` | The block. |
| `sets/_reusable_content` | The set. |

A view of the same name in the host's `resources/views` wins over the add-on's.

## Configuration

Publish the file with `php artisan vendor:publish --tag=aether-reusable-content-config`. It has no settings yet.
