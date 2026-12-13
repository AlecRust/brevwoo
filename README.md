![Banner](.wordpress-org/banner-1544x500.png)

# BrevWoo [![Lint](https://github.com/AlecRust/brevwoo/actions/workflows/lint.yml/badge.svg)](https://github.com/AlecRust/brevwoo/actions/workflows/lint.yml)

> WordPress plugin that adds WooCommerce customers to Brevo lists.

Set default Brevo lists that customers are added to when they buy a product, and/or set lists for specific products.

## Features

- Add customers to specific Brevo lists based on products they buy
- Add customers to default Brevo lists when they buy any product
- Select when during checkout the customer is added to Brevo
- Contacts created in Brevo include [transactional attributes](https://help.brevo.com/hc/en-us/articles/10635646979218-Create-and-manage-transactional-attributes)
- Optional logging included to help debug any issues

## Installation

Install from the [WordPress Plugin Directory](https://wordpress.org/plugins/brevwoo/) or grab a ZIP from
[Releases](https://github.com/AlecRust/brevwoo/releases).

Once activated, add your [Brevo API key](https://developers.brevo.com/docs/getting-started#quick-start) at
**Settings > BrevWoo**.

### Requirements

- WordPress 6.4+
- PHP 8.2+
- WooCommerce 5.5+

## Development

Ensure you have the following installed:

- [Node.js](https://nodejs.org/) 26 LTS with npm 12
- [Composer](https://getcomposer.org/)
- [Docker](https://www.docker.com/)

Start a WordPress instance for developing this plugin:

1. `npm ci`
2. `composer install`
3. `npm run env start`

Log in at `http://localhost:8888/wp-admin` with username `admin` and password `password`.

Run `npm run lint` to check formatting and PHP code. Use `npm run env -- start --update` to refresh WordPress and the configured plugins, and `npm run env stop` to stop the site.
