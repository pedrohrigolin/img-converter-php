# 04 — Trabalhando com PDF

> **Language / Idioma:** [English](../en/04-pdf.md) | **[🟢 Português]**

[← Anterior: 03 — Opções de Imagem](03-image-options.md) | [Índice da Wiki](README.md) | [Próximo: 05 — GIF e WebP Animados →](05-animated-gif-and-webp.md)

---

## Requisitos e Aviso sobre Rasterização

Todas as operações com PDF exigem **`ext-imagick`** (e **Ghostscript** instalado no sistema operacional para ler páginas de PDFs existentes).

> [!IMPORTANT]
> **PDFs são sempre rasterizados:** ao ler um PDF, o Ghostscript renderiza cada página selecionada como uma imagem de pixels na densidade `dpi` configurada (padrão `72`). Mesmo em conversões `PDF → PDF`, o novo arquivo contém as páginas como imagens — textos selecionáveis, vetores, links e formulários não são mantidos em forma vetorial.

### Como escolher o `dpi` adequado

| Cenário de uso | `dpi` recomendado | Observação |
| :--- | :--- | :--- |
| Miniaturas rápidas / pré-visualização leve | `72` a `96` | Menor consumo de memória e execução mais rápida (padrão: `72`). |
| Leitura confortável em tela / documentos web | `150` | Ótimo equilíbrio entre nitidez de textos e tamanho do arquivo. |
| Impressão, documentos fiscais ou pré-OCR | `300` | Alta definição (consome ~4× mais pixels em memória que `150` DPI). |

---

## Convertendo Imagem para PDF

### Página do tamanho exato da imagem (padrão)

Sem definir `size` nem `width`/`height`, a página do PDF assume exatamente as dimensões da imagem na densidade `dpi` escolhida:

```php
$converter->convert(
    origin: 'nota-fiscal.jpg',
    format: 'pdf',
    destination: 'documentos',
);
```

### Página com formato de papel (`size`), orientação e margens

Você pode posicionar a imagem centralizada em qualquer folha padrão da constante `PAGE_SIZES`:

- **Série A:** `'a0'` até `'a10'`
- **Série B:** `'b0'` até `'b10'`
- **Série C:** `'c0'` até `'c10'`
- **Norte-americanos e outros:** `'letter'`, `'legal'`, `'tabloid'`, `'ledger'`, `'executive'`, `'folio'`, `'quarto'`

```php
$converter->convert(
    origin: 'grafico-largo.png',
    format: 'pdf',
    destination: 'relatorios',
    filename: 'grafico-a4',
    background: 'white',
    pdf: [
        'size'        => 'a4',
        'orientation' => 'auto',
        'dpi'         => 150,
        'resize'      => true,
        'bestfit'     => true,
        'enlarge'     => false,
    ],
);
```

Como cada opção de layout atua:

- **`orientation`:** `'portrait'` (menor lado na largura), `'landscape'` (maior lado na largura), `'auto'` (usa paisagem se a imagem for mais larga que alta, ou retrato caso contrário) ou `null` (mantém as medidas originais do preset).
- **`width` e `height`:** medidas personalizadas em **pontos tipográficos** (`1` ponto = `1/72` de polegada). Quando maiores que `0`, têm prioridade sobre `size`. *(Nota: se você definir um novo `size` depois sem passar `width`/`height`, as medidas manuais anteriores são zeradas.)*
- **`resize` e `bestfit`:** com ambos `true` (padrão), imagens maiores que a folha são reduzidas proporcionalmente para caber na página.
- **`enlarge`:** `false` por padrão (imagens menores que a folha não são esticadas, ficando centralizadas com margem branca ou da cor definida em `$background`). Passe `true` para ampliar imagens pequenas até preencher a página.
- **`dpi`:** define tanto a resolução física gravada na página PDF quanto a escala de pixels ao compor a folha (use `150` ou `300` para impressão/leitura nítida).

### Medidas personalizadas em pontos (`width` e `height`: etiquetas e slides)

Para formatos fora do padrão de papelaria — como **impressoras térmicas de etiquetas/cupons** ou **slides widescreen `16:9`** — basta informar `width` e `height` em pontos (`1` pol. = `72` pt; `1` mm = `72 / 25.4` pt):

```php
// Exemplo 1: Etiqueta logística de 100 mm x 150 mm a 203 DPI
$larguraPt = (int) round(100 * 72 / 25.4); // 283 pt
$alturaPt  = (int) round(150 * 72 / 25.4); // 425 pt

$converter->convert(
    origin: 'etiqueta-gerada.png',
    format: 'pdf',
    destination: 'expedicao',
    filename: 'etiqueta-envio',
    pdf: [
        'width'   => $larguraPt,
        'height'  => $alturaPt,
        'dpi'     => 203,
        'enlarge' => true,
    ],
);

// Exemplo 2: Slide widescreen 16:9 (960 x 540 pt) com margem escura
$converter->convert(
    origin: 'diagrama.png',
    format: 'pdf',
    destination: 'apresentacoes',
    filename: 'slide-arquitetura',
    background: '#0f172a',
    pdf: [
        'width'   => 960,
        'height'  => 540,
        'dpi'     => 144,
        'enlarge' => false,
    ],
);
```

### Ampliando imagens pequenas (`enlarge: true`) vs. centralizando com margem (`enlarge: false`)

Se você tem um recibo ou carimbo pequeno (`300x200` px) e gera um PDF `A4`:

- Com `enlarge: false` (padrão), ele permanece com `300x200` px no centro da folha A4 cercado por margem branca;
- Com `enlarge: true` e `bestfit: true`, ele é ampliado mantendo a proporção até ocupar a largura ou altura útil da folha A4:

