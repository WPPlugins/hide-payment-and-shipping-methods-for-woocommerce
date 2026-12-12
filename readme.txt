=== Hide Payment & Shipping Methods by User Role for WooCommerce by B2BM ===
Contributors: woomanagers
Tags: hide payment methods, hide shipping methods, payment methods by user role, conditional payments, b2b
Requires at least: 5.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Hide payment methods and hide shipping methods by user role or for guests in WooCommerce, on both the classic checkout and the block checkout.

== Description ==

**Hide payment methods and hide shipping methods by user role in WooCommerce.** [Hide Payment & Shipping Methods by User Role for WooCommerce](https://b2bmanagers.com/extensions/payment-shipping-methods-by-role-for-woocommerce/), by B2B Managers, lets you choose which payment methods and which shipping methods each customer group is offered at checkout. Hide a payment gateway or a shipping method from any user role, or from guests who are not logged in, and WooCommerce simply stops offering it to them.

Different customers need a different checkout. Wholesale accounts on agreed terms should be able to pay by bank transfer or cheque, while retail customers pay by card. Cash on delivery is fine for repeat customers but risky for anonymous guests. Pallet freight is for trade buyers, not for someone ordering a single item. WooCommerce has no setting for payment methods by user role or shipping methods by user role, so every enabled method is shown to everyone. This plugin adds those conditional payment methods and conditional shipping methods from one settings screen, with no code and no rule builder to learn.

= How to hide payment methods and shipping methods =

Go to **WooCommerce → Payment & Shipping by Role**. The screen lists:

* Every payment method that is enabled in WooCommerce, with its gateway ID
* Every shipping method in every shipping zone, including the "Locations not covered by your other zones" zone

Next to each method, select the user roles it should be **hidden** from. Leave the list empty and the method stays visible to everyone. Save, and the rules apply to the cart and checkout straight away, including for customers who already have items in their cart.

That is the whole configuration: one matrix of payment methods, shipping methods and user roles.

= Features =

**Hide payment methods by user role**

* Hide or disable any enabled payment gateway for one or more user roles
* Restrict payment methods with any gateway plugin: direct bank transfer, cheque, cash on delivery, Stripe, PayPal, purchase order and any other payment gateway listed under WooCommerce → Settings → Payments
* Hide payment methods from guests (customers who are not logged in)

**Hide shipping methods by user role**

* Hide any shipping method (flat rate, free shipping, local pickup or a method added by another plugin) for selected user roles or for guests
* Rules are set per shipping zone, so the same "Flat rate" can stay visible in one zone and be hidden in another
* Applies wherever WooCommerce calculates shipping rates, including the cart and the checkout

**Any user role, including custom ones**

* Lists every role on your site: Customer, Subscriber, Shop manager and any custom role such as Wholesale Customer, Trade or Distributor created by a wholesale or membership plugin
* Guests are available as their own option, "Guest (not logged in)"

**Classic checkout and block checkout**

* Uses WooCommerce's own payment gateway and shipping rate filters, which the classic checkout and the block-based Cart & Checkout (Store API) both respect
* Declares compatibility with block-based Cart & Checkout and with High-Performance Order Storage (HPOS)

**Lightweight and safe**

* Two WooCommerce filters and one database option. No custom tables, no scripts on the storefront, no external requests and no tracking
* The admin area is left alone, so you can still pick any payment method when creating an order manually
* Settings are saved with a nonce check and a capability check (manage_woocommerce), and every value is validated against the real list of roles
* Deleting the plugin removes its option from the database, unless Payment & Shipping by Role Pro or the B2B Managers Suite still uses it

= Conditional payment methods: common use cases =

* **Bank transfer or cheque for wholesale only.** Offer Direct bank transfer and Check payments to your Wholesale Customer role and hide these payment methods from retail customers and guests.
* **Disable cash on delivery for guests.** Hide Cash on delivery from guests so only registered, known customers can use it.
* **Card payments for retail, invoice terms for trade.** Hide your card payment gateway from trade accounts that pay on terms, and hide the invoice or purchase order gateway from everyone else.

= Conditional shipping methods: common use cases =

* **Freight for trade accounts.** Show a pallet or freight shipping method only to B2B roles, and hide the shipping method from retail customers.
* **Local pickup for selected customers.** Keep local pickup for staff, wholesale or trade roles and hide it from the public.
* **Free shipping for members.** Show a free shipping method only to a members role and hide free shipping from everyone else.

= Who is it for? =

* Wholesale and B2B WooCommerce stores that sell to trade and retail customers from the same shop
* Hybrid B2B + B2C stores that need a different checkout for each customer group
* Distributors and manufacturers that offer freight or pallet delivery to trade accounts only
* Membership and members-only stores
* Any store that wants to restrict risky payment methods, such as cash on delivery, to known customers

= Free and Pro =

Everything described on this page is included in this free plugin, with no limits on roles, payment methods or shipping methods.

For stores that need more than role-based rules, [Payment & Shipping by Role Pro for WooCommerce](https://b2bmanagers.com/extensions/payment-shipping-by-role-pro-for-woocommerce/) is available from B2B Managers. It adds:

* Conditional payments based on cart value, country and basket contents, for example card payments only above a set order value or no cash on delivery outside your country
* Rules for named customer accounts
* "Show only where the conditions hold" rules, so a method appears only where you allow it
* A surcharge or a discount on a payment method, such as a card fee or a bank transfer discount, optionally limited to particular roles
* The same conditions for shipping methods
* Scheduled start and end dates

Pro reads the same settings, so your existing role rules carry over when you upgrade. The free plugin works on its own and does not require Pro.

= Part of the B2B Managers range =

This plugin is part of a free range of B2B and wholesale tools for WooCommerce by B2B Managers. Each plugin works on its own and they work well together:

* [Role Based Pricing for WooCommerce](https://wordpress.org/plugins/wmgrs-role-based-pricing-for-woocommerce/) — wholesale and trade prices by user role.
* [Tiered Pricing for WooCommerce](https://wordpress.org/plugins/wmgrs-tiered-pricing-for-woocommerce/) — quantity-based bulk discounts with a pricing table.
* [Hide Price and Add to Cart for WooCommerce](https://wordpress.org/plugins/hide-price-and-add-to-cart-for-woocommerce/) — hide prices and the Add to Cart button by role, user, product or category.
* [Quick Order Form for WooCommerce](https://wordpress.org/plugins/quick-order-form-for-woocommerce/) — a one-page bulk order form for repeat buyers.
* [Catalog Access Rules for WooCommerce](https://wordpress.org/plugins/wmgrs-catalog-access-rules-for-woocommerce/) — hide products or categories from guests or selected roles.
* [Minimum Order Quantity & Amount for WooCommerce](https://wordpress.org/plugins/wmgrs-minimum-order-quantity-amount-for-woocommerce/) — minimum quantities, pack sizes and a minimum order amount.
* [Request a Quote for WooCommerce](https://wordpress.org/plugins/wmgrs-request-a-quote-for-woocommerce/) — let customers request a quote instead of checking out.
* [Registration Form & Account Approval for WooCommerce](https://wordpress.org/plugins/wmgrs-registration-form-account-approval-for-woocommerce/) — custom registration fields and manual approval of new customer accounts.
* [Tax and VAT Exempt for WooCommerce](https://wordpress.org/plugins/wmgrs-tax-and-vat-exempt-for-woocommerce/) — VAT number field and tax-exempt customers.

= Documentation and support =

Documentation, setup guides and the full B2B Managers extension catalog are on [b2bmanagers.com](https://b2bmanagers.com/). For questions about this plugin, visit the [plugin page](https://b2bmanagers.com/extensions/payment-shipping-methods-by-role-for-woocommerce/) or use the wordpress.org support forum.

== Installation ==

1. In your WordPress admin, go to **Plugins → Add New**, search for "Hide Payment & Shipping Methods by User Role" and click **Install Now**. You can also upload the plugin folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** screen. WooCommerce must be installed and active.
3. Make sure the payment methods you want to control are enabled under **WooCommerce → Settings → Payments**, and that your shipping zones and methods are set up under **WooCommerce → Settings → Shipping**.
4. Go to **WooCommerce → Payment & Shipping by Role**.
5. For each payment method and shipping method, select the roles it should be hidden from. Hold Ctrl (Windows) or Cmd (Mac) to select more than one role. Choose "Guest (not logged in)" to hide a method from visitors who are not logged in.
6. Click **Save Settings**. The rules apply to the cart and checkout immediately.

== Frequently Asked Questions ==

= How do I hide a payment method for a specific user role in WooCommerce? =
Go to WooCommerce → Payment & Shipping by Role, find the payment method in the Payment methods table, select the role (or roles) it should be hidden from and click Save Settings. Customers with that role will no longer see the payment method at checkout.

= How do I hide a shipping method by user role? =
Use the Shipping methods table on the same screen. Each shipping method is listed with its zone, for example "United States — Flat rate". Select the user roles it should be hidden from and save.

= Can I hide payment methods or shipping methods from guests only? =
Yes. Every list includes "Guest (not logged in)". Select it to hide a method from visitors who are not logged in, while logged-in customers still see it.

= How do I disable cash on delivery for guests or for one user role? =
Find Cash on delivery in the Payment methods table and select "Guest (not logged in)", or the user role, in its hidden list. Cash on delivery is then no longer offered to them at checkout, and everyone else still sees it.

= How do I offer bank transfer or invoice payment to wholesale customers only? =
Find the payment method, for example Direct bank transfer, and select every role except your wholesale role, plus "Guest (not logged in)". Only wholesale customers are then offered that payment method.

= Does it work with the WooCommerce block checkout? =
Yes. The plugin uses WooCommerce's standard payment gateway and shipping rate filters, which the block-based Cart & Checkout respects through the Store API. The classic checkout and the block checkout behave the same way, and the plugin declares compatibility with block-based Cart & Checkout.

= Does it work with my payment gateway plugin? =
It works with any payment gateway that is enabled in WooCommerce, including Stripe, PayPal, Square, bank transfer, cheque, cash on delivery and purchase order gateways. Only enabled gateways are listed. If a payment gateway is missing, enable it under WooCommerce → Settings → Payments first.

= Can I hide a shipping method in one shipping zone but not in another? =
Yes. Rules are stored per shipping method instance, so each method in each zone has its own setting. The same "Flat rate" can be visible in one zone and hidden in another.

= Can I hide free shipping or local pickup by user role? =
Yes. Free shipping, local pickup and flat rate are listed like any other shipping method, once for each zone they are in. Select the roles each one should be hidden from.

= Are these conditional payment methods? Can I set conditions other than user role? =
The free plugin has one condition: the customer's user role, with guests as their own option. Conditional payments and conditional shipping based on cart value, country or basket contents are part of [Payment & Shipping by Role Pro](https://b2bmanagers.com/extensions/payment-shipping-by-role-pro-for-woocommerce/).

= Does it work with custom user roles such as Wholesale Customer? =
Yes. The settings screen lists every role registered on your site, including roles added by wholesale, membership or B2B plugins.

= What happens if a customer has more than one role? =
If any of the customer's roles is in a method's hidden list, the method is hidden for that customer.

= What happens if I hide every payment method from a role? =
Customers with that role will not be able to place an order, because WooCommerce has no payment method to offer them. Make sure each role and guests always keep at least one payment method and, for orders that need shipping, at least one shipping method.

= Can I still use a hidden payment method when I create an order in the admin? =
Yes. The rules only apply on the storefront. In the WordPress admin every enabled payment method stays available, so you can still create manual orders with any method.

= How can I test what a customer with a certain role sees? =
Log in with a test account that has that role, or open your store in a private browser window to see what guests see. As an administrator you see the checkout for the Administrator role.

= Do new rules apply to customers who already have a cart? =
Yes. Payment methods are checked every time the checkout loads, and saving the settings tells WooCommerce to work out shipping rates again, so customers see the new rules on their next page load. Shipping rates are also worked out again when a customer's role changes, for example when you approve them as a wholesale customer.

= Will new payment or shipping methods be hidden automatically? =
No. A newly added method is visible to everyone until you select roles for it on the settings screen.

= Does the plugin change prices or add fees? =
No. It only shows or hides payment and shipping methods. Payment method surcharges and discounts are available in [Payment & Shipping by Role Pro](https://b2bmanagers.com/extensions/payment-shipping-by-role-pro-for-woocommerce/).

= Is there a Pro version? =
Yes. [Payment & Shipping by Role Pro for WooCommerce](https://b2bmanagers.com/extensions/payment-shipping-by-role-pro-for-woocommerce/) adds conditions on cart value, country and basket contents, rules for named customers, "show only here" rules, payment surcharges and discounts, and scheduled rules. Everything described on this page is included in the free plugin.

= Is it compatible with HPOS? =
Yes. The plugin does not read or write order data and declares compatibility with WooCommerce High-Performance Order Storage.

= What happens to my settings if I delete the plugin? =
Deleting the plugin from the Plugins screen removes its single option (wmpsr_settings) from the database. If Payment & Shipping by Role Pro or the B2B Managers Suite is installed, the option is kept because they use it. Deactivating the plugin keeps your settings.

== Screenshots ==

1. Settings screen — every enabled payment method and every shipping method by zone, each with the user roles it is hidden from.
2. Block checkout for a wholesale customer — bank transfer and freight are offered, cash on delivery is hidden.
3. Block checkout for a guest — only Standard shipping and Cash on delivery are offered.

== Changelog ==

= 1.0.2 =
* Tweak: the plugin is now called "Hide Payment & Shipping Methods by User Role for WooCommerce by B2BM". Your settings are unchanged.
* Tweak: rewritten plugin description and FAQ.
* No functional changes.

= 1.0.1 =
* Brand: WooManagers is now B2B Managers. The plugin is now called "B2BM Hide Payment & Shipping Methods by User Role for WooCommerce", and the author name and links point to b2bmanagers.com. Your settings are unchanged.
* Fix: shipping rules now apply straight away to customers who already have a cart. Before, WooCommerce kept showing the shipping rates it had already worked out until the cart or address changed.
* Fix: shipping rates are worked out again when a customer's role changes, so a newly approved wholesale customer sees the wholesale shipping options at once.
* Tweak: uninstalling keeps your settings while Payment & Shipping by Role Pro or the B2B Managers Suite is installed, because they share them.
* Compatibility: tested with WooCommerce 11.2.

= 1.0.0 =
* Initial release.
* Hide payment methods by user role or for guests.
* Hide shipping methods per shipping zone by user role or for guests.
* Compatible with the classic checkout, the block-based Cart & Checkout and HPOS.

== Upgrade Notice ==

= 1.0.2 =
Renames the plugin to "Hide Payment & Shipping Methods by User Role for WooCommerce by B2BM". No functional changes.

= 1.0.1 =
Shipping rules now apply immediately to open carts and after a customer's role changes. Also rebrands to B2B Managers.

= 1.0.0 =
Initial release.
