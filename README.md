# Magento 2 B2B Customer Extension

Free Magento 2 extension that makes your store private: only logged-in customers can access the website.

Download and details: https://store.qaisarsatti.com/download/magento-2-b2b-customer-extension/

## Installation

1. Copy the files of this repository to `app/code/QaisarSatti/B2BCustomer/` in your Magento 2 root.
2. Run:

```bash
bin/magento module:enable QaisarSatti_B2BCustomer
bin/magento setup:upgrade
bin/magento cache:flush
```

## Limits

The extension guards storefront pages. It does not block Magento's GraphQL API, which can list products and prices to guests. If you do not use a headless storefront, block `/graphql` for guests at your web server.

## Changelog

**1.0.2**
- Fixed a crash on PHP 8.2 and later: in developer mode every storefront page showed an error.
- Removed a bypass that let anyone see the store by setting their User-Agent to "googlebot".
- The login page no longer shows a JavaScript error (its customer data request is allowed for guests).
- Settings tab is now named "Qaisar Satti Extensions" (current Magento showed raw HTML), and the "Enabled" label is spelled correctly.

**1.0.1**
- Guests can now use the forgot-password, reset-password and account-confirmation pages.
- Page names are matched case-insensitively.
- No warning on requests without a User-Agent header.

**1.0.0**
- First release.
