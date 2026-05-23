# Hero

Above-the-fold introduction. Designed to be the first component on a landing page.

## Props

| Field | Type | Required | Description |
|---|---|---|---|
| `eyebrow` | string | no | Small label above the title. |
| `title` | string | yes | Primary headline. |
| `subtitle` | text | no | Supporting subhead. |
| `primary_cta_text` | string | no | Label of the primary call-to-action. |
| `primary_cta_link` | url | no | Link target of the primary CTA. |
| `secondary_cta_text` | string | no | Label of the secondary CTA. |
| `secondary_cta_link` | url | no | Link target of the secondary CTA. |
| `align` | enum (`left`,`center`) | no | Visual alignment. Defaults to `center`. |

## AI guidance

Use **exactly one** hero per page, as the first component. Pair with a `features`, `cta`, or `pricing` block immediately afterward.
