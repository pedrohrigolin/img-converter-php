# 06 — Listas de Arquivos

> **Language / Idioma:** [English](../en/06-lists.md) | **[🟢 Português]**

[← Anterior: 05 — GIF e WebP Animados](05-animated-gif-and-webp.md) | [Índice da Wiki](README.md) | [Próximo: 07 — Configuração e Prioridade →](07-configuration-and-priority.md)

---

## Como Funciona a Conversão de Lista

Sempre que `$origin` é um **array indexado por inteiros** (mesmo com índices não sequenciais, como o retorno de `array_filter()`), `convert()` entra no modo de lista e combina todos os itens em **um único arquivo de saída**.

Regras do modo de lista:

- **Requer `ext-imagick`** (e Ghostscript caso algum item da lista seja PDF);
- **Formatos de saída aceitos:** somente **`pdf`**, **`gif`** ou **`webp`** (e seus aliases em `FORMATS`, como `pdfa` ou `gif87`);
- **Validação integral antecipada:** todos os itens da lista são validados antes do início da conversão;
- **Proteção contra sobrescrita:** ao salvar em disco, o caminho de saída não pode coincidir com nenhum arquivo de entrada da lista (escolha outro `$filename` ou `$destination`).

---

## Formatos Aceitos para Cada Item da Lista

Uma mesma lista pode misturar caminhos em disco, dados em memória e mapas de seleção por item:

1. **Caminho de arquivo (`string`):** `'fotos/pagina1.jpg'`
2. **Binário em memória:** `['blob' => $bytes]`
3. **Base64 em memória:** `['base64' => $b64]`
4. **Item com seleção de páginas (PDF):** `['path' => 'anexo.pdf', 'pages' => [1, 3]]`
5. **Item com seleção de quadros (GIF/WebP):** `['path' => 'clipe.gif', 'frames' => [1, 2]]`

*(A chave `'path'` dentro do item também pode receber `['blob' => ...]` ou `['base64' => ...]` em vez de uma string de caminho.)*

| Tipo de item na lista | Se omitir `'pages'` / `'frames'` e a saída for `pdf` | Se omitir `'pages'` / `'frames'` e a saída for `gif` ou `webp` |
| :--- | :--- | :--- |
| **PDF** | Inclui **todas as páginas** (`'all'`) | Inclui **todas as páginas** (`'all'`) como quadros |
| **GIF / WebP animado** | Inclui apenas o **1º quadro** (`1`) | Inclui **todos os quadros** (`'all'`) |
| **Imagem estática** | Entra como 1 página | Entra como 1 quadro |

---

## Casos de Uso com Saída em PDF

### 1. Mesclar dois ou mais PDFs inteiros em um único PDF

Como itens PDF dentro de uma lista assumem `pages => 'all'` automaticamente, basta listar os caminhos (lembrando que o resultado é rasterizado na densidade `dpi` configurada):

```php
$converter->convert(
    origin: [
        'documentos/parte-1.pdf',
        'documentos/parte-2.pdf',
        'documentos/anexo-final.pdf',
    ],
    format: 'pdf',
    destination: 'documentos/unificados',
    filename: 'processo-completo',
    pdf: [
        'dpi' => 150,
    ],
);
```

### 2. Juntar imagens, trechos de PDFs e animações em um único PDF A4

Você pode pinçar apenas páginas específicas de cada PDF, intercalar fotos ou assinaturas em memória e padronizar tudo em folhas A4 com orientação automática:

```php
$converter->convert(
    origin: [
        'capa.png',
        ['path' => 'contrato.pdf', 'pages' => [1, 2]],
        ['blob' => file_get_contents('assinatura.jpg')],
        ['path' => 'selo.gif', 'frames' => 1],
    ],
    format: 'pdf',
    destination: 'documentos',
    filename: 'dossie-completo',
    quality: 90,
    pdf: [
        'size'        => 'a4',
        'orientation' => 'auto',
        'dpi'         => 150,
    ],
);
```

