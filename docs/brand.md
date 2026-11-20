# ZAFFICO Brand Assets

## Files

| File | Use |
| --- | --- |
| `public/images/brand/zaffico-logo.jpg` | Full logo (tree and wordmark, stacked). Header, login page, documents. |
| `public/images/brand/zaffico-icon.png` | Tree only, 512 x 512. Browser tab icon (favicon) and small spaces. |
| `public/images/brand/zaffico-icon-gold.png` | Tree in brand gold on a transparent background. Website header, footer, hero and image placeholders. |
| `public/images/brand/zaffico-icon-white.png` | Tree in white on a transparent background. Faint decoration on green page banners. |

The gold and white versions were generated from `zaffico-icon.png` by turning the white background transparent. Replace them when ZAFFICO supplies official transparent files.

Reference them in Blade with `asset('images/brand/zaffico-logo.jpg')`. These files are part of the code and committed to Git; they are not uploaded through the CMS.

The current logo is a JPG with a white background, so it only works on white or very light backgrounds. Request these from ZAFFICO's designer for the website build:

- An SVG (vector) version of the logo, for sharp display at any size
- A PNG with a transparent background
- A white (reversed) version for use on the green footer and dark photos
- A horizontal version (tree beside the wordmark) for the site header, if one exists

## Colours

| Name | Hex | RGB | CMYK | Use |
| --- | --- | --- | --- | --- |
| Brand green | `#586F3D` | 88, 111, 61 | 65.18, 37.81, 88.38, 23.27 | Primary colour: buttons, links, headings, footer background |
| Brand gold | `#AFA34E` | 175, 163, 78 | 33.99, 28.37, 84.27, 2.26 | Accent: highlights, dividers, icons |

Websites use the hex/RGB values. The CMYK values are for print only.

### Where the colours are defined

- **Public website:** `resources/css/app.css` defines them as Tailwind theme colours, so templates use classes such as `bg-brand-green`, `text-brand-green`, `border-brand-gold`, and `text-brand-gold/80` (80% opacity). Change a colour there and it updates everywhere.
- **Admin panel:** `app/Providers/Filament/AdminPanelProvider.php` sets brand green as the primary colour. Filament generates the lighter and darker shades automatically. The admin header and login page show the tree icon with "ZAFFICO Admin", defined in `resources/views/filament/brand.blade.php` (the stacked logo is unreadable at header height).

### Accessibility

- White text on brand green has a contrast ratio of about 5.6:1, which passes WCAG AA for all text sizes.
- Brand gold on white is about 2.6:1, which is too low for body text. Use gold for decoration, large headings, or icons, not for paragraphs or small links.
- For small gold text on white (such as the labels above section titles), use the darker `brand-gold-700` (`#6F6730`, about 5.7:1).
- Brand gold on the dark green (`brand-green-900`) is about 5.4:1, so gold text is fine in the footer and hero.
