=== RoughEst Instant Estimate Calculator ===
Contributors: connorontheweb
Donate link: https://www.paypal.com/ncp/payment/8PVJBG68LN47N
Tags: estimates, bidding, calculators, roughest, construction
Requires at least: 5.8
Tested up to: 7.2
Stable tag: 1.2.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

RoughEst Instant Estimate Calculator lets website visitors instantly calculate a rough price range for your services.

== Description ==

RoughEst Instant Estimate Calculator lets website visitors instantly calculate a rough price range for your services.

See the [official documentation and demo on ConnorOnTheWeb.com](https://connorontheweb.com/wordpress/roughest)

**To add a calculator to any post or page:**

1. In the block editor, click **+** and search for "RoughEst"
2. Insert **RoughEst Sqft Calculator** or **RoughEst Run Calculator**
3. Configure the settings in the right sidebar panel

Classic widgets are also supported for non-block themes via WP Admin > Appearance > Widgets.

---

This plugin adds two instant calculators:

### 1. Cost Per Square Foot Calculator

- The customer enters two values
- The plugin multiplies them together to get the square footage
- That number is multiplied by your cost per square foot
- A price range is calculated and displayed
- The range is a percentage above and below the total (e.g. 60% to 120%)

> ### Example (Cost Per Square Foot):
>
> - The customer types in '10' for both values
> - The plugin multiplies 10 x 10 and gets 100 square feet
> - Cost per square foot is set to $100, so 100 x $100 = $10,000
> - $10,000 is the base number used to calculate the range
> - Low range is set to 60%: 60% of $10,000 = $6,000
> - High range is set to 120%: 120% of $10,000 = $12,000
> - Displayed price range: $6,000 - $12,000

### 2. Cost Per Run (Single Value) Calculator

- The customer enters one value
- The plugin multiplies that number by your cost
- A price range is calculated and displayed
- The range is a percentage above and below the total (e.g. 60% to 120%)

> ### Example (Cost Per Run):
>
> - The customer types in '10' for the single value
> - Cost per run is set to $100, so 10 x $100 = $1,000
> - $1,000 is the base number used to calculate the range
> - Low range is set to 60%: 60% of $1,000 = $600
> - High range is set to 120%: 120% of $1,000 = $1,200
> - Displayed price range: $600 - $1,200

### RoughEst Instant Estimate Calculator supports concurrent instances

You can add these calculators as many times as you need. Each instance can have different values and labels. Both Gutenberg blocks and classic widgets are supported.

## What can you customize for each instance?

1. Main Title (above each instance)
2. Description (right below title)
3. Value Labels (default: length / width)
4. Output Label (label next to the result)
5. Cost-per Multiplier (number, default: 70)
6. Low Range Variance (percentage, default: 60%)
7. High Range Variance (percentage, default: 120%)
8. Currency Symbol (default: $)
9. Disclaimer (appears after calculation)
10. Error Message (appears if no values are entered)

== Frequently Asked Questions ==

= How can I use RoughEst on pages or posts? =

Click **+** in the block editor, search for "RoughEst," and insert either calculator block. No additional plugins are needed. See the top of the description for step-by-step instructions.

= Can you widen or narrow the price range? =

Yes. You can set both the low and high end of the range independently.

= Can you use the calculators multiple times on your website? =

Yes, both blocks and widgets support concurrent instances.

= Can you change the currency symbol on the calculator? =

Yes. Each calculator instance has a Currency Symbol setting in its configuration panel. The default is $, but you can set any symbol or prefix you need.

= How can I style the input characters to support my theme? =

Target the class .roughest-inputs

.roughest-inputs {
	color: #fff !important
}

= Where can I find technical support? =

Email [connor@connorontheweb.com](mailto:connor@connorontheweb.com) or visit [ConnorOnTheWeb.com](https://connorontheweb.com)

= Can you build custom features for our company? =

Yes, we are available for web development contracting. Visit [ConnorOnTheWeb.com](https://connorontheweb.com) or email [connor@connorontheweb.com](mailto:connor@connorontheweb.com) and let us know what you need.

== Screenshots ==

1. Example: Completed Cost Per Square Foot Calculator. This example is customized for the decking industry.
2. Example: Two customized RoughEst calculators in the sidebar of a post, RoughEst SQFT and RoughEst Run.
3. Widgets drag and drop panel. Here you can install one or many calculators and customize them all individually for each product or service.

== Changelog ==

= 1.2.0 =

- Verified compatibility with WordPress 7.2
- Blocks now use Block API version 3 and block.json metadata, for full compatibility with the iframed block editor
- Fixed block stylesheet not loading in the editor (wrong style handle)
- Security: the result is now written as text, so a currency symbol can no longer inject HTML
- Calculators now reject zero or negative values instead of showing a negative price range
- Pressing Enter in an input now calculates the estimate
- Widget cost per unit now accepts decimals (e.g. 12.50) instead of rounding down to a whole number
- Scripts and styles now load only on pages that show a calculator
- Blocks now support the Additional CSS class and other block wrapper settings
- Result and messages are announced to screen readers
- Fixed PHP notices for widgets saved by older versions
- Editor labels are now translatable; text domain now matches the plugin slug
- Refactored widgets and blocks to share one set of markup

= 1.1.1 =

- Updated plugin page URL to connorontheweb.com/wordpress/roughest

= 1.1.0 =

- Added Gutenberg block versions of both calculators (usable in any post, page, or template)
- Added configurable currency symbol per calculator instance (default: $)
- Improved input layout: value labels now display above their inputs with a two-column grid on wider screens
- Verified compatibility with WordPress 7.0
- Updated minimum PHP version to 7.4
- Fixed HTML syntax errors in widget output
- Fixed JavaScript variable scoping and removed debug logging
- Improved input sanitization and output escaping throughout
- Improved accessibility with focus styles and ARIA-friendly markup
- Added responsive CSS for mobile viewports
- Updated all documentation links and contact details
- Added deprecation hints to legacy widgets pointing to Gutenberg blocks

= 1.0 =

- Initial launch

== Upgrade Notice ==

= 1.2.0 =

WordPress 7.2 compatibility, a security fix for the price output, and blocks updated to the latest block API. Recommended for all users.

