# Dr. Sophia Chachula – Homepage Replication

A PHP + Bootstrap 5 recreation of the homepage reference supplied for the ScaleUp42 developer trial.

## Run locally with XAMPP on Windows

This project does not use a database.

1. Extract the project folder.
2. Open the project folder in VS Code.
3. In the VS Code terminal, run:

   ```cmd
   C:\xampp\php\php.exe -S localhost:8000
   ```

4. Open <http://localhost:8000>.

You do not need to start MySQL. The built-in PHP server is sufficient.

## Project structure

- `header.php` – document head, pink booking bar and responsive navigation.
- `index.php` – all 13 homepage sections and interactive Bootstrap components.
- `footer.php` – footer and script includes.
- `data.php` – reusable clinic variables and arrays for navigation, focus cards, services, conditions, FAQs and blog cards.
- `assets/css/style.css` – responsive styling.
- `assets/js/main.js` – mobile navigation behavior and carousel indicator behavior.
- `assets/images/` – local image assets; no page images are hotlinked.

## PHP concepts demonstrated

- Shared clinic variables reused in multiple templates.
- Indexed, associative and nested arrays.
- `foreach` loops for navigation, clinical focus cards, services, conditions, blog cards and footer columns.
- A `while` loop for FAQ items.
- `if/else` conditions for dropdown rendering and active carousel/tab/accordion states.
- `require` / `require_once` for shared templates and data.

## Important image note

The supplied full-page reference screenshot was the only image file available locally during this revision. To replace the earlier illustrated placeholders, image crops were made from that screenshot and stored locally in `assets/images/`. They visually match the reference but are lower resolution than the original website media. For a final pixel-accurate submission, replace these crops with the original downloadable media from `drsophiachachula.com`, especially the hero, clinical-focus, service, blog, affiliation and Instagram images. The layout, text, PHP structure and interactions are built to match the supplied reference.

## Responsive targets

The stylesheet includes desktop, tablet and mobile breakpoints for approximately 1440px, 768px and 375px widths.
