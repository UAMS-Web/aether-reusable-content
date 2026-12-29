One entry per symptom, as you meet it: the message or behavior, its cause, and the fix.

- [Listing the collection's blueprints fails](#listing-the-collections-blueprints-fails)
- [The Reusable Content block or set is missing from the page builder](#the-reusable-content-block-or-set-is-missing-from-the-page-builder)
- [The page shows the host's markup, not the add-on's](#the-page-shows-the-hosts-markup-not-the-add-ons)
- [Fixed](#fixed)

## Listing the collection's blueprints fails

Opening the collection's blueprints from the add-on fails, and the log holds:

```text
Undefined array key 0
```

**Cause:** the add-on serves its blueprints from an added namespace, and `statamic/cms` before 6.45.0, unpatched, fails when a collection lists blueprints from one.

**Fix:** update `statamic/cms` to 6.45.0 or later, which includes the fix (statamic/cms#15881). On an earlier version, register the `statamic-blueprint-namespace-slash.patch` patch from `uams-web/patches-statamic-cms` in the host, as the README's requirements describe.

## The Reusable Content block or set is missing from the page builder

The block or the set is not offered when editing a page.

**Cause:** the page builder's `blocks.disabled` or `sets.disabled` config list names the handle.

**Fix:** remove `uamsweb_block_reusable_content_landing_page` (block) or `reusable_content` (set) from the page builder's disabled lists. See [Reference](Reference.md) for the handles.

## The page shows the host's markup, not the add-on's

The block or set renders differently from the add-on's views.

**Cause:** a view of the same name in the host's `resources/views` wins over the add-on's.

**Fix:** remove the host's copy to use the add-on's views, or keep it on purpose and edit it there.

## Fixed

Problems fixed in a release stay here, with the release that fixed them, instead of being deleted. None yet.
