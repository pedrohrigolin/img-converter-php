# 04 — Working with PDF

> **Language / Idioma:** **[🟢 English]** | [Português](../pt-br/04-pdf.md)

[← Previous: 03 — Image Options](03-image-options.md) | [Wiki Index](README.md) | [Next: 05 — Animated GIF and WebP →](05-animated-gif-and-webp.md)

---

## Requirements and Rasterization Notice

All PDF operations require **`ext-imagick`** (plus **Ghostscript** installed on the OS when reading pages from existing PDFs).

> [!IMPORTANT]
> **PDFs are always rasterized:** when reading a PDF, Ghostscript renders each selected page into a pixel image at the configured `dpi` (default `72`). Even in `PDF → PDF` conversions, the output document contains rasterized page images — selectable text, vector paths, links, and form fields are not preserved as vector elements.

### Choosing the Right `dpi`

| Scenario | Recommended `dpi` | Notes |
| :--- | :--- | :--- |
| Fast thumbnails / lightweight previews | `72` to `96` | Lowest RAM footprint and fastest execution (default: `72`). |
| Comfortable on-screen reading / web documents | `150` | Great balance between crisp text and compact file size. |
| Printing, invoices, or pre-OCR | `300` | High definition (uses ~4× more pixels in memory than `150` DPI). |

---

## Converting an Image to PDF

### Page Matching Exact Image Dimensions (Default)

When neither `size` nor `width`/`height` is set, the PDF page matches the exact dimensions of the image at the chosen `dpi`:

```php
$converter->convert(
    origin: 'invoice.jpg',
    format: 'pdf',
    destination: 'documents',
);
```

### Paper Size Presets (`size`), Orientation, and Margins

You can center the image on any standard paper preset defined in `PAGE_SIZES`:

- **A series:** `'a0'` through `'a10'`
- **B series:** `'b0'` through `'b10'`
- **C series:** `'c0'` through `'c10'`
- **North American and others:** `'letter'`, `'legal'`, `'tabloid'`, `'ledger'`, `'executive'`, `'folio'`, `'quarto'`

```php
$converter->convert(
    origin: 'wide-chart.png',
    format: 'pdf',
    destination: 'reports',
    filename: 'chart-a4',
    background: 'white',
    pdf: [
        'size'        => 'a4',
        'orientation' => 'auto',
        'dpi'         => 150,
        'resize'      => true,
        'bestfit'     => true,
        'enlarge'     => false,
    ],
);
```

How each layout option behaves:

