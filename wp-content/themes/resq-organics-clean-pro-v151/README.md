# ResQ Organics Clean Pro v1.5.1.0

A premium custom WooCommerce theme for the fresh ResQ Organics rebuild.

## What changed in v1.5.1

This version restores a cleaner, more professional mobile/tablet navigation treatment after the experimental v1.4 app bar felt too playful.

- Bottom app nav is hidden on desktop and only styled/shown on mobile/tablet.
- Bottom nav icons are clean inline SVGs instead of emoji-style symbols.
- Mobile quick nav uses a restrained segmented bar: **Pets**, **People**, **CBD**, **Menu**.
- Conditional Cart/Checkout rail still appears only when the cart has items.
- Mobile drawer keeps the same panel functionality but uses cleaner spacing, list surfaces, and less cartoon-like styling.
- Desktop mega menus keep the hover bridge so menus do not disappear while moving the mouse from the parent nav item into the dropdown.

## Install

1. Upload `resq-organics-clean-pro-v15.zip` in WordPress under Appearance > Themes > Add New > Upload Theme.
2. Activate **ResQ Organics Clean Pro**.
3. Install/activate WooCommerce and the ResQ Core plugin.
4. Keep the main nav concept as: **For Pets | For People | CBD | Bundles | Learn**.

## Architecture

The theme owns frontend layout, navigation, WooCommerce templates, product-card UI, mobile drawer UI, collection/Learn page templates, and compliance display surfaces.

The ResQ Core plugin owns product editor fields, FBT selectors, bundle relationships, CBD flags, claim risk fields, subscription eligibility, variation merchandising fields, and import-friendly product metadata.


## v1.5.1 Patch

- Moves mobile drawer, bottom app nav, and conditional cart rail outside the sticky header so fixed positioning anchors to the viewport instead of the header.
- Hardens mobile bottom nav CSS with bottom-pinned viewport rules and desktop-hide rules.
