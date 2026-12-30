# 03 — Opções de Imagem

> **Language / Idioma:** [English](../en/03-image-options.md) | **[🟢 Português]**

[← Anterior: 02 — Entradas e Saídas](02-inputs-and-outputs.md) | [Índice da Wiki](README.md) | [Próximo: 04 — Trabalhando com PDF →](04-pdf.md)

---

## Formatos Suportados e Aliases

O parâmetro `$format` não diferencia maiúsculas de minúsculas e aceita tanto nomes canônicos quanto aliases mapeados na constante `FORMATS` (por exemplo: `'jpeg'`, `'jpe'` e `'pjpeg'` geram `.jpg`; `'icon'` gera `.ico`; `'tiff64'` gera `.tiff`; `'png24'` e `'png32'` geram `.png`; `'gif87'` gera `.gif`; `'pdfa'` e `'epdf'` geram `.pdf`).

Como o suporte real depende de como o PHP (`gd`) e o ImageMagick (`imagick`) foram compilados no servidor, você pode consultar os formatos ativos em tempo de execução:

```php
$formatos = $converter->availableFormats();

/*
Estrutura retornada:
[
    'gd' => [
        'read'  => [0 => 'png', 1 => 'jpg', 2 => 'webp', 3 => 'avif', 4 => 'gif'],
        'write' => [0 => 'png', 1 => 'jpg', 2 => 'webp', 3 => 'avif', 4 => 'gif'],
    ],
    'imagick' => [
        // Interseção entre Imagick::queryFormats() e FORMATS
    ],
]
*/
```

### Casos de uso por família de formatos

#### 1. Otimização para Web (`PNG`/`JPG` → `WebP` e `AVIF`)

Um fluxo comum para `<picture>` em sites modernos é gerar `avif` (maior compressão), `webp` (ampla compatibilidade) e um fallback `jpg` a partir da mesma imagem original:

```php
$converter = new Imgconverter();

foreach (['avif' => 75, 'webp' => 82, 'jpg' => 85] as $formato => $qualidade) {
    $converter->convert(
        origin: 'assets/hero-original.png',
        format: $formato,
        destination: 'public/img',
        filename: 'hero-home',
        quality: $qualidade,
        background: '#ffffff',
    );
}
// Gera public/img/hero-home.avif, hero-home.webp e hero-home.jpg
```

#### 2. Fotos de celular (`HEIC`/`HEIF`), arquivos `PSD`, `TIFF` e `RAW` (Imagick)

Com `ext-imagick` compilado com os respectivos delegates (`libheif`, `libtiff`, etc.), você converte fotos enviadas por iPhones (`.heic`) ou arquivos gráficos pesados (`.psd`, `.tiff`, `.bmp`, `.tga`, `.dng`/`.cr2`/`.nef`) diretamente para formatos web:

```php
$converter->convert(
    origin: 'uploads/foto-iphone.heic',
    format: 'webp',
    destination: 'uploads/galeria',
    filename: 'foto-convertida',
    quality: 85,
);
```

#### 3. Rasterizando vetores confiáveis (`SVG` e `EPS`/`PS`) em alta resolução (Imagick)

Por segurança, `SVG` e `PostScript`/`EPS` vêm bloqueados por padrão. Para converter ativos vetoriais **próprios e confiáveis**, habilite `allowSvg: true` (ou `allowPostScript: true`) em `initialize()` e ajuste `pdf: ['dpi' => ...]` — o driver Imagick aplica esse `dpi` **antes** de ler arquivos vetoriais, garantindo nitidez na rasterização:

```php
$converter = new Imgconverter([
    'allowSvg' => true,
]);

$converter->convert(
    origin: 'marca/logotipo.svg',
    format: 'png',
    destination: 'public/marca',
    filename: 'logotipo-300dpi',
    pdf: [
        'dpi' => 300,
    ],
);
```

> [!TIP]
> Para que o `ext-fileinfo` reconheça um arquivo `.svg` como `image/svg+xml`, a tag raiz `<svg>` deve conter a declaração padrão `xmlns="http://www.w3.org/2000/svg"`.

---

## Qualidade de Compressão (`$quality`)

O valor padrão de `$quality` é **`100`**.

```php
$converter->convert(
    origin: 'foto.png',
    format: 'webp',
    destination: 'saida',
    quality: 82,
);
```

Comportamento por biblioteca e formato:

- **Imagick:** o valor é limitado ao intervalo `1`–`100` e repassado a `setCompressionQuality()`.
- **GD (`jpg`, `webp`, `avif`):** limitado ao intervalo `0`–`100`.
- **GD (`png`):** a compressão PNG do GD usa níveis zlib de `0` (sem compressão) a `9` (compressão máxima). A classe converte automaticamente a escala `0`–`100` para `0`–`9` de forma invertida (`quality: 100` → menor compressão / mais rápido; `quality: 0` → nível `9`).
- **GD (`gif`):** o encoder GIF do GD não possui parâmetro de qualidade.

