=== Sojlo - Minimum Order for WooCommerce ===
Contributors: motylanogha
Tags: woocommerce, minimum order, quantity, order rules, minimum quantity
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Requires Plugins: woocommerce
Stable tag: 1.1.10
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Set minimum, maximum and step quantity rules plus a minimum order total, enforced at the cart and checkout with notices that block checkout.

== Description ==

Sojlo adds quantity and spend rules to your WooCommerce store. You decide how many units of a product a customer has to buy, cap how many they may buy, sell in fixed pack sizes, and require a minimum order total before checkout is allowed. Rules can be set for a single product, a whole category, or every product at once.

The plugin checks the cart when an item is added and again at checkout. If a rule is not met, the customer sees a notice explaining what to change, and checkout stays blocked until it is fixed.

Source code and bug reports live on GitHub: [github.com/wppoland/sojlo](https://github.com/wppoland/sojlo)

What you can set up:

* Minimum quantity: require at least N units of a product before checkout.
* Maximum quantity: cap how many units a customer can buy.
* Step quantity: only allow multiples, for products sold in packs (for example, packs of 6).
* Minimum order total: require a cart subtotal before checkout is allowed.
* Notice wording: edit the message shown for each unmet rule, using tokens like {min}, {max}, {step}, {product} and {total}.

When more than one rule could apply to a product, the more specific one wins for each value: a product rule beats a category rule, and a category rule beats the global rule. Min, max and step are resolved separately, so you can mix them across scopes.

Other things worth knowing:

* Works with HPOS (custom order tables) and the Cart and Checkout blocks, as well as the classic cart and checkout. Validation reads the cart contents, so both layouts are covered.
* Settings screen follows the WordPress admin style and labels every field for keyboard and screen-reader use.
* No custom database tables. Deleting the plugin removes its two options and leaves the rest of your database untouched.
* No bundled libraries or jQuery on the settings screen.

Reporting a security issue: email security@wppoland.com, and under our [coordinated disclosure policy](https://plogins.com/security/) we acknowledge reports within 72 hours, assess within 5 working days, and aim to patch or withdraw a confirmed critical issue within 7 days. Security updates are provided for 5 years from the release of each major version.

== Sojlo Pro ==

Sojlo Pro is a separate paid plugin that extends Sojlo.

Included in Sojlo:

* Minimum quantity
* Maximum quantity
* Step quantity
* Minimum order total
* Rule precedence

Sojlo Pro adds:

* Rules on the product editor
* Per-role rules
* Scheduled rules
* Bulk import
* Conditional rules

The free edition is not a trial and its features stay available without a time limit.

* **Sojlo Pro** - [plogins.com/sojlo-pro/](https://plogins.com/sojlo-pro/)
* **Compare editions and pricing** - [plogins.com/sojlo-pro/pricing/](https://plogins.com/sojlo-pro/pricing/)
* **PRO documentation** - [plogins.com/sojlo-pro/docs/](https://plogins.com/sojlo-pro/docs/)

== Installation ==

1. Install and activate WooCommerce 8.0 or later.
2. Upload the `sojlo` folder to `/wp-content/plugins/`, or install the zip from the **Plugins > Add New > Upload Plugin** screen.
3. Activate the plugin through the **Plugins** screen.
4. Go to **WooCommerce > Sojlo** and add a rule (for example, a product with a minimum quantity of 3), or set a minimum order total.

== Frequently Asked Questions ==

= Documentation and links =

* **Documentation**: [plogins.com/sojlo/docs/](https://plogins.com/sojlo/docs/)
* **Plugin page**: [plogins.com/sojlo/](https://plogins.com/sojlo/)
* **Source code**: [github.com/wppoland/sojlo](https://github.com/wppoland/sojlo)
* **Bug reports and feature requests**: [github.com/wppoland/sojlo/issues](https://github.com/wppoland/sojlo/issues)


= Does it need WooCommerce? =
Yes. Sojlo is a WooCommerce extension and needs WooCommerce 8.0 or later active. If WooCommerce is missing, the plugin stays dormant and shows an admin notice.

= What happens if two rules cover the same product? =
Each value is resolved on its own. For min, max and step separately, a product rule overrides a category rule, which overrides the global rule. A field left at 0 means that value is not enforced.

= Does it work with the block-based cart and checkout? =
Yes. Rules are checked against the cart contents rather than a specific template, so the same notices appear and checkout is blocked whether you use the classic pages or the Cart and Checkout blocks.

= Can I change the wording shown to customers? =
Yes. Each notice has its own field on the settings screen. Tokens such as {min}, {max}, {step}, {product} and {total} are swapped in for the matching values.

= Can I turn rules off without deleting them? =
Yes. The Enforcement switch on the settings screen stops rules being applied at the cart and checkout while keeping them saved.

= What is left behind when I delete the plugin? =
The uninstall step deletes the `minimum_settings` and `minimum_db_version` options and the `minimum_pro_banner_dismissed` user meta (stored when an admin dismisses the PRO notice). There are no custom tables, so nothing else is added to or left in your database.


= Does this plugin work on WordPress Multisite? =

Yes. This plugin is compatible with WordPress Multisite. Network activate it or activate it on individual sites; each site keeps its own settings and data.

== Screenshots ==

1. Cart notice when the order total is below the minimum.
2. Settings under WooCommerce > Sojlo: minimum order total, quantity rules and messages.
3. The notice on a phone.
== External Services ==

Sojlo does not connect to any external services. Rules are evaluated against the cart on your own server, and the only data stored is two WordPress options, `minimum_settings` (your rules and notice wording) and `minimum_db_version`. The plugin sends no email and creates no custom database tables.

== Translations ==

Sojlo is fully translatable and ships the `sojlo.pot` template. Translations are delivered by WordPress.org language packs from translate.wordpress.org, which is where Polish, German and Spanish are being contributed; the package itself carries no compiled translation files.

== Privacy ==

Sojlo stores its settings in your WordPress database and shows rule notices to shoppers at the cart and checkout; it stores no shopper data, sets no cookies and sends no data off-site.

Full details: [plogins.com/sojlo/privacy/](https://plogins.com/sojlo/privacy/)

== Changelog ==

= 1.1.10 =
* Fixed: deleting the plugin now also removes the stored dismissal of the PRO notice from user profiles.

= 1.1.9 =
* Removed an unused field from the PRO notice config that still carried old release wording.

= 1.1.8 =
* PRO notice on the settings screen: cards corrected to what the PRO plugin does, and plainer wording.

= 1.1.7 =
* The Sojlo Pro notice describes conditional rules as they work: customer role, product or category in the cart, minimum subtotal or shipping country.

= 1.1.6 =
* Changed: quantity rules now cover exactly what the settings screen offers: all products, one product or one category. A rule with any other scope is ignored instead of being applied to every product.

= 1.1.5 =
* Fixed: cart messages now follow the shop language. Activating the plugin or saving the settings stored the default messages in the admin's language, so customers saw them untranslated; the fields now show the default as a placeholder.
* Fixed: saving the settings no longer copies a rule or order minimum an add-on applies to your own user role into the rules for every customer.

= 1.1.4 =
* Fixed: deleting the plugin on a multisite network now removes its settings from every site, not only the main one.

= 1.1.3 =
* Links point at the new plogins.com address and the renamed GitHub repository.

= 1.1.2 =
* The upgrade notice's "Coming soon" and "Get notified" labels are English source strings for every language; Polish sites used to get their own Polish source text, which translators in other languages then saw untranslated.

= 1.1.1 =
* The settings screen is reachable by a shop manager, but saving it went through options.php, which checks manage_options. A shop manager could fill the form in and be told they were not allowed to manage options for this site. Saving now uses the same capability as the menu.
* The sidebar upgrade promo follows the banner's dismissal, so dismissing it no longer leaves a permanent advert on the screen.

= 1.1.0 =
* Renamed to Sojlo. The WordPress.org review team asks a plugin name to lead with a distinctive, coined identifier rather than a generic descriptive word. Sojlo is Esperanto for a threshold. The text domain follows the name; the stored data, the settings and every hook are unchanged.

= 1.0.9 =
* Fixed: the PRO upgrade promo kept selling to people who had already bought the paid edition. Only the banner could be dismissed, so the sidebar promo and the locked feature cards followed a paying customer around for good. The promo now checks whether the paid edition is active and steps aside when it is.
* Fixed: arrow glyphs in the admin menu paths, and in the strings handed to translators. An arrow inside a translatable string makes the glyph every translator's problem and changes the layout in any locale that drops it.

= 1.0.8 =
* The translation template was regenerated. It still named an older version of the plugin and pointed at source lines that had since moved, which is what translation tools read to show a string in context.

= 1.0.7 =
* Renamed to Plogins Minimum - Minimum Order for WooCommerce so the name leads with the brand rather than a generic word, which is what the WordPress.org plugin review team asks for. The plugin slug is unchanged.

= 1.0.6 =
* Tested against WordPress 7.1. Verified by activating this build on a clean 7.1 install with WooCommerce 11.1, not by editing the header.

= 1.0.5 =
* Fixed the PRO promo on the settings screen quoting a price in PLN. PRO is priced and charged in EUR, so an admin on a Polish site was shown a zloty amount and then billed in euro, and the zloty figure was a fixed conversion that drifted from the real charge as the rate moved. The promo now shows the euro price that is actually taken.

= 1.0.3 =
* Fixed low-contrast admin headings under an OS dark-mode preference.

= 1.0.2 =
* Added bundled Polish, German and Spanish translations for the plugin interface.

= 1.0.1 =
* First stable release.

= 0.1.2 =
* Renamed to Plogins Minimum for WooCommerce for a more distinctive plugin name.

= 0.1.1 =
* Extension filters `minimum/rules` and `minimum/min_order_total` for add-ons such as Minimum Pro role rules.
* Role scope support in the rules engine (`role` slug on rule rows).

= 0.1.0 =
* Initial release. Per-product, per-category and global quantity rules (min, max, step), a minimum order total, and editable notice messages. Enforced on add-to-cart and at the cart and checkout. Compatible with HPOS and the Cart and Checkout blocks. No jQuery on the settings screen.
