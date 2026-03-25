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

### Exact intended result (shape)
- Before (current):
  - `linear-gradient(135deg, rgba(27, 45, 97, 0.62) 0%, rgba(76, 34, 130, 0.66) 100%), url('/front-end/images/impact-bg.jpg');`
- After (only colors changed):
  - `linear-gradient(135deg, rgba(0, 119, 182, 0.62) 0%, rgba(7, 38, 73, 0.66) 100%), url('/front-end/images/impact-bg.jpg');`

### Validation
- Run lint check on: `resources/views/partials/impact.blade.php` using `ReadLints`.
