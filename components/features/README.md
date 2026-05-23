# Features

Grid of 2-12 feature cards.

## Props

| Field | Type | Required | Description |
|---|---|---|---|
| `heading` | string | no | Section heading. |
| `intro` | text | no | Section intro paragraph. |
| `columns` | enum `2`/`3`/`4` | no | Grid column hint. Defaults to `3`. |
| `items[]` | array (2-12) | yes | List of cards. |
| `items[].icon` | string | no | One emoji, e.g. `⚡`. |
| `items[].title` | string | yes | Card title. |
| `items[].description` | text | yes | Card description. |

## AI guidance

Aim for **3-6 items** with concrete benefits (not generic adjectives). Each `description` should be one sentence under 140 characters.
