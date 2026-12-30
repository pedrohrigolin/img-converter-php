# 03 — Image Options

> **Language / Idioma:** **[🟢 English]** | [Português](../pt-br/03-image-options.md)

[← Previous: 02 — Inputs and Outputs](02-inputs-and-outputs.md) | [Wiki Index](README.md) | [Next: 04 — Working with PDF →](04-pdf.md)

---

## Supported Formats and Aliases

The `$format` parameter is case-insensitive and accepts both canonical names and aliases mapped in `FORMATS` (for instance: `'jpeg'`, `'jpe'`, and `'pjpeg'` resolve to `.jpg`; `'icon'` resolves to `.ico`; `'tiff64'` resolves to `.tiff`; `'png24'` and `'png32'` resolve to `.png`; `'gif87'` resolves to `.gif`; `'pdfa'` and `'epdf'` resolve to `.pdf`).

Because actual support depends on how PHP (`gd`) and ImageMagick (`imagick`) were compiled on your server, you can query active formats at runtime:

```php
$formats = $converter->availableFormats();

/*
Returned structure:
[
    'gd' => [
        'read'  => [0 => 'png', 1 => 'jpg', 2 => 'webp', 3 => 'avif', 4 => 'gif'],
        'write' => [0 => 'png', 1 => 'jpg', 2 => 'webp', 3 => 'avif', 4 => 'gif'],
    ],
    'imagick' => [
        // Intersection of Imagick::queryFormats() and FORMATS
    ],
]
*/
```

### Use Cases by Format Family

#### 1. Web Optimization (`PNG`/`JPG` → `WebP` and `AVIF`)

A common `<picture>` workflow on modern websites generates `avif` (highest compression), `webp` (broad compatibility), and a `jpg` fallback from the same master image:

```php
$converter = new Imgconverter();

foreach (['avif' => 75, 'webp' => 82, 'jpg' => 85] as $format => $quality) {
    $converter->convert(
        origin: 'assets/hero-original.png',
        format: $format,
        destination: 'public/img',
        filename: 'hero-home',
        quality: $quality,
        background: '#ffffff',
    );
}
// Generates public/img/hero-home.avif, hero-home.webp, and hero-home.jpg
```

#### 2. Mobile Photos (`HEIC`/`HEIF`), `PSD`, `TIFF`, and `RAW` Files (Imagick)

When `ext-imagick` is built with the corresponding delegates (`libheif`, `libtiff`, etc.), you can convert iPhone uploads (`.heic`) or heavy production assets (`.psd`, `.tiff`, `.bmp`, `.tga`, `.dng`/`.cr2`/`.nef`) straight into web-ready formats:

```php
$converter->convert(
    origin: 'uploads/iphone-photo.heic',
    format: 'webp',
    destination: 'uploads/gallery',
    filename: 'converted-photo',
    quality: 85,
);
```

#### 3. Rasterizing Trusted Vectors (`SVG` and `EPS`/`PS`) at High DPI (Imagick)

For security, `SVG` and `PostScript`/`EPS` are blocked by default. To convert **trusted first-party** vector assets, enable `allowSvg: true` (or `allowPostScript: true`) in `initialize()` and pass `pdf: ['dpi' => ...]` — the Imagick driver applies that `dpi` **before** reading vector inputs, producing crisp high-resolution output:

```php
$converter = new Imgconverter([
    'allowSvg' => true,
]);

$converter->convert(
    origin: 'brand/logo.svg',
    format: 'png',
    destination: 'public/brand',
    filename: 'logo-300dpi',
    pdf: [
        'dpi' => 300,
    ],
);
```

> [!TIP]
> For `ext-fileinfo` to recognize an `.svg` file as `image/svg+xml`, the root `<svg>` tag must include the standard `xmlns="http://www.w3.org/2000/svg"` namespace declaration.

---

## Compression Quality (`$quality`)

The default `$quality` is **`100`**.

```php
$converter->convert(
    origin: 'photo.png',
    format: 'webp',
    destination: 'output',
    quality: 82,
);
```

Behavior by library and format:

- **Imagick:** clamped to `1`–`100` and passed to `setCompressionQuality()`.
- **GD (`jpg`, `webp`, `avif`):** clamped to `0`–`100`.
- **GD (`png`):** GD's PNG encoder uses zlib compression levels from `0` (no compression) to `9` (maximum compression). The class automatically maps `0`–`100` onto `0`–`9` inversely (`quality: 100` → lowest compression / fastest; `quality: 0` → level `9`).
- **GD (`gif`):** GD's GIF encoder has no quality parameter.

