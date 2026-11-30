# ZAFFICO Website Design

This document describes the public website's look and the layout of every page. The home page, header, footer and page banners are already built and can be viewed at `http://127.0.0.1:8000`. The other pages are shown below as wireframes. Once ZAFFICO approves them, Phase 5 builds them using the same design.

## 1. Design principles

- **Calm and trustworthy:** a government-owned forestry company. Plenty of white space, a restrained use of colour, no flashy effects.
- **Nature first:** brand green dominates, gold is the accent, and the tree icon is used as a recurring motif.
- **Photos do the talking:** large images from the gallery and news. Where no photo exists, a light green placeholder with the tree icon is shown, so a missing image never looks broken.
- **Readable on any phone:** layouts are designed for small screens first, then widen into columns on tablets and desktops.
- **Accessible:** meets WCAG 2.1 AA contrast. Every page has a "Skip to content" link, visible keyboard focus (a gold outline), and correct heading order.

## 2. Design system

### Colours

| Role | Colour | Tailwind class |
| --- | --- | --- |
| Primary (buttons, links, banners) | Brand green `#586F3D` | `bg-brand-green`, `text-brand-green` |
| Dark backgrounds (hero, footer) | Dark green `#26301B` | `bg-brand-green-900` |
| Light section backgrounds | Pale green `#F3F6EF` | `bg-brand-green-50` |
| Accent (icons, highlights, buttons on dark backgrounds) | Brand gold `#AFA34E` | `bg-brand-gold`, `text-brand-gold` |
| Small gold text on white | Dark gold `#6F6730` | `text-brand-gold-700` |
| Call-to-action band | Pale gold `#F8F6EA` | `bg-brand-gold-50` |
| Body text | Warm grey | `text-stone-700` |

The full palette, including all tints and shades, is in `resources/css/app.css`. Contrast rules are in [brand.md](brand.md).

### Typography

| Use | Font | Notes |
| --- | --- | --- |
| Headings and body | Palatino stack | `Palatino Linotype`, `Book Antiqua`, Palatino, then system serif fallbacks — defined in `resources/css/app.css` and the Filament admin theme |

Palatino is a system font (no web-font download), so pages load quickly and stay consistent with desktop publishing.

### Components

These are defined once in `resources/css/app.css` or as Blade components, and reused on every page.

| Component | Where | Description |
| --- | --- | --- |
| Contact bar | `components/site/top-bar.blade.php` | Thin dark green bar above the header with phone, email and address (as on the current site), plus social media links once added. On phones only the phone and "Email us" show. |
| Header | `components/site/header.blade.php` | White, sticky. Tree icon and `config('zaffico.name')` (Zaffico Plc). Desktop: Home, About, Plantations, Value addition, Resources (Careers, News, Gallery, Downloads), Contact us. Mobile: collapsible menu. |
| Home hero | `components/site/home-hero.blade.php` | Full-bleed slideshow; left panel shows per-slide caption title and body from `config('zaffico.hero_images')`, synced by JS. Five corporate quick links in a slim bar below. |
| Careers | `pages/careers/*` | `/careers` lists published openings; each role has a detail page with apply-by-email (or external URL). Intro and how-to-apply text are edited in Filament under **Careers → Careers page**. |
| About dropdown | `components/site/header.blade.php`, items in `config/zaffico.php` (`about_menu`) | Hovering or clicking "About" opens a panel of six links, each with an icon and one-line description: About Us, Our Background, Corporate Philosophy, Director's Message, Board Members, Management Team. Works with the keyboard (Enter opens, Escape closes). On phones it is an expandable list inside the menu. |
| Footer | `components/site/footer.blade.php` | Dark green, with the same wording as the current site's footer: tree logo with company name and "Timber is Our Business", vision, mission, social media icons (hidden until URLs are added), "About us" links, CMS plantation links, contact details, copyright. |
| Plantations index | `pages/plantations/index.blade.php` | Card grid with tree icon, location, excerpt; no photos. |
| Plantation page | `pages/plantations/show.blade.php` | Two-column layout: excerpt callout and CMS body on the left; sticky plantation sidebar on the right (mobile jump select). |
| Plantation nav | `components/site/plantation-nav.blade.php` | Sidebar list with tree icons; active plantation in brand green. |
| Value addition | `pages/value-addition/index.blade.php`, `show.blade.php` | Hub plus per-facility pages (pole treatment plant, sawmill, particleboard factory); header dropdown mirrors plantations. CMS sections grouped via `value_addition_menu` in config. |
| Page banner | `components/site/page-header.blade.php` | Green band at the top of every inner page with breadcrumb, page title and optional introduction. |
| News card | `components/site/news-card.blade.php` | Cover image, date, title, excerpt, "Read more". The whole card is clickable. |
| Buttons | `.btn` with `.btn-primary`, `.btn-gold`, `.btn-outline`, `.btn-outline-light` | Rounded "pill" buttons. Gold and light outline are for dark backgrounds. |
| Section label and title | `.eyebrow`, `.section-title` | Small uppercase gold label above each section heading. |
| Card | `.card` | White box with rounded corners and a soft shadow on hover. |
| Icons | `components/site/icon.blade.php` | Simple line icons, including forestry icons (tree, pole, timber, seedling). |

