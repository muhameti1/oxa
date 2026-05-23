# Pricing

Tiered pricing grid. 1-5 tiers; mark exactly one as `highlight: true` for the "Popular" badge.

## Props

| Field | Type | Required |
|---|---|---|
| `heading` | string | no |
| `intro` | text | no |
| `currency` | string | no (`$`) |
| `period` | string | no (`/month`) |
| `tiers[].name` | string | yes |
| `tiers[].price` | string | yes — number (`29`) or string (`Custom`) |
| `tiers[].tagline` | text | no |
| `tiers[].features[].label` | string | yes |
| `tiers[].cta_text` | string | yes |
| `tiers[].cta_link` | url | yes |
| `tiers[].highlight` | bool | no |
