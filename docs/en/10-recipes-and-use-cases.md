# 10 — Practical Recipes and Real-World Use Cases

> **Language / Idioma:** **[🟢 English]** | [Português](../pt-br/10-recipes-and-use-cases.md)

[← Previous: 09 — Security and Limitations](09-security-and-limitations.md) | [Wiki Index](README.md)

---

This chapter brings together **7 complete end-to-end recipes** combining features from previous chapters into everyday scenarios across web apps, APIs, and background workers.

---

## Recipe 1 — E-Commerce Asset Pipeline (`HEIC`/`PNG`/`JPG` → `AVIF` + `WebP` + `JPG` + `.ico`)

When registering a product photo (even an iPhone `.heic` upload or a transparent `.png`), generate modern `<picture>` variants, a universal white-backdrop JPEG fallback, and a compact `.ico` icon in one pass:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

function generateProductAssets(string $sourceFile, int $productId): array
{
    $folder = __DIR__ . "/public/products/{$productId}";
    $base   = "product-{$productId}";

    $converter = new Imgconverter([
        'destination' => $folder,
        'filename'    => $base,
        'background'  => '#ffffff',
    ]);

    // 1. AVIF and WebP preserving transparency whenever present
    $converter->convert(
        origin: $sourceFile,
        format: 'avif',
        quality: 75,
    );

    $converter->convert(
        origin: $sourceFile,
        format: 'webp',
        quality: 82,
    );

    // 2. Universal JPG fallback (flattens onto #ffffff if the input has transparency)
    $converter->convert(
        origin: $sourceFile,
        format: 'jpg',
        quality: 85,
    );

    // 3. Shortcut icon / compact preview (automatically downscales to <= 256x256 in Imagick)
    $converter->convert(
        origin: $sourceFile,
        format: 'ico',
        filename: "{$base}-thumb",
    );

    return [
        'avif' => "{$folder}/{$base}.avif",
        'webp' => "{$folder}/{$base}.webp",
        'jpg'  => "{$folder}/{$base}.jpg",
        'ico'  => "{$folder}/{$base}-thumb.ico",
    ];
}
```

---

## Recipe 2 — Front-End `<canvas>` Crop / Digital Signature in Base64

When the browser submits a user-cropped avatar (Cropper.js) or a signature drawn on `<canvas>` as JSON (`data:image/png;base64,...`), strip the Data URI prefix, convert it into a lightweight WebP on disk, and return its saved file metadata:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

function saveCanvasCrop(string $dataUri, string $targetFolder, string $fileName): array
{
    if (!preg_match('/^data:image\/[a-z0-9.+-]+;base64,(.+)$/i', $dataUri, $parts)) {
        throw new \InvalidArgumentException('Invalid Data URI format.');
    }

    $converter = new Imgconverter();

    $converter->convert(
        origin: ['base64' => $parts[1]],
        format: 'webp',
        destination: $targetFolder,
        filename: $fileName,
        quality: 85,
    );

    return $converter->getFilename();
}
```

---

## Recipe 3 — Single A4 PDF Dossier (Photos + Selected PDF Pages)

Built for legal, HR, real-estate, and expense-reimbursement portals where users submit phone photos of receipts (mixing portrait and landscape orientations) alongside multi-page PDF documents:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

$converter->convert(
    origin: [
        'uploads/application-cover.png',
        'uploads/id-front.jpg',
        'uploads/landscape-receipt.heic',
        // Cherry-pick only pages 1 and 4 from the signed contract
        [
            'path'  => 'uploads/signed-contract.pdf',
            'pages' => [1, 4],
        ],
        // Include every page of the attached bank statement
        'uploads/bank-statement.pdf',
    ],
    format: 'pdf',
    destination: 'storage/dossiers',
    filename: 'client-dossier-2026',
    quality: 88,
    background: 'white',
    pdf: [
        'size'        => 'a4',
        'orientation' => 'auto', // automatically rotates A4 sheets for landscape photos
        'dpi'         => 150,
        'resize'      => true,
        'bestfit'     => true,
        'enlarge'     => false,
    ],
);
```

---

## Recipe 4 — Cover Preview + On-Demand ZIP Download of All PDF Pages

For document portals and digital libraries, save a lightweight cover thumbnail of page 1 on upload and expose a download endpoint that streams every page as WebP inside an in-memory `.zip` archive:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

// 1. On PDF upload: save a WebP cover thumbnail of page 1 to disk
$converter->convert(
    origin: 'library/catalog-2026.pdf',
    format: 'webp',
    destination: 'public/covers',
    filename: 'catalog-2026-cover',
    quality: 80,
    pdf: [
        'pages' => 1,
        'dpi'   => 120,
    ],
);

// 2. On demand at the download route: build an in-memory ZIP (or direct .webp if the PDF has only 1 page)
$file = $converter->convert(
    origin: 'library/catalog-2026.pdf',
    format: 'webp',
    destination: ['data' => 'blob'],
    filename: 'catalog-2026-pages',
    quality: 82,
    pdf: [
        'pages'  => 'all',
        'dpi'    => 150,
        'output' => 'zip',
    ],
);

$mime = pathinfo($file['filename'], PATHINFO_EXTENSION) === 'zip'
    ? 'application/zip'
    : 'image/webp';

header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . $file['filename'] . '"');
header('Content-Length: ' . strlen($file['data']));
echo $file['data'];
```

