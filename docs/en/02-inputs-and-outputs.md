# 02 — Inputs and Outputs

> **Language / Idioma:** **[🟢 English]** | [Português](../pt-br/02-inputs-and-outputs.md)

[← Previous: 01 — Installation and Frameworks](01-installation-and-frameworks.md) | [Wiki Index](README.md) | [Next: 03 — Image Options →](03-image-options.md)

---

## Input Forms (`$origin`)

The `$origin` parameter accepts three forms for single-item conversions (in addition to lists, covered in [Chapter 06](06-lists.md)):

### 1. Disk File Path (`string`)

Accepts either `/` or `\` slashes (automatically normalized for the current OS, with leading/trailing whitespace and invisible Unicode control characters stripped):

```php
$converter->convert(
    origin: 'uploads/photo.png',
    format: 'webp',
    destination: 'uploads/converted',
);
```

Because input format detection inspects real magic bytes via `mime_content_type()` rather than the file extension, extensionless temporary files — such as `$_FILES['image']['tmp_name']` (`/tmp/phpA1B2C3`) — work directly in `$origin`:

```php
// Converting directly from an HTTP upload temporary file
$converter->convert(
    origin: $_FILES['image']['tmp_name'],
    format: 'webp',
    destination: __DIR__ . '/public/uploads',
    filename: 'user-profile-42',
    quality: 85,
);
```

*(See [Chapter 09](09-security-and-limitations.md) for all recommended security checks before processing `$_FILES`.)*

### 2. Raw Binary Data in Memory (`['blob' => ...]`)

Useful when reading images from a database (`BLOB`), S3/object storage, Redis cache, or an HTTP API response without manually creating temporary files:

```php
$bytes = file_get_contents('uploads/photo.png');

$output = $converter->convert(
    origin: ['blob' => $bytes],
    format: 'webp',
);

// Because $destination was omitted and origin is blob, returns ['data' => '<webp binary>']
```

### 3. Base64 String (`['base64' => ...]`)

Pass only the base64-encoded payload (without a `data:image/...;base64,` data URI prefix):

```php
$base64 = base64_encode(file_get_contents('uploads/photo.png'));

$output = $converter->convert(
    origin: ['base64' => $base64],
    format: 'jpg',
    background: '#ffffff',
);

// Because $destination was omitted and origin is base64, returns ['data' => '<jpg base64>']
```

> [!TIP]
> The `'blob'` and `'base64'` keys are case-insensitive (`'BLOB'`, `'Base64'`, etc.).

#### Handling a Data URI from the Front-End (`<canvas>` / `FileReader`)

JavaScript cropping and signature widgets (`canvas.toDataURL()`, Cropper.js, Signature Pad) prepend `data:image/png;base64,` to the payload. Strip that header before passing the string to `['base64' => ...]` and, if you want to return a ready-to-render Data URI for `<img src="...">`, prepend the target prefix on output:

```php
$incomingDataUri = $_POST['signature']; // "data:image/png;base64,iVBORw0KGgo..."

// Strip "data:...;base64," when present
$cleanBase64 = preg_replace('/^data:[^;]+;base64,/i', '', $incomingDataUri);

$converted = $converter->convert(
    origin: ['base64' => $cleanBase64],
    format: 'webp',
    quality: 80,
);

$newDataUri = 'data:image/webp;base64,' . $converted['data'];
```

---

## Output Forms (`$destination` and `$filename`)

### 1. Saving into a Directory

When `$destination` is a directory path, missing directories are created automatically (`0755`, recursive):

```php
$converter->convert(
    origin: 'input/photo.png',
    format: 'webp',
    destination: 'output/2026/12',
    filename: 'article-cover',
);
// Writes to: output/2026/12/article-cover.webp and returns true
```

### 2. Passing a Complete File Path in `$destination`

When `$destination` is a string that already ends with `.` + the resolved extension of the chosen target format, the class automatically splits it into directory and file name:

```php
$converter->convert(
    origin: 'input/photo.png',
    format: 'jpg',
    destination: 'output/final-cover.jpg',
);
// Writes to: output/final-cover.jpg and returns true
```

> [!NOTE]
> Watch out when using format aliases in `$format`: the extension matched at the end of `$destination` is always the format's canonical extension. For example, `format: 'jpeg'` resolves internally to `.jpg` — so `destination: 'output/cover.jpg'` is recognized as a file path, whereas `'output/cover.jpeg'` would be treated as a directory name.

### 3. Omitting `$destination` (`null`)

The default behavior depends on `$origin`:

- **When `$origin` is a disk path:** saves in the **same directory as the source file**, reusing the source base name when `$filename` is also `null`.
- **When `$origin` is `['blob' => ...]`:** returns `['data' => $binary]` in memory.
- **When `$origin` is `['base64' => ...]`:** returns `['data' => $base64]` in memory.

> [!WARNING]
> **Watch out for in-place overwriting:** if `$origin` is `'photos/cover.jpg'`, `$format` is `'jpg'` (or `'jpeg'`, which resolves to `.jpg`), and both `$destination` and `$filename` are `null`, the converted file is written directly over `'photos/cover.jpg'`, replacing the original file.

### 4. Returning in Memory (`['data' => 'blob'|'base64']`)

You can convert a file from disk and receive the result directly in memory (or convert a `blob` and ask for `base64` back):

```php
$response = $converter->convert(
    origin: 'input/photo.png',
    format: 'webp',
    destination: ['data' => 'base64'],
    filename: 'thumbnail',
    quality: 80,
);

