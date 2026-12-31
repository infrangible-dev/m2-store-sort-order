# Infrangible Store Sort Order

Sorts websites, stores and store views in the Magento admin by their sort order.

Websites and store views have a sort order in Magento, but most lists of the admin ignore it and show them in the order
in which they were created. In shops with many countries and languages, the right store view is hard to find.

## Features

The sort order is used everywhere in the admin where websites, stores or store views are listed, for example:

- the scope switcher of the configuration, products and categories
- the selection of store views in CMS pages, blocks and other forms
- filters and columns with store views in lists
- the websites of a product
- the website filter of the customer list

Details:

- Stores have no sort order of their own in Magento. They follow the lowest sort order of their store views.
- Entries with the same sort order keep their previous order.
- The storefront does not change. Magento already sorts the language switcher there.

## Configuration

The module has no settings. The sort order is set under Stores > All Stores for each website and store view.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-store-sort-order
bin/magento module:enable Infrangible_StoreSortOrder
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Store Sort Order is licensed under the MIT License - see the LICENSE file for details.
