## Use Project Palette in Mission Banner

### Goal
- Update the mission banner overlay **colors only** to use the project’s primary/secondary palette.
- We will **not** change any words/copy and **not** change layout/structure.

### What to change
- File: `resources/views/partials/impact.blade.php`
- Target: `.impact-mission-card` `background-image` (around line ~10)
- Keep: the existing background image URL exactly as-is: `url('/front-end/images/impact-bg.jpg')`
- Replace: the two hard-coded gradient `rgba(...)` colors with theme palette RGB values, **keeping the existing alpha values**:
  - Primary `#0077b6` → `rgb(0,119,182)` with alpha **0.62**
  - Secondary `#072649` → `rgb(7,38,73)` with alpha **0.66**


### Validation
- Run lint check on: `resources/views/partials/impact.blade.php` using `ReadLints`.
