# 02 — Entradas e Saídas

> **Language / Idioma:** [English](../en/02-inputs-and-outputs.md) | **[🟢 Português]**

[← Anterior: 01 — Instalação e Frameworks](01-installation-and-frameworks.md) | [Índice da Wiki](README.md) | [Próximo: 03 — Opções de Imagem →](03-image-options.md)

---

## Formas de Entrada (`$origin`)

O parâmetro `$origin` aceita três formas para conversão individual (além de listas, vistas no [Capítulo 06](06-lists.md)):

### 1. Caminho de arquivo em disco (`string`)

Aceita barras `/` ou `\` (normalizadas automaticamente para o sistema operacional atual e com espaços/caracteres invisíveis nas extremidades removidos):

```php
$converter->convert(
    origin: 'uploads/foto.png',
    format: 'webp',
    destination: 'uploads/convertidas',
);
```

Como a detecção do formato de entrada usa `mime_content_type()` (bytes reais do arquivo) e **não** a extensão do nome, arquivos temporários sem extensão — como `$_FILES['imagem']['tmp_name']` (`/tmp/phpA1B2C3`) — funcionam diretamente em `$origin`:

```php
// Convertendo direto do arquivo temporário de um upload HTTP
$converter->convert(
    origin: $_FILES['imagem']['tmp_name'],
    format: 'webp',
    destination: __DIR__ . '/public/uploads',
    filename: 'perfil-usuario-42',
    quality: 85,
);
```

*(Veja no [Capítulo 09](09-security-and-limitations.md) todas as validações de segurança recomendadas antes de processar `$_FILES`.)*

### 2. Binário bruto em memória (`['blob' => ...]`)

Útil ao ler imagens de um banco de dados (`BLOB`), bucket S3/object storage, cache Redis ou resposta de uma API HTTP sem criar arquivo temporário manualmente:

```php
$bytes = file_get_contents('uploads/foto.png');

$saida = $converter->convert(
    origin: ['blob' => $bytes],
    format: 'webp',
);

// Como $destination foi omitido e a origem é blob, retorna ['data' => '<binário webp>']
```

### 3. String em Base64 (`['base64' => ...]`)

Passe apenas o conteúdo codificado em Base64 (sem o prefixo `data:image/...;base64,`):

```php
$base64 = base64_encode(file_get_contents('uploads/foto.png'));

$saida = $converter->convert(
    origin: ['base64' => $base64],
    format: 'jpg',
    background: '#ffffff',
);

// Como $destination foi omitido e a origem é base64, retorna ['data' => '<base64 jpg>']
```

> [!TIP]
> As chaves `'blob'` e `'base64'` não diferenciam maiúsculas de minúsculas (`'BLOB'`, `'Base64'`, etc.).

#### Recebendo um Data URI vindo do Front-end (`<canvas>` / `FileReader`)

Bibliotecas JavaScript de recorte e assinatura (`canvas.toDataURL()`, Cropper.js, Signature Pad) enviam a string precedida por `data:image/png;base64,`. Remova esse cabeçalho antes de passar para `['base64' => ...]` e, se quiser devolver outro Data URI pronto para `<img src="...">`, concatene o prefixo na saída:

```php
$dataUriRecebido = $_POST['assinatura']; // "data:image/png;base64,iVBORw0KGgo..."

// Remove "data:...;base64," caso esteja presente
$base64Limpo = preg_replace('/^data:[^;]+;base64,/i', '', $dataUriRecebido);

$convertido = $converter->convert(
    origin: ['base64' => $base64Limpo],
    format: 'webp',
    quality: 80,
);

$novoDataUri = 'data:image/webp;base64,' . $convertido['data'];
```

---

## Formas de Saída (`$destination` e `$filename`)

### 1. Salvar em um diretório

Se `$destination` for um caminho de pasta, a pasta é criada automaticamente (`0755`, recursiva) caso ainda não exista:

```php
$converter->convert(
    origin: 'entrada/foto.png',
    format: 'webp',
    destination: 'saida/2026/12',
    filename: 'capa-artigo',
);
// Grava em: saida/2026/12/capa-artigo.webp e retorna true
```

### 2. Passar o caminho completo do arquivo em `$destination`

Se `$destination` for uma string que já termina com `.` + a extensão final do formato escolhido, a classe extrai automaticamente o diretório e o nome do arquivo:

```php
$converter->convert(
    origin: 'entrada/foto.png',
    format: 'jpg',
    destination: 'saida/capa-final.jpg',
);
// Grava em: saida/capa-final.jpg e retorna true
```

> [!NOTE]
> Atenção ao usar aliases em `$format`: a extensão reconhecida no final de `$destination` é sempre a extensão canônica do formato. Por exemplo, `format: 'jpeg'` resolve internamente para `.jpg` — portanto `destination: 'saida/capa.jpg'` é tratado como arquivo, enquanto `'saida/capa.jpeg'` seria interpretado como nome de diretório.

### 3. Omitir `$destination` (`null`)

O comportamento padrão depende do tipo de `$origin`:

- **Se `$origin` for caminho em disco:** grava na **mesma pasta do arquivo de origem**, reutilizando o nome-base original se `$filename` também for `null`.
- **Se `$origin` for `['blob' => ...]`:** retorna `['data' => $binario]` em memória.
- **Se `$origin` for `['base64' => ...]`:** retorna `['data' => $base64]` em memória.

> [!WARNING]
> **Cuidado com sobrescrita:** se `$origin` for `'fotos/capa.jpg'`, `$format` for `'jpg'` (ou `'jpeg'`, que resolve para `.jpg`) e tanto `$destination` quanto `$filename` forem `null`, o arquivo convertido será gravado exatamente sobre `'fotos/capa.jpg'`, substituindo o original.

### 4. Retornar em memória (`['data' => 'blob'|'base64']`)

Você pode converter um arquivo do disco e receber o resultado diretamente em memória (ou converter um `blob` e pedir `base64` de volta):

```php
$resposta = $converter->convert(
    origin: 'entrada/foto.png',
    format: 'webp',
    destination: ['data' => 'base64'],
    filename: 'miniatura',
    quality: 80,
);