---

## Transparência e Cor de Fundo (`$background`)

Quando uma imagem **com transparência** é convertida para um **formato opaco** (como `jpg`) — ou para **`pdf`** no Imagick, ou para **`gif`** usando GD (já que o encoder GIF do GD não preserva canal alfa) — a área transparente é preenchida sobre uma cor sólida.

### Formatos de cor aceitos em `$background`

- **Nomes de cores CSS** (148 nomes padrão, ex.: `'white'`, `'black'`, `'coral'`, `'rebeccapurple'`, `'lightgray'`);
- **Hexadecimal** de 3 ou 6 dígitos (`'#fff'`, `'#ffffff'`, `'ff5733'`);
- **RGB / RGBA** (`'rgb(255, 255, 255)'`, `'rgba(30, 144, 255, 0.5)'` — o canal alfa da cor de fundo é ignorado e valores acima de `255` são limitados a `255`);
- **HSL / HSLA** (`'hsl(210, 50%, 95%)'`, `'hsla(120, 100%, 50%, 1)'` — matiz ajustado em módulo `360` e percentuais limitados a `100%`).

> [!NOTE]
> Se uma string de cor não reconhecida for informada em `$background`, o conversor utiliza preto (`rgb(0, 0, 0)`) como fallback. Quando o formato de destino suporta transparência (ex.: `png`, `webp`, `avif`, `ico`, `tiff`) ou a imagem de entrada não possui canal alfa, `$background` não é aplicado.

```php
// Usando nome CSS, hexadecimal, RGB ou HSL conforme a necessidade do layout:
$converter->convert(
    origin: 'logo-transparente.png',
    format: 'jpg',
    destination: 'saida',
    filename: 'logo-hex',
    background: '#f5f5f5',
);

$converter->convert(
    origin: 'logo-transparente.png',
    format: 'jpg',
    destination: 'saida',
    filename: 'logo-hsl',
    background: 'hsl(215, 28%, 17%)',
);
```

### Fundo automático por contraste (`$background = ''` e `brightness`)

Quando `$background` é omitido (ou `''`) e uma imagem transparente precisa de fundo opaco:

1. A classe reduz uma cópia da imagem para até `100x100` pixels e conta a cor visível mais frequente (ignorando pixels 100% transparentes);
2. Calcula a luminância percebida (fórmula ITU-R BT.601: `0.299 * R + 0.587 * G + 0.114 * B`, de `0` a `255`);
3. Se a luminância predominante for **maior** que o limiar `brightness` (padrão `127.5`), aplica **fundo preto** (`#000000`) para dar contraste a elementos claros; caso contrário, aplica **fundo branco** (`#ffffff`).

Na prática, isso evita o problema clássico de converter um logotipo branco transparente para JPEG e obter um retângulo todo branco invisível:

```php
// Logotipo branco com fundo transparente -> recebe fundo PRETO automaticamente
$converter->convert(
    origin: 'logo-branca.png',
    format: 'jpg',
    destination: 'saida',
);

// Logotipo preta/azul-marinho com fundo transparente -> recebe fundo BRANCO automaticamente
$converter->convert(
    origin: 'logo-escura.png',
    format: 'jpg',
    destination: 'saida',
);
```

*(Exceção: ao converter para `pdf` com tamanho de página definido em `size` ou `width`/`height`, as margens recebem **branco** por padrão quando `$background` está vazio.)*

Você pode ajustar o limiar `brightness` (`0` a `255`) em `initialize()` — por exemplo, subir para `200` faz cores intermediárias (como amarelo-escuro ou ciano) também receberem fundo branco, reservando o fundo preto apenas para artes muito claras:

```php
$converter->initialize([
    'brightness' => 180,
]);

$converter->convert(
    origin: 'icone.png',
    format: 'jpg',
    destination: 'saida',
);
```

---

## Geração de Ícones `.ico` (Imagick)

O formato `.ico` exige **Imagick** e suporta entradas de até **`256x256` pixels**.

Se a imagem de origem tiver largura ou altura superior a `256` px, a classe redimensiona automaticamente a imagem antes de codificar o `.ico`, limitando o maior lado a `256` px e ajustando o outro lado proporcionalmente:

```php
$converter->convert(
    origin: 'marca-1024x1024.png',
    format: 'ico',
    destination: 'public',
    filename: 'favicon',
);
// Gera public/favicon.ico com no máximo 256x256 px preservando a transparência
```

Se a imagem original não for quadrada (por exemplo, `800x400`), a proporção é preservada (`256x128`). Para favicons quadrados sem distorção, recorte ou centralize a arte em um PNG quadrado antes de gerar o `.ico`.

---

[← Anterior: 02 — Entradas e Saídas](02-inputs-and-outputs.md) | [Índice da Wiki](README.md) | [Próximo: 04 — Trabalhando com PDF →](04-pdf.md)
