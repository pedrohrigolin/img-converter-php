# 09 — Security and Limitations

> **Language / Idioma:** **[🟢 English]** | [Português](../pt-br/09-security-and-limitations.md)

[← Previous: 08 — Errors and Diagnostics](08-errors-and-diagnostics.md) | [Wiki Index](README.md) | [Next: 10 — Practical Recipes and Real-World Use Cases →](10-recipes-and-use-cases.md)

---

## Limitations and Behaviors Requiring Caution

### 1. Output without `$destination` Can Overwrite the Source File

When `$origin` is a disk path and `$destination` is left `null`, output is saved in the source file's directory using the same base name. If the resolved extension of the target format matches the source file's extension (for example, `photo.jpg` → `'jpg'`/`'jpeg'`, `document.pdf` → `'pdf'`, or `anim.gif` → `'gif'`) and you do not provide a different `$filename`, **the source file will be overwritten in place**.

- **How to avoid it:** always pass a dedicated output directory in `$destination` or a distinct `$filename` whenever you want to keep the source file untouched.
- *(Note: in list mode, the class automatically rejects any output path that would overwrite one of the input files.)*

### 2. `delete: true` Removes the Source Even on Partial Extraction

Setting `delete: true` deletes the source file after saving output to a different disk path — **even when only part of the source was extracted**:

- Extracting only page `1` of a 50-page PDF with `delete: true` deletes the entire 50-page PDF;
- Extracting only frame `1` of an animated GIF with `delete: true` deletes the entire GIF.

Use `delete: true` only in disposable pipelines (such as temporary upload staging files) where the original file is no longer needed.

### 3. Every PDF Is Rasterized (Including `PDF → PDF`)

Reading PDFs runs through Ghostscript via Imagick, rendering each page into a pixel grid at the configured `dpi` (default `72`). As a consequence:

- Selectable text, embedded fonts, vector paths, clickable links, bookmarks, and form fields **are not preserved as vector elements** — each page becomes an image;
- At `72` DPI (default), small body text looks jagged; for readable documents, pass `pdf: ['dpi' => 150]` or `pdf: ['dpi' => 300]` (keeping in mind the proportional increase in RAM usage and output size).

### 4. Damaged PDFs May Come Out Incomplete

When a corrupted or truncated PDF is read with `pages => 'all'`, Ghostscript may decode only the initial readable pages (writing warnings to `stderr`) without raising a fatal exception through Imagick, producing output with fewer pages than the source document appeared to contain.

### 5. GD Does Not Preserve Animation or GIF Alpha Transparency

- **Animations:** without the Imagick extension installed, converting an animated GIF or WebP does not throw an error — GD decodes a single frame and outputs a still image. An error occurs when `$animation` is passed, or when Imagick is installed while configuration uses `library: 'gd'` with `strict: true` and an animated output format (`gif` or `webp`).
- **GIF transparency in GD:** when writing `gif` via GD, images with an alpha channel are flattened onto `$background` (or onto the automatic contrast background) because GD's GIF encoder does not preserve alpha transparency.

### 6. Maximum Pixel Dimensions in `stack` Mode

When stacking multiple PDF pages or animation frames into a single vertical strip (`output => 'stack'`), target encoders enforce maximum pixel dimension limits:

| Format | Limit Enforced by Class | Recommended Alternative |
| :--- | :--- | :--- |
| `webp` | `16,383` px | Use `png`, `pdf`, `output => 'zip'`/`'files'`, or fewer pages/frames |
| `jpg` | `65,500` px | Use `png`, `pdf`, or `output => 'zip'`/`'files'` |
| `gif` | `65,535` px | Use `png`, `output => 'animate'`, or `output => 'zip'`/`'files'` |
| `avif` | `65,535` px | Use `png` or `output => 'zip'`/`'files'` |

---

## Security When Handling Third-Party Uploads

### 1. Real MIME Validation (Protection Against Spoofed Extensions)

The class never trusts an input file's extension: it inspects the real binary signature via `mime_content_type()` (including for `blob` and `base64` payloads written to `tmpfile()`). If an attacker renames a `.php`, `.html`, or executable file to `avatar.png`, conversion is rejected before GD or Imagick ever touches it.

### 2. Keep `allowSvg` and `allowPostScript` Disabled