```php
$converter->convert(
    origin: 'comprovante-pequeno.png',
    format: 'pdf',
    destination: 'comprovantes',
    filename: 'comprovante-a4-cheio',
    pdf: [
        'size'    => 'a4',
        'dpi'     => 150,
        'resize'  => true,
        'bestfit' => true,
        'enlarge' => true,
    ],
);
```

---

## Convertendo PDF para Imagens (ou Novo PDF)

Use `pages` para escolher quais páginas ler (numeração começando em `1` ou `'all'`) e `output` para escolher como entregá-las:

### 1. Extrair uma única página (padrão: `pages => 1`)

Quando apenas 1 página é selecionada, o arquivo final recebe o nome normal sem sufixo numérico (`contrato.png`):

```php
$converter->convert(
    origin: 'contrato.pdf',
    format: 'png',
    destination: 'miniaturas',
    pdf: [
        'pages' => 1,
        'dpi'   => 150,
    ],
);
```

### 2. Empilhar páginas em uma única imagem vertical (`output => 'stack'`)

Com mais de uma página selecionada e formato de imagem (`png`, `jpg`, `webp`, etc.), o modo padrão `'stack'` cola todas as páginas verticalmente em uma única imagem:

```php
$converter->convert(
    origin: 'apostila.pdf',
    format: 'png',
    destination: 'saida',
    filename: 'resumo',
    pdf: [
        'pages'  => [1, 2, 3],
        'dpi'    => 120,
        'output' => 'stack',
    ],
);
```

*(Atenção: formatos como `webp` [`16.383` px] e `jpg` [`65.500` px] possuem limite máximo de altura; para muitas páginas empilhadas, prefira `png` ou use `'zip'` / `'files'`.)*

### 3. Salvar cada página como arquivo separado (`output => 'files'`)

Grava um arquivo por página usando o número real da página como sufixo (`apostila-1.jpg`, `apostila-3.jpg`, `apostila-5.jpg`):

```php
$converter->convert(
    origin: 'apostila.pdf',
    format: 'jpg',
    destination: 'saida/paginas',
    quality: 90,
    pdf: [
        'pages'  => [1, 3, 5],
        'dpi'    => 150,
        'output' => 'files',
    ],
);

// $converter->getFilename() retorna:
// ['filename' => ['apostila-1.jpg', 'apostila-3.jpg', 'apostila-5.jpg'], 'path' => 'saida/paginas/']
```

> [!NOTE]
> `output => 'files'` grava exclusivamente em disco. Para receber múltiplas páginas em memória (`['data' => 'blob'|'base64']`), utilize `output => 'zip'`.

### 4. Exportar páginas dentro de um `.zip` (`output => 'zip'`)

Requer `ext-zip` (`ZipArchive`) quando houver mais de uma página convertida. Funciona tanto salvando `nome.zip` em disco quanto retornando os bytes em memória:

```php
$arquivo = $converter->convert(
    origin: 'apostila.pdf',
    format: 'webp',
    destination: ['data' => 'blob'],
    filename: 'paginas-webp',
    quality: 85,
    pdf: [
        'pages'  => 'all',
        'dpi'    => 150,
        'output' => 'zip',
    ],
);

// 2 ou mais páginas: $arquivo['filename'] === 'paginas-webp.zip'  (bytes do arquivo ZIP)
// Apenas 1 página:   $arquivo['filename'] === 'paginas-webp.webp' (bytes da imagem direta)
```

> [!NOTE]
> **Quando apenas 1 página é selecionada (ou o PDF só tem 1 página):** `output => 'zip'` **não cria um `.zip`** — ele entrega o arquivo convertido diretamente (`paginas-webp.webp`, sem sufixo numérico, tanto em disco quanto em memória). Ao enviar o retorno em uma resposta HTTP, verifique a extensão de `$arquivo['filename']` para escolher o `Content-Type` em vez de fixar `application/zip`.

### 5. Recortar, reformatar ou reordenar páginas em um novo PDF (`PDF → PDF`)

Você pode extrair páginas específicas de um PDF e reajustá-las para A4 em um novo PDF único (`output => 'stack'`, padrão) — inclusive **invertendo ou alterando a ordem das páginas** conforme a sequência passada no array `pages` (páginas repetidas são deduplicadas mantendo a primeira ocorrência):

```php
// Extrai as páginas 4, 2 e 1 (nessa nova ordem) padronizadas em folha A4
$converter->convert(
    origin: 'documento-grande.pdf',
    format: 'pdf',
    destination: 'saida',
    filename: 'recorte-reordenado-a4',
    pdf: [
        'pages'  => [4, 2, 1],
        'size'   => 'a4',
        'dpi'    => 150,
        'output' => 'stack',
    ],
);
```

Você também pode explodir um PDF multipágina em **vários PDFs individuais de 1 página cada** combinando `format: 'pdf'` com `output: 'files'` (ou `output: 'zip'`):

```php
$converter->convert(
    origin: 'lote-boletos.pdf',
    format: 'pdf',
    destination: 'saida/boletos-individuais',
    filename: 'boleto',
    pdf: [
        'pages'  => 'all',
        'dpi'    => 150,
        'output' => 'files',
    ],
);
// Gera boleto-1.pdf, boleto-2.pdf, boleto-3.pdf...
```

---

[← Anterior: 03 — Opções de Imagem](03-image-options.md) | [Índice da Wiki](README.md) | [Próximo: 05 — GIF e WebP Animados →](05-animated-gif-and-webp.md)
