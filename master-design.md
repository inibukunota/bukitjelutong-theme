# Design System Foundations

A practical foundation for a GOV.UK-inspired design system. Use the structure and principles, but replace GOV.UK branding, typeface, and exact visual identity with your own accessible equivalents.

## 1. Page template

The page template is the shared shell for every page. It separates global layout from page-specific content.

### Structure

```text
<html>
  <head>
    Metadata
    Page title
    Language
    Favicon and theme icons
    CSS / assets
  </head>

  <body>
    Skip link
    Header
      Logo / product name
      Primary navigation
      Service status or phase banner
    Main
      Breadcrumbs or back link
      Page content
    Footer
      Support links
      Legal links
      Copyright
  </body>
</html>
```

### Required elements

- **Skip link:** lets keyboard users jump directly to the main content.
- **Header:** contains the product name and primary navigation.
- **Main content:** all unique page content belongs inside a `<main>` element.
- **Footer:** contains support, legal, privacy, accessibility, and copyright links.
- **Metadata:** page title, description, language, favicon, and social sharing metadata.

### Design rules

- Use one consistent shell across all pages.
- Put page-specific content inside `<main>`.
- Keep global navigation and footer links consistent.
- Make the skip link visible when focused.
- Use semantic HTML landmarks: `header`, `nav`, `main`, and `footer`.
- Allow pages to override optional areas such as breadcrumbs, banners, navigation, and footer links.

### Example component API

```jsx
<PageLayout
  title="Apply for a licence"
  description="Apply for a licence online."
  serviceName="Licensing Service"
  navigation={navigation}
  breadcrumbs={breadcrumbs}
>
  <Page content goes here />
</PageLayout>
```

## 2. Layout

The layout system is mobile-first and grid-based. It creates readable, predictable page structures across screen sizes.

### Core principles

- Design for small screens first.
- Use a maximum content width, typically around 1020px.
- Keep main reading content in a narrow, readable column.
- Design for screen sizes, not individual devices.
- Use grids to arrange content, not fixed pixel-based layouts.

### Recommended layouts

| Layout | Use |
|---|---|
| Two-thirds | Default main content column |
| Two-thirds plus one-third | Main content with sidebar |
| Full width | Tables, maps, dashboards, or wide content |
| Half plus half | Two equal content areas |
| One-third plus two-thirds | Narrow supporting column beside main content |
| One-quarter plus three-quarters | Compact filter or sidebar beside main content |

### Page structure

```text
Width container
  Back link / breadcrumbs / status banner

  Main wrapper
    Grid row
      Content column(s)
```

### Grid system

Use a row that contains one or more columns:

```text
Row
  Column two-thirds
  Column one-third
```

Available widths:

- Full
- One-half
- One-third
- Two-thirds
- One-quarter
- Three-quarters

### Responsive variants

Support breakpoint-specific classes:

```text
column-one-half
column-two-thirds-from-desktop
```

Example: a column can be 50% on tablet and 66.66% on desktop.

### Implementation

Create these primitives:

- `Container`
- `Main`
- `Grid`
- `Column`
- `Stack`
- `Inline`
- `Sidebar`

## 3. Spacing

Use a limited spacing scale instead of arbitrary pixel values. GOV.UK uses a responsive scale that increases on larger screens, plus a static scale for fixed spacing.

### Spacing scale

| Token | Small screen | Large screen | Static |
|---|---:|---:|---:|
| `space-0` | 0 | 0 | 0 |
| `space-1` | 5px | 5px | 5px |
| `space-2` | 10px | 10px | 10px |
| `space-3` | 15px | 15px | 15px |
| `space-4` | 15px | 20px | 20px |
| `space-5` | 15px | 25px | 25px |
| `space-6` | 20px | 30px | 30px |
| `space-7` | 25px | 40px | 40px |
| `space-8` | 30px | 50px | 50px |
| `space-9` | 40px | 60px | 60px |

### Usage

- Use responsive spacing by default.
- Use static spacing only when spacing must remain fixed at every screen size.
- Use spacing tokens for margins, padding, gaps, and component spacing.
- Do not introduce arbitrary values such as `13px` or `27px`.

### Example tokens

```text
space-1: 5px
space-2: 10px
space-3: 15px
space-4: 15px / 20px
space-5: 15px / 25px
space-6: 20px / 30px
space-7: 25px / 40px
space-8: 30px / 50px
space-9: 40px / 60px
```

## 4. Section break

A section break visually or semantically separates major groups of content.

### Types

| Type | Purpose |
|---|---|
| Invisible | Adds spacing only |
| Visible | Adds spacing and a horizontal rule |

### Usage

Use section breaks between major content groups, such as:

- Form sections
- Page sections
- Content categories
- Related content groups

Do not use them between every paragraph or small UI element.

### Example

```html
<hr class="section-break section-break--visible section-break--xl">
```

### Component API

```text
SectionBreak
  spacing: default | medium | large | xl
  visible: boolean
```

## 5. Typeface

GOV.UK uses GDS Transport, but it is only required for services hosted on `service.gov.uk`. For your own product, use an accessible, open alternative typeface.

