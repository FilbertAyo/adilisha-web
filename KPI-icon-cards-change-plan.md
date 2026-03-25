# KPI Icon Cards Change Plan

## Summary
Plan the upcoming UI update that replaces (or reworks) the current “number chip + image” KPI cards on the landing page into “KPI icon cards” using the icon font (IcoMoon) and updated styling.

## Goals
- Update the KPI card visual design to use icons (and any associated layout changes) instead of the current image-first approach.
- Keep the existing KPI count/label content and ensure the landing page remains responsive and accessible.
- Ensure all required CSS/icon assets render correctly with no console errors or broken image references.

## Non-Goals
- No backend/DB changes expected (unless KPI data is later made dynamic).
- No SEO/structured-data schema changes unless the markup changes require it.

## Scope / Files Involved
1. KPI card markup (Blade)
   - `resources/views/partials/impact.blade.php`
     - Contains the “Our Impact” section and the current KPI-like cards:
       - `.impact-mission-card`
       - `.impact-number-chip`
       - `.impact-card-image` (currently used inside the KPI cards)
       - `.impact-card-copy`
2. Landing page composition (Blade)
   - `resources/views/welcome.blade.php` (includes the landing partials)
   - `resources/views/layouts/landing.blade.php` (includes `partials.impact`)
3. Icon font definitions (CSS)
   - `public/front-end/css/icomoon.css`
     - Source of icon classes like:
       - `.icon-card_membership`
       - `.icon-card_travel`
4. Styling (CSS)
   - `public/front-end/css/style.css`
     - Update/append KPI card CSS hooks as needed for the icon-card design.
     - If styling is kept inline in the Blade partial, keep `impact.blade.php` inline styles in sync.
5. Background image asset (for the mission card)
   - `public/front-end/images/impact-bg.jpg`
     - Used by `.impact-mission-card` via `background-image` in `resources/views/partials/impact.blade.php`.

## Assumptions / Inputs Needed
- The target KPI icon set (which IcoMoon icon class maps to each KPI card).
- Whether the KPI cards should keep their current background images, switch to icons only, or use both.
- Whether KPI values (“4”, “146”, “2,800”, “5,000”, etc.) remain static in Blade or are sourced elsewhere.

## Implementation Steps
1. Identify the exact KPI card structure to change
   - In `resources/views/partials/impact.blade.php`, locate the six KPI cards that currently use:
     - `<img ... class="impact-card-image">`
     - `<span class="impact-number-chip">...</span>`
   - Decide what the new structure should be:
     - Icon element (example pattern): `<span class="kpi-icon icon-card_xxx" aria-hidden="true"></span>`
     - Keep/update the number chip and card text layout.
2. Map each KPI card to an IcoMoon icon class
   - In `public/front-end/css/icomoon.css`, pick appropriate `.icon-card_*` (or other relevant) glyphs for each KPI.
   - Document the mapping in this plan (or an internal TODO comment) so future edits don’t lose intent.
3. Update Blade markup for the KPI cards
   - For each KPI card:
     - Replace/remove the `<img class="impact-card-image">` portion based on the agreed design.
     - Insert the icon element using the chosen IcoMoon class.
     - Ensure the clickable area (`<a href="{{ route('impact.stories') }}" class="block-20">`) still covers the visual component.
4. Update CSS hooks for the new icon-card styling
   - Add/modify CSS either in:
     - `resources/views/partials/impact.blade.php` inline `<style>` block, or
     - `public/front-end/css/style.css` (preferred if the design is broadly reusable).
   - Implement/verify the following styling behaviors:
     - Icon sizing/alignment (centered or left aligned as required).
     - Number chip positioning relative to the icon.
     - Typography and spacing consistency with the rest of the landing layout.
     - Mobile breakpoints (match the existing `@media (max-width: 767.98px)` behaviors or adjust accordingly).
5. Ensure the icon font is loaded on the landing page
   - Confirm `icomoon.css` is included via the existing layout head (already referenced in `resources/views/layouts/landing.blade.php` head).
   - Validate that icon spans render as glyphs (not as plain text or missing glyph boxes).
6. Run front-end/runtime checks
   - Clear view/cache if needed:
     - `php artisan view:clear` (and/or `php artisan optimize:clear` if used in your workflow).
   - Refresh the landing page and verify no layout regression for:
     - `.impact-mission-card`
     - The six KPI cards
     - Adjacent sections included in the landing layout (`hero`, `actions`, `areas`)

## Validation Checklist (Must Pass)
1. Visual correctness
   - Each of the six KPI cards displays:
     - The correct KPI number/value
     - The correct icon glyph
     - The correct title and description text
   - No broken/badly cropped images appear (only expected assets render).
2. Icon rendering
   - Icons appear using the IcoMoon font classes (no missing-character boxes).
   - Icon color/contrast matches design and remains readable on backgrounds.
3. Responsiveness
   - Desktop: KPI icons/cards align and spacing match the intended design.
   - Mobile: KPI cards reflow properly; chip does not overlap illegibly; text remains readable.
4. Accessibility
   - Click targets remain keyboard accessible (the anchor still wraps the card visuals).
   - Icons are marked `aria-hidden="true"` when purely decorative.
   - If the icon conveys meaning, confirm the card title/description provides the accessible label.
5. Console / runtime
   - No new browser console errors are introduced by markup or CSS.
   - No JS/CSS class conflicts with other components on the landing page.
6. Regression safety
   - `.impact-mission-card` remains unchanged visually unless explicitly intended.
   - Landing navigation and section spacing are not broken.

## Rollback Notes
- If KPI icon rendering fails (missing glyphs or wrong icon classes), revert to the prior KPI card markup inside:
  - `resources/views/partials/impact.blade.php`
- If styling regressions occur, disable the new KPI-specific CSS hooks (or revert the CSS block in `style.css`) and keep markup changes separate.

## Completion Criteria
- Landing page “Our Impact” KPI icon cards render correctly across desktop and mobile with icons + values and meet the validation checklist above.

## Todos (Confirm Before Execution)
1. Replace KPI card markup
   - Update `resources/views/partials/impact.blade.php` to remove the current `<img class="impact-card-image">` usage and insert the icon element(s) per KPI.
2. Adjust CSS (remove image/chip styling)
   - Update `public/front-end/css/style.css` and/or the inline `<style>` in `impact.blade.php` so any image-specific and/or chip positioning rules are removed or replaced with icon-card rules (chip may be removed if the target design no longer includes it).
3. Validate with lints
   - After code edits, run `ReadLints` on the touched Blade/CSS files to catch obvious issues (unused selectors/JS/CSS diagnostics where applicable).

