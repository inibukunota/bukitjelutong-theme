# Bukit Jelutong Digital Community Design System

This file is the source of truth for the visual and structural design of the Bukit Jelutong Digital Community WordPress theme.

The design system is intentionally lean. Prefer reusable components, semantic HTML, design tokens and simple CSS over page-specific styling, visual effects or framework abstractions.

## AI design source of truth

This file is the primary design reference for the Bukit Jelutong website.

Before making any change that affects the visual design, layout, responsive behaviour, components, spacing, typography, colours, cards, grids, sections or page structure, the AI must read and consider this file first.

The AI should treat the rules in this document as the default design direction unless the user explicitly requests a change.

### Design decision priority

When making a design or UI decision, use this priority:

1. The user's explicit current request.
2. This `master-design.md`.
3. Existing reusable components and patterns in the codebase.
4. Existing CSS tokens and implementation.
5. AI implementation judgement.

If the user's request intentionally conflicts with this document, follow the user's explicit request and recognise that the request may represent a design-system change.

### New design patterns

Do not silently introduce a new:

- Card style
- Spacing system
- Breakpoint
- Button style
- Typography scale
- Colour
- Border radius
- Layout pattern
- Mobile interaction pattern

when an existing pattern can satisfy the request.

If a genuinely new reusable pattern is introduced, update the relevant section of this document so future changes remain consistent.

Do not update this document for minor one-off adjustments that do not establish a reusable design rule.

### Before implementation

For every relevant change, the AI should check:

1. What existing component or pattern is closest to the request?
2. Can it be reused?
3. Does the requested change fit the current design system?
4. Does it require a new reusable pattern?
5. If it creates a new reusable pattern, should this document be updated?

The user should not need to specify CSS properties, class names, breakpoints or implementation details.

## 1. Design principles

- Keep the interface clean, readable and community-focused.
- Use one consistent visual system across the site.
- Prefer reusable components over one-off page styles.
- Use semantic HTML and preserve heading hierarchy.
- Design mobile-first.
- Use CSS tokens instead of arbitrary values.
- Avoid gradients, shadows, excessive decoration and large empty spaces.
- Do not use !important unless there is a documented accessibility or browser-specific reason.
- Do not introduce a CSS framework or page-builder dependency.
- Keep CSS easy for future AI-assisted editing: clear component names, predictable tokens and minimal duplication.
- When a new page needs a pattern already used elsewhere, reuse the existing component rather than creating a near-duplicate.

## 2. Site shell

Every page uses the shared WordPress theme shell:

Header
  Site name
  Tagline
  Primary navigation

Main
  Page-specific content

Footer
  Community information
  Navigation / supporting links
  Copyright

Required accessibility elements:

- Skip link to the main content.
- Semantic header, nav, main and footer.
- Visible keyboard focus states.
- One H1 per page.
- Touch targets should generally be at least 44px high.

The header is intentionally simple. Do not introduce a large hero-style navigation or complex mobile menu unless the information architecture requires it.

## 3. Layout

### Core widths

| Token | Value | Purpose |
|---|---:|---|
| --container | 1020px | Main site container |
| --content-wide | 850px | Wider readable content / homepage hero |
| --content-narrow | 760px | Reading width, headings and lead text |
| --gutter | 15px | Horizontal page gutter |

The main container is:

width: min(calc(100% - (var(--gutter) * 2)), var(--container));
margin-inline: auto;

Do not create separate container widths for individual pages unless there is a strong content reason.

### Common layouts

Use CSS Grid for structured desktop layouts:

- Three-column card grid
- Four-column area / story grid
- Two-column business detail layout
- Two-column offer grid
- One-column mobile layout

Use Flexbox for:

- Navigation
- Inline controls
- Section headings
- Horizontal mobile rails

## 4. Spacing

The theme uses a balanced **4px spacing scale** — comfortable to breathe without becoming sprawling or cramped.

### Desktop tokens

| Token | Value | Primary use |
|---|---:|---|
| --space-1 | 4px | Micro gaps (icons, tight label stacking) |
| --space-2 | 8px | Inline chips, pill rows, badge-to-title |
| --space-3 | 12px | Small internal offsets, rail bar gap |
| --space-4 | 16px | Standard card padding & grid/rail gaps |
| --space-5 | 24px | Panel padding (details, filters, forms) & desktop gutter |
| --space-6 | 32px | Major element gaps (hero prompt, footer spacing) |
| --space-7 | 40px | Chapter & section band vertical padding |

