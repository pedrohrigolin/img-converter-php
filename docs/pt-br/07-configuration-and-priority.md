# 07 — Configuração e Prioridade

> **Language / Idioma:** [English](../en/07-configuration-and-priority.md) | **[🟢 Português]**

[← Anterior: 06 — Listas de Arquivos](06-lists.md) | [Índice da Wiki](README.md) | [Próximo: 08 — Erros e Diagnóstico →](08-errors-and-diagnostics.md)

---

## Regra de Prioridade

Toda opção usada durante `convert()` obedece sempre à mesma hierarquia:

1. **Argumento passado na chamada `convert(...)`** (maior prioridade);
2. **Configuração definida no construtor `new Imgconverter($config)` ou em `$converter->initialize($config)`**;
3. **Valor padrão interno da classe** (menor prioridade).

```php
$converter = new Imgconverter([
    'format'  => 'webp',
    'quality' => 80,
]);

// Usa format = 'webp' e quality = 80 da configuração
$converter->convert(
    origin: 'foto1.png',
    destination: 'saida',
);

// Sobrescreve apenas quality = 95 nesta chamada; format continua 'webp'
$converter->convert(
    origin: 'foto2.png',
    destination: 'saida',
    quality: 95,
);
```

---

## Todas as Chaves de `initialize()` (e do Construtor)

As chaves do array `$config` não diferenciam maiúsculas de minúsculas. Chaves omitidas em chamadas subsequentes a `initialize()` **mantêm o valor já configurado** (não voltam ao padrão sozinhas), enquanto o histórico de `getLibraries()` e de `display_errors()` é limpo.

| Chave | Tipo aceito | Padrão inicial | Descrição |
| :--- | :--- | :--- | :--- |
| `library` | `'imagick'`, `'gd'` ou `null` | `null` | Biblioteca preferida. Passe `null` para voltar à detecção automática (prefere Imagick quando ambas existem). |
| `strict` | `bool` | `false` | Quando `true`, proíbe o fallback automático para a outra biblioteca caso a escolhida não suporte a conversão. |
| `brightness` | `int\|float` (ou string numérica) | `127.5` | Limiar de luminância (`0`–`255`) para escolha automática entre fundo preto (acima do limiar) e fundo branco. |
| `allowSvg` | `bool` | `false` | Habilita entradas `image/svg+xml` quando `true`. |
| `allowPostScript` | `bool` | `false` | Habilita entradas PostScript/EPS (`application/postscript`, `image/eps`, etc.) quando `true`. |
| `format` | `?string` | `null` | Formato de saída padrão. |
| `destination` | `string\|array\|null` | `null` | Destino padrão (diretório, arquivo ou `['data' => 'blob'\|'base64']`). |
| `filename` | `?string` | `null` | Nome-base padrão do arquivo de saída. |
| `quality` | `?int` | `null` (`100` ao converter) | Qualidade padrão de compressão. |
| `background` | `?string` | `null` (`''` ao converter) | Cor de fundo padrão. |
| `delete` | `?bool` | `null` (`false` ao converter) | Remoção padrão do arquivo original após salvar em outro caminho no disco. |
| `pdf` | `array` | *(ver [Cap. 04](04-pdf.md))* | Mescla opções padrão de PDF (`size`, `width`, `height`, `orientation`, `resize`, `bestfit`, `enlarge`, `dpi`, `pages`, `output`). |
| `animation` | `array` | *(ver [Cap. 05](05-animated-gif-and-webp.md))* | Mescla opções padrão de animação (`frames`, `output`, `delay`, `loop`). |

> [!TIP]
> Em `pdf`, se você havia configurado `'width'` e `'height'` manuais e depois chamar `initialize(['pdf' => ['size' => 'a4']])` (ou passar `pdf: ['size' => 'a4']` no `convert()`) sem informar `width`/`height`, as medidas manuais anteriores são zeradas para que o preset `'a4'` passe a valer.

---

## Processamento em Lote Reaproveitando a Mesma Instância

Como `convert()` nunca suja a configuração interna da instância, o padrão ideal para converter dezenas ou centenas de arquivos é configurar os padrões uma única vez e chamar `convert()` dentro do loop:

