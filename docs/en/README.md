# Usage Wiki — `img-converter-php`

> **Language / Idioma:** **[🟢 English]** | [Português](../pt-br/README.md)

Welcome to the practical usage guide for **`img-converter-php` (`v1.0.0`)**.

This Wiki focuses on **real-world ways to use** the `Imgconverter` class: you can start with the simplest possible conversion (`PNG → JPG` in three lines) and progress gradually all the way to full workflows with in-memory data (`blob`/`base64`), HTTP uploads (`$_FILES`), paginated PDF documents, animated GIFs and WebPs, heterogeneous input lists, and resilient production pipelines.

For the project overview, internal architecture, and tested environments, see the **[Main README](../../README.md)**. For contribution guidelines, see the **[Contribution Guide](../../CONTRIBUTING.md)**.

---

## Overview

Every conversion goes through `convert()`, combining reusable configuration (`new Imgconverter($config)` or `$converter->initialize($config)`) with per-call arguments:

- **1 input image** → another image format (`webp`, `avif`, `jpg`, `png`, `ico`, `tiff`, etc.), a `pdf` document, loose files, or a `.zip` archive.
- **1 input PDF** (Imagick + Ghostscript) → selected pages saved into a new `pdf`, stacked into a single tall image (`stack`), packaged into a `zip`, or written as individual files (`files`).
- **1 animated GIF or WebP** (Imagick) → another animation (`gif` ↔ `webp`), extracted or reversed frames, a frozen static image, a vertical strip (`stack`), a multi-page `pdf`, a `zip`, or loose `files`.
- **List of inputs** (Imagick) → multiple images, PDF page ranges, and animation frame selections merged into a single **`pdf`**, **`gif`**, or **`webp`**.

---

## Suggested Learning Path

- **Getting started (Beginner):** [Chapter 01](01-installation-and-frameworks.md) → [Chapter 02](02-inputs-and-outputs.md) → [Chapter 03](03-image-options.md).
- **Documents, animations, and batches (Intermediate):** [Chapter 04 (PDF)](04-pdf.md) → [Chapter 05 (GIF/WebP)](05-animated-gif-and-webp.md) → [Chapter 06 (Lists)](06-lists.md).
- **Production, architecture, and full recipes (Advanced):** [Chapter 07 (Configuration)](07-configuration-and-priority.md) → [Chapter 08 (Errors)](08-errors-and-diagnostics.md) → [Chapter 09 (Security)](09-security-and-limitations.md) → [Chapter 10 (Real-World Recipes)](10-recipes-and-use-cases.md).

---

## Wiki Chapters

| Ch. | Document | What It Covers |
| :--- | :--- | :--- |
| **01** | [Installation and Frameworks](01-installation-and-frameworks.md) | Your first conversion (`PNG → JPG`), checking your environment, standalone `require_once` or Composer (Packagist) setup, and integration in plain PHP, CodeIgniter 3, Laravel, and CodeIgniter 4. |
| **02** | [Inputs and Outputs](02-inputs-and-outputs.md) | File paths, `blob`, `base64`, `<canvas>` Data URIs, `$_FILES` uploads, and HTTP downloads; disk and in-memory destinations; `getFilename()` and `delete: true` rules. |
| **03** | [Image Options](03-image-options.md) | Formats and aliases (`availableFormats()`), WebP/AVIF, `HEIC`/`TIFF`/`PSD` photos, high-DPI `SVG`/`EPS` vectors, `quality` scaling, `background` colors, automatic contrast (`brightness`), and `.ico`. |
| **04** | [Working with PDF](04-pdf.md) | Image to PDF (exact size, `A4`/`Letter` presets, custom point dimensions such as labels and `16:9` slides, `enlarge`, `dpi`) and PDF to images/ZIP/new PDF with page filtering and reordering. |
| **05** | [Animated GIF and WebP](05-animated-gif-and-webp.md) | GIF ↔ WebP conversion, tuning `delay` and `loop`, freezing onto 1 frame, reversing an animation, PDF storyboards, sprite sheets (`stack`), `zip`, and `files`. |
| **06** | [Lists of Files](06-lists.md) | Merging multiple PDFs, mixed dossiers (images + PDF page slices + animations), turning a slide PDF into an animated WebP/GIF, and lists built entirely in memory. |
| **07** | [Configuration and Priority](07-configuration-and-priority.md) | Every `initialize()` key, the `argument → configuration → default` hierarchy, batch processing, resetting options, GD/Imagick fallback (`strict`), and `getLibraries()`. |
| **08** | [Errors and Diagnostics](08-errors-and-diagnostics.md) | Distinguishing `InvalidArgumentException` from `RuntimeException`, every `display_errors('json')` field, structured PSR-3 logging, and the local HTML debug panel. |
| **09** | [Security and Limitations](09-security-and-limitations.md) | Overwrites, partial `delete`, PDF rasterization, pixel dimension caps, SVG/PostScript blocking, `policy.xml`, complete third-party upload validation, and keeping logs private. |
| **10** | [Practical Recipes and Real-World Use Cases](10-recipes-and-use-cases.md) | 7 ready-to-adapt end-to-end workflows: multi-format e-commerce, `<canvas>` avatar crop, A4 PDF dossier, PDF preview + ZIP download, GIF optimization, PDF to animated slideshow, and queue/cron batch worker. |

---

**Next chapter:** [01 — Installation and Frameworks →](01-installation-and-frameworks.md)