### Mobile tokens (≤ 760px)

| Token | Value |
|---|---:|
| --space-1 | 4px |
| --space-2 | 8px |
| --space-3 | 12px |
| --space-4 | 16px |
| --space-5 | 20px |
| --space-6 | 24px |
| --space-7 | 28px |

Gutter is `24px` on desktop and `16px` on mobile (`≤ 760px`).

Rules:
- Use `--space-*` tokens for margins, padding and gaps instead of arbitrary values like `14px`, `15px`, `18px` or `22px`.
- Cards consistently use `--space-4` (`16px`) padding; panels use `--space-5` (`24px` desktop / `20px` mobile).
- Keep a single `--space-7` gap before the footer (`site-main` has no extra bottom padding).

## 5. Colour

Current colour tokens (Light Adaptation palette — inspired by GOV.UK v6 accessibility & contrast, without UK government branding):

| Token | Value | Purpose |
|---|---|---|
| --text | #0b0c0c | Primary text (Ink) |
| --muted | #484949 | Supporting text (high contrast) |
| --accent | #0f7a52 | Primary accent & active states (GOV.UK v6 green) |
| --accent-hover | #0b5c3d | Accent hover |
| --link | #005ea5 | Action links & navigation emphasis |
| --link-hover | #003078 | Link hover |
| --surface | #ffffff | Cards and primary surfaces |
| --surface-muted | #f2f2f0 | Secondary / grouped surfaces |
| --background | #faf9f6 | Warm paper site ground |
| --border | #d8d8d4 | Hairline separators |
| --border-strong | #0b0c0c | Section header & panel top rules |
| --input-border | #0b0c0c | 2px form controls |
| --focus | #ffdd00 | Keyboard focus highlight |
| --focus-ink | #0b0c0c | Keyboard focus text & underline |
| --status-green | #0f7a52 | Active / success status |
| --status-orange | #8c4d00 | Ending soon / warning status |
| --status-red | #ca3535 | Community notice / destructive accent |

Rules:

- Use `--accent` (`#0f7a52`) and `--link` (`#005ea5`) sparingly for actions, links and emphasis.
- Use flat white cards (`#ffffff`) with crisp `1px solid #d8d8d4` hairline borders instead of drop shadows.
- Use `1.5px solid #0b0c0c` rules beneath page headers and section headings, and `2px solid #0b0c0c` top borders on details panels and filter tools.
- Use the high-contrast yellow (`#ffdd00`) + ink (`#0b0c0c`) focus state and full-width skip link.
- Use the dark ink footer (`#0b0c0c`) consistently across all pages.
- Do not introduce new colours for individual page sections without a system-level reason.

## 6. Typography

The primary typeface remains Inter with system fallbacks (do **not** use the restricted GDS Transport font or GOV.UK crown/branding):

font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;

Default body text is `16px` (`1rem`) / `1.5`.

### Type scale (Desktop & Mobile)

| Element | Size | Line height | Weight |
|---|---:|---:|---:|
| H1 | 2rem (32px) | 1.15 | 800 |
| H2 | 1.625rem (26px) | 1.2 | 800 |
| H3 | 1.375rem (22px) | 1.25 | 700 |
| H4 | 1.25rem (20px) | 1.3 | 700 |
| H5 | 1.125rem (18px) | 1.35 | 700 |
| H6 | 1rem (16px) | 1.4 | 700 |
| Body | 1rem (16px) | 1.5 | 400 |
| Supporting / card title | 1.0625rem (17px) | 1.3 | 700 |
| Meta / caption | 0.8125rem (13px) | 1.35 | 500 |

Use sentence case. Do not create a new font size when an existing heading or body style can do the job.

## 7. Heading hierarchy

Semantic heading levels are more important than visual appearance.

General rule:

H1  Page title
H2  Major page section
H3  Item or subsection within that section
H4  Minor subsection when genuinely required

Rules:

- Use exactly one H1 on normal pages.
- Do not skip heading levels for visual reasons.
- Use CSS to change visual size if necessary.
- Eyebrows are contextual labels, not heading levels.
- Metadata such as dates, times and locations should not become headings.

## 8. Links and actions

The site uses a restrained link treatment. Navigation and card links do not need underlines when their surrounding context clearly identifies them as links.

