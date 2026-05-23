# Theme architecture

The theme is **a renderer**, not a framework. It does three things:

1. Discovers components from `/components/` by folder convention.
2. Registers a single `oxa/component` dynamic block whose `render_callback` hands props to the component's `template.php`.
3. Loads design tokens from `theme.json` and component styles lazily.

Everything else — AI generation, validation, page persistence — lives in the [`oxa-ai`](../../../plugins/oxa-ai/) plugin.

## Files that matter

| Path | Purpose |
|---|---|
| `functions.php` | Bootstrap — requires the four files below. |
| `inc/setup.php` | `after_setup_theme` registrations (supports, menus, i18n). |
| `inc/enqueue.php` | Tokens + base + lazy per-component stylesheet registration. |
| `inc/component-loader.php` | `ComponentLoader::all()` reads every `components/<name>/schema.json`. |
| `inc/component-renderer.php` | Renders a component or a full layout. Applies schema defaults; templates handle escaping. |
| `inc/block-registry.php` | Registers the single `oxa/component` block + `oxa` editor category. |
| `inc/helpers.php` | Tiny utilities (`array_get`, `attr`, `data_attrs`). |
| `theme.json` | Design tokens (colors, type, spacing) for FSE. |
| `assets/css/tokens.css` | Same tokens as CSS custom properties for component CSS. |
| `assets/css/main.css` | Reset, typography defaults, layout primitives. |

## Why a single block?

If we registered one block per component, adding a new component would mean writing block code (JS + JSON) on top of the schema. With a single `oxa/component` block whose attributes are `{component, props}`, **adding a component is just a folder**. The renderer reads the schema, the block stores the data, and the loop is closed.

The trade-off is that the editor inserter doesn't show one card per component out of the box. A future editor sidebar can layer that on top of the same generic block.

## Lazy stylesheets

Every `components/<name>/styles.css` is *registered* on `wp_enqueue_scripts` but not enqueued. The renderer enqueues a component's stylesheet only when that component is actually rendered. Result: a page with `hero + features + cta` ships those three stylesheets and nothing else.

## Server-side rendering, always

Block `render_callback` runs on the server. The HTML returned to the browser is final. There is no client-side hydration step. If a component genuinely needs JS, it should:

- Print its own progressive enhancement script tag inside the template, or
- Register a behavior via `window.Oxa.register(name, selector, fn)` (see `assets/js/main.js`).

None of the bundled components need JS.