---

## Recipe 5 — Animated GIF Optimization + Static Poster for Lazy-Loading

Replace heavy GIFs with animated WebP preserving every frame while extracting frame 1 as a static JPEG poster to display while the page loads (or when `prefers-reduced-motion` is active):

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

// 1. Convert the full GIF into an animated WebP
$converter->convert(
    origin: 'media/product-demo.gif',
    format: 'webp',
    destination: 'public/media',
    filename: 'product-demo',
    quality: 80,
);

// 2. Extract frame 1 as a lightweight static placeholder / poster image
$converter->convert(
    origin: 'media/product-demo.gif',
    format: 'jpg',
    destination: 'public/media',
    filename: 'product-demo-poster',
    quality: 85,
    background: '#ffffff',
    animation: [
        'frames' => 1,
    ],
);
```

---

## Recipe 6 — Turning a PDF Presentation into an Animated WebP Banner

Combine selected slides from a PDF presentation with a closing call-to-action PNG screen into a single looping animated WebP banner for dashboards or storefronts:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

$converter->convert(
    origin: [
        [
            'path'  => 'marketing/weekly-offer.pdf',
            'pages' => [1, 2, 3],
        ],
        'marketing/final-cta.png',
    ],
    format: 'webp',
    destination: 'public/banners',
    filename: 'offer-showcase',
    quality: 85,
    background: '#ffffff',
    pdf: [
        'dpi' => 144,
    ],
    animation: [
        'delay' => 2000, // 2 seconds per slide
        'loop'  => 0,    // continuous loop
    ],
);
```

---

## Recipe 7 — Queue / Cron Batch Worker with Per-File Fault Isolation

In scheduled jobs processing an incoming staging directory, configure the instance once, enable `delete: true` so only successfully converted originals are unlinked, and isolate exceptions per file so one corrupted upload never halts the rest of the batch:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter([
    'format'      => 'webp',
    'destination' => __DIR__ . '/processed',
    'quality'     => 82,
    'delete'      => true,
]);

$report = [
    'succeeded' => 0,
    'failed'    => [],
];

if (!is_dir(__DIR__ . '/quarantine')) {
    mkdir(__DIR__ . '/quarantine', 0755, true);
}

foreach (glob(__DIR__ . '/incoming-queue/*') as $file) {
    if (!is_file($file)) {
        continue;
    }

    $baseName   = pathinfo($file, PATHINFO_FILENAME);
    $extension  = pathinfo($file, PATHINFO_EXTENSION);
    $uniqueName = $extension !== '' ? "{$baseName}-{$extension}" : $baseName;

    try {
        $converter->convert(
            origin: $file,
            filename: $uniqueName,
        );
        $report['succeeded']++;
    } catch (\Throwable $e) {
        // Record full diagnostic context and move the offending file to quarantine
        $report['failed'][] = json_decode($converter->display_errors('json') ?: '{}', true);
        @rename($file, __DIR__ . '/quarantine/' . basename($file));
    }
}
```

> [!NOTE]
> **Why pass a unique `filename` per file (`photo-png`, `photo-jpg`):** if the incoming folder contains two files sharing the same base name with different extensions (`photo.png` and `photo.jpg`), omitting `filename` would map both to `processed/photo.webp` (overwriting the first output) and, with `delete: true`, **both source files would be deleted**. Appending the original extension to the output name prevents collisions and data loss.

---

[← Previous: 09 — Security and Limitations](09-security-and-limitations.md) | [Wiki Index](README.md)
