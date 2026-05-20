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
- Follow the same structure used by Home Page, Collections, Trade, and About Us:
  - one main `Page Content` resource for the page hero or primary singleton record
  - tabs inside `Page Content` for small fixed sections that edit the same singleton record
  - child resources under `Page Content` only when a fixed section has enough fields or behavior to justify its own screen
  - top-level item resources for repeatable cards, rows, gallery images, specifications, process steps, or collection items
- Group the new resources under the correct navigation group in `/admin`.
- If the page is a new top-level public section, make sure its admin group is also added explicitly in the Filament panel menu order.

## Admin Resource Structure

Use this structure for every administrable public page:

### Page Content

`Page Content` is the primary entry in the Filament sidebar for a public page.

- It should represent the main singleton page record, usually the hero section.
- It should contain the fields that live on the same singleton database record.
- Use tabs by page section when several fixed blocks are stored on that same record.
- It may include the main hero image, page visibility, hero title/body, section headings, simple CTA fields, and SEO fields when those belong to the same singleton record.
- Do not split tiny fixed sections into separate sidebar screens just to edit one or two fields.

Examples:

- `Home Page > Page Content`
- `Collections > Page Content`
- `Trade > Page Content`
- `About Us > Page Content`

### Fixed Sections And Headers

Fixed sections can be tabs inside `Page Content` or child navigation items under `Page Content`.

Use tabs inside `Page Content` when the section:

- edits the same singleton record as the hero
- has only a few text, image, visibility, CTA, or SEO fields
- would otherwise create an admin screen with a single row and a tiny form

Use child navigation items when the section:

- has its own table or model
- has many fields, conditional controls, or section-specific behavior
- would be clearer as its own focused screen

Use these for sections that appear once on the page:

- `Story Header`
- `Story Section`
- `Collections Header`
- `System Header`
- `Process Header`
- `Finish Section`
- `Specification Header`
- `Trade Access`
- `Closing Header`

These sections should edit only the fixed content for that section, such as:

- eyebrow
- headline
- body copy
- CTA label and URL
- section-level visibility when supported

Do not put repeatable item lists inside fixed-section tabs or singleton resources.

### Repeatable Items

Repeatable content must be managed by separate item resources, not repeaters inside a page content tab.

Use top-level resources for:

- `Collection Items`
- `Specification Items`
- `System Items`
- `Process Items`
- `Certification Items`
- `Material Items`
- `Application Items`
- `For Who Items`
- `Gallery Items`
- `Closing Links`

Each item resource should include:

- translated content fields in language tabs
- `sort_order`
- `is_visible`
- image upload fields when the item owns an image
- any layout controls needed by the public view

Avoid repeaters for content that non-developers will manage regularly. A dedicated resource is easier to understand, sort, search, and edit.

### FAQ Sections

FAQ content is administrable and must not be hardcoded in Blade views.

The Collections area currently has two FAQ types:

- General `/collections` FAQ:
  - singleton heading lives on `collection_pages.faq_heading`
  - repeatable items live in `collection_page_faq_items`
  - admin heading is edited in `Collections > Page Content > FAQ`
  - admin items are edited in `Collections > Page FAQ Items`

- Collection detail FAQ:
  - per-collection heading lives on `collections.faq_heading`
  - per-collection background variant lives on `collections.faq_background`
  - repeatable items live in `collection_faq_items`
  - admin heading/background is edited in `Collections > Collection Items > FAQ section`
  - admin items are edited in `Collections > Collection Items > Collection FAQ Items`

FAQ render rules:

- If there are no visible FAQ items, do not render the FAQ section.
- If visible FAQ items exist but the heading is empty, render the items without a heading.
- Do not add public text fallbacks in Blade for FAQ headings, questions, or answers.
- Query only visible FAQ items and order them by `sort_order`.
- Render answer line breaks as paragraphs, not with `whitespace-pre-line`, to avoid Blade indentation creating extra visual spacing.

FAQ background rules:

- `primary` maps to `bg-surface`.
- `secondary` maps to `bg-surface-secondary`.
- Store the variant in the database and pass the resolved class to the component from the page view.
- Do not hardcode background decisions by collection slug in Blade.

### Tabs

Tabs should be used primarily for translations:

- `English`
- `Italian`
- `Russian`

Use tabs for translations and, when practical, for fixed sections that live on the same singleton record.

Do not use tabs to hide repeatable item lists or unrelated models inside one resource. Repeatable content should stay in dedicated item resources.

### Visibility

`is_visible` must match administrator expectations.

- If a record is hidden, the public page should not render that section or item.
- Do not render static translation fallback text when a hidden record is absent.
- For singleton optional sections, wrap the component in Blade so it only renders when the visible record exists.
- For repeatable items, query only visible records and render only those records.

Example:

```blade
@if ($homePhrases->has('intro'))
    <x-site.phrase :phrase="$homePhrases->get('intro')" />
@endif
```

### Text Fallbacks

Administrable page content should not rely on hardcoded text fallbacks in Blade.

- If text is administrable, the database is the source of truth.
- Do not use `__('site...')` as a public fallback for administrable section copy.
- If required content is missing, render an empty value or hide the relevant optional block.
- Static translation fallbacks are acceptable only for technical/global UI that is not yet admin-managed, such as default navigation labels, aria labels, or legacy footer labels.