---

## Transparency and Background Color (`$background`)

Whenever an image **with transparency** is converted to an **opaque format** (such as `jpg`) — or to **`pdf`** in Imagick, or to **`gif`** using GD (since GD's GIF encoder does not preserve alpha channels) — transparent areas are composited over a solid color.

### Color Formats Accepted in `$background`

- **CSS color names** (148 standard keywords, e.g., `'white'`, `'black'`, `'coral'`, `'rebeccapurple'`, `'lightgray'`);
- **3- or 6-digit hexadecimal** (`'#fff'`, `'#ffffff'`, `'ff5733'`);
- **RGB / RGBA** (`'rgb(255, 255, 255)'`, `'rgba(30, 144, 255, 0.5)'` — background alpha is ignored and channel values above `255` are clamped to `255`);
- **HSL / HSLA** (`'hsl(210, 50%, 95%)'`, `'hsla(120, 100%, 50%, 1)'` — hue wraps modulo `360` and percentages are clamped to `100%`).

> [!NOTE]
> If an unrecognized color string is passed to `$background`, the converter falls back to black (`rgb(0, 0, 0)`). When the target format supports transparency (e.g., `png`, `webp`, `avif`, `ico`, `tiff`) or the input image has no alpha channel, `$background` is not applied.

```php
// Using CSS names, hex codes, RGB, or HSL depending on your UI palette:
$converter->convert(
    origin: 'transparent-logo.png',
    format: 'jpg',
    destination: 'output',
    filename: 'logo-hex',
    background: '#f5f5f5',
);

$converter->convert(
    origin: 'transparent-logo.png',
    format: 'jpg',
    destination: 'output',
    filename: 'logo-hsl',
    background: 'hsl(215, 28%, 17%)',
);
```

### Automatic Contrast Background (`$background = ''` and `brightness`)

When `$background` is omitted (or `''`) and a transparent image requires a solid backdrop:

1. The class downscales a copy of the image to at most `100x100` pixels and finds the most frequent visible color (ignoring 100% transparent pixels);
2. It computes perceived luminance (ITU-R BT.601 formula: `0.299 * R + 0.587 * G + 0.114 * B`, from `0` to `255`);
3. If the predominant luminance is **greater** than the `brightness` threshold (default `127.5`), it applies a **black background** (`#000000`) to contrast bright foregrounds; otherwise, it applies a **white background** (`#ffffff`).

In practice, this prevents the classic pitfall where converting a white transparent logo into JPEG produces an invisible all-white rectangle:

```php
// White logo on transparent background -> automatically receives a BLACK background
$converter->convert(
    origin: 'white-logo.png',
    format: 'jpg',
    destination: 'output',
);

// Dark/navy logo on transparent background -> automatically receives a WHITE background
$converter->convert(
    origin: 'dark-logo.png',
    format: 'jpg',
    destination: 'output',
);
```

*(Exception: when converting to `pdf` with a page size defined via `size` or `width`/`height`, page margins default to **white** when `$background` is empty.)*

You can adjust the `brightness` threshold (`0` to `255`) in `initialize()` — for example, raising it to `200` makes mid-tone graphics (such as dark yellow or cyan) also get a white background, reserving black backgrounds strictly for very bright artwork:

```php
$converter->initialize([
    'brightness' => 180,
]);

$converter->convert(
    origin: 'icon.png',
    format: 'jpg',
    destination: 'output',
);
```

---

## Generating `.ico` Icons (Imagick)

The `.ico` format requires **Imagick** and supports entries up to **`256x256` pixels**.

If the source image is wider or taller than `256` px, the class automatically downscales it before encoding the `.ico`, capping the larger side at `256` px and scaling the other side proportionally:

```php
$converter->convert(
    origin: 'brand-1024x1024.png',
    format: 'ico',
    destination: 'public',
    filename: 'favicon',
);
// Writes public/favicon.ico at up to 256x256 px while preserving transparency
```

If the source image is not square (for example, `800x400`), its aspect ratio is preserved (`256x128`). For undistorted square favicons, crop or center your artwork onto a square PNG canvas before generating the `.ico`.

---

[← Previous: 02 — Inputs and Outputs](02-inputs-and-outputs.md) | [Wiki Index](README.md) | [Next: 04 — Working with PDF →](04-pdf.md)