- **`orientation`:** `'portrait'` (shorter side as width), `'landscape'` (longer side as width), `'auto'` (uses landscape when the image is wider than tall, or portrait otherwise), or `null` (keeps the preset's native dimensions).
- **`width` and `height`:** custom dimensions in **typographic points** (`1` point = `1/72` inch). When greater than `0`, they take priority over `size`. *(Note: setting a new `size` later without passing `width`/`height` resets previous custom dimensions back to `0`.)*
- **`resize` and `bestfit`:** when both are `true` (default), images larger than the page are scaled down proportionally to fit inside the page.
- **`enlarge`:** `false` by default (images smaller than the page are not stretched, remaining centered with white margins or the color defined in `$background`). Pass `true` to upscale smaller images to fill the page.
- **`dpi`:** controls both the physical resolution embedded in the PDF page and the pixel scale used when composing the sheet (use `150` or `300` for crisp reading/printing).

### Custom Page Dimensions in Points (`width` and `height`: Labels and Slides)

For non-standard formats — such as **thermal shipping/receipt printers** or **`16:9` widescreen presentation slides** — supply `width` and `height` in points (`1` in. = `72` pt; `1` mm = `72 / 25.4` pt):

```php
// Example 1: 100 mm x 150 mm shipping label at 203 DPI
$widthPt  = (int) round(100 * 72 / 25.4); // 283 pt
$heightPt = (int) round(150 * 72 / 25.4); // 425 pt

$converter->convert(
    origin: 'rendered-label.png',
    format: 'pdf',
    destination: 'shipping',
    filename: 'parcel-label',
    pdf: [
        'width'   => $widthPt,
        'height'  => $heightPt,
        'dpi'     => 203,
        'enlarge' => true,
    ],
);

// Example 2: 16:9 widescreen slide (960 x 540 pt) with dark margins
$converter->convert(
    origin: 'diagram.png',
    format: 'pdf',
    destination: 'decks',
    filename: 'architecture-slide',
    background: '#0f172a',
    pdf: [
        'width'   => 960,
        'height'  => 540,
        'dpi'     => 144,
        'enlarge' => false,
    ],
);
```

### Upscaling Small Images (`enlarge: true`) vs. Centering with Margins (`enlarge: false`)

When converting a small receipt or stamp (`300x200` px) onto an `A4` PDF page:

- With `enlarge: false` (default), it stays `300x200` px centered on the A4 sheet surrounded by white margins;
- With `enlarge: true` and `bestfit: true`, it scales up proportionally to fill the usable width or height of the A4 page:

```php
$converter->convert(
    origin: 'small-receipt.png',
    format: 'pdf',
    destination: 'receipts',
    filename: 'receipt-a4-fitted',
    pdf: [
        'size'    => 'a4',
        'dpi'     => 150,
        'resize'  => true,
        'bestfit' => true,
        'enlarge' => true,
    ],
);
```

---

## Converting a PDF to Images (or a New PDF)

Use `pages` to select which pages to read (1-based numbering or `'all'`) and `output` to choose how they are delivered:

### 1. Extracting a Single Page (Default: `pages => 1`)

When only 1 page is selected, the output file uses the plain base name without a page-number suffix (`contract.png`):

```php
$converter->convert(
    origin: 'contract.pdf',
    format: 'png',
    destination: 'thumbnails',
    pdf: [
        'pages' => 1,
        'dpi'   => 150,
    ],
);
```

### 2. Stacking Pages into a Single Vertical Image (`output => 'stack'`)

When multiple pages are selected and the target is an image format (`png`, `jpg`, `webp`, etc.), the default `'stack'` mode appends all pages vertically into a single image:

```php
$converter->convert(
    origin: 'handout.pdf',
    format: 'png',
    destination: 'output',
    filename: 'summary',
    pdf: [
        'pages'  => [1, 2, 3],
        'dpi'    => 120,
        'output' => 'stack',
    ],
);
```

*(Note: formats such as `webp` [`16,383` px] and `jpg` [`65,500` px] enforce maximum height limits; for many stacked pages, prefer `png` or switch to `'zip'` / `'files'`.)*

### 3. Saving Each Page as a Separate File (`output => 'files'`)

Writes one file per page using the actual page number as the suffix (`handout-1.jpg`, `handout-3.jpg`, `handout-5.jpg`):

```php
$converter->convert(
    origin: 'handout.pdf',
    format: 'jpg',
    destination: 'output/pages',
    quality: 90,
    pdf: [
        'pages'  => [1, 3, 5],
        'dpi'    => 150,
        'output' => 'files',
    ],
);

// $converter->getFilename() returns:
// ['filename' => ['handout-1.jpg', 'handout-3.jpg', 'handout-5.jpg'], 'path' => 'output/pages/']
```

> [!NOTE]
> `output => 'files'` writes exclusively to disk. To receive multiple pages in memory (`['data' => 'blob'|'base64']`), use `output => 'zip'`.

### 4. Exporting Pages Inside a `.zip` Archive (`output => 'zip'`)

Requires `ext-zip` (`ZipArchive`) when more than one page is converted. Works both when writing `name.zip` to disk and when returning the bytes in memory:

```php
$file = $converter->convert(
    origin: 'handout.pdf',
    format: 'webp',
    destination: ['data' => 'blob'],
    filename: 'webp-pages',
    quality: 85,
    pdf: [
        'pages'  => 'all',
        'dpi'    => 150,
        'output' => 'zip',
    ],
);

// 2 or more pages: $file['filename'] === 'webp-pages.zip'  (raw ZIP archive bytes)
// Only 1 page:     $file['filename'] === 'webp-pages.webp' (direct image bytes)
```

> [!NOTE]
> **When only 1 page is selected (or the PDF has only 1 page):** `output => 'zip'` **does not create a `.zip` archive** — it delivers the converted file directly (`webp-pages.webp`, with no page-number suffix, both on disk and in memory). When streaming the result in an HTTP response, inspect the extension of `$file['filename']` to choose `Content-Type` instead of hardcoding `application/zip`.

### 5. Slicing, Reformatting, or Reordering Pages into a New PDF (`PDF → PDF`)

You can extract specific pages from a PDF and re-layout them onto A4 sheets in a single new PDF (`output => 'stack'`, default) — including **reversing or reordering pages** according to the sequence given in `pages` (duplicate indices are deduplicated while keeping first-seen order):

```php
// Extracts pages 4, 2, and 1 (in that exact new order) formatted onto A4 sheets
$converter->convert(
    origin: 'large-document.pdf',
    format: 'pdf',
    destination: 'output',
    filename: 'reordered-excerpt-a4',
    pdf: [
        'pages'  => [4, 2, 1],
        'size'   => 'a4',
        'dpi'    => 150,
        'output' => 'stack',
    ],
);
```

You can also split a multi-page PDF into **separate single-page PDF files** by combining `format: 'pdf'` with `output: 'files'` (or `output: 'zip'`):

```php
$converter->convert(
    origin: 'invoice-batch.pdf',
    format: 'pdf',
    destination: 'output/individual-invoices',
    filename: 'invoice',
    pdf: [
        'pages'  => 'all',
        'dpi'    => 150,
        'output' => 'files',
    ],
);
// Generates invoice-1.pdf, invoice-2.pdf, invoice-3.pdf...
```

---

[← Previous: 03 — Image Options](03-image-options.md) | [Wiki Index](README.md) | [Next: 05 — Animated GIF and WebP →](05-animated-gif-and-webp.md)
