[![Visit LidocaineShop](./lidocaineshop-banner.svg)](https://lidocaineshop.com/)

[![Organic Chemistry Alpha Coin (OCAMOL) on Solana — open the project guide](./ocamol-banner.webp)](https://github.com/Organic-Chemistry-Alpha/ocamol-solana-guide)

**OCAMOL guides (PDF)** · ⭐ [Polski](https://github.com/Organic-Chemistry-Alpha/lidocaineshop-community-store/releases/download/v1.1.0/OCAMOL-PL.pdf) · ⭐ [English](https://github.com/Organic-Chemistry-Alpha/lidocaineshop-community-store/releases/download/v1.1.0/OCAMOL-EN.pdf) · ⭐ [Deutsch](https://github.com/Organic-Chemistry-Alpha/lidocaineshop-community-store/releases/download/v1.1.0/OCAMOL-DE.pdf) · ⭐ [Українська](https://github.com/Organic-Chemistry-Alpha/lidocaineshop-community-store/releases/download/v1.1.0/OCAMOL-UK.pdf)

# Lido Community Store

**Read this page in** · [Polski](README.md) · [English](README.en.md) · [Deutsch](README.de.md) · [Українська](README.uk.md)

> **[OCA Science Studio](https://lidocaineshop.com/sekcja-naukowa/?oca_lang=en)** · Rotate a molecule in 3D and compare it with its electrostatic potential map. [Support the project on Patronite](https://patronite.pl/oca-science-studio). Contributions fund free chemistry education tools and model validation.
>
> Compare [water](https://organicchemistryalpha.com/oca-science-films/?l=en#01) and [CO₂](https://organicchemistryalpha.com/oca-science-films/?l=en#02) in 32 seconds. [Rotate the models in Otwarta próba (in Polish)](https://organicchemistryalpha.com/oca-otwarta-proba/) · [All 30 films](https://organicchemistryalpha.com/oca-science-films/?l=en) · [Studio repository](https://github.com/Organic-Chemistry-Alpha/oca-science-studio)

**[Download the free LidocaineShop 1.1.0 installer · ZIP 872.9 MB](https://github.com/Organic-Chemistry-Alpha/lidocaineshop-community-store/releases/download/v1.1.0/LidocaineShop-1.1.0.zip)** · [SHA-256 checksums](https://github.com/Organic-Chemistry-Alpha/lidocaineshop-community-store/releases/download/v1.1.0/SHA256SUMS.txt)

The full catalogue includes 664 posts, 28 pages, a CAS number search, vacation mode and a store assistant. The science section includes videos and 86 sets of 2D, 3D and MEP illustrations.

Extract the ZIP and open `ZACZNIJ-TUTAJ.md`. Start with a new WordPress site and an empty database. The Polish guide `Dokumentacja/Klucze-i-integracje-PL.md` explains how to set up your own API keys, email and payment services.

A free catalogue storefront based on the work developed for **lidocaineshop.com**. It includes a searchable catalogue, a collection field guide and the original store’s vacation mode.

This project is for people who cannot afford to commission their own website. You can download the code for free, adapt its design, run your own commercial store and redistribute your changes under the licence terms.

[Support the project with a voluntary contribution](https://github.com/Organic-Chemistry-Alpha/store-installation-downloads#dobrowolne-wsparcie).

## Live demos and video walkthroughs

Explore each full 1.0.0 package from the visitor’s perspective after it has been imported into WordPress. Both demos work on a phone or computer without installation or sign-in. Both MP4 videos have on-screen Polish captions (H.264, 1920 × 1080, 30 fps).

These walkthroughs show the full installer ZIPs. The Community importer in this repository creates its own starter set of five pages and three sample products.

### LidocaineShop

[Explore the catalogue](https://lidocaineshop-podglad.lxlewy.chatgpt.site/) · [Watch the video (36 s)](https://lidocaineshop-podglad.lxlewy.chatgpt.site/film/LidocaineShop-1.0.0.mp4) · [Download the MP4 from this repository (3.9 MB)](./LidocaineShop-1.0.0.mp4?raw=1)

The imported home page opens as a catalogue in vacation mode. Search for `94-09-7` to find two entries that link to their respective PDF catalogue pages. Under **Urządzenia** (equipment), select the **SF-50L** and **SF-100L** glass reactors and choose **Porównaj** (compare) to see capacity, power, supply voltage and price side by side. Open a reactor’s detail card to select and download its PDF specification in one of eight languages.

**Video chapters**  
0:00 home page · 0:06 CAS lookup · 0:12 three equipment collections · 0:18 reactor selection · 0:23 comparison · 0:30 PDF documentation.

### Organic Chemistry Alpha

[Explore the shop](https://organic-chemistry-alpha-podglad.lxlewy.chatgpt.site/) · [Watch the video (40 s)](https://organic-chemistry-alpha-podglad.lxlewy.chatgpt.site/film/Organic-Chemistry-Alpha-1.0.0.mp4) · [Download the MP4 from this repository (4.6 MB)](./Organic-Chemistry-Alpha-1.0.0.mp4?raw=1)

The full edition includes **133 WooCommerce products and 151 variations**. Search for `pompa`, open **Pompa próżniowa z eksykatorem** (vacuum pump with desiccator), and set the quantity to two. The basket updates from €370 for one unit to **€740 for two**. It stores items in your browser. Taking orders and payments requires your own installation. Under **Modele** (models), search for acetic acid (`64-19-7`), rotate its 3D model, and switch to the molecular electrostatic potential (MEP) map.

**Video chapters**  
0:00 home page · 0:06 search · 0:12 pump details · 0:18 basket · 0:23 catalogue of 22 instruments · 0:29 3D model · 0:34 MEP map.

## Install the Community starter kit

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
