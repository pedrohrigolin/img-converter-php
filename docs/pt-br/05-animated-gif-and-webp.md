# 05 — GIF e WebP Animados

> **Language / Idioma:** [English](../en/05-animated-gif-and-webp.md) | **[🟢 Português]**

[← Anterior: 04 — Trabalhando com PDF](04-pdf.md) | [Índice da Wiki](README.md) | [Próximo: 06 — Listas de Arquivos →](06-lists.md)

---

## Requisitos

A leitura e geração de animações quadro a quadro exige **`ext-imagick`**. Internamente, a classe reconstrói cada quadro completo com `coalesceImages()` para que otimizações de sub-região (delta frames) não corrompam extrações nem recodificações.

> [!WARNING]
> **O driver GD não preserva animações:** sem a extensão Imagick instalada, converter um GIF ou WebP animado **não gera erro** — o GD lê apenas um quadro e entrega uma imagem parada. O erro acontece quando se passa `$animation`, ou quando o Imagick está instalado, mas a configuração é `library: 'gd'` com `strict: true` e a saída é animada (`gif` ou `webp`).

O parâmetro `$animation` só é aceito para entradas **GIF** (`image/gif`) ou **WebP** (`image/webp`) — ou em conversões de [listas](06-lists.md) para `gif`/`webp`. Passar `$animation` para um PNG ou JPEG avulso lança `RuntimeException`.

---

## Convertendo entre GIF e WebP Animados

Ao converter um GIF animado para `webp` (ou um WebP animado para `gif`) sem informar `$animation`, o modo padrão é `output => 'animate'` e `frames => 'all'`, preservando automaticamente todos os quadros, o tempo de cada quadro e a contagem de repetições (`loop`) original.

Esse é um dos usos de maior ganho imediato na web, já que WebP animado costuma reduzir drasticamente o peso de GIFs mantendo suporte a transparência alfa de 8 bits:

```php
$converter->convert(
    origin: 'banner-animado.gif',
    format: 'webp',
    destination: 'saida',
    quality: 80,
);
```

---

## Alterando Velocidade (`delay`) e Repetições (`loop`)

- **`delay`:** tempo de exibição de cada quadro em **milissegundos** (`int > 0`), ou `null` para manter os tempos originais. *(Internamente convertido para centésimos de segundo do formato GIF/WebP; valores menores que `10` ms são arredondados para o mínimo de `1` centésimo = `10` ms.)*
- **`loop`:** número de repetições da animação (`0` repete infinitamente; `int > 0` repete N vezes; `null` mantém o valor do arquivo de origem).

```php
// Deixar a animação em câmera lenta (250 ms por quadro) em loop infinito
$converter->convert(
    origin: 'carregando.gif',
    format: 'webp',
    destination: 'saida',
    filename: 'carregando-lento',
    animation: [
        'delay' => 250,
        'loop'  => 0,
    ],
);

// Tocar uma animação de confirmação ("check") apenas 1 vez e parar no último quadro
$converter->convert(
    origin: 'sucesso-loop.webp',
    format: 'webp',
    destination: 'saida',
    filename: 'sucesso-uma-vez',
    animation: [
        'loop' => 1,
    ],
);
```

---

## Selecionando, Congelando e Invertendo Quadros (`frames`)

A opção `frames` aceita `'all'`, um número positivo (`1` = primeiro quadro) ou um array de números na ordem desejada:

### 1. Extrair um único quadro como imagem estática (`PNG`/`JPG`/`AVIF`)

Quando o formato de destino **não** é `gif` nem `webp` (por exemplo, `png`, `jpg` ou `avif`), o padrão de `frames` é `1`, extraindo o primeiro quadro automaticamente. Você também pode escolher qualquer quadro específico para usar como *poster* / miniatura:

```php
$converter->convert(
    origin: 'animacao.webp',
    format: 'png',
    destination: 'saida',
    filename: 'quadro-capa',
    animation: [
        'frames' => 3,
    ],
);
// Grava saida/quadro-capa.png
```

