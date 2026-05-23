# Oxa — AI-native WordPress theme

A minimal rendering engine for **schema-driven, AI-generated websites** on WordPress.

> Oxa is *not* a page builder. It does not ship a visual drag-and-drop. It is the foundation that lets AI systems (Claude, OpenAI, etc.) generate, manage, and update WordPress sites through **predictable schemas** instead of free-form HTML.

The theme is paired with the [`oxa-ai`](../../plugins/oxa-ai/) plugin which handles the AI side: provider integrations, REST API, prompt orchestration, page generation.

---

## Architecture at a glance

```
AI (Claude/OpenAI)
       │  structured JSON
       ▼
  oxa-ai plugin
       │  validates against component schemas
       │  composes Gutenberg blocks
       ▼
  WordPress post_content
       │  <!-- wp:oxa/component {...} /-->
       ▼
  oxa theme
       │  ComponentRenderer ⇒ template.php
       ▼
       HTML
```

Two hard rules:

1. **AI never edits PHP, HTML, or block markup directly.** It only emits validated component JSON.
2. **The theme never makes network calls or knows about AI providers.** That is exclusively the plugin's job.

This separation is what makes the system safe to run on a live site and predictable for AI to operate.

---

## Component model

A component is a folder under `/components/<name>/` with four files:

```
hero/
├── schema.json   ← contract exposed to AI
├── template.php  ← server-side renderer
├── styles.css    ← scoped styles, lazy-enqueued
└── README.md     ← human + AI documentation
```

Adding a component requires zero theme code: drop a folder in, refresh, done. The `ComponentLoader` discovers it automatically.

### Schema shape

```json
{
  "name": "hero",
  "title": "Hero",
  "description": "Above-the-fold hero section…",
  "fields": {
    "title": { "type": "string", "required": true },
    "subtitle": { "type": "text",  "default": "" }
  }
}
```

Supported field types: `string`, `text`, `url`, `boolean`, `enum`, `array`, plus `item_schema` for nested arrays.

---

## Bundled components

| Name | Purpose |
|---|---|
| `hero` | Above-the-fold introduction |
| `features` | Grid of 2-12 feature cards |
| `testimonials` | Quote-card grid |
| `faq` | Disclosure-list FAQ |
| `cta` | Conversion call-to-action |
| `pricing` | 1-5 pricing tiers |
| `footer` | Brand + link columns |

Each has its own `README.md` with field-level docs and AI guidance.

---

## Design tokens

All visual decisions live in **`theme.json`** and **`assets/css/tokens.css`**. There is no SCSS pipeline — modern CSS custom properties cover everything we need with zero build step.

```css
:root {
  --oxa-bg: #ffffff;
  --oxa-primary: #111111;
  --oxa-fs-3xl: clamp(2.25rem, 4vw, 3.25rem);
  /* … */
}
```

Dark mode is automatic via `prefers-color-scheme` and can be forced with `data-oxa-theme="light"` on `<html>`.

---

## Requirements

- WordPress 6.4+
- PHP 8.3+
- A browser. No build step required for the theme itself.

---

## Install

```bash
cd wp-content/themes
git clone https://github.com/oxa/oxa-theme oxa
# Then activate "Oxa" in WP Admin → Appearance → Themes
```

Install the companion plugin from `../../plugins/oxa-ai/` for the AI side.

---

## License

MIT