### Recommended alternatives

- Inter
- Public Sans
- Source Sans 3
- IBM Plex Sans
- Noto Sans

### Typography tokens

```text
font-family-base: "Inter", system-ui, sans-serif;
font-family-heading: "Inter", system-ui, sans-serif;
font-family-mono: "IBM Plex Mono", monospace;

font-weight-regular: 400;
font-weight-medium: 500;
font-weight-bold: 700;
```

### Rules

- Use one primary typeface across the product.
- Choose a typeface with strong legibility and the language support you need.
- Use relative units such as `rem` in production.
- Do not copy GOV.UK’s typeface unless your service is part of the GOV.UK ecosystem.

## 6. Type scale

The type scale defines a fixed set of font sizes and line heights. It creates consistency and a predictable vertical rhythm.

### Recommended scale

| Token | Mobile | Desktop | Use |
|---|---:|---:|---|
| `display` | 53px / 55px | 80px / 80px | Exceptional display use only |
| `heading-xl` | 32px / 35px | 48px / 50px | Page title |
| `heading-large` | 27px / 30px | 36px / 40px | Major section heading |
| `heading-medium` | 21px / 25px | 24px / 30px | Section heading |
| `heading-small` | 19px / 25px | 19px / 25px | Minor heading |
| `body-large` | 21px / 25px | 24px / 30px | Lead paragraph |
| `body` | 19px / 25px | 19px / 25px | Default body text |
| `body-small` | 16px / 20px | 16px / 20px | Supporting text |

### Rules

- Use 19px / 25px as the default body size.
- Use 16px / 20px sparingly.
- Use one lead paragraph per page at most.
- Map every new text style to an existing scale point.
- Use relative units in production.

## 7. Headings

Separate semantic heading levels from visual heading styles.

### Semantic levels

```html
<h1>Page title</h1>
<h2>Major section</h2>
<h3>Subsection</h3>
<h4>Minor heading</h4>
```

### Visual styles

| Style | Typical use |
|---|---|
| `heading-xl` | Page title |
| `heading-large` | Major section |
| `heading-medium` | Subsection |
| `heading-small` | Minor heading |

### Captions

A caption is a small contextual label above a heading:

```text
Step 2 of 4
Check your details
```

### Rules

- Use one `h1` per page.
- Do not skip heading levels.
- Use sentence case.
- Keep headings concise and descriptive.
- Do not choose a heading level based only on visual size.

## 8. Paragraphs

Use a small hierarchy for body text.

| Style | Size | Use |
|---|---:|---|
| Body | 19px | Default paragraph text |
| Lead paragraph | 24px on desktop | One introductory paragraph at the top of a page |
| Small body | 16px | Supporting or secondary text |

### Rules

- Use standard body text for most content.
- Use a lead paragraph only once per page.
- Use small text sparingly.
- Keep paragraphs short and focused.
- Ensure sufficient contrast and line height.

## 9. Links

Links should be clearly identifiable, accessible, and predictable.

### Default behaviour

- Use blue, underlined links for body content.
- Keep the underline; it is an important affordance.
- Use descriptive link text.
- Avoid “click here” or “read more” without context.

### Variants

| Variant | Use |
|---|---|
| Default | Standard in-text links |
| Inverse | Links on dark backgrounds |
| No visited state | Links where visited state is not useful |
| No underline | Navigation links where context makes the link obvious |

### External links

- Make the destination clear in the link text.
- Avoid using an external-link icon.
- Avoid opening links in a new tab unless necessary.
- If opening in a new tab, include “opens in new tab” in the accessible text and use `rel="noreferrer noopener"`.

## 10. Lists

Use lists to make related information easier to scan.

### Types

| Type | Use |
|---|---|
| Bulleted list | Unordered items |
| Numbered list | Ordered steps or ranked items |
| Spaced list | Long list items that need extra separation |

### Bulleted list

```text
You can buy:
- Apples
- Oranges
- Pears
```

Use a lead-in line ending with a colon. Start items in lowercase and do not add full stops.

### Numbered list

```text
1. Delivery address.
2. Payment.
3. Confirmation.
```

Use full sentences and full stops for numbered steps.

### Rules

- Use semantic `<ul>` and `<ol>` elements.
- Use numbered lists only when sequence matters.
- Use spaced lists when items wrap across multiple lines.
- Keep list items concise and parallel.

## 11. Font override classes

Font override classes are utilities for exceptional cases. Do not use them as the main way to style content.

### Alignment

```text
text-left
text-right
text-center
```

Use left alignment for body copy. Avoid justified text.

### Font size

```text
text-16
text-19
text-24
text-27
text-36
text-48
text-80
```

Use these only when the type scale does not cover the need.

### Font weight

```text
font-regular
font-bold
```

Use bold sparingly for important emphasis.

### Tabular numbers

```text
tabular-nums
```

Use for reference numbers, tables, counters, and changing numeric values.

### Breaking long words

```text
break-words
```

Use only when long unbreakable strings could overflow their container.

## Implementation checklist

