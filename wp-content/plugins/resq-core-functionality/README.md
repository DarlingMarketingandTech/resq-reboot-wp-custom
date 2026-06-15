# ResQ Core Functionality v1.1

Custom WooCommerce functionality for the ResQ Organics clean rebuild.

## Install

1. Make sure WooCommerce is active.
2. Upload `resq-core-functionality-v11.zip` from WordPress Admin > Plugins > Add New > Upload Plugin.
3. Activate **ResQ Core Functionality**.

## What this plugin owns

The theme stays focused on visual presentation. This plugin owns the product data that should survive theme changes:

- ResQ product editor fields
- Product badges
- Product benefit bullets
- Ingredient highlights
- Usage instructions
- Compliance notes
- CBD flags and age-gate flags
- Frequently Bought Together selectors
- Similar product selectors
- Bundle component selectors
- ResQ audience, concern, and routine taxonomies
- Variation-level merchandising fields for size ladders and CBD strengths

## New in v1.1

Variable products now get **ResQ variation merchandising fields** inside each WooCommerce variation panel:

- `_resq_variation_size_label`
- `_resq_variation_value_badge`
- `_resq_variation_short_note`
- `_resq_variation_supply_duration`
- `_resq_variation_price_per_unit_label`
- `_resq_variation_unit_size`
- `_resq_variation_cbd_mg_total`
- `_resq_variation_cbd_mg_per_serving`
- `_resq_variation_serving_count`
- `_resq_variation_best_value_flag`
- `_resq_variation_recommended_flag`

These fields are useful for product setups like:

- 2 oz = Trial Size
- 4 oz = Most Popular
- 8 oz = Best Value
- 500mg CBD = Daily Wellness
- 1000mg CBD = Stronger Support
- 2000mg CBD = Best Value

## Frontend variation helper

The plugin exposes selected variation data through WooCommerce's variation JSON and renders a fallback variation story box on variable product pages. Themes can also use the shortcode:

```txt
[resq_variation_story]
```

## Important CSV note

WooCommerce exports custom product metadata with `Meta:` columns when **Export custom meta** is checked. ResQ meta columns should use this pattern:

```txt
Meta: _resq_audience
Meta: _resq_variation_size_label
Meta: _resq_variation_best_value_flag
```

For variable products, the parent row should use `Type = variable`, and variation rows should use `Type = variation` with the `Parent` column pointing to the parent SKU or ID.

## Shortcodes

```txt
[resq_product_badges]
[resq_benefits]
[resq_fbt]
[resq_compliance_note]
[resq_variation_story]
```

## Version

1.1.0


## v1.2.0 - Import / Export Bridge

- Registers ResQ product and variation meta fields as WooCommerce CSV export columns.
- Adds predictable importer mapping options for `Meta: _resq_*` columns.
- Sanitizes imported ResQ checkbox, number, URL, textarea, and ID-list values.
- Adds WooCommerce → ResQ Import / Export reference screen listing supported CSV headers.
