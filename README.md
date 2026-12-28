# Amount in Words for WooCommerce

[![tests](https://github.com/ziso96/amount-in-words-for-woocommerce/actions/workflows/tests.yml/badge.svg)](https://github.com/ziso96/amount-in-words-for-woocommerce/actions/workflows/tests.yml)

A WordPress plugin that writes the WooCommerce order total in words, in Azerbaijani, English or Russian. Invoices and payment papers often need this line, and WooCommerce does not have it.

![Order received page with the amount in words](docs/screenshot.png)

| Order total | Azerbaijani | English | Russian |
|---|---|---|---|
| 12.50 AZN | On iki manat əlli qəpik | Twelve manat and fifty qapik | Двенадцать манатов пятьдесят гяпиков |
| 1000.05 USD | Min dollar beş sent | One thousand dollars and five cents | Одна тысяча долларов пять центов |
| 100.50 KZT | Yüz KZT 50/100 | One hundred KZT 50/100 | Сто KZT 50/100 |

## Where it shows

- Order received page and My account
- Order emails, for the customer and for the shop
- Admin order screen

Refunds are subtracted, so the words always match the amount that is left.

## Installation

1. Download the zip from the [latest release](https://github.com/ziso96/amount-in-words-for-woocommerce/releases/latest).
2. In WordPress open **Plugins → Add New → Upload Plugin** and choose the zip.
3. Activate it. Settings are in **WooCommerce → Settings → General → Amount in words**.

Needs WordPress 6.5, WooCommerce and PHP 8.1 or newer. Tested with real orders on WordPress 7.2 and WooCommerce 11.4.1, with the block checkout and the new order tables (HPOS).

## Settings

- Language of the words: Azerbaijani, English or Russian (the site language by default)
- Show on order pages and emails
- Show on the admin order screen
- Write the coins even when they are zero

## How it works

- One filter, `woocommerce_get_order_item_totals`, covers the pages and the emails, so no theme templates are changed.
- AZN, USD, EUR, GBP, TRY and RUB have full names. Other currencies use the cheque style: `One hundred KZT 50/100`.
- An amount that cannot be written correctly with two decimals, such as 1.005 KWD, is left out instead of being shown wrong.
- Russian words follow the number and the gender: `два рубля`, `пять рублей`, `две копейки`.
- Azerbaijani words come from my own library, [php-az-number-words](https://github.com/ziso96/php-az-number-words).
- The admin texts are translated into Azerbaijani and Russian.

Change the text from your own code:

```php
add_filter( 'aiw_order_total_words', function ( $words, $order ) {
	return $words ? $words . ' only' : $words;
}, 10, 2 );
```

## Tests

```bash
php tests/run.php
```

The tests check fixed examples and also read the words of 120,000 numbers back into digits, in all three languages. They run on PHP 8.1, 8.3 and 8.4 in GitHub Actions.

## License

[GPL-2.0-or-later](LICENSE), like WordPress itself. The Azerbaijani number class is MIT.