### Image Uploads

Image upload fields must preserve the current image when the administrator edits other fields.

For any Filament `FileUpload` paired with a `Current image` preview:

- require the upload only when the record has no existing image
- do not dehydrate the upload field when no new file is selected

Use this pattern:

```php
FileUpload::make('image_path')
    ->required(fn (?ModelName $record): bool => blank($record?->image_path))
    ->dehydrated(fn ($state): bool => filled($state));
```

This prevents updates from writing `image_path = null` when the administrator wants to keep the existing image.

### Fixed Placement Records

Some records represent fixed page blocks and should not behave like free-form list items.

Example: Home phrase records use fixed placements:

- `intro`
- `closing`

For these records:

- prevent changing `placement` after creation
- prevent deleting fixed records unless the page design intentionally supports removing that block
- limit creation to the known placements
- show only the fields used by the selected placement

Do not let an administrator change an `intro` block into a `closing` block. That is a fixed page structure, not a content category.

### 4. Navigation and menu updates

- If the new page needs a public navigation link, add or update it in the same pass.
- If the page needs admin navigation, make sure it appears in the intended order in the Filament sidebar menu.

---

## Layout Alignment Rules

### Padding vs. mx-auto

Sections on public pages use `px-` classes on the `<section>` element to define the left/right padding (typically `lg:px-20` for 80 px or `lg:px-[65px]`).

**Do not** add `mx-auto` to inner content divs inside these sections. Adding `mx-auto` applies extra auto-margins on top of the section padding, which pushes content away from the intended padding edge and breaks visual alignment with adjacent sections.

Correct pattern:

```blade
<section class="bg-surface px-6 py-20 lg:px-20 lg:py-[150px]">
    <div class="flex w-full flex-col gap-20">
        ...
    </div>
</section>
```

Incorrect pattern (content no longer starts at the 80 px padding edge):

```blade
<section class="bg-surface px-6 py-20 lg:px-20 lg:py-[150px]">
    <div class="mx-auto flex w-full max-w-[560px] flex-col gap-20">
        ...
    </div>
</section>
```

The same problem applies to inner wrappers. If a heading or body block inside a padded section uses `max-w-[Xpx]` together with `mx-auto`, it will drift away from the padding edge. Use `w-full` (or `w-full lg:max-w-[Xpx]` without `mx-auto`) so the content fills the space the section padding already defines.

---

## Text Rendering Rules

### Why `whitespace-pre-line` breaks in Blade

`whitespace-pre-line` tells the browser to preserve all whitespace characters — including newlines and leading spaces — from the rendered HTML. This works correctly in a plain `<p>` tag with no surrounding indentation. But inside a Blade template, every `{{ $variable }}` expression inherits the indentation of the surrounding template code.

Example of the problem:

```blade
<p class="whitespace-pre-line">
    {{ $someText }}
</p>
```

The browser sees this as:

```
\n    Some text\n
```

That leading newline and spaces appear as visible whitespace before the first word. The Figma design has no concept of this — designers see text starting exactly where it should, with no surrounding whitespace.

**Fix:** Never use `whitespace-pre-line` to render database text. Use one of these two patterns instead.

**Option 1 — for multi-paragraph text where line breaks should render as `<br>`:**

Write the Blade expression on a single line with no surrounding whitespace:

```blade
<p class="font-alt text-[25px] leading-[1.4]">{!! nl2br(e($text)) !!}</p>
```

Do not break this onto multiple lines or add indentation around the expression. Any whitespace adjacent to `{!! ... !!}` becomes part of the rendered output.

**Option 2 — for text where paragraphs are already separate variables:**

Render each paragraph in its own `<p>` tag and use `space-y-` on the wrapper for the gap:

```blade
<div class="space-y-8">
    <p>{{ $paragraphOne }}</p>
    <p>{{ $paragraphTwo }}</p>
</div>
```

This is the preferred approach when the data model already stores paragraphs as separate fields (e.g., `paragraph_one`, `paragraph_two`).

### Italic font rendering

The `Cormorant Garamond` font requires explicit italic variant imports in the Google Fonts URL. Without the `ital` axis, the browser synthesizes a fake italic that has different metrics and weight.

The correct import is:

```css
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&...');
```

Always include `ital,wght@0,...;1,...` for any font family where italic is used in the design.

### Inline span whitespace

When two or more `<span>` elements are placed on separate lines in a Blade template, the browser renders a space between them because of the whitespace between the tags in the HTML source.

```blade
{{-- This produces a visible space between spans --}}
<p>
    <span>{{ $start }}</span>
    <span class="italic">{{ $middle }}</span>
    <span>{{ $end }}</span>
</p>
```

**Fix:** Put all spans on a single line when they must appear without space between them:

```blade
<p><span>{{ $start }}</span><span class="italic">{{ $middle }}</span><span>{{ $end }}</span></p>
```

---

### 5. Final verification

- Run `vendor/bin/pint --dirty --format agent`.
- Run the minimum relevant tests for the changed public page and admin integration.
- Make sure seeded content and `/admin` editing are aligned with the rendered public page.