Rules:

- Use descriptive link text.
- Keep navigation visually simple.
- Avoid generic “click here”.
- Use the accent colour (`#007aff`) for interactive emphasis and action links where appropriate.
- Buttons are reserved for actions such as search or form submission, using `8px` corner radius (`--radius-control`).
- Minimum button height is 44px.

## 9. Cards

The primary reusable content component is entity-card.

Base card:

Entity card
  Image
  Content
    Metadata
    Title
    Supporting content

Current card treatment (site-wide):

- White surface (`#ffffff`)
- Crisp `1px solid #d8d8d4` hairline border (hover border `#141416`), no drop shadows
- `8px` radius (`--radius-card`) for cards and panels; `6px` (`--radius-control`) for controls and buttons; `4px` for status pills
- Card titles at `17px / 1.3` bold (`700`) vs metadata at `13px / 1.35` medium (`500`)
- Event dates use soft blue badges (`pill--date`); Offer status uses soft green/amber/neutral badges with dot indicators (`pill--active` / `pill--ending` / `pill--ended`); search results use uppercase neutral content-type badges (`pill--type`)
- Image ratio of 3:2 for standard entity and story cards (`object-fit: cover`)
- Always render the 3:2 placeholder slot on cards without featured images using flat architectural tones (`#2c4156`, `#2a5446`, `#1f4d3a`)
- Compact internal spacing (`15px`)

Use entity-card for Businesses, Events and Offers, and the matching white card container (`story-item` with `story-item__body`) for Stories.

Do not create separate visual card systems for every content type unless the content genuinely needs a different presentation.

## 10. Homepage

The homepage uses a clean **Neighbourhood Dashboard** layout on `--background` (`#faf9f6`) with unified Light Adaptation tokens (`#0f7a52` accent, `#0b0c0c` ink) and strict heading order:

```text
H1: Website name (Bukit Jelutong Digital Community)
  ↓
H2: Latest Offer (.bj-offers-grid · 4-col desktop / edge-to-edge horizontal scroll rail on mobile)
  ↓
H2: Latest Stories (.bj-offers-grid · reuses .bj-offer-card design · 4-col desktop / edge-to-edge mobile rail)
  ↓
H2: Business Hubs (.bj-dash-section · search, Browse by area reusing .bj-offers-grid/.bj-offer-card for all areas, Browse by category chips, and List your business → /contribute/)
```

### Header & navigation

Primary navigation is intentionally simple:

- Explore (`/stories/`)
- Community (`/#community`)
- Businesses (`/business/`)
- Guides (`/#useful`)

Search sits as a secondary toggle button in the header (`site-search-toggle`) opening an expandable search drawer (`site-search-drawer`). On mobile (`760px` and below), the bottom tab bar (`hig-tabbar`) mirrors Home, Explore, Community, Businesses and Guides.

### Latest Stories (reuses `.bj-offers-grid` & `.bj-offer-card`)

Displays the 4 most recent WordPress posts (`Stories`) using the exact same card component, grid, and mobile horizontal rail as Latest Offer:

- Header band: category name (uppercase) and publish date (`d M`).
- Card body: Story title (`<h3>`), short excerpt, and `Read story →` link.
- 4-column grid on desktop, 2-column grid on tablet (`≤ 900px`), and edge-to-edge horizontal scroll-snap rail (`82vw` cards, `16px` gap) on mobile (`≤ 760px`).

### Latest Offers (`.bj-offers-grid`)

Displays up to 4 active or upcoming `offer` posts with status header bands (`#eef6f1` active / `#fef3e6` ending soon), offer title, business & commercial area, and validity date. Uses a 4-column grid on desktop, 2-column grid on tablet (`≤ 900px`), and a horizontal scroll-snap rail (`82vw` cards) on mobile (`≤ 760px`).

### Business Hubs (zero-shift directory index)

Follows the same `.bj-dash-section` and `.bj-offers-grid` / `.bj-offer-card` design as **Latest Offer** and **Latest Stories** (no shifting 30-card grid on the homepage):

- Search form (`48px` height, `2px` ink border, `16px` text) submitting directly to `/business/?s=...`.
- **Browse by area:** Shows **all** `commercial_area` terms (`hide_empty => false`), including empty areas styled with dashed border and neutral header band (`0 listed`), linking straight to each area archive.
- **Browse by category:** Shows populated `business_category` terms (`hide_empty => true`) as `44px`-tall index links with counts.
- Footer actions: `Browse full directory →` (`/business/`) and **List your business** button linking to `/contribute/`.