// $resposta === [
//     'data'     => 'UklGR...',
//     'filename' => 'miniatura.webp',
// ]
```

#### Servindo uma imagem ou `.zip` em memória direto na resposta HTTP

Retornar `['data' => 'blob']` permite transmitir imagens convertidas sob demanda ou pacotes `.zip` sem gravar arquivos públicos no disco. Como `output => 'zip'` retorna a imagem direta (e não um `.zip`) quando o PDF possui ou tem selecionada apenas 1 página (veja o [Capítulo 04](04-pdf.md)), defina o `Content-Type` pela extensão de `$arquivo['filename']`:

```php
$arquivo = $converter->convert(
    origin: 'relatorios/mensal.pdf',
    format: 'png',
    destination: ['data' => 'blob'],
    filename: 'relatorio-paginas',
    pdf: [
        'pages'  => 'all',
        'dpi'    => 150,
        'output' => 'zip',
    ],
);

$mime = pathinfo($arquivo['filename'], PATHINFO_EXTENSION) === 'zip'
    ? 'application/zip'
    : 'image/png';

header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . $arquivo['filename'] . '"');
header('Content-Length: ' . strlen($arquivo['data']));
echo $arquivo['data'];
exit;
```

### 5. Salvar `blob` ou `base64` direto em disco

Quando `$origin` é um array (`blob` ou `base64`) e `$destination` aponta para o disco, **`$filename` é obrigatório** (a menos que `$destination` já termine com `nome.extensao`):

```php
$converter->convert(
    origin: ['blob' => $bytes],
    format: 'png',
    destination: 'uploads/salvos',
    filename: 'assinatura',
);
```

### Resumo rápido: o que `convert()` retorna em cada combinação

| Tipo de `$origin` | Valor de `$destination` | Exige `$filename`? | Onde grava / O que `convert()` retorna |
| :--- | :--- | :--- | :--- |
| `'pasta/foto.png'` | `null` | Não | Grava `pasta/foto.<ext>` em disco e retorna `true` |
| `'pasta/foto.png'` | `'saida'` | Não | Grava `saida/foto.<ext>` em disco e retorna `true` |
| `'pasta/foto.png'` | `['data' => 'blob']` | Não (opcional) | Não grava em disco; retorna `['data' => $bytes]` (com `'filename'` se `$filename` foi informado, ou sempre em saídas multi-página/quadro) |
| `['blob' => $b]` | `null` | Não | Não grava em disco; retorna `['data' => $bytes]` |
| `['base64' => $s]` | `null` | Não | Não grava em disco; retorna `['data' => $base64]` |
| `['blob' => $b]` ou `['base64' => $s]` | `'saida'` | **Sim** | Grava `saida/<filename>.<ext>` em disco e retorna `true` |

---

## Regras para `$filename` e `getFilename()`

- **Proibição de barras:** `$filename` não pode conter `/` nem `\` (lança `InvalidArgumentException`). Diretórios devem ir sempre em `$destination`.
- **Preservação de pontos no nome:** se você passar `filename: 'foto.png'`, a extensão `.png` é removida antes de anexar a nova extensão. Porém, se o sufixo após o ponto **não** for um formato conhecido em `FORMATS` (por exemplo, `filename: 'relatorio.v2'`), o nome completo é preservado, gerando `relatorio.v2.webp`.
- **Consultando o arquivo gravado (`getFilename()`):** após uma conversão salva em disco, `$converter->getFilename()` retorna o nome e o diretório utilizados:

```php
$info = $converter->getFilename();
// Arquivo único ou ZIP: ['filename' => 'capa-artigo.webp', 'path' => 'saida/2026/12/']
// Múltiplos arquivos ('files'): ['filename' => ['doc-1.png', 'doc-2.png'], 'path' => 'saida/']
// Saída em memória (blob/base64): null
```

---

## Removendo o Arquivo Original (`delete: true`)

Passar `delete: true` remove o arquivo de origem em disco somente depois que o novo arquivo foi gravado com sucesso:

```php
$converter->convert(
    origin: 'uploads/bruto.png',
    format: 'webp',
    destination: 'uploads/otimizados',
    delete: true,
);
```

Regras importantes do `delete: true`:

1. **Nunca apaga quando o destino é em memória** (`['data' => 'blob'|'base64']`).
2. **Não apaga quando a saída sobrescreveu o próprio caminho da origem** (`realpath($origin) === realpath($filename)`).
3. **Rollback em falha de exclusão (imagem simples):** se o novo arquivo for salvo mas o sistema operacional impedir a exclusão do original, o arquivo recém-convertido é removido e uma `RuntimeException` é lançada.
4. **Atenção em extrações parciais:** em PDFs e animações, `delete: true` apaga o arquivo de origem inteiro mesmo que você tenha selecionado apenas 1 página ou 1 quadro.

---

[← Anterior: 01 — Instalação e Frameworks](01-installation-and-frameworks.md) | [Índice da Wiki](README.md) | [Próximo: 03 — Opções de Imagem →](03-image-options.md)
