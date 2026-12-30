# 01 — Installation and Frameworks

> **Language / Idioma:** **[🟢 English]** | [Português](../pt-br/01-installation-and-frameworks.md)

[Wiki Index](README.md) | [Next: 02 — Inputs and Outputs →](02-inputs-and-outputs.md)

---

## Quick Requirements Check

Before integrating the class, confirm that your PHP environment meets these requirements:

- **PHP `>= 8.0`** with **`ext-fileinfo`** enabled (`mime_content_type`);
- At least one image extension: **`ext-imagick`** (recommended — enables PDF, animations, lists, and 140+ formats) and/or **`ext-gd`** (basic raster conversion across `png`, `jpg`, `webp`, `avif`, and `gif`);
- **Ghostscript (`gs`)** installed on the operating system if you plan to read PDF (or PostScript/EPS) inputs;
- **`ext-zip`** (`ZipArchive`) if you plan to use `output => 'zip'`.

Check enabled extensions from your terminal:

```bash
php -m | grep -E 'fileinfo|imagick|gd|zip|zlib'
```

---

## Installation without Composer (Single File)

`Imgconverter.php` has zero external dependencies. Copy the file into your project and include it with `require_once`:

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();
```

Loading `Imgconverter.php` defines `pedrohrigolin\ImgConverter\Imgconverter` **and** registers a global `Imgconverter` `class_alias()` (if no global class with that name exists yet), allowing `new Imgconverter()` even in scripts that do not use `namespace`/`use`.

### Your First Conversion (`PNG → JPG` in 3 Lines)

With `Imgconverter.php` in your project folder and a `photo.png` image beside it, here is the smallest working script:

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

$converter = new Imgconverter();
$converter->convert(
    origin: 'photo.png',
    format: 'jpg',
);
// Writes photo.jpg in the same directory as photo.png and returns true
```

To save into a different folder under a custom name, add `destination` and `filename` (the destination folder is created automatically if it does not exist yet):

```php
$converter->convert(
    origin: 'photo.png',
    format: 'jpg',
    destination: 'converted',
    filename: 'my-first-photo',
);
// Writes converted/my-first-photo.jpg
```

---

## Inspecting Your Environment from PHP

On shared hosts or Docker containers where CLI PHP and web PHP (FPM/Apache) may load different `php.ini` files, you can run a quick runtime check directly through the class:

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

print_r([
    'imagick_loaded' => extension_loaded('imagick'),
    'gd_loaded'      => extension_loaded('gd'),
    'zip_loaded'     => class_exists('ZipArchive'),
    'formats'        => $converter->availableFormats(),
]);
```

If neither `gd` nor `imagick` is loaded under that SAPI, `new Imgconverter()` throws a `RuntimeException` immediately upon instantiation.

---

## Installation with Composer (VCS Repository)

This package is not published on Packagist. To manage it with Composer, add the Git repository to your application's `composer.json`:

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

Then install or update the dependency:

```bash
composer update pedrohrigolin/img-converter
```

The `autoload` (`classmap`) entry in `composer.json` automatically registers `Imgconverter.php` *(note: Composer installation has not yet been tested in an external project)*.

---

## Framework Integration

### Plain PHP

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

$converter->convert(
    origin: __DIR__ . '/input/photo.png',
    format: 'webp',
    destination: __DIR__ . '/output',
    filename: 'optimized-photo',
    quality: 85,
);
```

### CodeIgniter 3

CodeIgniter 3 loads libraries from `application/libraries/` without namespaces. Because `Imgconverter.php` registers the global `Imgconverter` alias, simply copy the file to `application/libraries/Imgconverter.php`:

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller {

    public function upload_photo()
    {
        // Optional: pass initial configuration as the second argument
        $this->load->library('imgconverter', [
            'quality' => 85,
        ]);

        $this->imgconverter->convert(
            origin: FCPATH . 'uploads/temp/product.png',
            format: 'webp',
            destination: FCPATH . 'uploads/products',
            filename: 'product-123',
            delete: true,
        );
    }
}
```

If you auto-load the library in `application/config/autoload.php` (`$autoload['libraries'] = array('imgconverter');`), call `$this->imgconverter->initialize([...])` inside each controller whenever you want to adjust defaults before converting.

### Laravel

Save `Imgconverter.php` at `app/Libraries/Imgconverter.php` and load it via `require_once` (tested setup on PHP 8.4; if you configure autoloading through Composer or `autoload.classmap`, `require_once` can be omitted):

```php
<?php

namespace App\Services;

require_once app_path('Libraries/Imgconverter.php');

use pedrohrigolin\ImgConverter\Imgconverter;

class AvatarService
{
    public function processUpload(string $tempPath, string $userId): array
    {
        $converter = new Imgconverter([
            'quality' => 85,
        ]);

        $converter->convert(
            origin: $tempPath,
            format: 'webp',
            destination: storage_path('app/public/avatars'),
            filename: "avatar-{$userId}",
        );

        return $converter->getFilename();
    }
}
```

To inject `Imgconverter` automatically into Laravel Controllers and Jobs with application-wide defaults, you can also bind it in `AppServiceProvider`:

```php
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use pedrohrigolin\ImgConverter\Imgconverter;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(Imgconverter::class, function () {
            require_once app_path('Libraries/Imgconverter.php');

            return new Imgconverter([
                'quality' => 85,
            ]);
        });
    }
}
```

### CodeIgniter 4

> [!NOTE]
> The example below follows CodeIgniter 4's standard autoloading conventions, but **has not been tested** in a live CI4 application.

If you are not installing via Composer VCS, place `Imgconverter.php` at `app/Libraries/Imgconverter.php` and register it in `app/Config/Autoload.php`:

```php
public $classmap = [
    'pedrohrigolin\ImgConverter\Imgconverter' => APPPATH . 'Libraries/Imgconverter.php',
];
```

In your Controller or Service:

```php
<?php

namespace App\Controllers;

use pedrohrigolin\ImgConverter\Imgconverter;

class Media extends BaseController
{
    public function convert()
    {
        $converter = new Imgconverter();

        $converter->convert(
            origin: WRITEPATH . 'uploads/original.jpg',
            format: 'avif',
            destination: FCPATH . 'images',
            filename: 'featured',
            quality: 80,
        );
    }
}
```

---

[Wiki Index](README.md) | [Next: 02 — Inputs and Outputs →](02-inputs-and-outputs.md)
