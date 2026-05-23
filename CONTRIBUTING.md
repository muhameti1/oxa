# Contributing to the Oxa theme

See the [plugin's CONTRIBUTING.md](../../plugins/oxa-ai/CONTRIBUTING.md) for general conventions.

The most common contribution to the **theme** is a new component. The steps:

1. Create a folder under `components/<name>/`.
2. Add `schema.json` (see [docs/components.md](../../plugins/oxa-ai/docs/components.md)).
3. Add `template.php` that escapes every output (`esc_html`, `esc_url`, `esc_attr`).
4. Add `styles.css` for scoped styles.
5. Add `README.md` with usage notes and an "AI guidance" section.

No theme code needs to change. The loader will discover the folder on the next request.
