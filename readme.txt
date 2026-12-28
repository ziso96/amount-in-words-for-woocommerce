=== Amount in Words for WooCommerce ===
Tags: woocommerce, amount in words, invoice, azerbaijani, russian
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.1.0
License: GPL-2.0-or-later

Writes the WooCommerce order total in words, in Azerbaijani, English or Russian.

== Description ==

Adds a line under the order total, for example "On iki manat əlli qəpik", "Twelve dollars and fifty cents" or "Двенадцать рублей пятьдесят копеек".

* Order received page, My account and order emails
* Admin order screen
* Azerbaijani, English and Russian
* AZN, USD, EUR, GBP, TRY and RUB with full names; other currencies as "One hundred KZT 50/100"
* Refunds are subtracted from the amount

Settings: WooCommerce > Settings > General > Amount in words.

Developers can change the text with the `aiw_order_total_words` filter.

== Changelog ==

= 1.1.0 =
* Russian words, with the correct forms: "два рубля", "пять рублей", "две копейки".
* The admin texts are translated into Russian.

= 1.0.0 =
* First version.