```php
$converter = new Imgconverter([
    'format'      => 'webp',
    'destination' => 'catalogo/otimizadas',
    'quality'     => 82,
]);

foreach (glob('catalogo/brutas/*.{png,jpg,jpeg}', GLOB_BRACE) as $caminho) {
    $converter->convert(
        origin: $caminho,
    );
}
```

> [!WARNING]
> **Cuidado com colisões de nome de saída em loops de lote:**
> - **Não fixe `'filename'` no `initialize()`:** se você definir `'filename' => 'produto'` na configuração global e não passar um `filename` diferente a cada iteração, todas as imagens serão gravadas sobre `catalogo/otimizadas/produto.webp`.
> - **Arquivos com o mesmo nome-base e extensões diferentes (`foto.png` e `foto.jpg`):** mesmo com `'filename' => null`, ambos geram `catalogo/otimizadas/foto.webp` (o segundo sobrescreve o primeiro) — e, se `delete: true` estiver ativo, **as duas origens serão apagadas**, perdendo a primeira imagem. Quando a pasta puder conter nomes-base repetidos, passe um `filename` único por arquivo (por exemplo, incluindo a extensão original como `foto-png` e `foto-jpg`; veja a [Receita 7 no Capítulo 10](10-recipes-and-use-cases.md)).

---

## Como Redefinir Opções em uma Instância Já Configurada

Como `initialize()` mescla novas opções sobre o estado atual da instância, use `null` (ou os valores padrão) quando quiser desfazer uma configuração anterior sem criar um novo objeto:

```php
// 1. Voltar a escolha de biblioteca para a detecção automática:
$converter->initialize([
    'library' => null,
]);

// 2. Desativar um tamanho manual de PDF (width/height) trocando para preset A4,
//    ou voltar para PDF do tamanho exato da imagem:
$converter->initialize([
    'pdf' => [
        'size'   => null,
        'width'  => 0,
        'height' => 0,
    ],
]);

// 3. Voltar delay e loop de animações para preservar os valores originais da entrada:
$converter->initialize([
    'animation' => [
        'frames' => null,
        'output' => null,
        'delay'  => null,
        'loop'   => null,
    ],
]);
```

---

## Escolha de Biblioteca, Fallback (`strict`) e `getLibraries()`

Você pode preferir o GD para imagens comuns e deixar o Imagick assumir automaticamente apenas quando o formato exigir (como HEIC, ICO, PDF, animações ou listas):

```php
$converter = new Imgconverter([
    'library' => 'gd',
    'strict'  => false,
]);

// PNG -> JPG: o GD suporta, então usa GD
$converter->convert(
    origin: 'foto.png',
    format: 'jpg',
    destination: 'saida',
);
print_r($converter->getLibraries());
// ['chosenLibrary' => 'Gd', 'usedLibrary' => 'Gd']

// PNG -> ICO: o GD não suporta ICO; como strict é false, faz fallback para Imagick apenas nesta chamada
$converter->convert(
    origin: 'foto.png',
    format: 'ico',
    destination: 'saida',
);
print_r($converter->getLibraries());
// ['chosenLibrary' => 'Gd', 'usedLibrary' => 'Imagick']

// Próxima chamada PNG -> WEBP: volta a usar GD normalmente!
$converter->convert(
    origin: 'foto.png',
    format: 'webp',
    destination: 'saida',
);
print_r($converter->getLibraries());
// ['chosenLibrary' => 'Gd', 'usedLibrary' => 'Gd']
```

Se `strict: true` estivesse ativo na segunda chamada acima, o conversor lançaria `RuntimeException` (`The Gd library cannot convert the image, try to use Imagick!`) em vez de trocar de biblioteca.

Quando `library` permanece `null` (detecção automática), `chosenLibrary` retorna `''` (string vazia) e `usedLibrary` informa `'Imagick'` ou `'Gd'`.

---

[← Anterior: 06 — Listas de Arquivos](06-lists.md) | [Índice da Wiki](README.md) | [Próximo: 08 — Erros e Diagnóstico →](08-errors-and-diagnostics.md)