// $response === [
//     'data'     => 'UklGR...',
//     'filename' => 'thumbnail.webp',
// ]
```

#### Streaming an In-Memory Image or `.zip` Directly in an HTTP Response

Returning `['data' => 'blob']` lets you stream on-demand conversions or `.zip` bundles without leaving public files on disk. Because `output => 'zip'` returns the converted image directly (instead of a `.zip` archive) whenever the PDF has or selects only 1 page (see [Chapter 04](04-pdf.md)), derive `Content-Type` from the extension of `$file['filename']`:

```php
$file = $converter->convert(
    origin: 'reports/monthly.pdf',
    format: 'png',
    destination: ['data' => 'blob'],
    filename: 'report-pages',
    pdf: [
        'pages'  => 'all',
        'dpi'    => 150,
        'output' => 'zip',
    ],
);

$mime = pathinfo($file['filename'], PATHINFO_EXTENSION) === 'zip'
    ? 'application/zip'
    : 'image/png';

header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . $file['filename'] . '"');
header('Content-Length: ' . strlen($file['data']));
echo $file['data'];
exit;
```

### 5. Saving `blob` or `base64` Directly to Disk

When `$origin` is an array (`blob` or `base64`) and `$destination` points to disk, **`$filename` is mandatory** (unless `$destination` already ends with `name.extension`):

```php
$converter->convert(
    origin: ['blob' => $bytes],
    format: 'png',
    destination: 'uploads/saved',
    filename: 'signature',
);
```

### Quick Reference: What `convert()` Returns for Each Combination

| `$origin` Type | `$destination` Value | Requires `$filename`? | Where It Writes / What `convert()` Returns |
| :--- | :--- | :--- | :--- |
| `'folder/photo.png'` | `null` | No | Writes `folder/photo.<ext>` to disk and returns `true` |
| `'folder/photo.png'` | `'output'` | No | Writes `output/photo.<ext>` to disk and returns `true` |
| `'folder/photo.png'` | `['data' => 'blob']` | No (optional) | No disk write; returns `['data' => $bytes]` (includes `'filename'` if `$filename` was given, or always for multi-page/frame outputs) |
| `['blob' => $b]` | `null` | No | No disk write; returns `['data' => $bytes]` |
| `['base64' => $s]` | `null` | No | No disk write; returns `['data' => $base64]` |
| `['blob' => $b]` or `['base64' => $s]` | `'output'` | **Yes** | Writes `output/<filename>.<ext>` to disk and returns `true` |

---

## Rules for `$filename` and `getFilename()`

- **No directory slashes:** `$filename` cannot contain `/` or `\` (throws `InvalidArgumentException`). Put directory paths in `$destination`.
- **Dotted names are preserved:** if you pass `filename: 'photo.png'`, the `.png` suffix is stripped before appending the target extension. However, if the suffix after the dot is **not** a recognized format in `FORMATS` (for example, `filename: 'report.v2'`), the full base name is kept, producing `report.v2.webp`.
- **Inspecting written files (`getFilename()`):** after a conversion saved to disk, `$converter->getFilename()` returns the resulting file name(s) and directory:

```php
$info = $converter->getFilename();
// Single file or ZIP: ['filename' => 'article-cover.webp', 'path' => 'output/2026/12/']
// Multiple loose files ('files'): ['filename' => ['doc-1.png', 'doc-2.png'], 'path' => 'output/']
// In-memory output (blob/base64): null
```

---

## Deleting the Original File (`delete: true`)

Passing `delete: true` removes the source file on disk only after the converted output has been saved successfully:

```php
$converter->convert(
    origin: 'uploads/raw.png',
    format: 'webp',
    destination: 'uploads/optimized',
    delete: true,
);
```

Key rules for `delete: true`:

1. **Never deletes when returning in memory** (`['data' => 'blob'|'base64']`).
2. **Does not delete when output overwrote the source path itself** (`realpath($origin) === realpath($filename)`).
3. **Rollback on deletion failure (single image):** if the new file is saved but the OS prevents unlinking the source file, the newly created file is removed and a `RuntimeException` is thrown.
4. **Caution on partial extraction:** for PDFs and animations, `delete: true` deletes the entire source file even if you extracted only 1 page or 1 frame.

---

[← Previous: 01 — Installation and Frameworks](01-installation-and-frameworks.md) | [Wiki Index](README.md) | [Next: 03 — Image Options →](03-image-options.md)