- [ ] Create a page template with skip link, header, main, and footer.
- [ ] Define a maximum content width.
- [ ] Create a responsive grid system.
- [ ] Define spacing tokens from 0 to 9.
- [ ] Create section-break component.
- [ ] Select an accessible typeface.
- [ ] Define a type scale with responsive values.
- [ ] Create heading component with semantic level and visual size.
- [ ] Create paragraph variants: body, lead, and small.
- [ ] Create link variants.
- [ ] Create list variants.
- [ ] Create limited font override utilities.
- [ ] Test keyboard navigation, zoom, screen-reader support, and mobile layouts.


## Event archive page

The Event archive page uses a simple page-introduction hierarchy followed by the event listing.

### Heading hierarchy

```text
Eyebrow
What's happening around Bukit Jelutong

H1
Events

Event cards
  H2 Event title
```

### Rules

- Use “What's happening around Bukit Jelutong” as the eyebrow, not as a paragraph below the page title.
- Keep “Events” as the single `h1`.
- The eyebrow provides contextual framing; it is not a heading level.
- Event cards use `h2` for event titles because each card represents a primary content item on the archive page.
- Keep the heading hierarchy semantic and separate from visual styling.
- On mobile, the event listing should remain easy to scan and use a single-column layout when the card grid becomes too compressed.

## Pagination

- Pagination is centered horizontally within the content area.
- Use 30px top spacing (`--space-6`) between the results grid and pagination.
- Pagination controls use a minimum 44px height for comfortable touch targets.
- Numbered pagination remains compact and wraps when necessary on smaller screens.
- Current page uses the accent colour; other controls use the standard surface and border styles.
- Ellipsis controls are visually neutral and do not behave like links.


# Project-specific Design Rules

## 12. Content relationships

The directory uses explicit relationships between Businesses, Events, and Offers.

```text
Business
├── Events
│   └── An Event may be related to multiple Businesses
└── Offers
    └── An Offer belongs to one Business
```

These relationships should be reflected consistently in both content management and front-end presentation.

## 13. Business page related content

A Business single page may include related Events and Offers after the main business information.

```text
H1  Business name

    Business information

H2  Upcoming events
    Event cards

H2  Current offers
    Offer cards
```

Rules:

- Only display the Events section when the Business has related Events.
- Only display the Offers section when the Business has related Offers.
- Use the Event card component for related Events.
- Use the standard Offer card component for related Offers.
- Provide a link to the full Event or Offer archive from each section where appropriate.

## 14. Event card

The Event card is a reusable content component used on the homepage and Business pages.

### Responsive layout

Desktop uses a horizontal layout with the image on the left and content on the right.

Mobile changes to a vertical layout with the image above the content.

```text
Desktop
┌───────────────┬─────────────────────────┐
│               │ Event title             │
│     Image     │ Date                    │
│               │ Location                │
│               │ Description             │
└───────────────┴─────────────────────────┘

Mobile
┌─────────────────────────┐
│          Image          │
├─────────────────────────┤
│ Event title             │
│ Date                    │
│ Location                │
│ Description             │
└─────────────────────────┘
```

Rules:

- Keep the entire card visually cohesive and clickable where appropriate.
- Use a consistent image ratio within the component.
- Use `object-fit: cover` for card images.
- Do not allow source-image dimensions to determine card proportions.
- Preserve the same component structure across desktop and mobile; only the layout direction changes.

## 15. Event single page

The Event detail page uses one primary page heading followed by event information, content, and related businesses.

```text
H1  Event title

    Featured image
    Event date and time
    Event location
    Event description

H2  Related businesses

H3  Business name
H3  Business name
```

Rules:

- Use one `h1` for the Event title.
- Event date, time, and location are supporting information, not headings.
- Use `h2` for the Related businesses section.
- Use `h3` for individual related Business names.
- Do not create heading levels solely for visual sizing.

## 16. Archive pages

Archive pages use a page-introduction hierarchy followed by a responsive content listing.

### Event archive

```text
Eyebrow
What's happening around Bukit Jelutong

H1
Events

H2
Event title
```

The eyebrow provides contextual framing and is not a semantic heading.

### Responsive listing

- Desktop may use a multi-column card grid where content density allows.
- Mobile should use a single-column layout when a multi-column grid becomes too compressed.
- Cards should maintain consistent image proportions and internal spacing.
- Pagination follows the result set and remains touch-friendly.

The same responsive principle should be applied to Business and Offer archive pages unless a page-specific layout requires otherwise.

## 17. Content routes

The site's editorial content route is:

`/stories/`

The Blog navigation item should point to the configured WordPress posts page when one exists, with `/stories/` as the fallback route.

Do not send the Blog navigation item to the homepage as a fallback.

## 18. Image treatment

Images used in cards should have predictable proportions so that varying source dimensions do not create uneven layouts.

Rules:

- Use `object-fit: cover` for card thumbnails.
- Keep image ratios consistent within each component.
- Avoid arbitrary image heights that cause cards to become visually inconsistent.
- Use responsive ratios where necessary to improve the mobile composition.
- Preserve the original image for full-size/detail views rather than forcing archive-card dimensions onto the source asset.
