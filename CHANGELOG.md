# Changelog

## v1.1.3

Released 2026-12-20.

- **Fixed: the running total showed the currency symbol as code.** Zen Cart stores the Euro and Pound symbols as `&euro;` and `&pound;`, and the total printed them exactly like that. The symbol now shows as the character, on every Zen Cart version.
- Tested on Zen Cart 2.0.2, 2.1.1 and 2.2.3, which are now in the manifest's list of supported versions.
- Nothing changes in the settings.

Upgrading: put the v1.1.3 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. Your settings are kept.

## v1.1.2

Released 2026-12-02.

- **readme.html is replaced by README.md.** The ReadMe button in Plugin
  Manager opens it inside the admin, for superusers only, in its own window
  (`index.php?cmd=attribute_pricing_manager_readme`); it is no longer a public
  file under `zc_plugins/`. The same README.md is at the root of the download.
- Nothing changes on the storefront or in the settings.
- The author is listed as myZenCartZone.com (dbltoe).

Upgrading: put the v1.1.2 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. Your settings are kept.

## v1.1.1

Released 2026-10-27.

- **Settings button in Plugin Manager.** Once the plugin is installed, its
  info panel has a Settings button that opens Configuration > Attribute
  Pricing Manager directly. It isn't shown before Install or after
  Uninstall. On 1.5.8, 2.0 and 2.1, which keep the panel they first saw, the
  installer saves it again at Install, Upgrade and Uninstall.
- The buttons are one row, ReadMe | Settings | Forum Thread | GitHub, a
  little narrower so all four fit on one line from a 1366px-wide window up
  ("Read Me" is now "ReadMe" and "Forum Support Thread" is now "Forum
  Thread").
- Nothing changes on the storefront or in the settings.

Upgrading: put the v1.1.1 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. Your settings are kept.

## v1.1.0

Released 2026-10-22.

- New setting **Include one-time charges in the total?** (default false, so
  nothing changes until it is turned on). When true, a one-time charge such
  as a gift box is added into the running total, once whatever the quantity,
  as the cart adds it, so the customer sees what the line will cost before
  clicking Add to Cart. The line beneath the total then reads "Includes
  one-time charge:" (new language constant `APM_TEXT_ONETIME_INCLUDED`).

Upgrading: put the v1.1.0 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. The upgrade adds the new setting; your
other settings are kept.

## v1.0.1

Released 2026-10-06.

- Plugin ID is now 2456, the ID the Zen Cart Plugins Library assigned on
  6 October 2026. It replaces 2258, which belonged to another plugin, so
  update notices in Plugin Manager now report this plugin.
- No code or settings changes. Upgrading is optional and only matters for
  update notices.

Upgrading: put the v1.0.1 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. On Zen Cart v2.2 and later the new ID is
picked up the next time Plugin Manager loads. On v1.5.8, v2.0 and v2.1 Zen
Cart records the ID only when it first sees the plugin; to set it there, run
`UPDATE plugin_control SET zc_contrib_id = 2456 WHERE unique_key = 'AttributePricingManager';`
in Admin > Tools > Install SQL Patches, which adds your table prefix itself
(in phpMyAdmin, add the prefix to `plugin_control`). It is not required.

## v1.0.0

First release.

- A running price on product pages that changes as the customer picks
  options, placed in front of the Add to Cart button. The stock
  "Starting at:" heading is hidden, written into, or left alone, per setting.
- Priced the way the shopping cart prices: base price with specials and
  sales, each attribute's delta (plus/minus prefixes, discounted attributes,
  price factors, quantity tiers), per-word and per-letter text pricing,
  one-time charges on their own line, tax per *Display Prices with Tax*, and
  the session currency's own format.
- Optional multiply-by-quantity with the product's quantity discounts.
- No AJAX endpoint and no template edits: the page is given its price data
  once and the browser does the adding up.
- Runs on Zen Cart v1.5.8 through v3.0.0 and PHP 7.4 through 8.5 from a
  single codebase.