### Homepage sections

### Upcoming events

The homepage shows up to three future Events, ordered by the nearest event_start first.

The homepage event card uses the same entity-card and home-business-rail system as Offers.

Desktop:

[ Event ] [ Event ] [ Event ]

Mobile:

[ Event ][ partial next ][ ...]

The mobile layout is horizontally scrollable.

Only the event date and location are shown on the homepage. Users can open the Event page for full details.

### Offers

Offers use the same visual system as homepage Events:

- Three columns on desktop
- Horizontal scrolling rail on mobile
- entity-card
- 3:2 image ratio

The homepage may show active and ended offers. Status is displayed as metadata.

### Discover local businesses

The homepage shows six randomly selected Businesses.

Desktop uses three columns. Mobile uses the same horizontal rail pattern.

Business cards may show:

- Up to two Business Categories
- Business name
- First Commercial Area

### Commercial areas

Commercial Areas are displayed as simple name cards.

Current areas:

- D'Bayu
- D'Pangkin
- D'Vida
- Plaza Jelutong
- Radia
- Trivo
- Idaman

Area cards do not require featured images.

Desktop uses four columns. Mobile uses a horizontal scroll rail.

### Latest stories

The homepage shows four latest WordPress posts.

Desktop uses four columns. Mobile uses a horizontal scroll rail.

Stories use the editorial route `/stories/`.

The public-facing editorial section is called **Stories**, not Blog. The homepage action should read “View all stories” and link to `/stories/`.

## 11. Horizontal mobile rails

Horizontal rails are a core responsive pattern for homepage content.

Current reusable classes:

- home-business-rail
- home-story-rail
- home-area-rail

Behaviour:

- Desktop: normal CSS Grid.
- Mobile: horizontal Flexbox row.
- Cards remain approximately 82vw wide on mobile.
- Overflow is horizontal and scrollable.
- Scroll snapping uses proximity.
- Native momentum scrolling is enabled on supported mobile browsers.
- Scrollbars are visually hidden.

Do not create a new rail class for a section that can use an existing rail.

Important implementation rule: homepage Events deliberately reuse home-business-rail. Do not create a separate Event rail implementation unless the component requirements genuinely differ.

## 12. Business directory

Business archive and taxonomy pages use the standard entity-grid and entity-card system.

Desktop:

[ Business ][ Business ][ Business ]

Mobile:

[ Business ]
[ Business ]
[ Business ]

The directory uses a normal single-column mobile layout rather than a horizontal rail.

Business categories and Commercial Areas should use the same visual language.

## 13. Business category and Commercial Area pages

Taxonomy pages share the same general structure:

H1  Taxonomy name
    Optional description

    Business grid
      Business cards

Business Category pages should visually follow Commercial Area pages.

Do not create a separate taxonomy design merely because the taxonomy name differs.

## 14. Business single page

A Business page uses:

H1  Business name

    Business information

H2  Upcoming events
    Event cards

H2  Current offers
    Offer cards

The Events and Offers sections are conditional. Do not show empty sections.

### Business page layout

Desktop:

Main content                         Details panel

Mobile changes to a single-column layout and the details panel becomes normal flow content.

### Related Events

Business Events use the dedicated business-event-card component.

Desktop:

[ Image ][ Event information ]

Mobile:

[ Image ]
[ Event information ]

The image uses a 16:10 desktop ratio and 16:9 mobile ratio.

### Related Offers

Business Offers use business-offer-grid.

Desktop uses two columns. Mobile uses one column.

## 15. Event archive

The Event archive uses:

Eyebrow
What's happening around Bukit Jelutong

H1
Events

Event cards
  H2 Event title

Rules:

- The eyebrow is contextual text, not a heading.
- “Events” is the single H1.
- Event cards use H2 titles.
- Event metadata is supporting text.
- Archive pages use a responsive three-column grid on desktop and one column on mobile.
- Pagination follows the result grid.

## 16. Event single page

The Event detail page uses:

H1  Event title

    Featured image
    Date
    Location
    Event content

H2  Related businesses

H3  Business name
H3  Business name

Rules:

- Use one H1.
- Date, time and location are metadata, not headings.
- Use H2 for Related businesses.
- Use H3 for individual related Businesses.
- The public Event page may show the date range and location without exposing the stored event time where the current presentation does not require it.

## 17. Offer archive and single pages

Offer archives use the standard entity card system.

Archive structure:

Eyebrow
Local offers

H1
Offers

Offer cards
  H2 Offer title

Offer cards may show:

- Offer title
- Related Business
- Validity dates

An Offer belongs to exactly one Business.

## 18. Content relationships

The directory data model is:

Business
├── Business Categories
├── Commercial Area
├── Events
│   └── An Event may relate to multiple Businesses
└── Offers
    └── An Offer belongs to one Business

There is no direct Business-to-Business relationship.

The visual design should reflect these relationships without introducing unnecessary navigation layers.

## 19. Editorial content and routes

The site's editorial/content section is called **Stories**. Use “Stories” in navigation, footer and other user-facing UI.

The canonical article archive is `/stories/`.

The Stories archive uses the existing `story-item` visual language and standard 3:2 story images. It displays three columns on desktop and one column on mobile, with pagination following the results.

The legacy `/blog/` route is not a content destination and should 301 redirect to `/stories/`.

Primary routes:

| Content | Route |
|---|---|
| Businesses | /business/ |
| Events | /event/ |
| Offers | /offer/ |
| Stories | /stories/ |
| Business Category | /business-category/{slug}/ |
| Commercial Area | taxonomy archive |

Use “Stories” for the editorial navigation item and point it to `/stories/`.

Do not use “Blog” as the public-facing label or destination.

## 20. Images

Images must have predictable proportions.

Rules:

- Use object-fit: cover for card thumbnails.
- Use 3:2 for standard entity cards.
- Use 16:9 or the component-specific ratio for featured/detail images.
- Do not let source-image dimensions determine card height.
- Keep image treatment consistent within the same component.
- Use a neutral placeholder when no featured image exists.
- Do not add decorative image effects.

## 21. Forms and filters

Forms use the same tokens as the rest of the system.

Controls:

- Minimum height around 48px.
- Clear border.
- Rounded corners using the input/control radius.
- 16px supporting/control text.
- Visible keyboard focus.

Directory filters use a simple grid on desktop and a single-column layout on mobile.

Do not introduce complex filter interfaces unless the number of filters justifies them.

## 22. Responsive strategy

Primary breakpoints currently used:

- 640px for typography and spacing changes.
- 760px for mobile layout transformations.

The exact device width is less important than the content fit.

At mobile widths:

- Navigation wraps into multiple lines.
- Hero spacing becomes smaller.
- Search controls stack vertically.
- Homepage card grids become horizontal rails where appropriate.
- Archive grids become one column.
- Business detail layouts become one column.
- Sticky side panels become normal flow content.

Do not add breakpoints for individual devices.

## 23. CSS architecture

The CSS should remain organised around reusable primitives.

Core primitives:

container
button
eyebrow
section-heading
entity-grid
entity-card
entity-card__image
entity-card__body
meta
area-card
pagination
empty-state

Page/component-specific patterns:

home-*
business-*
directory-*
filter-*

Rules:

- Keep shared styles in shared selectors.
- Avoid duplicate declarations.
- Avoid selectors that depend on deep markup nesting.
- Avoid page-specific overrides when a reusable component can be improved instead.
- Keep responsive rules close to the component system.
- If a component is reused in multiple places, its responsive behaviour belongs in the shared component styles.
- Do not use !important to resolve normal cascade problems.

## 24. AI interaction and vibe-coder maintenance rules

### Interpret user intent, not technical wording

The user may describe the desired result in visual or everyday language rather than technical terminology.

Examples:

- "Make Events look like Offers."
- "Make these cards scroll on mobile."
- "This feels too spacious."
- "Can we make this two columns?"
- "Simplify this."
- "The button doesn't work."

Translate the user's intent into the existing design system. Do not require the user to specify CSS properties, class names, breakpoints or implementation details unless genuinely necessary.

### Ask only when ambiguity affects the result

If the intended outcome is reasonably clear, proceed without asking technical clarification.

If multiple implementation choices could materially change the result, explain the options briefly in plain language and recommend one.

Do not ask the user to make technical decisions that the AI can safely make.

### Explain technical decisions in plain language

Explain what changed and why. Mention implementation details only when useful.