### 2. Congelar um GIF/WebP animado no próprio formato (`GIF → GIF estático`)

Se o formato de saída também for `gif` ou `webp`, basta pedir apenas 1 quadro (`frames: 1`) — como só há um quadro selecionado, o resultado é salvo como um GIF/WebP estático de quadro único (sem sufixo `-1` no nome):

```php
$converter->convert(
    origin: 'avatar-animado.gif',
    format: 'gif',
    destination: 'saida',
    filename: 'avatar-parado',
    animation: [
        'frames' => 1,
    ],
);
```

### 3. Criar uma nova animação com um subconjunto de quadros

```php
$converter->convert(
    origin: 'animacao.gif',
    format: 'gif',
    destination: 'saida',
    filename: 'recorte',
    animation: [
        'frames' => [1, 3, 5, 3],
        'output' => 'animate',
    ],
);
// Nota: índices repetidos são deduplicados mantendo a ordem da primeira ocorrência ([1, 3, 5])
```

### 4. Inverter uma animação de trás para frente (*reverse*)

Como `selectFrames()` respeita exatamente a ordem informada no array `frames`, passar os índices do último até o primeiro gera a animação invertida:

```php
$totalQuadros = (new \Imagick('efeito.gif'))->getNumberImages();

$converter->convert(
    origin: 'efeito.gif',
    format: 'webp',
    destination: 'saida',
    filename: 'efeito-reverso',
    animation: [
        'frames' => range($totalQuadros, 1),
        'output' => 'animate',
    ],
);
```

---

## Modos de Saída (`output`) para Quadros

Além de `'animate'` (exclusivo para saídas `gif` e `webp`), você pode exportar os quadros selecionados em outros três formatos de entrega:

### 1. Tira vertical ou PDF multipágina (`output => 'stack'`)

- **Para formatos de imagem (`png`, `jpg`, `webp`, etc.):** empilha os quadros verticalmente em uma única imagem (*sprite sheet*, respeitando os limites de altura do formato, como `16.383` px no WebP).
- **Para `format: 'pdf'`:** gera um documento PDF único com um quadro por página (aplicando também as opções de `$pdf`, como `size: 'a4'`), ideal para *storyboards* e revisão de banners animados.

```php
// Sprite sheet vertical em PNG com todos os quadros
$converter->convert(
    origin: 'personagem.gif',
    format: 'png',
    destination: 'sprites',
    animation: [
        'frames' => 'all',
        'output' => 'stack',
    ],
);

// Storyboard em PDF A4 (1 quadro da animação por página do PDF)
$converter->convert(
    origin: 'campanha-banner.gif',
    format: 'pdf',
    destination: 'aprovacao',
    filename: 'storyboard-campanha',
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

### 2. Arquivos separados em disco (`output => 'files'`)

Grava um arquivo por quadro (`personagem-1.png`, `personagem-2.png`, ...):

```php
$converter->convert(
    origin: 'personagem.gif',
    format: 'png',
    destination: 'quadros',
    animation: [
        'frames' => 'all',
        'output' => 'files',
    ],
);
```

### 3. Arquivo `.zip` (`output => 'zip'`)

Requer `ext-zip` (`ZipArchive`). Empacota todos os quadros convertidos em um `.zip` (em disco ou em memória via `['data' => 'blob'|'base64']`):

```php
$converter->convert(
    origin: 'personagem.gif',
    format: 'webp',
    destination: 'pacotes',
    filename: 'quadros-personagem',
    quality: 85,
    animation: [
        'frames' => [1, 2, 3, 4],
        'output' => 'zip',
    ],
);
// Grava pacotes/quadros-personagem.zip
```

---

[← Anterior: 04 — Trabalhando com PDF](04-pdf.md) | [Índice da Wiki](README.md) | [Próximo: 06 — Listas de Arquivos →](06-lists.md)
