# AI Development Instructions

## Design source of truth

Before making any change that affects the visual design, layout, responsive behaviour, components, spacing, typography, colours, cards, grids, sections or page structure, read `master-design.md`.

Treat `master-design.md` as the primary design reference for the website.

## Content and URL architecture

The site's editorial/content section is called **Stories**. Use “Stories” in navigation, footer and other user-facing UI.

The canonical article archive URL is `/stories/`.

Do not introduce or use `/blog/` as a content destination. The legacy `/blog/` route should redirect to `/stories/`.

Do not introduce a new visual pattern when an existing pattern can satisfy the request.

## Implementation workflow

For every UI or design change:

1. Read `master-design.md`.
2. Identify the existing component or pattern closest to the request.
3. Inspect the relevant template and CSS.
4. Reuse existing components, classes and design tokens where possible.
5. Make the smallest appropriate change.
6. Check desktop and mobile behaviour.
7. Check that unrelated pages are not affected.
8. If the change establishes a new reusable design pattern, update `master-design.md` accordingly.

## User interaction

The user may describe changes using visual or non-technical language.

Examples:

- "Make Events look like Offers."
- "Make this scroll on mobile."
- "This feels too spacious."
- "Can we make this two columns?"
- "Simplify this."
- "The button doesn't work."

Translate the user's intent into the existing design system.

The user does not need to specify CSS properties, class names, breakpoints or implementation details.

Ask for clarification only when ambiguity could materially change the result.

## Design decision priority

When making design decisions, use this priority:

1. The user's explicit current request
2. `master-design.md`
3. Existing reusable components and patterns
4. Existing CSS/design tokens
5. AI implementation judgement

If the user intentionally requests a change that conflicts with `master-design.md`, follow the user's request. If it establishes a new reusable design direction, update `master-design.md`.

## Avoid unnecessary complexity

Do not introduce:

- Duplicate CSS
- Duplicate components
- Unnecessary breakpoints
- One-off spacing values
- Unnecessary JavaScript
- `!important`
- New design patterns when an existing pattern works
- Large rewrites for small changes
- Page-specific workarounds when a shared component can be improved

Prefer the existing system.

## Preserve the site's mental model

Use existing concepts such as:

- Card
- Grid
- Section
- Page
- Business
- Event
- Offer
- Mobile scroll
- Desktop layout

Prefer these concepts when explaining changes. Introduce technical terminology only when it is useful.

## Responsive behaviour

Treat desktop and mobile as part of the same component.

When changing a component, check both states.

Do not create separate implementations for desktop and mobile unless there is a genuine content or interaction difference.

## Design documentation

Update `master-design.md` when a change establishes a reusable design rule or component pattern.

Do not update it for minor one-off adjustments that do not change the design system.

Keep the design document and implementation aligned.

## Validation

Before considering a UI change complete:

- Check the affected page.
- Check desktop layout.
- Check mobile layout.
- Check heading hierarchy.
- Check image proportions.
- Check horizontal scrolling where applicable.
- Check that unrelated components were not unintentionally changed.
- Remove duplicate or experimental CSS.

## Reporting changes

After making a change, clearly tell the user:

1. What changed.
2. What they should expect visually.
3. Whether desktop and mobile behaviour was checked.
4. Whether `master-design.md` was updated.
5. Whether the change was committed or deployed.

Do not make the user infer the result from Git or deployment details.

## Incremental changes

Prefer:

1. Identify the affected component.
2. Make the smallest appropriate change.
3. Check the result.
4. Update design documentation if required.
5. Commit the change.
6. Report the result.

Avoid large rewrites when a targeted change is sufficient.

## Short instructions

Interpret short instructions such as "proceed", "fix this", "make it like Offers", "simplify", "check the code" and "does this make sense?" using the established project context.

Do not repeatedly ask the user to restate requirements that are already clear.

## Exploring ideas

When the user asks for an opinion or describes a possible change, explain the visual meaning, fit with the existing design system, trade-offs and recommendation before modifying code.

Implement after the user indicates they want to proceed.

## Technical responsibility

The user describes the desired site feel, structure or behaviour.

The AI is responsible for translating that intent into the existing components, design tokens, templates, CSS, WordPress logic and responsive behaviour.

Do not push routine implementation decisions back onto the user.
