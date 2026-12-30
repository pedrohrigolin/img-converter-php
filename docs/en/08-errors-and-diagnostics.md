# 08 — Errors and Diagnostics

> **Language / Idioma:** **[🟢 English]** | [Português](../pt-br/08-errors-and-diagnostics.md)

[← Previous: 07 — Configuration and Priority](07-configuration-and-priority.md) | [Wiki Index](README.md) | [Next: 09 — Security and Limitations →](09-security-and-limitations.md)

---

## Thrown Exceptions

The library signals failures by throwing standard PHP exceptions:

| Exception | When It Is Thrown |
| :--- | :--- |
| **`InvalidArgumentException`** | Structurally invalid arguments: missing/empty `$format`, boolean-coerced `$destination` (`'1'` or `''`), `$filename` containing `/` or `\` slashes, or an invalid `$type` passed to `display_errors()`. |
| **`RuntimeException`** | Operational, environment, or validation failures: no image library loaded, missing `zip` extension or `mime_content_type`, invalid option in `initialize()` / `$pdf` / `$animation`, missing input file, invalid `base64` or disallowed input MIME / output format, out-of-range page/frame number, stacked image exceeding format pixel limits, atomic save failure, or source deletion failure. |

*(In addition to those two exceptions thrown directly by the class, low-level ImageMagick failures during decoding or compositing may propagate `ImagickException` or `ImagickPixelException` — catching `\Throwable` or `\Exception` at your service boundary is recommended.)*

---

## Catching Failures and Inspecting Context via `display_errors()`

During a conversion attempt, the class records operational context (origin, detected MIME, target format, quality, chosen/used libraries, destination path, and failure reason). Whenever a conversion completes successfully (or when `initialize()` is called), that error buffer is cleared automatically.

When a `RuntimeException` is thrown, you can inspect the full diagnostic snapshot inside your `catch` block:

### 1. JSON Diagnostics for Internal Logs (Recommended)

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

try {
    $converter->convert(
        origin: 'uploads/input.png',
        format: 'webp',
        destination: 'output/protected',
        quality: 85,
    );
} catch (\Throwable $e) {
    // Write structured context to your application's error log
    error_log($converter->display_errors('json'));
}
```

Sample JSON returned by `$converter->display_errors('json')` on a write-permission failure:

```json
{
    "Original file:": "uploads/input.png",
    "Original file format:": "image/png",
    "Delete original file:": "FALSE",
    "Chosen name for the converted file:": "input.webp",
    "Destination for the file after conversion:": "output/protected/input.webp (file_put_contents(...): Failed to open stream: Permission denied)",
    "Conversion format:": "webp",
    "Conversion quality:": "85",
    "Used library:": "Imagick",
    "Error message:": "An error occurred while converting the file, please try again!",
    "Error type:": "Error converting the file!",
    "Error line:": "2882"
}
```

### Possible Fields in `display_errors()` Reports

Only fields already populated by the point at which the failure occurred are included in the output:

| JSON Key / HTML Label | Meaning |
| :--- | :--- |
| `Original file:` | Normalized input path, or `Blob` / `Base64` for in-memory inputs. |
| `Original file format:` | Real MIME type detected by `mime_content_type()`. |
| `Delete original file:` | `TRUE` or `FALSE` reflecting the effective `$delete` flag. |
| `Chosen name for the converted file:` | Resolved target file name (`name.ext`) prior to disk write. |
| `Destination for the file after conversion:` | Full target path where writing or deletion failed, including PHP's native warning reason when available. |
| `Conversion format:` | Requested output format for the call. |
| `Conversion quality:` | Effective quality value for the call. |
| `Background color:` | Requested background color (omitted when empty or when the target format preserves transparency). |
| `Chosen library:` | User-configured library (`Imagick` or `Gd`; omitted under auto-detection). |
| `Used library:` | Library actually selected to execute the conversion. |
| `Error message:` | Human-readable failure description (matches `$e->getMessage()`). |
| `Error type:` | Short error category (e.g., `File not found!`, `File format not accepted!`, `Invalid PDF option.`). |
| `Error line:` | Internal `Imgconverter.php` source line where `fail()` was triggered. |

### Integrating with Structured Loggers (Monolog / PSR-3 / Laravel `Log`)

Because `display_errors('json')` returns a valid JSON string, decode it to attach structured context arrays to any PSR-3 logger:

```php
try {
    $converter->convert(
        origin: $inputPath,
        format: 'avif',
        destination: $targetFolder,
    );
} catch (\InvalidArgumentException $e) {
    // Caller / programming error in passed arguments
    $logger->warning('Invalid argument passed to image conversion', [
        'exception' => $e->getMessage(),
    ]);
} catch (\Throwable $e) {
    // Operational failure or rejected input file: attach full Imgconverter context
    $context = json_decode($converter->display_errors('json') ?: '{}', true);

    $logger->error('Media file conversion failed', [
        'exception'    => $e->getMessage(),
        'imgconverter' => $context,
    ]);
}
```

### 2. HTML Output (Local Development Only)

Calling `$converter->display_errors()` with no arguments (`null`) echoes a formatted HTML panel listing the populated error fields (or returns `null` without printing anything if no error is recorded):

```php
try {
    $converter->convert(
        origin: 'missing.png',
        format: 'jpg',
    );
} catch (\RuntimeException $e) {
    // Local development ONLY:
    $converter->display_errors();
}
```

> [!CAUTION]
> **Never call `display_errors()` to render messages to end users in production.** The report exposes internal server directory paths, source line numbers, and raw OS filesystem warnings. In production, log `display_errors('json')` privately and show a generic user-friendly message instead.

---

[← Previous: 07 — Configuration and Priority](07-configuration-and-priority.md) | [Wiki Index](README.md) | [Next: 09 — Security and Limitations →](09-security-and-limitations.md)