Se `destination` e `filename` forem omitidos, a classe usa o primeiro caminho em disco presente na lista como referência de pasta e nome-base (ou retorna em memória caso todos os itens sejam `blob`/`base64`).

### 3. Gerar um PDF a partir de arquivos filtrados dinamicamente e apagar os temporários

Como `convert()` aceita arrays com índices filtrados (por exemplo, vindos de `array_filter()`), você pode varrer uma pasta temporária de digitalizações, juntar tudo em um PDF e apagar as imagens originais com `delete: true`:

```php
$arquivos = glob('scanner/lote-42/*.{jpg,png}', GLOB_BRACE);

// Mesmo que array_filter remova o índice 0, a lista continua sendo reconhecida normalmente
$selecionados = array_filter($arquivos, fn(string $p) => filesize($p) > 0);

$converter->convert(
    origin: $selecionados,
    format: 'pdf',
    destination: 'arquivos-finais',
    filename: 'digitalizacao-lote-42',
    pdf: [
        'size'        => 'a4',
        'orientation' => 'auto',
        'dpi'         => 150,
    ],
    delete: true,
);
```

### 4. Montar um PDF 100% em memória a partir de `blob`/`base64`

Quando nenhum item vem do disco, omitir `$destination` (ou passar `['data' => 'blob'|'base64']`) retorna o PDF mesclado direto na variável:

```php
$pdfMemoria = $converter->convert(
    origin: [
        ['blob' => $comprovantePngBinario],
        ['path' => ['blob' => $termoPdfBinario], 'pages' => [1]],
    ],
    format: 'pdf',
    destination: ['data' => 'blob'],
    filename: 'recibo-assinado',
    pdf: [
        'size' => 'a4',
        'dpi'  => 150,
    ],
);

// $pdfMemoria['data'] contém os bytes do PDF pronto para upload no S3 ou envio por e-mail
```

---

## Casos de Uso com Saída Animada (GIF ou WebP)

### 1. Criar um slideshow combinando imagens estáticas e trechos animados

Você pode montar uma animação combinando imagens estáticas de tamanhos diferentes, páginas de PDF e quadros de outras animações:

```php
$converter->convert(
    origin: [
        'slide-1.png',
        'slide-2.jpg',
        ['path' => 'transicao.gif', 'frames' => [1, 2, 3]],
        'slide-3.png',
    ],
    format: 'webp',
    destination: 'banners',
    filename: 'apresentacao',
    quality: 85,
    background: '#111827',
    animation: [
        'delay' => 800,
        'loop'  => 0,
    ],
);
```

Detalhes importantes na geração de animações a partir de listas:

- **Canvas unificado:** a largura e a altura finais correspondem ao maior quadro encontrado entre todos os itens. Imagens menores são centralizadas sobre `$background` (ou sobre fundo **transparente** quando `$background` está vazio `''`).
- **Velocidade mista inteligente:** itens estáticos (imagens comuns, páginas de PDF e GIFs/WebPs de 1 quadro) usam `animation['delay']` (padrão `100` ms quando `null`), enquanto itens animados multi-quadro mantêm a velocidade original de cada quadro.
- **Modo de saída:** em listas convertidas para `gif` ou `webp`, `animation['output']` aceita apenas `null` ou `'animate'`.

### 2. Transformar um PDF de slides em uma animação WebP ou GIF

Passar um PDF dentro de uma lista de 1 elemento com `format: 'webp'` (ou `'gif'`) transforma cada página selecionada do PDF em um quadro da animação:

```php
$converter->convert(
    origin: [
        ['path' => 'apresentacao-comercial.pdf', 'pages' => 'all'],
    ],
    format: 'webp',
    destination: 'previews',
    filename: 'preview-slides',
    quality: 82,
    pdf: [
        'dpi' => 120,
    ],
    animation: [
        'delay' => 1500, // 1,5 segundo por página
        'loop'  => 0,
    ],
);
```

---

[← Anterior: 05 — GIF e WebP Animados](05-animated-gif-and-webp.md) | [Índice da Wiki](README.md) | [Próximo: 07 — Configuração e Prioridade →](07-configuration-and-priority.md)