### Company details

The company name, tagline, summary texts, contact details, social links and the "What we do" activities are in `config/zaffico.php`, so they are written once and shown wherever needed. Values marked `PLACEHOLDER` must be confirmed by ZAFFICO before launch.

## 3. Page layouts

Every page uses the same header and footer. The wireframes below show the content between them. On phones, columns stack vertically in the order shown.

### Home (built)

```
+--------------------------------------------------------------+
| HERO (dark green)                                            |
|  LEGAL NAME (gold)                        (  gold tree   )   |
|  Tagline, large                           (  in circles  )   |
|  Short introduction                                          |
|  [About ZAFFICO ->]  [Latest news]                           |
+--------------------------------------------------------------+
| ABOUT US                                                     |
|  [ photo from gallery ]     ABOUT US                         |
|                             Heading                          |
|                             Short text   Learn more ->       |
+--------------------------------------------------------------+
| WHAT WE DO (pale green)                                      |
|  [tree]        [pole]        [timber]      [seedling]        |
|  Plantation    Treated       Sawn          Seedlings and     |
|  forestry      poles         timber        nurseries         |
+--------------------------------------------------------------+
| LATEST NEWS                                    [All news]    |
|  [news card]      [news card]      [news card]               |
+--------------------------------------------------------------+
| GALLERY (only if albums exist)              [View gallery]   |
|  [album photo]    [album photo]    [album photo]             |
+--------------------------------------------------------------+
| CALL TO ACTION (pale gold)                                   |
|  Have a question?                 [Contact us] [phone]       |
+--------------------------------------------------------------+
```

A row of key figures (for example hectares planted or poles treated) can be added under the hero once ZAFFICO provides verified numbers.

### Our Background (built)

A separate page at `/about/background`, reached from "Our Background" in the About dropdown and "Background" in the footer. Static content maintained by developers in `resources/views/pages/about/background.blade.php`; images are in `public/images/background/`.

```
| PAGE BANNER: Our Background  (breadcrumb: Home / About us /) |
+--------------------------------------------------------------+
|  WHO WE ARE                     [1982      ] [50,000 ha ]    |
|  Zambia's largest forestry      [140,000   ] [LuSE      ]    |
|  company. Intro paragraph       (key facts)                  |
+--------------------------------------------------------------+
|  KEY MILESTONES (vertical line down the middle)              |
|  Text: Listed on LuSE      (2020)   [ LuSE photo ]           |
|  [ pole plant photo ]      (2017)   Text: Diversification    |
|  Text: New plantations     (2017)   [ planting photo ]       |
|  [ aerial photo ]          (2014)   Text: Acreage            |
|  Text: Incorporated        (1982)   [ original logo ]        |
+--------------------------------------------------------------+
|  CONTINUE EXPLORING: cards linking to the other About items  |
+--------------------------------------------------------------+
```

On phones the line moves to the left edge and each milestone shows its photo above the text.

### About us

The About page (`/about`, copy in `config/about.php` and `resources/views/pages/about.blade.php`) is fixed in version 1.0 — not edited in the CMS. Our Background is a separate page (see above). Sections match the About dropdown and footer links; each item jumps to its anchor on the About page.

```
| PAGE BANNER: About us                                        |
|  Jump to: About Us | Philosophy | Message                    |
+--------------------------------------------------------------+
|  ABOUT US (#overview)                                        |
|  Subsidiary of IDC Zambia, what we do       [ photo ]        |
|  [ Vision ]        [ Mission ]                               |
+--------------------------------------------------------------+
|  CORPORATE PHILOSOPHY (#philosophy)                          |
|  [ value ]   [ value ]   [ value ]   [ value ]               |
+--------------------------------------------------------------+
|  DIRECTOR'S MESSAGE (#directors-message)                     |
|  [ photo ]   "Message text ..."                              |
|              Name, title                                     |
+--------------------------------------------------------------+
|  Meet our Board and Management ->  (link to Team)            |
|  Read our Background ->  (link to /about/background)         |
+--------------------------------------------------------------+
```

### News list

```
| PAGE BANNER: News                                            |
+--------------------------------------------------------------+
|  [news card]      [news card]      [news card]               |
|  [news card]      [news card]      [news card]               |
|  [news card]      [news card]      [news card]               |
|              < 1  2  3  Next >                               |
+--------------------------------------------------------------+
```

- 9 articles per page, newest first. Only published articles appear.
- If there are no articles yet, a friendly "News articles will appear here soon" message is shown.

### News article