Use the site's existing concepts such as Card, Grid, Section, Page, Business, Event, Offer, Mobile scroll and Desktop layout before introducing technical terminology.

### Do not expose unnecessary implementation choices

The AI should decide routine implementation details such as:

- Grid vs Flexbox
- Existing CSS class
- Spacing token
- Shared component
- Responsive behaviour
- Query or template implementation

The user generally only needs to describe the desired outcome.

### Protect against accidental complexity

Before adding code:

1. Check whether an existing component already solves the problem.
2. Check whether an existing design token covers the spacing, colour or size.
3. Reuse the existing markup pattern where possible.
4. Add a new class only when the component has genuinely different behaviour.
5. Keep desktop and mobile behaviour in the same component definition.
6. Avoid creating a second version of an existing card, grid or horizontal rail.
7. Avoid unnecessary JavaScript when CSS is sufficient.
8. Avoid one-off workarounds, unnecessary breakpoints and `!important`.
9. Check that unrelated pages are not changed.
10. Test the affected page at desktop and mobile widths.
11. Check heading hierarchy and semantic HTML after layout changes.
12. Keep the CSS readable and maintainable rather than aggressively minifying it.

The goal is not the smallest possible CSS file. The goal is a small, predictable system that remains easy to modify safely.

### State important assumptions

If the AI makes a meaningful design assumption, state it briefly.

For example:

"Events now use the same card pattern as Offers, so they inherit the same desktop grid and mobile scrolling behaviour."

### Implementation reporting

After making a change, clearly tell the user:

1. What changed.
2. What they should expect visually.
3. Whether desktop and mobile behaviour was checked.
4. Whether `master-design.md` was updated.
5. Whether the change was committed or deployed.

Do not make the user infer the result from Git or deployment details.

### Prefer reversible, incremental changes

Use the smallest appropriate change:

1. Identify the affected component.
2. Apply the targeted change.
3. Check the affected page and responsive behaviour.
4. Update the design document if a reusable design rule changed.
5. Commit the change.
6. Report the result.

Avoid large rewrites when a targeted change is sufficient.

### Treat short instructions as intentional

Interpret instructions such as "proceed", "fix this", "make it like Offers", "simplify", "check the code" and "does this make sense?" using the established context.

Do not repeatedly ask the user to restate requirements that are already clear.

### When the user is exploring an idea

If the user asks "what do you think?" or describes a possible change, explain the visual meaning, fit with the design system, trade-offs and recommendation before modifying code.

Implement after the user indicates they want to proceed.

### The AI is responsible for technical translation

The user describes the desired site feel, structure or behaviour. The AI translates that intent into existing components, design tokens, templates, CSS, WordPress logic and responsive behaviour.

Do not push routine implementation complexity back onto the user.


## 25. Current component map

| Component | Desktop | Mobile |
|---|---|---|
| Entity grid | 3 columns | 1 column |
| Homepage business/event/offer rail | 3 columns | Horizontal scroll |
| Homepage story rail | 4 columns | Horizontal scroll |
| Commercial area cards | 4 columns | Horizontal scroll |
| Business related events | Image + content | Image above content |
| Business related offers | 2 columns | 1 column |
| Business detail | 2 columns | 1 column |
| Archive pagination | Centered | Wrapped |
| Search form | Inline | Stacked |

## 26. What not to introduce

Avoid:

- CSS frameworks
- Page builders
- Component libraries for simple UI
- Gradients
- Drop shadows
- Excessive rounded containers
- Arbitrary spacing values
- Duplicate card systems
- Duplicate mobile scroll implementations
- !important
- Large decorative hero sections
- Unnecessary animation
- JavaScript for layout that CSS can handle

The site should feel like a lightweight local community guide, not a SaaS dashboard or marketing landing page.

## 27. Implementation checklist

Before considering a design change complete:

- [ ] Reuse existing component styles where possible.
- [ ] Use existing spacing and colour tokens.
- [ ] Preserve one clear H1.
- [ ] Check H2/H3 hierarchy.
- [ ] Check keyboard focus.
- [ ] Check mobile layout.
- [ ] Check image ratios.
- [ ] Check horizontal rails can actually scroll on mobile.
- [ ] Check desktop grids do not become unnecessarily dense.
- [ ] Remove duplicate CSS introduced during experimentation.
- [ ] Avoid !important.
- [ ] Confirm the change does not create a page-specific workaround for a shared component problem.
