# 05 — Animated GIF and WebP

> **Language / Idioma:** **[🟢 English]** | [Português](../pt-br/05-animated-gif-and-webp.md)

[← Previous: 04 — Working with PDF](04-pdf.md) | [Wiki Index](README.md) | [Next: 06 — Lists of Files →](06-lists.md)

---

## Requirements

Frame-by-frame reading and creation of animations requires **`ext-imagick`**. Internally, the class reconstructs complete frames via `coalesceImages()` so sub-region delta optimizations never corrupt extracted or re-encoded frames.

> [!WARNING]
> **The GD driver does not preserve animations:** without the Imagick extension installed, converting an animated GIF or WebP **does not throw an error** — GD reads a single frame and outputs a still image. An error occurs when `$animation` is passed, or when Imagick is installed while configuration is `library: 'gd'` with `strict: true` and the output format is animated (`gif` or `webp`).

The `$animation` parameter is accepted only for **GIF** (`image/gif`) or **WebP** (`image/webp`) inputs — or in [list](06-lists.md) conversions targeting `gif`/`webp`. Passing `$animation` for a standalone PNG or JPEG throws a `RuntimeException`.

---

## Converting Between Animated GIF and WebP

When converting an animated GIF to `webp` (or an animated WebP to `gif`) without passing `$animation`, the defaults are `output => 'animate'` and `frames => 'all'`, automatically preserving every frame, each frame's timing, and the source `loop` iteration count.

This is one of the highest-impact web optimizations available, as animated WebP typically shrinks GIF file sizes substantially while supporting full 8-bit alpha transparency:

```php
$converter->convert(
    origin: 'animated-banner.gif',
    format: 'webp',
    destination: 'output',
    quality: 80,
);
```

---

## Changing Frame Speed (`delay`) and Iterations (`loop`)

- **`delay`:** display duration per frame in **milliseconds** (`int > 0`), or `null` to retain original frame timings. *(Internally converted to GIF/WebP centiseconds; values below `10` ms round up to the minimum `1` centisecond = `10` ms.)*
- **`loop`:** animation repeat count (`0` loops indefinitely; `int > 0` repeats N times; `null` keeps the source file's loop setting).

```php
// Slow the animation down (250 ms per frame) and loop forever
$converter->convert(
    origin: 'spinner.gif',
    format: 'webp',
    destination: 'output',
    filename: 'slow-spinner',
    animation: [
        'delay' => 250,
        'loop'  => 0,
    ],
);

// Play a confirmation ("checkmark") animation once and stop on the final frame
$converter->convert(
    origin: 'success-loop.webp',
    format: 'webp',
    destination: 'output',
    filename: 'success-once',
    animation: [
        'loop' => 1,
    ],
);
```

---

## Selecting, Freezing, and Reversing Frames (`frames`)

The `frames` option accepts `'all'`, a positive integer (`1` = first frame), or an array of frame numbers in the desired order:

### 1. Extracting a Single Frame as a Static Image (`PNG`/`JPG`/`AVIF`)

Whenever the target format is **neither** `gif` **nor** `webp` (for instance, `png`, `jpg`, or `avif`), `frames` defaults to `1`, extracting the first frame automatically. You can also pick any specific frame to serve as a poster or thumbnail:

```php
$converter->convert(
    origin: 'animation.webp',
    format: 'png',
    destination: 'output',
    filename: 'poster-frame',
    animation: [
        'frames' => 3,
    ],
);
// Writes output/poster-frame.png
```

### 2. Freezing an Animated GIF/WebP in Its Own Format (`GIF → Static GIF`)

When the output format is also `gif` or `webp`, simply request 1 frame (`frames: 1`) — because only a single frame is selected, the output is written as a single-frame static GIF/WebP (with no `-1` suffix in the file name):

```php
$converter->convert(
    origin: 'animated-avatar.gif',
    format: 'gif',
    destination: 'output',
    filename: 'static-avatar',
    animation: [
        'frames' => 1,
    ],
);
```

### 3. Building a New Animation from a Subset of Frames

```php
$converter->convert(
    origin: 'animation.gif',
    format: 'gif',
    destination: 'output',
    filename: 'trimmed',
    animation: [
        'frames' => [1, 3, 5, 3],
        'output' => 'animate',
    ],
);
// Note: duplicate indices are deduplicated while keeping first-seen order ([1, 3, 5])
```

### 4. Reversing an Animation Backwards

Because `selectFrames()` preserves the exact sequence supplied in `frames`, passing indices from last to first plays the animation in reverse:

```php
$totalFrames = (new \Imagick('effect.gif'))->getNumberImages();

$converter->convert(
    origin: 'effect.gif',
    format: 'webp',
    destination: 'output',
    filename: 'effect-reversed',
    animation: [
        'frames' => range($totalFrames, 1),
        'output' => 'animate',
    ],
);
```

---

## Frame Delivery Modes (`output`)

Beyond `'animate'` (available only for `gif` and `webp` outputs), you can export selected frames in three other delivery modes:

### 1. Vertical Strip or Multi-Page PDF (`output => 'stack'`)

- **For image formats (`png`, `jpg`, `webp`, etc.):** appends all frames vertically into a single tall image (*sprite sheet*, subject to format height limits, such as `16,383` px for WebP).
- **For `format: 'pdf'`:** builds a single PDF document with one frame per page (honoring `$pdf` options such as `size: 'a4'`), ideal for ad-campaign storyboards and design sign-off.

```php
// Vertical PNG sprite sheet containing all frames
$converter->convert(
    origin: 'character.gif',
    format: 'png',
    destination: 'sprites',
    animation: [
        'frames' => 'all',
        'output' => 'stack',
    ],
);

// A4 PDF storyboard (1 animation frame per PDF page)
$converter->convert(
    origin: 'campaign-banner.gif',
    format: 'pdf',
    destination: 'review',
    filename: 'campaign-storyboard',
    pdf: [
        'size'        => 'a4',
        'orientation' => 'auto',
        'dpi'         => 150,
    ],
    animation: [
        'frames' => 'all',
        'output' => 'stack',
    ],
);
```

### 2. Separate Files on Disk (`output => 'files'`)

Writes one file per frame (`character-1.png`, `character-2.png`, ...):

```php
$converter->convert(
    origin: 'character.gif',
    format: 'png',
    destination: 'frames',
    animation: [
        'frames' => 'all',
        'output' => 'files',
    ],
);
```

### 3. `.zip` Archive (`output => 'zip'`)

Requires `ext-zip` (`ZipArchive`). Packages all converted frames into a `.zip` archive (on disk or in memory via `['data' => 'blob'|'base64']`):

```php
$converter->convert(
    origin: 'character.gif',
    format: 'webp',
    destination: 'packages',
    filename: 'character-frames',
    quality: 85,
    animation: [
        'frames' => [1, 2, 3, 4],
        'output' => 'zip',
    ],
);
// Writes packages/character-frames.zip
```

---

[← Previous: 04 — Working with PDF](04-pdf.md) | [Wiki Index](README.md) | [Next: 06 — Lists of Files →](06-lists.md)
