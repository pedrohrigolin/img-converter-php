# 07 — Configuration and Priority

> **Language / Idioma:** **[🟢 English]** | [Português](../pt-br/07-configuration-and-priority.md)

[← Previous: 06 — Lists of Files](06-lists.md) | [Wiki Index](README.md) | [Next: 08 — Errors and Diagnostics →](08-errors-and-diagnostics.md)

---

## Priority Rule

Every option evaluated during `convert()` follows the same three-level hierarchy:

1. **Argument passed directly to `convert(...)`** (highest priority);
2. **Configuration set via `new Imgconverter($config)` or `$converter->initialize($config)`**;
3. **Built-in class default** (lowest priority).

```php
$converter = new Imgconverter([
    'format'  => 'webp',
    'quality' => 80,
]);

// Uses format = 'webp' and quality = 80 from configuration
$converter->convert(
    origin: 'photo1.png',
    destination: 'output',
);

// Overrides only quality = 95 for this call; format stays 'webp'
$converter->convert(
    origin: 'photo2.png',
    destination: 'output',
    quality: 95,
);
```

---

## All `initialize()` (and Constructor) Keys

Keys in `$config` are case-insensitive. Keys omitted in later `initialize()` calls **retain their previously configured values** (they do not reset on their own), whereas `getLibraries()` and `display_errors()` buffers are cleared.

| Key | Accepted Type | Initial Default | Description |
| :--- | :--- | :--- | :--- |
| `library` | `'imagick'`, `'gd'`, or `null` | `null` | Preferred library. Pass `null` to return to automatic detection (prefers Imagick when both are loaded). |
| `strict` | `bool` | `false` | When `true`, forbids automatic fallback to the alternate library if the chosen one cannot perform the conversion. |
| `brightness` | `int\|float` (or numeric string) | `127.5` | Luminance threshold (`0`–`255`) for automatic choice between a black background (above threshold) and a white background. |
| `allowSvg` | `bool` | `false` | Enables `image/svg+xml` inputs when `true`. |
| `allowPostScript` | `bool` | `false` | Enables PostScript/EPS inputs (`application/postscript`, `image/eps`, etc.) when `true`. |
| `format` | `?string` | `null` | Default output format. |
| `destination` | `string\|array\|null` | `null` | Default destination (directory, file path, or `['data' => 'blob'\|'base64']`). |
| `filename` | `?string` | `null` | Default base output file name. |
| `quality` | `?int` | `null` (`100` on convert) | Default compression quality. |
| `background` | `?string` | `null` (`''` on convert) | Default background color. |
| `delete` | `?bool` | `null` (`false` on convert) | Default deletion of the source file after saving to a different disk path. |
| `pdf` | `array` | *(see [Ch. 04](04-pdf.md))* | Merges default PDF options (`size`, `width`, `height`, `orientation`, `resize`, `bestfit`, `enlarge`, `dpi`, `pages`, `output`). |
| `animation` | `array` | *(see [Ch. 05](05-animated-gif-and-webp.md))* | Merges default animation options (`frames`, `output`, `delay`, `loop`). |

> [!TIP]
> Under `pdf`, if you previously configured custom `'width'` and `'height'` values and later call `initialize(['pdf' => ['size' => 'a4']])` (or pass `pdf: ['size' => 'a4']` to `convert()`) without specifying `width`/`height`, the previous custom dimensions are reset to `0` so the `'a4'` preset takes effect.

---

## Batch Processing by Reusing a Single Instance

Because `convert()` never mutates the instance's stored configuration, the cleanest pattern for converting dozens or hundreds of files is configuring defaults once and calling `convert()` inside your loop:

```php
$converter = new Imgconverter([
    'format'      => 'webp',
    'destination' => 'catalog/optimized',
    'quality'     => 82,
]);

foreach (glob('catalog/raw/*.{png,jpg,jpeg}', GLOB_BRACE) as $path) {
    $converter->convert(
        origin: $path,
    );
}
```

> [!WARNING]
> **Watch out for output filename collisions in batch loops:**
> - **Do not pin `'filename'` in `initialize()`:** if you set `'filename' => 'product'` in global configuration and do not pass a distinct `filename` on each iteration, every image will overwrite `catalog/optimized/product.webp`.
> - **Files sharing the same base name with different extensions (`photo.png` and `photo.jpg`):** even with `'filename' => null`, both generate `catalog/optimized/photo.webp` (the second overwrites the first) — and when `delete: true` is active, **both source files will be deleted**, losing the first image. Whenever a folder may contain duplicate base names, pass a unique `filename` per file (for example, appending the original extension such as `photo-png` and `photo-jpg`; see [Recipe 7 in Chapter 10](10-recipes-and-use-cases.md)).

---

## Resetting Options on an Already Configured Instance

Because `initialize()` merges new settings over the instance's current state, pass `null` (or default values) whenever you want to undo a prior setting without instantiating a new object:

```php
// 1. Return library selection to automatic detection:
$converter->initialize([
    'library' => null,
]);

// 2. Clear manual PDF dimensions (width/height) and return to exact-image-size PDF pages:
$converter->initialize([
    'pdf' => [
        'size'   => null,
        'width'  => 0,
        'height' => 0,
    ],
]);

// 3. Return animation delay and loop to preserve source input timings:
$converter->initialize([
    'animation' => [
        'frames' => null,
        'output' => null,
        'delay'  => null,
        'loop'   => null,
    ],
]);
```

---

## Library Selection, Fallback (`strict`), and `getLibraries()`

You can prefer GD for everyday raster conversions while letting Imagick step in automatically whenever a format requires it (such as HEIC, ICO, PDF, animations, or lists):

```php
$converter = new Imgconverter([
    'library' => 'gd',
    'strict'  => false,
]);

// PNG -> JPG: supported by GD, so GD is used
$converter->convert(
    origin: 'photo.png',
    format: 'jpg',
    destination: 'output',
);
print_r($converter->getLibraries());
// ['chosenLibrary' => 'Gd', 'usedLibrary' => 'Gd']

// PNG -> ICO: GD cannot write ICO; with strict = false, falls back to Imagick for this call only
$converter->convert(
    origin: 'photo.png',
    format: 'ico',
    destination: 'output',
);
print_r($converter->getLibraries());
// ['chosenLibrary' => 'Gd', 'usedLibrary' => 'Imagick']

// Subsequent PNG -> WEBP call: seamlessly returns to GD!
$converter->convert(
    origin: 'photo.png',
    format: 'webp',
    destination: 'output',
);
print_r($converter->getLibraries());
// ['chosenLibrary' => 'Gd', 'usedLibrary' => 'Gd']
```

Had `strict: true` been active on the second call above, the converter would have thrown a `RuntimeException` (`The Gd library cannot convert the image, try to use Imagick!`) instead of switching libraries.

When `library` remains `null` (automatic detection), `chosenLibrary` returns `''` (empty string) and `usedLibrary` reports `'Imagick'` or `'Gd'`.

---

[← Previous: 06 — Lists of Files](06-lists.md) | [Wiki Index](README.md) | [Next: 08 — Errors and Diagnostics →](08-errors-and-diagnostics.md)
