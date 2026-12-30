# 01 — Instalação e Frameworks

> **Language / Idioma:** [English](../en/01-installation-and-frameworks.md) | **[🟢 Português]**

[Índice da Wiki](README.md) | [Próximo: 02 — Entradas e Saídas →](02-inputs-and-outputs.md)

---

## Requisitos Rápidos

Antes de integrar a classe, confirme que o ambiente PHP atende aos requisitos:

- **PHP `>= 8.0`** com **`ext-fileinfo`** ativa (`mime_content_type`);
- Pelo menos uma extensão de imagem: **`ext-imagick`** (recomendada — habilita PDF, animações, listas e mais de 140 formatos) e/ou **`ext-gd`** (conversão raster básica entre `png`, `jpg`, `webp`, `avif` e `gif`);
- **Ghostscript (`gs`)** instalado no sistema operacional caso vá ler arquivos PDF (ou PostScript/EPS);
- **`ext-zip`** (`ZipArchive`) caso vá usar `output => 'zip'`.

Para conferir no terminal quais extensões estão ativas:

```bash
php -m | grep -E 'fileinfo|imagick|gd|zip|zlib'
```

---

## Instalação sem Composer (Arquivo Único)

`Imgconverter.php` não possui dependências externas. Basta copiar o arquivo para o seu projeto e incluí-lo com `require_once`:

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();
```

Ao carregar `Imgconverter.php`, a classe é registrada sob o namespace `pedrohrigolin\ImgConverter\Imgconverter` **e** também recebe um `class_alias()` global `Imgconverter` (caso não exista outra classe com esse nome), permitindo instanciar `new Imgconverter()` mesmo em scripts que não usam `namespace`/`use`.

### Sua primeira conversão (`PNG → JPG` em 3 linhas)

Com `Imgconverter.php` na pasta do projeto e uma imagem `foto.png` ao lado, este é o menor código funcional possível:

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

$converter = new Imgconverter();
$converter->convert(
    origin: 'foto.png',
    format: 'jpg',
);
// Grava foto.jpg na mesma pasta de foto.png e retorna true
```

Se quiser salvar em outra pasta com outro nome, acrescente `destination` e `filename` (a pasta de destino é criada automaticamente caso não exista):

```php
$converter->convert(
    origin: 'foto.png',
    format: 'jpg',
    destination: 'convertidas',
    filename: 'minha-primeira-foto',
);
// Grava convertidas/minha-primeira-foto.jpg
```

---

## Verificando o Ambiente pelo Próprio PHP

Em servidores compartilhados ou contêineres Docker onde o PHP do terminal (CLI) pode ter um `php.ini` diferente do PHP da web (FPM/Apache), vale rodar um diagnóstico rápido direto pela classe:

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

print_r([
    'imagick_ativo' => extension_loaded('imagick'),
    'gd_ativo'      => extension_loaded('gd'),
    'zip_ativo'     => class_exists('ZipArchive'),
    'formatos'      => $converter->availableFormats(),
]);
```

Se nem `gd` nem `imagick` estiverem habilitados nesse SAPI, `new Imgconverter()` lançará `RuntimeException` imediatamente na instanciação.

---

## Instalação com Composer (Repositório VCS)

O pacote não está publicado no Packagist. Para gerenciá-lo pelo Composer, adicione o repositório Git ao `composer.json` da sua aplicação:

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

Depois instale/atualize a dependência:

```bash
composer update pedrohrigolin/img-converter
```

O `autoload` (`classmap`) do `composer.json` registra automaticamente `Imgconverter.php` *(observação: a instalação via Composer ainda não foi testada em projeto externo)*.

---

## Uso em Frameworks

### PHP puro

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

$converter->convert(
    origin: __DIR__ . '/entrada/foto.png',
    format: 'webp',
    destination: __DIR__ . '/saida',
    filename: 'foto-otimizada',
    quality: 85,
);
```

### CodeIgniter 3

O CodeIgniter 3 carrega bibliotecas a partir de `application/libraries/` sem namespaces. Como `Imgconverter.php` define o alias global `Imgconverter`, basta copiar o arquivo para `application/libraries/Imgconverter.php`:

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produtos extends CI_Controller {

    public function upload_foto()
    {
        // Opcional: passar configuração inicial no segundo parâmetro
        $this->load->library('imgconverter', [
            'quality' => 85,
        ]);

        $this->imgconverter->convert(
            origin: FCPATH . 'uploads/temp/produto.png',
            format: 'webp',
            destination: FCPATH . 'uploads/produtos',
            filename: 'produto-123',
            delete: true,
        );
    }
}
```

Se você carregar a biblioteca no `application/config/autoload.php` (`$autoload['libraries'] = array('imgconverter');`), use `$this->imgconverter->initialize([...])` em cada controller quando precisar trocar padrões antes de converter.

### Laravel

Salve `Imgconverter.php` em `app/Libraries/Imgconverter.php` e carregue-o com `require_once` (forma testada em PHP 8.4; caso configure autoload via Composer ou `autoload.classmap`, o `require_once` pode ser omitido):

```php
<?php

namespace App\Services;

require_once app_path('Libraries/Imgconverter.php');

use pedrohrigolin\ImgConverter\Imgconverter;

class AvatarService
{
    public function processarUpload(string $caminhoTemporario, string $idUsuario): array
    {
        $converter = new Imgconverter([
            'quality' => 85,
        ]);

        $converter->convert(
            origin: $caminhoTemporario,
            format: 'webp',
            destination: storage_path('app/public/avatars'),
            filename: "avatar-{$idUsuario}",
        );

        return $converter->getFilename();
    }
}
```

Para injetar `Imgconverter` automaticamente em Controllers e Jobs do Laravel com padrões globais da aplicação, você também pode registrá-lo no `AppServiceProvider`:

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
> O exemplo abaixo segue o padrão de autoload do CodeIgniter 4, mas **não foi testado** em uma aplicação CI4 real.

Se não estiver instalando via Composer VCS, salve `Imgconverter.php` em `app/Libraries/Imgconverter.php` e registre-o em `app/Config/Autoload.php`:

```php
public $classmap = [
    'pedrohrigolin\ImgConverter\Imgconverter' => APPPATH . 'Libraries/Imgconverter.php',
];
```

No seu Controller ou Service:

```php
<?php

namespace App\Controllers;

use pedrohrigolin\ImgConverter\Imgconverter;

class Midia extends BaseController
{
    public function converter()
    {
        $converter = new Imgconverter();

        $converter->convert(
            origin: WRITEPATH . 'uploads/original.jpg',
            format: 'avif',
            destination: FCPATH . 'imagens',
            filename: 'destaque',
            quality: 80,
        );
    }
}
```

---

[Índice da Wiki](README.md) | [Próximo: 02 — Entradas e Saídas →](02-inputs-and-outputs.md)
