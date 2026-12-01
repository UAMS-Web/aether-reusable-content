Written against v0.1.0.

By the end of this page you will have one reusable content entry shown on a page through the page builder's Reusable Content block. The same steps apply to the Bard set, which is noted where it differs.

It assumes the add-on is installed (see [Installation (README)](https://github.com/UAMS-Web/aether-reusable-content#installation)) in a Statamic site that has the page builder add-on and the `reusable_content` collection.

## 1. Create a reusable entry

In the Control Panel, open the `reusable_content` collection and create an entry. Choose the blueprint that matches where the entry will be used:

- **Reusable Landing Page Content** holds page builder blocks. Use it with the page builder block.
- **Reusable Basic Page Content** holds an article with sets. Use it with the Bard set.

Give the entry a title, add its content, and save it. The Computed tab shows where the entry is in use once it is placed.

## 2. Place it on a page

Edit a page that uses the page builder. Add the **Reusable Content** block, then pick the entry in its **Reusable Landing Page Content** field. The field offers only entries that use the landing page blueprint, and takes one entry.

**Note:** in an article field, add the **Reusable Content** set instead. Its **Reusable Basic Page Content** field offers only entries that use the basic page blueprint.

## 3. See it on the page

Save the page and view it. The page shows the entry's content where the block sits, rendered with the same views as the page's own blocks.

## Go further

- [Task guide](Task-guide.md): reuse one entry on several pages and change it in one place.
- [Reference](Reference.md): every handle the add-on provides.