By default, `allowSvg` and `allowPostScript` are `false`, rejecting `image/svg+xml` and PostScript/EPS inputs even when ImageMagick supports them on the host:

- **SVG** is XML-based and can trigger external resource fetches (SSRF/XXE) or heavy memory consumption in SVG renderers (`librsvg`/ImageMagick);
- **PostScript/EPS** is an interpreted language processed by Ghostscript with a long history of critical code-execution vulnerabilities on untrusted files.

Enable these flags only for trusted internal assets controlled by your own application.

### 3. Protect Against Decompression Bombs (`policy.xml` and Pre-Validation)

A tiny multi-kilobyte upload crafted by an attacker can declare tens of thousands of pixels per side and exhaust gigabytes of RAM upon decompression. When accepting user uploads:

1. **Enforce upload byte-size limits** (`upload_max_filesize` in PHP / HTTP-layer validation);
2. **Check pixel dimensions before converting** (for instance, with `getimagesize()` on common raster uploads) and reject unreasonable widths or heights;
3. **Harden your server's `/etc/ImageMagick-*/policy.xml`** with explicit resource ceilings (`memory`, `map`, `width`, `height`, `area`, `disk`, and `time`) and disable unnecessary coders:

```xml
<policymap>
  <policy domain="resource" name="memory" value="256MiB"/>
  <policy domain="resource" name="map" value="512MiB"/>
  <policy domain="resource" name="width" value="16KP"/>
  <policy domain="resource" name="height" value="16KP"/>
  <policy domain="resource" name="area" value="128MP"/>
  <policy domain="resource" name="disk" value="1GiB"/>
  <policy domain="resource" name="time" value="30"/>
</policymap>
```

### 4. Output Paths (`$destination` vs. `$filename`)

- The class **automatically rejects** `/` and `\` inside `$filename` (`InvalidArgumentException`), preventing path traversal via file names.
- By contrast, `$destination` accepts directory paths by design (and creates missing directories via `mkdir(..., 0755, true)`). Therefore, **`$destination` must always be controlled by your application**, never concatenated directly from unvalidated client input.

### 5. Never Expose `display_errors()` to End Users

`display_errors()` (both HTML and JSON modes) is built for developer diagnostics and reveals internal directory trees, source line numbers, and OS error strings. Log `display_errors('json')` exclusively to private server logs and return generic messages on public responses.

---

## Complete Example: Secure Image Upload Endpoint

The example below brings together every recommended safeguard when processing public user uploads:

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

use pedrohrigolin\ImgConverter\Imgconverter;

function processAvatarUpload(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new \RuntimeException('File upload failed.');
    }

    // 1. Confirm a legitimate HTTP upload within an 8 MiB cap
    $tmp = $file['tmp_name'];
    if (!is_uploaded_file($tmp) || filesize($tmp) > 8 * 1024 * 1024) {
        throw new \RuntimeException('Invalid file or file exceeds maximum allowed size.');
    }

    // 2. Validate maximum pixel dimensions prior to full decompression (e.g., max 6000x6000 / 25 MP)
    $dimensions = @getimagesize($tmp);
    if ($dimensions === false) {
        throw new \RuntimeException('Could not read image dimensions.');
    }

    [$width, $height] = $dimensions;
    if ($width > 6000 || $height > 6000 || ($width * $height) > 25_000_000) {
        throw new \RuntimeException('Image dimensions exceed the allowed limit.');
    }

    // 3. Server-controlled target directory and random safe file name (never trust $_FILES['name'])
    $targetFolder = __DIR__ . '/storage/public/avatars';
    $safeName     = bin2hex(random_bytes(16));

    $converter = new Imgconverter([
        'allowSvg'        => false,
        'allowPostScript' => false,
    ]);

    try {
        $converter->convert(
            origin: $tmp,
            format: 'webp',
            destination: $targetFolder,
            filename: $safeName,
            quality: 82,
        );
    } catch (\Throwable $e) {
        // 4. Record internal diagnostics strictly to private server logs
        error_log($converter->display_errors('json'));
        throw new \RuntimeException('Unable to process the uploaded image.');
    }

    return $safeName . '.webp';
}
```

---

[← Previous: 08 — Errors and Diagnostics](08-errors-and-diagnostics.md) | [Wiki Index](README.md) | [Next: 10 — Practical Recipes and Real-World Use Cases →](10-recipes-and-use-cases.md)
