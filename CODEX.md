# CODEX.md

## Future Public Page Workflow

When building a new public page for this project, follow this order:

### 1. Build the page first

- First, implement the public-facing page and match the Figma design as closely as possible.
- Finish the layout, spacing, typography, colors, imagery, and section order before starting CMS work.
- Do not mix early `/admin` modeling work into the first implementation pass unless it is strictly necessary to render the page.

### 2. Add CMS support after the page is approved

Once the page layout is complete and approved:

- Add the database structure needed for the page content.
- Create the required migrations.
- Create the required Eloquent models.
- Create seeders with the current approved page content.
- Register the new seeders in `DatabaseSeeder`.
- Update the public controller and Blade view so the page reads content from the database.
- Avoid relying on hardcoded content in the Blade view as the long-term source of truth.

### 3. Add `/admin` editing support

After the page content structure exists in the database:

- Add Filament resources for the new page sections.
- Follow the same structure already used for the Home Page:
  - singular section resources for one-off sections
  - item resources for repeatable cards, paragraphs, or rows
- Group the new resources under the correct navigation group in `/admin`.
- If the page is a new top-level public section, make sure its admin group is also added explicitly in the Filament panel menu order.

### 4. Navigation and menu updates

- If the new page needs a public navigation link, add or update it in the same pass.
- If the page needs admin navigation, make sure it appears in the intended order in the Filament sidebar menu.

### 5. Final verification

- Run `vendor/bin/pint --dirty --format agent`.
- Run the minimum relevant tests for the changed public page and admin integration.
- Make sure seeded content and `/admin` editing are aligned with the rendered public page.
