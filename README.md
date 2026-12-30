# Imgconverter (`img-converter-php`)

[![Version](https://img.shields.io/badge/Version-v1.0.0-green.svg)](https://github.com/pedrohrigolin/img-converter-php/releases/latest)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4.svg)](https://www.php.net/)

> **Language / Idioma:** **[🟢 English]** | [Português](README.pt-BR.md)

Single-file PHP library for converting **images**, **PDF documents**, and **GIF/WebP animations** using **Imagick** or **GD**, with zero external dependencies. Supports reading and writing via disk paths, raw binary data in memory (`blob`), and `base64`, PDF page selection and stacking, animation frame manipulation, and merging lists of files into a single PDF, GIF, or WebP.

> [!NOTE]
> **Just want to get started right away?** Jump straight to the **[Quick Start](#-quick-start)**. For complete usage recipes covering every feature (PDFs, animations, lists, automatic backgrounds, and error handling), see the **[Usage Wiki (`docs/en/`)](docs/en/README.md)**.

- **What it is:** a self-contained class (`Imgconverter.php`, namespace `pedrohrigolin\ImgConverter` with a global `Imgconverter` alias) that unifies media conversion operations in PHP 8.0+ behind a single `convert()` call, automatically detecting the available extension or falling back between Imagick and GD when allowed.
- **Who it is for:** plain PHP scripts, legacy applications such as **CodeIgniter 3**, and modern frameworks such as **Laravel** or **CodeIgniter 4** that need to convert image formats, build or slice PDFs, and manipulate animations without pulling in dozens of third-party packages.
- **What goes in and what comes out:** accepts file paths, `['blob' => ...]` / `['base64' => ...]`, or lists of inputs, and delivers atomically written files on disk (single file, multiple files, or `.zip`) or encoded data directly in memory.

```mermaid
flowchart LR
    A["Input<br/>Path, Blob, Base64, or List"] -->|"MIME validation<br/>+ option resolution"| B["Imgconverter::convert()"]
    B -->|"Imagick (full)<br/>or GD (basic raster)"| C["Processing<br/>Background, PDF pages, frames, ICO"]
    C -->|"Atomic disk write<br/>or in-memory return"| D["Output<br/>File(s), ZIP, Blob, or Base64"]
```

---

## 📑 Table of Contents

- [🚀 Quick Start](#-quick-start)
  - [Installation (without or with Composer)](#installation-without-or-with-composer)
  - [Plain PHP](#plain-php)
  - [CodeIgniter 3](#codeigniter-3)
  - [Laravel and CodeIgniter 4](#laravel-and-codeigniter-4)
- [📦 Requirements and Imagick vs. GD Comparison](#-requirements-and-imagick-vs-gd-comparison)
- [🔧 Features and `convert()` Parameters](#-features-and-convert-parameters)
  - [`convert()` Signature and Parameters](#convert-signature-and-parameters)
  - [`$pdf` and `$animation` Options](#pdf-and-animation-options)
  - [Quick Examples (PDF, Animations, and Lists)](#quick-examples-pdf-animations-and-lists)
  - [Other Public Methods](#other-public-methods)
- [🧠 Internal Architecture and Conversion Flow](#-internal-architecture-and-conversion-flow)
- [💻 Compatibility and Tested Environments](#-compatibility-and-tested-environments)
- [🔒 Limitations and Security](#-limitations-and-security)
  - [Important Behaviors and Limitations](#important-behaviors-and-limitations)
  - [Security Recommendations](#security-recommendations)
- [🩺 Troubleshooting, FAQ, and License](#-troubleshooting-faq-and-license)
  - [Common Issues](#common-issues)
  - [Frequently Asked Questions (FAQ)](#frequently-asked-questions-faq)
  - [License and Contributions](#license-and-contributions)

---

## 🚀 Quick Start

### Installation (without or with Composer)

Composer is **optional** — `Imgconverter.php` has no third-party package dependencies and works standalone.

**Option A — Single file (without Composer):**

Copy `Imgconverter.php` into your project and include it:

```php
require_once __DIR__ . '/Imgconverter.php';
```

**Option B — Via Composer (Git repository):**

This package is not published on Packagist yet. To install it via Composer, point to the Git repository in your `composer.json`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/pedrohrigolin/img-converter-php.git"
        }
    ],
    "require": {
        "pedrohrigolin/img-converter": "^1.0.0"
    }
}
```

Then run `composer update pedrohrigolin/img-converter` *(requires the `v1.0.0` Git tag published on the repository; see the note in the [compatibility table](#-compatibility-and-tested-environments))*.

### Plain PHP

Without Composer (tested setup — both the `pedrohrigolin\ImgConverter\Imgconverter` namespaced class and the global `Imgconverter` alias become available once the file is loaded):

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

// Save to disk
$converter->convert(
    origin: 'photos/original.png',
    format: 'webp',
    destination: 'photos/converted',
    filename: 'cover',
    quality: 85,
);

// Or receive the result directly in memory (blob or base64)
$result = $converter->convert(
    origin: 'photos/original.png',
    format: 'jpg',
    destination: ['data' => 'base64'],
    quality: 90,
    background: '#ffffff',
);
// $result['data'] contains the base64-encoded string
```

With Composer autoloading:

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

$converter->convert(
    origin: 'photos/original.png',
    format: 'webp',
    destination: 'photos/converted',
    filename: 'cover',
    quality: 85,
);
```

### CodeIgniter 3

Copy `Imgconverter.php` to `application/libraries/Imgconverter.php`. Because of the global `class_alias()` registered at the end of the file, CI3's native loader instantiates the class directly:

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Media extends CI_Controller {

    public function convert()
    {
        $this->load->library('imgconverter');

        $this->imgconverter->initialize([
            'quality' => 85,
            'format'  => 'webp',
        ]);

        $this->imgconverter->convert(
            origin: FCPATH . 'uploads/banner.png',
            destination: FCPATH . 'uploads/webp',
            filename: 'home-banner',
        );
    }
}
```

### Laravel and CodeIgniter 4

In **Laravel** (tested approach: copying `Imgconverter.php` to `app/Libraries/Imgconverter.php` and loading it via `require_once`):

```php
<?php

namespace App\Http\Controllers;

require_once app_path('Libraries/Imgconverter.php');

use pedrohrigolin\ImgConverter\Imgconverter;

class ImageController extends Controller
{
    public function store()
    {
        $converter = new Imgconverter([
            'strict'  => false,
            'quality' => 85,
        ]);

        $converter->convert(
            origin: storage_path('app/uploads/photo.png'),
            format: 'avif',
            destination: storage_path('app/public/images'),
            filename: 'profile',
        );
    }
}
```

If you configure autoloading through Composer (VCS repository or `autoload.classmap` in `composer.json`) or `$classmap` in `app/Config/Autoload.php` in **CodeIgniter 4**, the `require_once` line above is unnecessary (keep only `use pedrohrigolin\ImgConverter\Imgconverter;`).

---

## 📦 Requirements and Imagick vs. GD Comparison

### Environment Requirements

| Component | Requirement | Purpose |
| :--- | :--- | :--- |
| **PHP `>= 8.0`** | Required | Union types, `match`, named arguments, and PHP 8 string helpers. |
| **`ext-fileinfo`** | Required | Real input MIME detection (`mime_content_type()`), including for `blob` and `base64`. |
| **`ext-imagick` or `ext-gd`** | At least one | Image manipulation engine. When both are loaded and `library` is `null`, Imagick is preferred. |
| **Ghostscript (`gs`)** | Required for PDF & PS | Used internally by ImageMagick to rasterize PDF and PostScript/EPS inputs. |
| **`ext-zip` (`ZipArchive`)** | Optional | Required only when `output => 'zip'` is used in `$pdf` or `$animation`. |
| **`ext-zlib`** | Optional | Adjusts PNG compression level mapping (`0`–`9`) in the GD driver. |

### Imagick vs. GD

| Capability | Imagick (`ext-imagick`) | GD (`ext-gd`) |
| :--- | :--- | :--- |
| **Basic raster formats (`png`, `jpg`, `webp`, `avif`, `gif`)** | Yes (per compiled delegates) | Yes (per functions compiled into PHP) |
| **Extended formats (`tiff`, `heic`, `bmp`, `psd`, `ico`, `jxl`, RAW, etc.)** | Yes (140+ keys/aliases in `FORMATS`) | No |
| **Automatic `.ico` downscaling (`<= 256x256`)** | Yes | Does not support `.ico` |
| **Alpha transparency in `gif`** | Preserved | Flattened onto a background color (GD encoder limitation) |
| **Animated GIF & WebP (preserve, extract, stack, change `delay`/`loop`)** | Yes | **Does not preserve animation** (reads only 1 static frame) |
| **PDF reading & creation (`size`, `dpi`, `pages`, `orientation`, `output`)** | Yes (requires Ghostscript for reading) | No |
| **Converting lists of inputs (`PDF`, `GIF`, or `WebP`)** | Yes | No |
| **Contrast-based automatic background (BT.601 luminance)** | Yes | Yes |

> [!TIP]
> Call `$converter->availableFormats()` at runtime to inspect the exact formats supported by your server's current GD (`read` and `write`) and Imagick builds.

---

## 🔧 Features and `convert()` Parameters

### `convert()` Signature and Parameters

Every parameter follows the priority order: **argument passed to `convert()` → value configured via `initialize()` / constructor → built-in default**.

```php
$converter->convert(
    origin: $origin,
    format: $format,
    destination: $destination,
    filename: $filename,
    quality: $quality,
    background: $background,
    pdf: $pdf,
    animation: $animation,
    delete: $delete,
);
```

| Parameter | Type | Default | Description |
| :--- | :--- | :--- | :--- |
| `$origin` | `string\|array` | *(required)* | File path, `['blob' => $binary]`, `['base64' => $str]`, or an integer-indexed list of inputs (lists output only `pdf`, `gif`, or `webp`). |
| `$format` | `?string` | `null` | Output format or alias (e.g., `'webp'`, `'jpg'`, `'png'`, `'avif'`, `'ico'`, `'pdf'`, `'gif'`). Mandatory unless configured via `initialize()`. |
| `$destination` | `string\|array\|null` | `null` | Target directory (created if missing), full file path ending with the target extension, or `['data' => 'blob'\|'base64']` for in-memory output. When `null`, uses the source directory (for file paths) or returns an array (for in-memory inputs). |
| `$filename` | `?string` | `null` | Output base file name (without `/` or `\` slashes). Strips a trailing extension only if it matches `FORMATS` (preserving names like `photo.v2`). Required when saving `blob`/`base64` to disk without a file name in `$destination`. |
| `$quality` | `?int` | `100` | Compression quality (`1`–`100` in Imagick; `0`–`100` in GD, mapped to zlib level `0`–`9` for PNG). |
| `$background` | `?string` | `''` | Background color for transparent images converted to opaque formats and PDF margins: CSS color name (`'white'`, `'coral'`), `#rgb`/`#rrggbb`, `rgb()`/`rgba()`, or `hsl()`/`hsla()`. When empty (`''`), picks black or white automatically by image contrast (or white on fixed-size PDF pages). |
| `$pdf` | `?array` | `null` | PDF reading, page geometry, and delivery options for this call (merged with current settings). |
| `$animation` | `?array` | `null` | GIF/WebP frame selection, timing, loop, and delivery options for this call (merged with current settings). |
| `$delete` | `?bool` | `false` | When `true`, deletes source file(s) after writing to a different path on disk. Ignored when `$destination` returns in memory. |

### `$pdf` and `$animation` Options

**Accepted `$pdf` keys (Imagick, case-insensitive):**

| Key | Accepted Values | Default | Effect |
| :--- | :--- | :--- | :--- |
| `size` | `'a0'`–`'a10'`, `'b0'`–`'b10'`, `'c0'`–`'c10'`, `'letter'`, `'legal'`, `'tabloid'`, `'ledger'`, `'executive'`, `'folio'`, `'quarto'`, or `null` | `null` | Paper size preset. Setting `size` without `width`/`height` resets previous custom dimensions to `0`. |
| `width`, `height` | `int >= 0` (in points, `1/72` in.) | `0` | Custom page dimensions (override `size` when `> 0`; `0` defers to `size` or image size). |
| `orientation` | `'portrait'`, `'landscape'`, `'auto'`, or `null` | `null` | Adjusts page orientation (`'auto'` matches the image aspect ratio). |
| `resize` | `bool` | `true` | Scales the image to fit within the page when page dimensions are defined. |
| `bestfit` | `bool` | `true` | Preserves aspect ratio when resizing inside the page. |
| `enlarge` | `bool` | `false` | Allows upscaling images smaller than the page when `resize` is `true`. |
| `dpi` | `int > 0` | `72` | Resolution in pixels per inch for rasterizing PDFs/vectors and sizing PDF pages. |
| `pages` | `'all'`, `int > 0`, numeric string, or array of 1-based page numbers | `1` | Pages read from a PDF (`'all'` by default for PDF items inside a list). |
| `output` | `'stack'`, `'zip'`, or `'files'` | `'stack'` | Multi-page delivery: `'stack'` (single PDF or vertical strip), `'zip'` (`.zip` archive), or `'files'` (loose files on disk; incompatible with array destination). |

**Accepted `$animation` keys (Imagick, GIF/WebP, case-insensitive):**

| Key | Accepted Values | Default | Effect |
| :--- | :--- | :--- | :--- |
| `frames` | `'all'`, `int > 0`, numeric string, array of 1-based frame numbers, or `null` | `null` | Selected frames (`null` defaults to `'all'` for `gif`/`webp` output and `1` otherwise). |
| `output` | `'animate'`, `'stack'`, `'zip'`, `'files'`, or `null` | `null` | Delivery mode (`null` defaults to `'animate'` for `gif`/`webp` and `'stack'` otherwise; lists accept only `null` or `'animate'`). |
| `delay` | `int > 0` (in milliseconds) or `null` | `null` | Frame duration in ms (overrides frame speed in single-file animated conversions and sets the duration of still items in lists; `null` keeps original animation timing and uses `100` ms for still items in lists). |
| `loop` | `int >= 0` or `null` | `null` | Loop count (`0` = infinite; `null` preserves source loop count or uses `0` in lists). |

### Quick Examples (PDF, Animations, and Lists)

```php
// 1. Export selected PDF pages into an in-memory ZIP archive (requires Imagick + Ghostscript + ext-zip)
$zip = $converter->convert(
    origin: 'report.pdf',
    format: 'webp',
    destination: ['data' => 'blob'],
    filename: 'report-pages',
    pdf: [
        'pages'  => [1, 2, 3],
        'dpi'    => 150,
        'output' => 'zip',
    ],
);

// 2. Convert animated GIF to animated WebP while adjusting frame speed (requires Imagick)
$converter->convert(
    origin: 'banner.gif',
    format: 'webp',
    destination: 'output',
    quality: 80,
    animation: [
        'delay' => 120,
        'loop'  => 0,
    ],
);

// 3. Merge images and selected PDF pages into a single A4 PDF (requires Imagick)
$converter->convert(
    origin: [
        'cover.png',
        ['path' => 'contract.pdf', 'pages' => [1, 4]],
        'signature.jpg',
    ],
    format: 'pdf',
    destination: 'output',
    filename: 'dossier',
    pdf: [
        'size'        => 'a4',
        'orientation' => 'auto',
        'dpi'         => 150,
    ],
);
```

Detailed guides for every feature in the Wiki: **[Inputs and Outputs](docs/en/02-inputs-and-outputs.md)** · **[Image Options](docs/en/03-image-options.md)** · **[PDF](docs/en/04-pdf.md)** · **[Animated GIF and WebP](docs/en/05-animated-gif-and-webp.md)** · **[Lists](docs/en/06-lists.md)** · **[Practical Recipes](docs/en/10-recipes-and-use-cases.md)**.

### Other Public Methods

- **`initialize(array $config): bool`** — sets default options (`library`, `strict`, `brightness`, `allowSvg`, `allowPostScript`, `format`, `destination`, `filename`, `quality`, `background`, `delete`, `pdf`, `animation`) and clears previous library/error state. Omitted keys keep their current values. See [Wiki Chapter 07](docs/en/07-configuration-and-priority.md).
- **`availableFormats(): array`** — lists read/write formats enabled in the server's current GD and Imagick extensions.
- **`getLibraries(): array`** — returns `['chosenLibrary' => '...', 'usedLibrary' => '...']` for the last completed conversion (`chosenLibrary` is empty when auto-detection was used).
- **`getFilename(): ?array`** — returns `['filename' => ..., 'path' => ...]` after disk writes (`filename` is a `string` for single-file/ZIP output or an `array` of names in `'files'` mode), or `null` after in-memory output.
- **`display_errors(?string $type = null)`** — echoes an HTML block describing the last failure (`$type = null`) or returns a JSON string (`$type = 'json'`). See [Wiki Chapter 08](docs/en/08-errors-and-diagnostics.md).

---

## 🧠 Internal Architecture and Conversion Flow

The class is built around four design principles:

1. **Configuration immutability during `convert()`:** the active library (`$library`), PDF options (`$pdfOptions`), and animation options (`$animationOptions`) are resolved locally on every call. An automatic fallback from GD to Imagick during one conversion never mutates the object's configuration for subsequent calls.
2. **Up-front real MIME validation:** every input — whether a disk path, `blob`, or `base64` (written briefly via `tmpfile()`) — is checked with `mime_content_type()` against allowed `MIME_TYPES` before heavy decoding begins. In list conversions (`convertList()`), every item is validated before the first page or frame is rendered.
3. **Specialized routing:** `convert()` routes lists to `convertList()`, multi-frame GIF/WebP inputs (or explicit `$animation` calls) to `convertFrames()`, multi-file PDFs or `PDF → PDF` conversions to `convertPdfPagesSeparately()`, and single images to `convertWithImagick()` or `convertWithGd()`.
4. **Atomic disk writes (`saveFile()`):** every file is written first to a hidden temporary sibling file in the target directory (`.imgconverter_*.tmp`), inherits permissions when replacing an existing file, and is moved into place via atomic `rename()`. In multi-file outputs (`output => 'files'`), if any write fails midway, files already created during that call are rolled back.

```mermaid
flowchart TD
    A["convert()"] --> B{"Is $origin an<br/>int-indexed list?"}
    B -->|"Yes"| C["convertList()<br/>(Imagick: PDF, GIF, or WebP)"]
    B -->|"No"| D["Validate format, destination,<br/>real MIME, and library"]
    D --> E{"GIF/WebP > 1 frame<br/>or $animation set?"}
    E -->|"Yes"| F["convertFrames()<br/>(animate, stack, zip, files)"]
    E -->|"No"| G{"Is origin PDF and<br/>(PDF target or output != stack)?"}
    G -->|"Yes"| H["convertPdfPagesSeparately()<br/>(stack PDF, zip, files)"]
    G -->|"No"| I{"Active library"}
    I -->|"Imagick"| J["convertWithImagick()"]
    I -->|"GD"| K["convertWithGd()"]
    C --> L["Atomic saveFile()<br/>or blob/base64 array"]
    F --> L
    H --> L
    J --> L
    K --> L
```

---

## 💻 Compatibility and Tested Environments

The codebase requires **PHP 8.0 or newer** and normalizes directory separators automatically on both **Linux/Unix** and **Windows**.

| Environment / Framework | PHP Version | Status | Notes |
| :--- | :--- | :--- | :--- |
| **Plain PHP (CLI / Web)** | PHP 8.3 and 8.4 | **Tested** | Direct usage with `require_once` via `pedrohrigolin\ImgConverter\Imgconverter` or the global `Imgconverter` alias. |
| **Laravel** | PHP 8.4 | **Tested** | Tested loading `app/Libraries/Imgconverter.php` via `require_once`. Installation via Composer has not been tested. |
| **CodeIgniter 3 (`3.1.13`)** | PHP 8.0 | **Tested** | Native loading via `$this->load->library('imgconverter')` in `application/libraries/Imgconverter.php` (using the global `class_alias`). |
| **CodeIgniter 4** | PHP 8.0+ | **Not tested** | Compatible by design via `require_once`, `$classmap` in `app/Config/Autoload.php`, or Composer, but not validated in a live CI4 app. |
| **Composer Installation** | PHP 8.0+ | **Not tested** | `composer.json` is configured with `autoload.classmap`, but installing via VCS repository has not been tested. |

---

## 🔒 Limitations and Security

### Important Behaviors and Limitations

> [!WARNING]
> Review the behaviors below carefully before enabling `delete: true` or omitting `$destination` in production:

- **Output without `$destination` can overwrite the source file:** when `$origin` is a disk path and `$destination` is `null`, the converted file is saved in the same directory with the same base name. If the target format resolves to the same extension as the source file (for example, converting `photo.jpg` to `'jpg'` or `report.pdf` to `'pdf'` without providing a different `$filename`), **the original file will be overwritten in place**. *(In list conversions, overwriting any input item is blocked with an error.)*
- **`delete: true` deletes the entire source file even on partial extraction:** if you convert only page `1` of a 20-page PDF (`pdf: ['pages' => 1]`) or only frame `1` of an animated GIF (`animation: ['frames' => 1]`) to another file with `delete: true`, **the complete original source file will be deleted** after saving.
- **Every PDF is rasterized:** reading a PDF through Imagick/Ghostscript renders each page into a pixel image at the configured `dpi` (default `72`). Even in `PDF → PDF` conversions, the output PDF contains rasterized page images — selectable text, vector paths, hyperlinks, layers, and form fields are not preserved as vectors.
- **Damaged or malformed PDFs may come out incomplete:** when using `pages => 'all'`, Ghostscript processes whichever pages it can decode; if a damaged PDF truncates pages without causing Imagick to throw a PHP exception, the resulting output may contain fewer pages than expected.
- **GD does not preserve animations:** without the Imagick extension installed, converting an animated GIF or WebP **does not throw an error** — GD decodes a single frame and outputs a still image. An error is thrown only when `$animation` is passed, or when Imagick is installed while configuration uses `library: 'gd'` with `strict: true` and an animated output format (`gif` or `webp`).
- **Height/width limits in `stack` mode:** stacking many PDF pages or animation frames into a single tall strip fails when dimensions exceed the target format's encoder limit (`16,383` px in `webp`, `65,500` px in `jpg`, `65,535` px in `gif` and `avif`). Use `png`, `pdf`, `zip`, `files`, or select fewer pages/frames instead.

### Security Recommendations

- **SVG and PostScript/EPS are disabled by default:** `allowSvg` and `allowPostScript` default to `false` to prevent classic SSRF/XXE vectors in XML/SVG parsers and code-execution risks in Ghostscript delegates. Enable them only when processing strictly trusted files.
- **Third-party uploads:** always validate maximum upload byte size and image pixel dimensions before converting, configure strict `memory`, `map`, `width`, `height`, `area`, `disk`, and `time` ceilings (and disable unneeded coders) in your server's ImageMagick `policy.xml`, and never pass untrusted user-supplied paths directly into `$destination` (`$filename` automatically rejects `/` and `\`, whereas `$destination` accepts directory paths by design).
- **Never expose `display_errors()` to end users:** both the HTML and JSON outputs of `display_errors()` include full internal server paths, source line numbers, and OS filesystem warning messages, and are intended strictly for internal debugging and server logs. See [Wiki Chapter 09](docs/en/09-security-and-limitations.md) for details.

---

## 🩺 Troubleshooting, FAQ, and License

### Common Issues

| Message / Symptom | Likely Cause | Solution |
| :--- | :--- | :--- |
| `Image manipulation library (Imagick or GD Image) not available!` | Neither `imagick` nor `gd` is enabled in the active SAPI's `php.ini` (CLI vs. FPM/Apache). | Install and enable `php-imagick` and/or `php-gd` and confirm with `php -m`. |
| `Could not read the pages of the PDF!` (or `page N`) or PDF read failure with Imagick installed | Ghostscript (`gs`) is missing on the OS, page number is out of range, or the `PDF` coder is blocked in ImageMagick's `policy.xml`. | Install the `ghostscript` OS package, check the page number, and ensure `<policy domain="coder" rights="read\|write" pattern="PDF" />` is permitted in `/etc/ImageMagick-*/policy.xml`. |
| `The original file format is not accepted!` | `base64` string passed with a `data:image/...;base64,` prefix still attached, corrupted/unsupported input, or SVG/PostScript input while `allowSvg` / `allowPostScript` is disabled. | Strip the Data URI prefix before passing to `['base64' => ...]`, or enable `allowSvg` / `allowPostScript` in `initialize()` strictly for trusted internal files. |
| `The file name was not specified!` | Converting an in-memory input (`blob` or `base64`) to a disk directory without providing `$filename`. | Pass `filename: 'name'` to `convert()` (or specify a complete `folder/name.ext` file path in `$destination`). |
| `This server could not encode the image as heic!` (or `avif`, `jxl`, `webp`) | ImageMagick lists the format, but was built without the corresponding encoder delegate (e.g., `libheif`, `libjxl`). | Install the matching delegate packages on your distro or convert to a format with confirmed write support in `availableFormats()`. |
| `The 'files' output saves to disk, use 'zip' to receive the content!` | Combining `output => 'files'` with an in-memory `$destination` (`['data' => 'blob'\|'base64']`). | Switch `output` to `'zip'` (or `'stack'`) to receive multiple items in memory, or pass a disk directory in `$destination`. |
| `The zip extension is required for this output!` | Using `output => 'zip'` without `ext-zip` installed. | Install and enable `php-zip` (`ZipArchive`). |
| Converted PDF text looks blurry | The default `dpi` is `72`, suited for lightweight thumbnails rather than document reading. | Pass `pdf: ['dpi' => 150]` or `pdf: ['dpi' => 300]` to `convert()`. |

### Frequently Asked Questions (FAQ)

- **Do I need Composer to use this library?**
  No. Including `Imgconverter.php` with `require_once` is enough — the file has zero external dependencies.
- **Which class name should I import: `pedrohrigolin\ImgConverter\Imgconverter` or `Imgconverter`?**
  In modern codebases (PHP 8+, Laravel, CI4), prefer `use pedrohrigolin\ImgConverter\Imgconverter;`. The global `Imgconverter` name is an automatic alias kept for CodeIgniter 3's loader and non-namespaced scripts.
- **If I configure `library => 'gd'` with `strict => false` and convert a PDF or animated GIF, does `library` stay `'imagick'` on subsequent calls?**
  No. The fallback applies only to that single `convert()` execution. On the next call, your configured `'gd'` preference remains intact — you can inspect both values via `$converter->getLibraries()`.
- **Where can I find detailed examples for every option?**
  In the **[English Usage Wiki (`docs/en/README.md`)](docs/en/README.md)**, organized into 10 practical chapters.

### License and Contributions

Copyright (c) 2024 Pedro Rigolin.

Distributed under the **MIT** License — see [LICENSE](LICENSE) for the full text.

Contributions are welcome! Before opening an Issue or submitting a Pull Request, please read the **[Contribution Guide (`CONTRIBUTING.md`)](CONTRIBUTING.md)**.
