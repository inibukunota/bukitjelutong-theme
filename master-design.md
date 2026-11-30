# Bukit Jelutong Digital Community Design System

This file is the source of truth for the visual and structural design of the Bukit Jelutong Digital Community WordPress theme.

The design system is intentionally lean. Prefer reusable components, semantic HTML, design tokens and simple CSS over page-specific styling, visual effects or framework abstractions.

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

The theme uses a small spacing scale.

### Desktop tokens

| Token | Value |
|---|---:|
| --space-1 | 5px |
| --space-2 | 10px |
| --space-3 | 15px |
| --space-4 | 20px |
| --space-5 | 30px |
| --space-6 | 40px |
| --space-7 | 50px |

### Mobile tokens

At 640px and below:

| Token | Value |
|---|---:|
| --space-1 | 5px |
| --space-2 | 10px |
| --space-3 | 15px |
| --space-4 | 15px |
| --space-5 | 15px |
| --space-6 | 20px |
| --space-7 | 25px |

Use tokens for margins, padding and gaps. Do not introduce arbitrary spacing values such as 13px or 27px.

The scale is deliberately compact. Avoid adding extra vertical space simply to make a page feel more spacious.

## 5. Colour

Current colour tokens:

| Token | Value | Purpose |
|---|---|---|
| --text | #1A1D1B | Primary text |
| --muted | #666C68 | Supporting text |
| --accent | #17614A | Actions, focus and emphasis |
| --surface | #FFFFFF | Cards and primary surfaces |
| --surface-muted | #F8F8F6 | Secondary surfaces |
| --background | #F6F5F1 | Site background |
| --border | #E7E5DE | Standard borders |
| --input-border | #DAD7CD | Form controls |
| --focus | #17614A | Keyboard focus |

Rules:

- Use the accent colour sparingly.
- Use borders to separate content rather than shadows.
- Keep cards white against the off-white site background.
- Do not introduce new colours for individual page sections without a system-level reason.
- Do not use gradients or decorative background effects.

## 6. Typography

The primary typeface is Inter with system fallbacks:

font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;

Default body text is 19px / 25px.

### Desktop type scale

| Element | Size / line height |
|---|---|
| H1 | 48px / 50px |
| H2 | 36px / 40px |
| H3 | 27px / 30px |
| H4 | 24px / 30px |
| H5 | 19px / 25px |
| H6 | 16px / 20px |
| Body | 19px / 25px |
| Lead | 24px / 30px |
| Supporting text | 16px / 20px |

### Mobile type scale

| Element | Size / line height |
|---|---|
| H1 | 32px / 35px |
| H2 | 27px / 30px |
| H3 | 21px / 25px |
| H4 | 21px / 25px |
| H5 | 19px / 25px |
| H6 | 16px / 20px |
| Body | 19px / 25px |
| Lead | 21px / 25px |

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
- Use the accent colour for interactive emphasis where appropriate.
- Buttons are reserved for actions such as search or form submission.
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

Current card treatment:

- White surface
- 1px border
- 20px radius
- No shadow
- Image ratio of 3:2 for standard entity cards
- object-fit: cover
- Compact internal spacing

Use entity-card for Businesses, Events and Offers when their content structure is compatible.

Do not create separate visual card systems for every content type unless the content genuinely needs a different presentation.

## 10. Homepage

The homepage follows this order:

Hero
  ↓
Upcoming events
  ↓
Offers
  ↓
Discover local businesses
  ↓
Commercial areas
  ↓
Latest stories

### Hero

The hero contains:

- Eyebrow
- H1
- Lead paragraph
- Search form

The hero is intentionally compact and does not use a full-screen image.

### Homepage sections

Every major section uses:

Eyebrow
H2
Optional action link
Content

The section heading uses section-heading.

Major sections are separated with a top border and spacing through home-section.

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

Stories use the editorial route /stories/.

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

## 19. Content routes

Primary routes:

| Content | Route |
|---|---|
| Businesses | /business/ |
| Events | /event/ |
| Offers | /offer/ |
| Stories | /stories/ |
| Business Category | /business-category/{slug}/ |
| Commercial Area | taxonomy archive |

The Blog navigation item should use the configured WordPress posts page when available, with /stories/ as the fallback.

Do not send Blog to the homepage.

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

## 24. Vibe-coder maintenance rules

Before adding code:

1. Check whether an existing component already solves the problem.
2. Check whether an existing design token covers the spacing, colour or size.
3. Reuse the existing markup pattern where possible.
4. Add a new class only when the component has genuinely different behaviour.
5. Keep desktop and mobile behaviour in the same component definition.
6. Avoid creating a second version of an existing card, grid or horizontal rail.
7. Test the affected page at desktop and mobile widths.
8. Check heading hierarchy and semantic HTML after layout changes.
9. Keep the CSS readable and maintainable rather than aggressively minifying it.

The goal is not the smallest possible CSS file. The goal is a small, predictable system that remains easy to modify safely.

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
