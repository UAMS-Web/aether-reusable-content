# Decision log

The canonical record of **why** this repository is the way it is: the reasoning and the **rejected alternatives** behind decisions that have closed. It is the guard against silently reopening a settled decision.

**Consult it before acting.** Before proposing a change, reopening a question, or picking an approach, check here first: the path under consideration may already be a decided-and-recorded one, or an explicitly rejected one. If it is, follow the record (or make the case to revisit it); do not quietly re-decide.

**When a seam closes, record the verdict in both places.** Capture the *what*, *why* and rejected alternatives **here** (the cross-ticket index) **and** in the GitHub issue's `## Decision` section (the per-ticket record), keeping the two in sync. This file does not replace the issue tracker, which stays the system of record for a single ticket's status.

See the [`design-decision-forks`](../.claude/rules/design-decision-forks.md) rule for how a fork is surfaced and driven to resolution before its verdict lands here.

## How to add an entry

Oldest first, one entry per closed decision, so **a new entry is appended to the end of the file**. Keep it terse; the issue carries the depth. Each entry is preceded by exactly one blank line, which `.claude/skills/decision-log/scripts/check-decision-log-order.mjs` enforces along with the date order. The file is marked `merge=union` in `.gitattributes`, so two branches that each append an entry merge without a conflict.

```markdown
## YYYY-MM-DD: <short decision title> (<#issue or area>)

**Decision.** <what was decided, in a sentence or two>

**Why.** <the reasoning that settled it>

**Rejected.** <the alternatives considered, and why each lost>

**Companion.** <link to the GitHub issue holding the full reasoning>
```

---

## 2026-11-28: Reusable content is its own add-on (repository setup)

**Decision.** The `reusable_content` collection moves out of the UAMS site into this add-on, `uams-web/aether-reusable-content` (namespace `UAMSWeb\Aether\ReusableContent`). This repository started from `UAMS-Web/statamic-addon-template` and holds only the scaffold until the collection moves in. It carries no synced files (`.agents/`, `.claude/`, `.cursor/` come from the first sync). It ships the MIT license the other add-ons carry: `LICENSE`, and `"license": "MIT"` in `composer.json`.

**Why.** The site is being divided into add-ons so each collection can be shared, referenced and contracted with the page builder without living in one application. The table of collections and their add-ons is the decision on `UAMS-Web/uams-statamic#1608`, which names `reusable_content` as this add-on's. The license is MIT, as the other add-ons carry it, ahead of the general decision from UAMS legal in `UAMS-Web/uams-statamic#261`.

**Rejected.** Leaving the collection in the site: it would stay unavailable to any other site. Putting it in the page builder add-on: the page builder takes blocks through a registry and requires none of the add-ons that supply them, so a collection is not placed inside it. Snapshotting the synced files into the repository: the sync delivers them, so a copy would start stale.

**Companion.** `UAMS-Web/uams-statamic#1608`, `UAMS-Web/aether-reusable-content#1`.

## 2026-11-29: The collection's blueprints, scopes, tag, block and set move here (UAMS-Web/aether-reusable-content#5)

**Decision.** The two `reusable_content` blueprints, the `ReusableContentBasicPageOnly` and `ReusableContentLandingPageOnly` scopes, the `ReusableContentEntry` tag, the block and set fieldsets and their two views move into this add-on from the site (the fieldsets and views were already in `aether-page-builder`). Every handle, scope handle and tag name is unchanged. The blueprints are served under `collections/reusable_content` with `Blueprint::addNamespace`, which needs the `statamic/cms` namespace patch. The block and set register from this add-on's provider with the page builder's `BlockRegistry`, in its `reusable_content` group, after every add-on has booted and only when the registry does not already hold the handle: `aether-page-builder` v0.1.0 still registers both with byte-identical fieldsets and views, and the registry refuses one handle with two fieldsets. The add-on's copy takes over when a page builder release drops its own. The blueprints import the page builder's `page_builder` and `article_with_sets` fieldsets by their `aether-page-builder::` handles, and `uamsweb_computed_content_usage` stays a host fieldset imported by its host handle.

**Why.** UAMS-Web/uams-statamic#1608 places `reusable_content` here and has each add-on register its own blocks and sets. `uamsweb_computed_content_usage` is shared with the `tables` and `calculators` collections and read by the site's content-usage computed fields, so it moves with those, not with this add-on (the page builder's shared fieldsets follow the same rule, UAMS-Web/aether-page-builder#6).

**Rejected.** Leaving the block and set in the page builder: its registry data says an entry moves out when the add-on that owns it registers it. Copying `uamsweb_computed_content_usage` into this add-on: three collections would then carry three copies of one fieldset. Moving the computed-field registrars (`ContentUsageComputedsRegistrar` and the reverse-reference classes): they serve `tables` and `calculators` too and stay with the site.

**Companion.** `UAMS-Web/aether-reusable-content#5`, `UAMS-Web/uams-statamic#1622`.

## 2026-12-07: Suggest `aether-tables` and `aether-clinical`, require neither (UAMS-Web/aether-reusable-content#54)

**Decision.** `composer.json` suggests `uams-web/aether-tables` and `uams-web/aether-clinical`, each with its reason, and the README and the wiki's reference say a host needs each one for reusable content entries holding the `table` Bard set or the three Find-a-Doc blocks (`uamsweb_block_fad_clinical_resources`, `uamsweb_block_fad_expertise`, `uamsweb_block_fad_locations`). Neither is required.

**Why.** The two blueprints offer whatever the page builder's registry holds. `aether-page-builder` v0.4.0 stopped registering the three Find-a-Doc blocks, which `aether-clinical` v0.4.0 or later registers, and v0.5.0 stopped registering the `table` set, which `aether-tables` v0.4.0 or later registers. A host without them loses the set and blocks from the reusable content pickers, and entries already holding them have nothing registered to edit or render them with. `suggest` is printed by Composer at install, where a README note is not read. The content that motivates it is small: in `UAMS-Web/wordpress-importer-exports` at `c78e3a8`, 18 of the 296 WordPress reusable blocks (`wp_block`, imported into `reusable_content`) hold a core `table` block and none holds a Find-a-Doc block. Those are WordPress source blocks; how the importer turns a `table` block into Statamic content was not read.

**Rejected.** Requiring both: the blueprints work without them, and a host with no table or Find-a-Doc content would install two add-ons it does not use. Documenting only: Composer would not mention either add-on at install.

**Companion.** `UAMS-Web/aether-reusable-content#54`, `UAMS-Web/aether-reusable-content#52`, `UAMS-Web/aether-reusable-content#47`.

## 2026-12-14: The `statamic/cms` floor is `^6.43.2` (#87)

**Decision.** `composer.json` requires `statamic/cms` `^6.43.2`, decided by the repository owner for every repository.

**Why.** The lowest-version CI leg installed the locked `6.43.2`, because `uams-web/patches-statamic-cms` requires that version exactly, so the declared floor of `6.35` was never tested.

**Rejected.** Keeping `^6.35` and removing the patch package in the leg: the add-on needs the blueprint-namespace patch that package carries.

**Companion.** `UAMS-Web/aether-reusable-content#87`.
