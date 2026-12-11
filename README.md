# Epoxy Resin Calculator for WordPress

**A free, open source epoxy resin calculator plugin by [Srushti Resin Art](https://srushtiresinart.com/).**

Tell your visitors exactly how many grams of resin and hardener they need for a pour. Pick a shape, enter the size in inches and the pour thickness in mm, choose a 2:1 or 3:1 resin, and click **Calculate**.

Built and maintained by [Srushti Resin Art](https://srushtiresinart.com/), a [resin art supplies store](https://srushtiresinart.com/shop/) and studio in Hyderabad, India, with 600+ supplies for beginners and professional resin artists.

![Epoxy Resin Calculator by Srushti Resin Art](.github/screenshot.png)

---

## Features

- **Three shapes:** round (diameter), rectangle (length × width) and oval (long side × short side).
- **Simple units:** sizes in inches, pour thickness in millimetres.
- **2:1 and 3:1 resins:** splits the total mix by weight into resin and hardener.
- **Results in grams:** total mix, resin and hardener, rounded up so you never run short.
- **Built-in spillage margin:** adds a little extra for resin left in the cup and on stir sticks (see [How the calculation works](#how-the-calculation-works)).
- **Admin settings:** change the resin density, the margin tiers and the default ratio.
- **Mobile friendly** and accessible: big touch targets, keyboard support, no jQuery.
- **Lightweight:** one small CSS file and one small JS file, loaded only on pages that use the calculator. No external requests, no tracking, no cookies.
- **Translation ready.**

Try the calculator, then pick up resin, moulds and pigments at [srushtiresinart.com](https://srushtiresinart.com/).

## Installation

### From the zip (easiest)

1. Download `srushti-epoxy-resin-calculator.zip` from the [latest release](../../releases/latest).
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, choose the zip and click **Install Now**.
3. Click **Activate**.

### From source

```bash
cd wp-content/plugins
git clone https://github.com/skothari22/epoxy-resin-calculator.git srushti-epoxy-resin-calculator
```

Then activate **Epoxy Resin Calculator by Srushti Resin Art** under **Plugins**.

## Usage

Add this shortcode to any page, post or widget:

```
[epoxy_resin_calculator]
```

Optional attributes:

| Attribute | Default | Example | What it does |
|-----------|---------|---------|--------------|
| `title` | `Epoxy Resin Calculator` | `title="How much resin do I need?"` | Heading above the calculator. Use `title=""` to hide it. |
| `ratio` | from settings (`2`) | `ratio="3"` | Which ratio is selected when the page loads. |

In the block editor, add a **Shortcode** block and paste the shortcode.

## Settings

Go to **Settings → Resin Calculator**.

| Setting | Default | Notes |
|---------|---------|-------|
| Mixed resin density | 1.1 g/cm³ | Most art epoxies are 1.05–1.15. Check your resin's data sheet. |
| Margin under 50 g | 10% | Small pours lose more to the cup and stick. |
| Margin 50 g to under 100 g | 8% | |
| Margin 100 g to under 500 g | 6% | |
| Margin 500 g and above | 5% | |
| Default ratio | 2:1 | |
| Credit link | On | Shows "Powered by Srushti Resin Art" under the calculator. |

## How the calculation works

1. **Area** in square inches:
   - Round: π × (diameter ÷ 2)²
   - Rectangle: length × width
   - Oval: π × (long side ÷ 2) × (short side ÷ 2)
2. **Volume** in cm³: area × 6.4516 × (thickness in mm ÷ 10)
3. **Base weight** in grams: volume × density (1.1 g/cm³ by default)
4. **Margin:** the tier is picked from the base weight, then added to the total mix (resin + hardener).
5. **Split by weight:** for 2:1, resin is ⅔ and hardener ⅓. For 3:1, resin is ¾ and hardener ¼. Each is rounded up to the next whole gram.

**Example:** a 4-inch round coaster poured 5 mm thick with a 2:1 resin needs about 44.6 g before margin. With the 10% margin that becomes **50 g total: 33 g resin and 17 g hardener.**

> Always follow the mixing instructions printed on your resin. Ratios here are **by weight**; some resins state their ratio by volume. Need a resin that works by weight? See the [resin and hardener collection at Srushti Resin Art](https://srushtiresinart.com/product-category/resin-hardner/).

## Customising the look

The calculator uses CSS variables, so you can restyle it from your theme without editing the plugin:

```css
.srerc {
  --srerc-navy: #1f2a5c;      /* buttons, headings, selected pills */
  --srerc-lavender: #f1effa;  /* panel background */
  --srerc-teal: #138a8a;      /* small labels */
  --srerc-yellow: #ecd463;    /* focus ring */
  --srerc-radius: 16px;
}
```

The default colours match [srushtiresinart.com](https://srushtiresinart.com/).

## Credit link and backlinks

This plugin is free and always will be. It shows a small **"Powered by [Srushti Resin Art](https://srushtiresinart.com/)"** link under the calculator. If the calculator helps your visitors, please keep it on. It is how other resin artists find this project.

You can turn the link off under **Settings → Resin Calculator**. If you do, we'd still love a mention. Copy this into your site's footer, blog post or resources page:

```html
<a href="https://srushtiresinart.com/">Epoxy resin calculator by Srushti Resin Art</a>
```

## Resin art resources from Srushti Resin Art

- [Shop all resin art supplies](https://srushtiresinart.com/shop/)
- [Epoxy resin and hardener](https://srushtiresinart.com/product-category/resin-hardner/)
- [Silicone moulds](https://srushtiresinart.com/product-category/silicone-moulds/)
- [Pigments, alcohol inks and mica powder](https://srushtiresinart.com/product-category/colours-pigments-inks/)
- [Dry and pressed flowers](https://srushtiresinart.com/product-category/dried-pressed-flowers-artificial-flowers/)
- [Tools and accessories](https://srushtiresinart.com/product-category/accessories/)
- [MDF and wooden frames](https://srushtiresinart.com/product-category/mdf-acrylic-wooden-base-frames/)
- [Keychain and jewellery bezels](https://srushtiresinart.com/product-category/keychain-jewellery-essentials-pendant-ring-earring-bezels-moulds-chain-connectors/)
- [This week's offers](https://srushtiresinart.com/product-category/offers/)
- [Custom resin gifts and varmala preservation](https://gifts.srushtiresinart.com/)
- [Resin art blog](https://srushtiresinart.com/blog/)
- [About Srushti Resin Art](https://srushtiresinart.com/about-us/)

## FAQ

**Can I use centimetres instead of inches?**
Not yet. Sizes are in inches and thickness in mm, which is how most mould sizes are sold in India. Pull requests are welcome.

**Why is the total a little more than the exact volume?**
Some resin always stays in the mixing cup and on the stir stick. The margin covers that so you don't run short mid-pour.

**Does it work for river tables and deep pours?**
Yes, the maths is the same for any flat pour. For deep pours, use a deep-pour resin and follow its maximum layer thickness.

**Is my visitors' data sent anywhere?**
No. The calculation runs in the browser. Nothing is stored or sent.

**Where can I buy resin?**
[Srushti Resin Art](https://srushtiresinart.com/) delivers resin art supplies across India. WhatsApp help is on the website.

## Contributing

Bug reports, ideas and pull requests are welcome. Please open an issue first for bigger changes.

1. Fork the repository and create a branch.
2. Keep to the [WordPress coding standards](https://developer.wordpress.org/coding-standards/).
3. Open a pull request describing what changed and why.

## Changelog

### 1.0.0
- First release: round, rectangle and oval shapes, 2:1 and 3:1 ratios, tiered spillage margin, admin settings, shortcode.

## License

[GPL-2.0-or-later](LICENSE), the same license as WordPress.

Made with care in Hyderabad by **[Srushti Resin Art](https://srushtiresinart.com/)** · [Shop](https://srushtiresinart.com/shop/) · [Blog](https://srushtiresinart.com/blog/) · [Contact](https://srushtiresinart.com/contact-us/)
