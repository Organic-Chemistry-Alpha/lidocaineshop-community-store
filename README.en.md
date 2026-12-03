# Lido Community Store

[Polski](README.md) · [Deutsch](README.de.md) · [English](README.en.md)

A free catalogue storefront based on the work developed for **lidocaineshop.com**. It includes a searchable catalogue, a collection field guide and the original store’s vacation mode.

This project is for people who cannot afford to commission their own website. You can download the code for free, adapt its design, run your own commercial store and redistribute your changes under the licence terms.

## Set up your own shop

You need WordPress with permission to install plugins and themes. You can start on your own computer for free. A public shop usually needs hosting, a domain, HTTPS and your own payment configuration. Your payment provider may charge transaction fees. Tested with WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.4 and MariaDB 11.8. [WooCommerce requirements](https://woocommerce.com/document/server-requirements/).

1. In your WordPress dashboard, open **Plugins → Add New Plugin**. Search for “WooCommerce”, install and activate it. Choose your country and currency in the setup wizard.
2. Download the [theme ZIP](https://raw.githubusercontent.com/Organic-Chemistry-Alpha/lidocaineshop-community-store/main/dist/lido-community-theme.zip). Open **Appearance → Themes → Add New Theme → Upload Theme**. Select the ZIP, install it and activate it.
3. Download the [plugin ZIP](https://raw.githubusercontent.com/Organic-Chemistry-Alpha/lidocaineshop-community-store/main/dist/lido-community.zip). Open **Plugins → Add New Plugin → Upload Plugin**, select the ZIP, install and activate.
4. Open **Tools → Lido Community Store**. Select **Polski**, **Deutsch** or **English** and click **Import store**. Tick the homepage box if you want to use the imported landing page as your homepage.
5. Open the storefront from the import confirmation. Replace the examples under **Products**. Adjust colours, header and footer in **Appearance → Editor**. Set up your own shipping zones, taxes and payments in **WooCommerce → Settings**. Complete a test order using your provider’s test mode before opening for sales.

## What you get

The importer creates **five pages and three sample products**. The pages cover home, catalogue, field guide, shipping and payment. Typing filters the displayed items, and submitting the form searches the full shop. Products use standard WooCommerce product pages, pricing, cart and checkout. Rerunning the import preserves existing items and manual edits. The language choice sets the kit’s interface and newly imported demo content. WordPress has its own site language setting.

The “i” button explains vacation mode. The catalogue and cart stay available. When enabled, the server blocks new orders and payments. Open **WooCommerce → Vacation mode**.

## Source code

[plugin](plugin) and [theme](theme) hold the editable sources for both installable packages. The release also includes **295 source files** from the original theme, overrides and **28 project modules**. They cover search, accessibility, delivery maps, SEO and scientific visualisation. You can import the full source without Git. Click **Code → Download ZIP**, extract the download and open a terminal in the project folder. This command verifies SHA-256 checksums and reconstructs the published source tree in an empty folder.

```sh
python3 tools/unpack-source.py community-source
```

On Windows, use `py` in place of `python3`. `python3 tools/build.py` rebuilds both installable ZIPs. Before importing, edit the demo copy under `languages/*.json` inside the plugin. You can edit previously imported products in WordPress.

The archives under [source](source) let you adapt individual features. Production modules can require particular templates, settings and other plugins. Integrate them individually on a test copy. The public kit uses neutral demonstration products. Customer and order data, addresses, account identifiers, externally supplied media, keys and service settings are excluded. Addresses under `example.invalid` in the archived code are configuration placeholders.

Complete matching PHP packages were unavailable for `oca-sekcja-naukowa 2.5.1` and `oca-editorial-studio 1.6.3`. The archives include the available `lido-sekcja-naukowa 1.12.2` module and recovered editor sources.

## Estimated cost to commission an equivalent site

This model dated 3 December 2026 estimates commissioning a comparable storefront from scratch. Rates are published provider examples. The **180–320 hours** are an effort assumption. Each range multiplies low effort by the low rate and high effort by the high rate. The figures are before tax and exclude brand value, domain, licensed content, advertising, ongoing maintenance and transaction fees. Installing the ready-made kit takes substantially less work.

| Market | Hourly rate | Estimated project cost |
|---|---:|---:|
| Poland | 200–250 PLN | **36 000–80 000 PLN** |
| Germany | 130–160 EUR | **23 400–51 200 EUR** |
| USA | 175–250 USD | **31 500–80 000 USD** |

| Workstream | Hours |
|---|---:|
| Discovery, design and information architecture | 25–45 |
| Theme, catalogue and interfaces | 40–70 |
| Features, integrations and data | 65–115 |
| Localisation, testing and handover | 50–90 |

Published rate references — [Webinity](https://webinity.com/pl/cennik/) · [Fluri](https://fluri.pl/programista-wordpress/) · [wp-agentur.de](https://wp-agentur.de/leistungen/preise/) · [Your WP Guy](https://ishouldbeyourwpguy.com/woocommerce-developer/).

## Operation and licence

If cart or checkout is missing, open **WooCommerce → Status → Tools** and create the default WooCommerce pages. Back up the shop before changing themes or applying major updates. Deactivation retains pages and products. Reactivating restores the shortcode views. Commercial use is permitted. Preserve notices and satisfy the licence terms when redistributing.

[GPL-2.0-or-later](LICENSE) · [Third-party notices](NOTICES.md) · [Checksums](SHA256SUMS) · [Source inventory](SOURCE.md)
