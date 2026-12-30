# 06 — Lists of Files

> **Language / Idioma:** **[🟢 English]** | [Português](../pt-br/06-lists.md)

[← Previous: 05 — Animated GIF and WebP](05-animated-gif-and-webp.md) | [Wiki Index](README.md) | [Next: 07 — Configuration and Priority →](07-configuration-and-priority.md)

---

## How List Conversion Works

Whenever `$origin` is an **integer-indexed array** (including non-contiguous integer keys such as the output of `array_filter()`), `convert()` enters list mode and merges every item into **a single output file**.

List-mode rules:

- **Requires `ext-imagick`** (plus Ghostscript if any item in the list is a PDF);
- **Accepted output formats:** only **`pdf`**, **`gif`**, or **`webp`** (and their aliases in `FORMATS`, such as `pdfa` or `gif87`);
- **Full up-front validation:** every item in the list is validated before conversion starts;
- **Overwrite protection:** when writing to disk, the resolved output path cannot match any input file path in the list (choose a different `$filename` or `$destination`).

---

## Accepted Formats for List Items

A single list can freely mix disk paths, in-memory data payloads, and per-item selection maps:

1. **File path (`string`):** `'photos/page1.jpg'`
2. **In-memory binary:** `['blob' => $bytes]`
3. **In-memory Base64:** `['base64' => $b64]`
4. **PDF item with page selection:** `['path' => 'attachment.pdf', 'pages' => [1, 3]]`
5. **GIF/WebP item with frame selection:** `['path' => 'clip.gif', 'frames' => [1, 2]]`

*(The `'path'` key inside an item map can also hold a `['blob' => ...]` or `['base64' => ...]` array instead of a file path string.)*

| Item Type in List | Default when `'pages'` / `'frames'` is omitted and target is `pdf` | Default when `'pages'` / `'frames'` is omitted and target is `gif` or `webp` |
| :--- | :--- | :--- |
| **PDF** | Includes **all pages** (`'all'`) | Includes **all pages** (`'all'`) as frames |
| **Animated GIF / WebP** | Includes only the **1st frame** (`1`) | Includes **all frames** (`'all'`) |
| **Static image** | Added as 1 page | Added as 1 frame |

---

## PDF Output Use Cases

### 1. Merging Two or More Complete PDFs into One PDF

Because PDF items inside a list automatically default to `pages => 'all'`, simply pass their paths (keeping in mind that pages are rasterized at the configured `dpi`):

```php
$converter->convert(
    origin: [
        'documents/part-1.pdf',
        'documents/part-2.pdf',
        'documents/final-addendum.pdf',
    ],
    format: 'pdf',
    destination: 'documents/merged',
    filename: 'complete-case-file',
    pdf: [
        'dpi' => 150,
    ],
);
```

### 2. Merging Images, PDF Page Slices, and Animations into One A4 PDF

You can cherry-pick specific pages from each PDF, interleave photos or in-memory signatures, and standardize every page onto A4 sheets with automatic orientation:

```php
$converter->convert(
    origin: [
        'cover.png',
        ['path' => 'contract.pdf', 'pages' => [1, 2]],
        ['blob' => file_get_contents('signature.jpg')],
        ['path' => 'stamp.gif', 'frames' => 1],
    ],
    format: 'pdf',
    destination: 'documents',
    filename: 'complete-dossier',
    quality: 90,
    pdf: [
        'size'        => 'a4',
        'orientation' => 'auto',
        'dpi'         => 150,
    ],
);
```

When `destination` and `filename` are omitted, the class uses the first disk path in the list as the fallback directory and base name (or returns in memory if every item is `blob`/`base64`).

### 3. Building a PDF from Dynamically Filtered Files and Deleting Temporaries

Because `convert()` accepts arrays with gaps in integer keys (such as the return value of `array_filter()`), you can scan a staging folder of scanned images, merge them into one PDF, and delete the temporary source images via `delete: true`:

```php
$files = glob('scanner/batch-42/*.{jpg,png}', GLOB_BRACE);

// Even if array_filter drops index 0, the list is still detected and reindexed properly
$selected = array_filter($files, fn(string $p) => filesize($p) > 0);

$converter->convert(
    origin: $selected,
    format: 'pdf',
    destination: 'archives',
    filename: 'scan-batch-42',
    pdf: [
        'size'        => 'a4',
        'orientation' => 'auto',
        'dpi'         => 150,
    ],
    delete: true,
);
```

### 4. Assembling a PDF 100% in Memory from `blob`/`base64` Payloads

When no item comes from disk, omitting `$destination` (or passing `['data' => 'blob'|'base64']`) returns the merged PDF directly in memory:

```php
$inMemoryPdf = $converter->convert(
    origin: [
        ['blob' => $receiptPngBytes],
        ['path' => ['blob' => $termsPdfBytes], 'pages' => [1]],
    ],
    format: 'pdf',
    destination: ['data' => 'blob'],
    filename: 'signed-receipt',
    pdf: [
        'size' => 'a4',
        'dpi'  => 150,
    ],
);

// $inMemoryPdf['data'] holds the PDF bytes ready for S3 upload or email attachment
```

---

## Animated Output Use Cases (GIF or WebP)

### 1. Creating a Slideshow Mixing Static Images and Animated Clips

You can assemble an animated slideshow mixing static images of varying dimensions, PDF pages, and frame slices from existing animations:

```php
$converter->convert(
    origin: [
        'slide-1.png',
        'slide-2.jpg',
        ['path' => 'transition.gif', 'frames' => [1, 2, 3]],
        'slide-3.png',
    ],
    format: 'webp',
    destination: 'banners',
    filename: 'presentation',
    quality: 85,
    background: '#111827',
    animation: [
        'delay' => 800,
        'loop'  => 0,
    ],
);
```

Key details when generating animations from lists:

- **Unified canvas:** the final width and height match the largest frame across all items. Smaller items are centered over `$background` (or over a **transparent** backdrop when `$background` is empty `''`).
- **Smart mixed timing:** still items (regular images, PDF pages, and single-frame GIFs/WebPs) use `animation['delay']` (defaulting to `100` ms when `null`), while multi-frame animated items preserve each frame's native duration.
- **Output mode:** for lists converted to `gif` or `webp`, `animation['output']` accepts only `null` or `'animate'`.

### 2. Turning a Slide Deck PDF into an Animated WebP or GIF

Passing a PDF inside a 1-element list targeting `format: 'webp'` (or `'gif'`) turns every selected page of the PDF into a frame of the animation:

```php
$converter->convert(
    origin: [
        ['path' => 'sales-deck.pdf', 'pages' => 'all'],
    ],
    format: 'webp',
    destination: 'previews',
    filename: 'deck-preview',
    quality: 82,
    pdf: [
        'dpi' => 120,
    ],
    animation: [
        'delay' => 1500, // 1.5 seconds per page
        'loop'  => 0,
    ],
);
```

---

[← Previous: 05 — Animated GIF and WebP](05-animated-gif-and-webp.md) | [Wiki Index](README.md) | [Next: 07 — Configuration and Priority →](07-configuration-and-priority.md)
