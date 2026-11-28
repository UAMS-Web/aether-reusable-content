# Decision log

The canonical record of **why** this repository is the way it is: the reasoning and the **rejected alternatives** behind decisions that have closed. It is the guard against silently relitigating a settled decision.

**Consult it before acting.** Before proposing a change, reopening a question, or picking an approach, check here first: the path under consideration may already be a decided-and-recorded one, or an explicitly rejected one. If it is, follow the record (or make the case to revisit it); do not quietly re-decide.

**When a seam closes, record the verdict in both places.** Capture the *what*, *why* and rejected alternatives **here** (the cross-ticket index) **and** in the GitHub issue's `## Decision` section (the per-ticket record), keeping the two in sync. This file does not replace the issue tracker, which stays the system of record for a single ticket's status.

See the [`design-decision-forks`](../.claude/rules/design-decision-forks.md) rule for how a fork is surfaced and driven to resolution before its verdict lands here.

## How to add an entry

Oldest first, one entry per closed decision, so **a new entry is appended to the end of the file**. Keep it terse; the issue carries the depth. Each entry is preceded by exactly one blank line, which `scripts/check-decision-log-order.mjs` enforces along with the date order. The file is marked `merge=union` in `.gitattributes`, so two branches that each append an entry merge without a conflict.

```markdown
## YYYY-MM-DD: <short decision title> (<#issue or area>)

**Decision.** <what was decided, in a sentence or two>

**Why.** <the reasoning that settled it>

**Rejected.** <the alternatives considered, and why each lost>

**Companion.** <link to the GitHub issue holding the full reasoning>
```

---

## 2026-11-28: Reusable content is its own add-on (repository setup)

**Decision.** The `reusable_content` collection moves out of the UAMS site into this add-on, `uams-web/aether-reusable-content` (namespace `UAMSWeb\Aether\ReusableContent`). This repository started from `UAMS-Web/statamic-addon-template` and holds only the scaffold until the collection moves in. It carries no synced files (`.agents/`, `.claude/`, `.cursor/` come from the first sync) and no `LICENSE`, and `composer.json` has no `license` field.

**Why.** The site is being divided into add-ons so each collection can be shared, referenced and contracted with the page builder without living in one application. The table of collections and their add-ons is the decision on `UAMS-Web/uams-statamic#1608`, which names `reusable_content` as this add-on's. The license waits on the general decision from UAMS legal in `UAMS-Web/uams-statamic#261`.

**Rejected.** Leaving the collection in the site: it would stay unavailable to any other site. Putting it in the page builder add-on: the page builder takes blocks through a registry and requires none of the add-ons that supply them, so a collection is not placed inside it. Snapshotting the synced files into the repository: the sync delivers them, so a copy would start stale. Copying a license from another add-on: legal has not decided which license applies.

**Companion.** `UAMS-Web/uams-statamic#1608`, `UAMS-Web/aether-reusable-content#1`.
