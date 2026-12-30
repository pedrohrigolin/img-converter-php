# Imgconverter (`img-converter-php`)

[![Version](https://img.shields.io/badge/Version-v1.0.0-green.svg)](https://github.com/pedrohrigolin/img-converter-php/releases/latest)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4.svg)](https://www.php.net/)

> **Language / Idioma:** [English](README.md) | **[🟢 Português]**

Biblioteca PHP em arquivo único para conversão de **imagens**, **documentos PDF** e **animações GIF/WebP** usando **Imagick** ou **GD**, sem dependências externas. Suporta leitura e escrita por caminho em disco, binário em memória (`blob`) e `base64`, seleção e empilhamento de páginas de PDF, manipulação de quadros de animações e combinação de listas de arquivos em um único PDF, GIF ou WebP.

> [!NOTE]
> **Só quer colocar para funcionar agora?** Vá direto ao **[Guia Rápido](#-guia-rápido)**. Para receitas completas de cada recurso (PDF, animações, listas, fundo automático e tratamento de erros), consulte a **[Wiki de Uso (`docs/pt-br/`)](docs/pt-br/README.md)**.

- **O que é:** uma classe autossuficiente (`Imgconverter.php`, namespace `pedrohrigolin\ImgConverter` com alias global `Imgconverter`) que unifica operações de conversão de mídia em PHP 8.0+ sob uma única chamada `convert()`, detectando automaticamente a extensão disponível ou alternando entre Imagick e GD quando permitido.
- **Para quem é:** projetos em PHP puro, sistemas legados como **CodeIgniter 3** e aplicações modernas como **Laravel** ou **CodeIgniter 4** que precisam converter formatos de imagem, gerar ou fatiar PDFs e manipular animações sem acoplar dezenas de pacotes externos.
- **O que entra e o que sai:** recebe caminhos de arquivos, `['blob' => ...]` / `['base64' => ...]` ou listas de entradas, e entrega arquivos gravados atomicamente em disco (único, múltiplos ou `.zip`) ou o conteúdo codificado diretamente em memória.

```mermaid
flowchart LR
    A["Entrada<br/>Caminho, Blob, Base64 ou Lista"] -->|"Validação de MIME<br/>+ resolução de opções"| B["Imgconverter::convert()"]
    B -->|"Imagick (completo)<br/>ou GD (raster básico)"| C["Processamento<br/>Fundo, páginas PDF, quadros, ICO"]
    C -->|"Gravação atômica<br/>ou retorno em memória"| D["Saída<br/>Arquivo(s), ZIP, Blob ou Base64"]
```

---

## 📑 Sumário

- [🚀 Guia Rápido](#-guia-rápido)
  - [Instalação (sem ou com Composer)](#instalação-sem-ou-com-composer)
  - [PHP puro](#php-puro)
  - [CodeIgniter 3](#codeigniter-3)
  - [Laravel e CodeIgniter 4](#laravel-e-codeigniter-4)
- [📦 Requisitos e Comparativo Imagick vs. GD](#-requisitos-e-comparativo-imagick-vs-gd)
- [🔧 Funcionalidades e Parâmetros do `convert()`](#-funcionalidades-e-parâmetros-do-convert)
  - [Assinatura e parâmetros do `convert()`](#assinatura-e-parâmetros-do-convert)
  - [Opções de `$pdf` e `$animation`](#opções-de-pdf-e-animation)
  - [Exemplos rápidos (PDF, animações e listas)](#exemplos-rápidos-pdf-animações-e-listas)
  - [Demais métodos públicos](#demais-métodos-públicos)
- [🧠 Arquitetura Interna e Fluxo de Conversão](#-arquitetura-interna-e-fluxo-de-conversão)
- [💻 Compatibilidade e Ambientes Testados](#-compatibilidade-e-ambientes-testados)
- [🔒 Limitações e Segurança](#-limitações-e-segurança)
  - [Comportamentos importantes e limitações](#comportamentos-importantes-e-limitações)
  - [Recomendações de segurança](#recomendações-de-segurança)
- [🩺 Solução de Problemas, FAQ e Licença](#-solução-de-problemas-faq-e-licença)
  - [Problemas comuns](#problemas-comuns)
  - [Perguntas frequentes (FAQ)](#perguntas-frequentes-faq)
  - [Licença e contribuições](#licença-e-contribuições)

---

## 🚀 Guia Rápido

### Instalação (sem ou com Composer)

O Composer é **opcional** — `Imgconverter.php` não depende de nenhum pacote de terceiros e funciona sozinho.

**Opção A — Arquivo único (sem Composer):**

Copie `Imgconverter.php` para o seu projeto e inclua o arquivo:

```php
require_once __DIR__ . '/Imgconverter.php';
```

**Opção B — Via Composer (repositório Git):**

O pacote ainda não está publicado no Packagist. Para instalá-lo via Composer, aponte para o repositório Git no seu `composer.json`:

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

Em seguida, execute `composer update pedrohrigolin/img-converter` *(requer a tag `v1.0.0` publicada no repositório; veja a observação na [tabela de compatibilidade](#-compatibilidade-e-ambientes-testados))*.

### PHP puro

Sem Composer (forma testada — tanto o namespace `pedrohrigolin\ImgConverter\Imgconverter` quanto o alias global `Imgconverter` ficam disponíveis ao carregar o arquivo):

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

// Salvar em disco
$converter->convert(
    origin: 'fotos/original.png',
    format: 'webp',
    destination: 'fotos/convertidas',
    filename: 'capa',
    quality: 85,
);

// Ou receber o resultado direto em memória (blob ou base64)
$resultado = $converter->convert(
    origin: 'fotos/original.png',
    format: 'jpg',
    destination: ['data' => 'base64'],
    quality: 90,
    background: '#ffffff',
);
// $resultado['data'] contém a string em base64
```

Com autoload do Composer:

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

$converter->convert(
    origin: 'fotos/original.png',
    format: 'webp',
    destination: 'fotos/convertidas',
    filename: 'capa',
    quality: 85,
);
```

### CodeIgniter 3

Copie `Imgconverter.php` para `application/libraries/Imgconverter.php`. Graças ao `class_alias()` global registrado ao final do arquivo, o loader nativo do CI3 instancia a classe diretamente:

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Midia extends CI_Controller {

    public function converter()
    {
        $this->load->library('imgconverter');

        $this->imgconverter->initialize([
            'quality' => 85,
            'format'  => 'webp',
        ]);

        $this->imgconverter->convert(
            origin: FCPATH . 'uploads/banner.png',
            destination: FCPATH . 'uploads/webp',
            filename: 'banner-home',
        );
    }
}
```

### Laravel e CodeIgniter 4

No **Laravel** (forma testada: copiando `Imgconverter.php` para `app/Libraries/Imgconverter.php` e carregando com `require_once`):

```php
<?php

namespace App\Http\Controllers;

require_once app_path('Libraries/Imgconverter.php');

use pedrohrigolin\ImgConverter\Imgconverter;

class ImagemController extends Controller
{
    public function salvar()
    {
        $converter = new Imgconverter([
            'strict'  => false,
            'quality' => 85,
        ]);

        $converter->convert(
            origin: storage_path('app/uploads/foto.png'),
            format: 'avif',
            destination: storage_path('app/public/imagens'),
            filename: 'perfil',
        );
    }
}
```

Se utilizar autoload pelo Composer (repositório VCS ou `autoload.classmap` no `composer.json`) ou `$classmap` em `app/Config/Autoload.php` no **CodeIgniter 4**, o `require_once` acima não é necessário (basta manter o `use pedrohrigolin\ImgConverter\Imgconverter;`).

---

## 📦 Requisitos e Comparativo Imagick vs. GD

### Requisitos do ambiente

| Componente | Obrigatoriedade | Finalidade |
| :--- | :--- | :--- |
| **PHP `>= 8.0`** | Obrigatório | Tipagem de união, `match`, argumentos nomeados e funções de string do PHP 8. |
| **`ext-fileinfo`** | Obrigatório | Detecção de MIME real da entrada (`mime_content_type()`), inclusive em `blob` e `base64`. |
| **`ext-imagick` ou `ext-gd`** | Ao menos uma | Motor de manipulação de imagem. Quando ambas estão ativas e `library` é `null`, o Imagick tem preferência. |
| **Ghostscript (`gs`)** | Necessário p/ PDF e PS | Usado internamente pelo ImageMagick para rasterizar entradas PDF e PostScript/EPS. |
| **`ext-zip` (`ZipArchive`)** | Opcional | Exigido apenas quando `output => 'zip'` é usado em `$pdf` ou `$animation`. |
| **`ext-zlib`** | Opcional | Ajusta a escala de compressão PNG (`0`–`9`) no driver GD. |

### Imagick vs. GD

| Recurso | Imagick (`ext-imagick`) | GD (`ext-gd`) |
| :--- | :--- | :--- |
| **Formatos raster básicos (`png`, `jpg`, `webp`, `avif`, `gif`)** | Sim (conforme delegates compilados) | Sim (conforme funções compiladas no PHP) |
| **Formatos avançados (`tiff`, `heic`, `bmp`, `psd`, `ico`, `jxl`, RAW, etc.)** | Sim (mais de 140 chaves/aliases em `FORMATS`) | Não |
| **Redimensionamento automático de `.ico` (`<= 256x256`)** | Sim | Não suporta `.ico` |
| **Transparência em `gif`** | Preservada | Achatada sobre cor de fundo (limitação do encoder GD) |
| **Animações GIF e WebP (preservar, extrair, empilhar, alterar `delay`/`loop`)** | Sim | **Não preserva animação** (lê apenas 1 quadro estático) |
| **Leitura e geração de PDF (`size`, `dpi`, `pages`, `orientation`, `output`)** | Sim (requer Ghostscript para leitura) | Não |
| **Conversão de listas de entradas (`PDF`, `GIF` ou `WebP`)** | Sim | Não |
| **Fundo automático por contraste (luminância BT.601)** | Sim | Sim |

> [!TIP]
> Chame `$converter->availableFormats()` em tempo de execução para inspecionar exatamente quais formatos a instalação atual do GD (`read` e `write`) e do Imagick suporta no seu servidor.

---

## 🔧 Funcionalidades e Parâmetros do `convert()`

### Assinatura e parâmetros do `convert()`

Todos os parâmetros seguem a ordem de prioridade: **argumento passado em `convert()` → valor configurado em `initialize()` / construtor → valor padrão interno**.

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

| Parâmetro | Tipo | Padrão | Descrição |
| :--- | :--- | :--- | :--- |
| `$origin` | `string\|array` | *(obrigatório)* | Caminho de arquivo, `['blob' => $binario]`, `['base64' => $str]` ou lista indexada numericamente de entradas (listas geram apenas `pdf`, `gif` ou `webp`). |
| `$format` | `?string` | `null` | Formato ou alias de saída (ex.: `'webp'`, `'jpg'`, `'png'`, `'avif'`, `'ico'`, `'pdf'`, `'gif'`). Obrigatório se não definido em `initialize()`. |
| `$destination` | `string\|array\|null` | `null` | Pasta de destino (criada se não existir), caminho completo terminando com a extensão final, ou `['data' => 'blob'\|'base64']` para retorno em memória. Quando `null`, usa a pasta da origem (para caminhos) ou retorna array (para entradas em memória). |
| `$filename` | `?string` | `null` | Nome-base do arquivo de saída (sem barras `/` ou `\`). Remove extensão final apenas se ela constar em `FORMATS` (preservando nomes como `foto.v2`). Obrigatório ao salvar `blob`/`base64` em disco sem nome em `$destination`. |
| `$quality` | `?int` | `100` | Qualidade de compressão (`1`–`100` no Imagick; `0`–`100` no GD, convertido para nível `0`–`9` em PNG). |
| `$background` | `?string` | `''` | Cor de fundo para transparências convertidas para formatos opacos e margens de PDF: nome CSS (`'white'`, `'coral'`), `#rgb`/`#rrggbb`, `rgb()`/`rgba()` ou `hsl()`/`hsla()`. Quando vazio (`''`), escolhe preto ou branco automaticamente pelo contraste da imagem (ou branco em páginas PDF com tamanho fixo). |
| `$pdf` | `?array` | `null` | Opções de leitura, página e entrega de PDF para esta chamada (mescladas com a configuração atual). |
| `$animation` | `?array` | `null` | Opções de quadros, velocidade, repetição e entrega de GIF/WebP para esta chamada (mescladas com a configuração atual). |
| `$delete` | `?bool` | `false` | Se `true`, remove o(s) arquivo(s) de origem após gravar em disco em um caminho diferente. Ignorado quando `$destination` retorna em memória. |

### Opções de `$pdf` e `$animation`

**Chaves aceitas em `$pdf` (Imagick, case-insensitive):**

| Chave | Valores aceitos | Padrão | Efeito |
| :--- | :--- | :--- | :--- |
| `size` | `'a0'`–`'a10'`, `'b0'`–`'b10'`, `'c0'`–`'c10'`, `'letter'`, `'legal'`, `'tabloid'`, `'ledger'`, `'executive'`, `'folio'`, `'quarto'` ou `null` | `null` | Tamanho de página predefinido. Definir `size` sem `width`/`height` zera medidas manuais anteriores. |
| `width`, `height` | `int >= 0` (em pontos, `1/72` pol.) | `0` | Medidas manuais da página (têm prioridade sobre `size` quando `> 0`; `0` usa `size` ou o tamanho da imagem). |
| `orientation` | `'portrait'`, `'landscape'`, `'auto'` ou `null` | `null` | Ajusta a orientação da página (`'auto'` acompanha a proporção da imagem). |
| `resize` | `bool` | `true` | Redimensiona a imagem para caber na página quando há tamanho definido. |
| `bestfit` | `bool` | `true` | Mantém a proporção original ao redimensionar dentro da página. |
| `enlarge` | `bool` | `false` | Permite ampliar imagens menores que a página quando `resize` é `true`. |
| `dpi` | `int > 0` | `72` | Resolução em pixels por polegada para rasterizar PDFs/vetores e dimensionar páginas PDF. |
| `pages` | `'all'`, `int > 0`, string numérica ou array de páginas (base 1) | `1` | Páginas lidas de um PDF (`'all'` como padrão para itens PDF dentro de uma lista). |
| `output` | `'stack'`, `'zip'` ou `'files'` | `'stack'` | Entrega de múltiplas páginas: `'stack'` (PDF único ou tira vertical), `'zip'` (arquivo `.zip`) ou `'files'` (arquivos soltos em disco; incompatível com destino em array). |

**Chaves aceitas em `$animation` (Imagick, GIF/WebP, case-insensitive):**

| Chave | Valores aceitos | Padrão | Efeito |
| :--- | :--- | :--- | :--- |
| `frames` | `'all'`, `int > 0`, string numérica, array de quadros (base 1) ou `null` | `null` | Quadros selecionados (`null` usa `'all'` para saída `gif`/`webp` e `1` para os demais formatos). |
| `output` | `'animate'`, `'stack'`, `'zip'`, `'files'` ou `null` | `null` | Modo de entrega (`null` usa `'animate'` para `gif`/`webp` e `'stack'` nos demais; listas só aceitam `null` ou `'animate'`). |
| `delay` | `int > 0` (em milissegundos) ou `null` | `null` | Duração por quadro em ms (sobrescreve a velocidade na conversão animada de arquivo único e define o tempo de itens estáticos em listas; quando `null`, mantém o tempo original da animação e usa `100` ms para itens estáticos em listas). |
| `loop` | `int >= 0` ou `null` | `null` | Número de repetições (`0` = infinito; `null` preserva o loop original ou usa `0` em listas). |

### Exemplos rápidos (PDF, animações e listas)

```php
// 1. Exportar páginas de um PDF como arquivo ZIP em memória (requer Imagick + Ghostscript + ext-zip)
$zip = $converter->convert(
    origin: 'relatorio.pdf',
    format: 'webp',
    destination: ['data' => 'blob'],
    filename: 'paginas-relatorio',
    pdf: [
        'pages'  => [1, 2, 3],
        'dpi'    => 150,
        'output' => 'zip',
    ],
);

// 2. Converter GIF animado para WebP animado ajustando a velocidade (requer Imagick)
$converter->convert(
    origin: 'banner.gif',
    format: 'webp',
    destination: 'saida',
    quality: 80,
    animation: [
        'delay' => 120,
        'loop'  => 0,
    ],
);

// 3. Juntar imagens e páginas selecionadas de um PDF em um único PDF A4 (requer Imagick)
$converter->convert(
    origin: [
        'capa.png',
        ['path' => 'contrato.pdf', 'pages' => [1, 4]],
        'assinatura.jpg',
    ],
    format: 'pdf',
    destination: 'saida',
    filename: 'dossie',
    pdf: [
        'size'        => 'a4',
        'orientation' => 'auto',
        'dpi'         => 150,
    ],
);
```

Guia detalhado de cada recurso na Wiki: **[Entradas e Saídas](docs/pt-br/02-inputs-and-outputs.md)** · **[Opções de Imagem](docs/pt-br/03-image-options.md)** · **[PDF](docs/pt-br/04-pdf.md)** · **[GIF e WebP Animados](docs/pt-br/05-animated-gif-and-webp.md)** · **[Listas](docs/pt-br/06-lists.md)** · **[Receitas Práticas](docs/pt-br/10-recipes-and-use-cases.md)**.

### Demais métodos públicos

- **`initialize(array $config): bool`** — define opções padrão (`library`, `strict`, `brightness`, `allowSvg`, `allowPostScript`, `format`, `destination`, `filename`, `quality`, `background`, `delete`, `pdf`, `animation`) e limpa o histórico de erros/bibliotecas. Chaves omitidas mantêm o valor anterior. Veja o [Capítulo 07 da Wiki](docs/pt-br/07-configuration-and-priority.md).
- **`availableFormats(): array`** — lista os formatos de leitura/escrita habilitados no GD e no Imagick do servidor atual.
- **`getLibraries(): array`** — retorna `['chosenLibrary' => '...', 'usedLibrary' => '...']` referentes à última conversão concluída (`chosenLibrary` fica vazio quando a detecção foi automática).
- **`getFilename(): ?array`** — retorna `['filename' => ..., 'path' => ...]` após gravações em disco (`filename` é `string` para arquivo único/ZIP ou `array` de nomes no modo `'files'`), ou `null` quando a saída foi em memória.
- **`display_errors(?string $type = null)`** — imprime um bloco HTML com o contexto da última falha (`$type = null`) ou retorna uma string JSON (`$type = 'json'`). Veja o [Capítulo 08 da Wiki](docs/pt-br/08-errors-and-diagnostics.md).

---

## 🧠 Arquitetura Interna e Fluxo de Conversão

A classe foi projetada em torno de quatro princípios:

1. **Imutabilidade da configuração durante `convert()`:** a biblioteca efetiva (`$library`), as opções de PDF (`$pdfOptions`) e as opções de animação (`$animationOptions`) são resolvidas localmente a cada chamada. Um fallback automático de GD para Imagick em uma conversão não altera a configuração das próximas chamadas na mesma instância.
2. **Validação antecipada por MIME real:** toda entrada — seja caminho em disco, `blob` ou `base64` (gravados temporariamente via `tmpfile()`) — é verificada com `mime_content_type()` contra a lista de `MIME_TYPES` permitidos antes de qualquer decodificação pesada. Em conversões de lista (`convertList()`), todos os itens são validados antes que o primeiro quadro ou página seja processado.
3. **Roteamento especializado:** `convert()` delega listas para `convertList()`, entradas GIF/WebP multi-quadro (ou com `$animation` explícito) para `convertFrames()`, PDFs multi-arquivo ou `PDF → PDF` para `convertPdfPagesSeparately()`, e imagens simples para `convertWithImagick()` ou `convertWithGd()`.
4. **Gravação atômica em disco (`saveFile()`):** todo arquivo é escrito primeiro em um arquivo temporário oculto no mesmo diretório (`.imgconverter_*.tmp`), herda as permissões caso substitua um arquivo existente e é movido com `rename()` atômico. Em saídas multi-arquivo (`output => 'files'`), se qualquer gravação falhar no meio do lote, os arquivos já criados naquela chamada são removidos.

```mermaid
flowchart TD
    A["convert()"] --> B{"$origin é lista<br/>indexada por int?"}
    B -->|"Sim"| C["convertList()<br/>(Imagick: PDF, GIF ou WebP)"]
    B -->|"Não"| D["Valida formato, destino,<br/>MIME real e biblioteca"]
    D --> E{"GIF/WebP > 1 quadro<br/>ou $animation definido?"}
    E -->|"Sim"| F["convertFrames()<br/>(animate, stack, zip, files)"]
    E -->|"Não"| G{"Origem é PDF e<br/>(saída PDF ou output != stack)?"}
    G -->|"Sim"| H["convertPdfPagesSeparately()<br/>(stack PDF, zip, files)"]
    G -->|"Não"| I{"Biblioteca ativa"}
    I -->|"Imagick"| J["convertWithImagick()"]
    I -->|"GD"| K["convertWithGd()"]
    C --> L["saveFile() atômico<br/>ou array blob/base64"]
    F --> L
    H --> L
    J --> L
    K --> L
```

---

## 💻 Compatibilidade e Ambientes Testados

O código exige **PHP 8.0 ou superior** e normaliza separadores de diretório automaticamente tanto em ambientes **Linux/Unix** quanto **Windows**.

| Ambiente / Framework | Versão do PHP | Status | Observações |
| :--- | :--- | :--- | :--- |
| **PHP puro (CLI / Web)** | PHP 8.3 e 8.4 | **Testado** | Uso direto com `require_once` via namespace `pedrohrigolin\ImgConverter\Imgconverter` ou alias global `Imgconverter`. |
| **Laravel** | PHP 8.4 | **Testado** | Testado carregando `app/Libraries/Imgconverter.php` com `require_once`. A instalação via Composer não foi testada. |
| **CodeIgniter 3 (`3.1.13`)** | PHP 8.0 | **Testado** | Carregamento nativo com `$this->load->library('imgconverter')` em `application/libraries/Imgconverter.php` (via `class_alias` global). |
| **CodeIgniter 4** | PHP 8.0+ | **Não testado** | Compatível por design via `require_once`, `$classmap` em `app/Config/Autoload.php` ou Composer, porém não validado em aplicação CI4 real. |
| **Instalação via Composer** | PHP 8.0+ | **Não testada** | `composer.json` configurado com `autoload.classmap`, mas a instalação via repositório VCS não foi testada. |

---

## 🔒 Limitações e Segurança

### Comportamentos importantes e limitações

> [!WARNING]
> Leia atentamente os comportamentos abaixo antes de usar `delete: true` ou omitir `$destination` em produção:

- **Saída sem `$destination` pode sobrescrever o arquivo de origem:** quando `$origin` é um caminho em disco e `$destination` é `null`, o arquivo convertido é salvo na mesma pasta com o mesmo nome-base. Se o formato de saída tiver a mesma extensão do arquivo original (por exemplo, converter `foto.jpg` para `'jpg'` ou `relatorio.pdf` para `'pdf'` sem informar outro `$filename`), **o arquivo original será sobrescrito**. *(Em listas, a sobrescrita de qualquer item de entrada é bloqueada com erro.)*
- **`delete: true` apaga a origem inteira mesmo em extrações parciais:** se você converter apenas a página `1` de um PDF de 20 páginas (`pdf: ['pages' => 1]`) ou apenas o quadro `1` de um GIF animado (`animation: ['frames' => 1]`) para outro arquivo com `delete: true`, **o arquivo original completo será apagado** após a gravação.
- **Todo PDF é rasterizado:** a leitura de PDF pelo Imagick/Ghostscript renderiza cada página em uma imagem de pixels na resolução `dpi` configurada (padrão `72`). Mesmo em conversões `PDF → PDF`, o documento resultante contém páginas rasterizadas — textos selecionáveis, vetores, hiperlinks, camadas e campos de formulário não são preservados como elementos vetoriais.
- **PDFs corrompidos ou malformados podem sair incompletos:** ao usar `pages => 'all'`, o Ghostscript processa as páginas que conseguir decodificar; se um PDF danificado interromper páginas sem que o Imagick dispare exceção para o PHP, o arquivo gerado poderá conter menos páginas que o esperado.
- **GD não preserva animações:** sem a extensão Imagick instalada, converter um GIF ou WebP animado **não gera erro** — o GD decodifica apenas um quadro e entrega uma imagem parada. O erro acontece quando se passa `$animation`, ou quando o Imagick está instalado, mas a configuração usa `library: 'gd'` com `strict: true` e a saída é animada (`gif` ou `webp`).
- **Limites de altura/largura no modo `stack`:** empilhar muitas páginas de PDF ou quadros em uma única tira vertical falha quando a dimensão ultrapassa o limite do formato (`16.383` px em `webp`, `65.500` px em `jpg`, `65.535` px em `gif` e `avif`). Nesses casos, use `png`, `pdf`, `zip`, `files` ou selecione menos páginas/quadros.

### Recomendações de segurança

- **SVG e PostScript/EPS ficam desativados por padrão:** `allowSvg` e `allowPostScript` iniciam como `false` para evitar vetores clássicos de SSRF/XXE em parsers XML/SVG e vulnerabilidades de execução em delegates Ghostscript. Só habilite essas opções ao processar arquivos de origem estritamente confiável.
- **Uploads de terceiros:** sempre valide o tamanho máximo de upload e as dimensões da imagem antes de converter, restrinja os limites de memória, disco, tempo, largura/altura e delegates perigosos no `policy.xml` do ImageMagick do servidor, e nunca repasse caminhos arbitrários enviados pelo usuário diretamente para `$destination` (`$filename` já bloqueia `/` e `\`, mas `$destination` aceita caminhos de diretório por definição).
- **Nunca exiba `display_errors()` ao usuário final:** a saída HTML e JSON de `display_errors()` inclui caminhos internos completos do servidor, linha do erro e mensagens nativas do sistema de arquivos, destinando-se exclusivamente a depuração e logs internos. Veja detalhes no [Capítulo 09 da Wiki](docs/pt-br/09-security-and-limitations.md).

---

## 🩺 Solução de Problemas, FAQ e Licença

### Problemas comuns

| Mensagem / Sintoma | Causa provável | Solução |
| :--- | :--- | :--- |
| `Image manipulation library (Imagick or GD Image) not available!` | Nenhuma das extensões (`imagick` ou `gd`) está habilitada no `php.ini` do SAPI em uso (CLI vs. FPM/Apache). | Instale e habilite `php-imagick` e/ou `php-gd` e confirme com `php -m`. |
| `Could not read the pages of the PDF!` (ou `page N`) ou erro ao abrir PDF com Imagick instalado | Ghostscript (`gs`) ausente no servidor, página inexistente ou bloqueio do coder `PDF` no `policy.xml` do ImageMagick. | Instale o pacote `ghostscript` do sistema operacional, confira o número da página e verifique se `<policy domain="coder" rights="read\|write" pattern="PDF" />` está permitido no `/etc/ImageMagick-*/policy.xml`. |
| `The original file format is not accepted!` | String `base64` enviada ainda com o prefixo `data:image/...;base64,`, arquivo corrompido/não suportado, ou entrada SVG/PostScript com `allowSvg` / `allowPostScript` desativados. | Remova o cabeçalho Data URI antes de passar para `['base64' => ...]`, ou habilite `allowSvg` / `allowPostScript` em `initialize()` apenas para arquivos internos confiáveis. |
| `The file name was not specified!` | Conversão de entrada em memória (`blob` ou `base64`) para diretório em disco sem informar `$filename`. | Passe `filename: 'nome'` na chamada `convert()` (ou informe o caminho completo `pasta/nome.ext` em `$destination`). |
| `This server could not encode the image as heic!` (ou `avif`, `jxl`, `webp`) | O ImageMagick lista o formato, mas foi compilado sem a biblioteca codificadora correspondente (ex.: `libheif`, `libjxl`). | Instale os pacotes de delegates correspondentes da distribuição ou converta para um formato com suporte de escrita confirmado em `availableFormats()`. |
| `The 'files' output saves to disk, use 'zip' to receive the content!` | Uso de `output => 'files'` junto com `$destination` em memória (`['data' => 'blob'\|'base64']`). | Altere `output` para `'zip'` (ou `'stack'`) para receber múltiplos itens em memória, ou passe um diretório em `$destination`. |
| `The zip extension is required for this output!` | Uso de `output => 'zip'` sem a extensão `ext-zip` instalada. | Instale e ative `php-zip` (`ZipArchive`). |
| Texto do PDF ficou borrado após converter | O `dpi` padrão é `72`, adequado para miniaturas leves mas baixo para leitura de documentos. | Passe `pdf: ['dpi' => 150]` ou `pdf: ['dpi' => 300]` na chamada `convert()`. |

### Perguntas frequentes (FAQ)

- **Preciso do Composer para usar a biblioteca?**
  Não. Basta incluir `Imgconverter.php` com `require_once`. O arquivo não tem nenhuma dependência externa.
- **Qual classe devo importar: `pedrohrigolin\ImgConverter\Imgconverter` ou `Imgconverter`?**
  Em código moderno (PHP 8+, Laravel, CI4), prefira `use pedrohrigolin\ImgConverter\Imgconverter;`. O nome global `Imgconverter` é um alias automático mantido para o loader do CodeIgniter 3 e scripts sem namespace.
- **Se eu configurar `library => 'gd'` com `strict => false` e converter um PDF ou GIF animado, o `library` muda para `'imagick'` nas próximas chamadas?**
  Não. O fallback vale apenas durante aquela execução de `convert()`. Na chamada seguinte, a preferência configurada (`'gd'`) permanece intacta — você pode conferir o que foi escolhido e o que foi efetivamente usado em `$converter->getLibraries()`.
- **Onde encontro exemplos detalhados de cada opção?**
  Na **[Wiki de Uso em Português (`docs/pt-br/README.md`)](docs/pt-br/README.md)**, organizada em 10 capítulos práticos.

### Licença e contribuições

Copyright (c) 2024 Pedro Rigolin.

Distribuído sob a licença **MIT** — consulte o texto completo em [LICENSE](LICENSE).

Contribuições são bem-vindas! Antes de abrir uma Issue ou enviar um Pull Request, leia o **[Guia de Contribuição (`CONTRIBUTING.pt-BR.md`)](CONTRIBUTING.pt-BR.md)**.