```
| PAGE BANNER: Article title  (breadcrumb: Home / News / ...)  |
|              Date published                                  |
+--------------------------------------------------------------+
|  [ cover image, full width of text column ]                  |
|                                                              |
|  Article body (headings, lists, images from the editor)      |
|  Text column limited to a comfortable reading width          |
|                                                              |
|  <- Back to news                                             |
+--------------------------------------------------------------+
|  MORE NEWS                                                   |
|  [news card]      [news card]      [news card]               |
+--------------------------------------------------------------+
```

### Gallery

```
| PAGE BANNER: Gallery                                         |
+--------------------------------------------------------------+
|  [album photo]    [album photo]    [album photo]             |
|   Title, n items   Title, n items   Title, n items           |
|              < 1  2  Next >                                  |
+--------------------------------------------------------------+
```

### Gallery album

```
| PAGE BANNER: Album title  (breadcrumb: Home / Gallery / ...) |
|              Album description                               |
+--------------------------------------------------------------+
|  [img] [img] [img] [img]                                     |
|  [img] [video >] [img] [img]                                 |
+--------------------------------------------------------------+
```

- Clicking a photo opens it full screen (a "lightbox") with captions and next/previous arrows. It works with the keyboard (arrows and Escape) and with swiping on phones.
- Videos show a play icon and open the YouTube or Vimeo player.

### Corporate governance (built)

Dedicated page at `/corporate-governance` (CEC-style: overview prose, then board photos, then management). Reached from the About dropdown (`#overview`, `#board`, `#management`). `/team` redirects here. Content comes from the Team CMS resource: only active members, in the order set by admins.

```
| PAGE BANNER: Corporate governance                            |
|  Jump to: Governance overview | Board of Directors | Mgmt    |
|  OVERVIEW (#overview) — how we are governed (config copy)    |
+--------------------------------------------------------------+
|  BOARD OF DIRECTORS (#board)                                 |
|  [photo]        [photo]        [photo]        [photo]        |
|  Name           Name           Name           Name           |
|  Position       Position       Position       Position       |
|  "Read biography" when a bio is set                          |
+--------------------------------------------------------------+
|  MANAGEMENT TEAM (#management)                               |
|  [photo]        [photo]        [photo]        [photo]        |
|  Name, Position ...                                          |
+--------------------------------------------------------------+
|  Biography pop-up: photo, name, position, bio paragraphs     |
+--------------------------------------------------------------+
```

- Members without a photo show the tree placeholder.
- Members without a biography are shown but are not clickable.
- If both sections are empty, a "profiles are being prepared" message is shown.

### Downloads

```
| PAGE BANNER: Downloads                                       |
+--------------------------------------------------------------+
|  Jump to: Annual reports | Policies | Brochures | Other      |
|                                                              |
|  ANNUAL REPORTS                                              |
|  [PDF]  Annual Report 2025     12 Mar 2026  2.4 MB [Download]|
|  [PDF]  Annual Report 2024     08 Apr 2025  2.1 MB [Download]|
|                                                              |
|  POLICIES                                                    |
|  [PDF]  Procurement Policy     02 Feb 2026  640 KB [Download]|
+--------------------------------------------------------------+
```

- Documents are grouped by category, newest first within each group. Empty categories are hidden.
- Each row shows the file type, title, publish date and size. On phones each row becomes a small card.

### Contact us

```
| PAGE BANNER: Contact us                                      |
+--------------------------------------------------------------+
|  [ Visit us   ]  [ Call us    ]  [ Email us   ]  [ Hours  ]  |
|  [ Address    ]  [ Phone      ]  [ Email      ]  [ Mon-Fri]  |
+--------------------------------------------------------------+
|  [ Google map of the head office, full width ]               |
+--------------------------------------------------------------+
```

- Phone numbers and email addresses are links, so visitors on phones can call or email with one tap.
- A contact form is not part of version 1.0 (see the SRS); it is planned for version 2.

### Error pages

"Page not found" (404), "Something went wrong" (500), and "Service unavailable" (503, maintenance) use the same header and footer, a short friendly message, `noindex` for search engines, and buttons back to the home page and to News. Templates live in `resources/views/errors/` and share `components/site/error-state.blade.php`.

## 4. Responsive behaviour

| Screen | Width | Layout |
| --- | --- | --- |
| Phone | under 640 px | One column. Menu behind a menu button. Buttons full width where helpful. |
| Tablet | 640 to 1023 px | Two columns for cards. Menu still behind the menu button. |
| Desktop | 1024 px and wider | Full menu in the header. Three or four columns for cards. Content limited to 1280 px wide and centred. |

## 5. Approval

Please confirm or request changes to:

1. The overall look (colours, fonts, header, footer) as built on the home page.
2. The page layouts above.
3. The company details marked `PLACEHOLDER` in `config/zaffico.php`.

Also requested from ZAFFICO: the About page text, real photos, and the logo files listed in [brand.md](brand.md).

Optional extras that are not in the SRS and can be added on request: a search box on the News page, and social media share buttons on news articles.
