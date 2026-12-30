# 10 — Receitas Práticas e Casos de Uso Reais

> **Language / Idioma:** [English](../en/10-recipes-and-use-cases.md) | **[🟢 Português]**

[← Anterior: 09 — Segurança e Limitações](09-security-and-limitations.md) | [Índice da Wiki](README.md)

---

Este capítulo reúne **7 receitas completas de ponta a ponta** combinando os recursos vistos nos capítulos anteriores em cenários reais de aplicações web, APIs e rotinas de retaguarda.

---

## Receita 1 — Pipeline de E-commerce (`HEIC`/`PNG`/`JPG` → `AVIF` + `WebP` + `JPG` + `.ico`)

Ao cadastrar a foto de um produto (mesmo enviada em `.heic` de um iPhone ou `.png` com fundo transparente), gere de uma só vez as versões modernas para `<picture>`, o fallback JPEG com fundo branco garantido e um ícone `.ico`:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

function gerarMidiasProduto(string $arquivoOrigem, int $idProduto): array
{
    $pasta = __DIR__ . "/public/produtos/{$idProduto}";
    $base  = "produto-{$idProduto}";

    $converter = new Imgconverter([
        'destination' => $pasta,
        'filename'    => $base,
        'background'  => '#ffffff',
    ]);

    // 1. AVIF e WebP preservando transparência quando existir
    $converter->convert(
        origin: $arquivoOrigem,
        format: 'avif',
        quality: 75,
    );

    $converter->convert(
        origin: $arquivoOrigem,
        format: 'webp',
        quality: 82,
    );

    // 2. Fallback universal em JPG (aplica o fundo #ffffff caso a entrada seja transparente)
    $converter->convert(
        origin: $arquivoOrigem,
        format: 'jpg',
        quality: 85,
    );

    // 3. Ícone de atalho / preview compacto (reduz automaticamente para <= 256x256 no Imagick)
    $converter->convert(
        origin: $arquivoOrigem,
        format: 'ico',
        filename: "{$base}-thumb",
    );

    return [
        'avif' => "{$pasta}/{$base}.avif",
        'webp' => "{$pasta}/{$base}.webp",
        'jpg'  => "{$pasta}/{$base}.jpg",
        'ico'  => "{$pasta}/{$base}-thumb.ico",
    ];
}
```

---

## Receita 2 — Recorte de `<canvas>` / Assinatura Digital em Base64

Quando o front-end envia uma imagem recortada pelo usuário (Cropper.js) ou uma assinatura desenhada em `<canvas>` via JSON (`data:image/png;base64,...`), limpe o prefixo Data URI, converta para WebP leve em disco ou devolva em memória:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

function salvarRecorteCanvas(string $dataUri, string $pastaDestino, string $nomeArquivo): array
{
    if (!preg_match('/^data:image\/[a-z0-9.+-]+;base64,(.+)$/i', $dataUri, $partes)) {
        throw new \InvalidArgumentException('Formato de Data URI inválido.');
    }

    $converter = new Imgconverter();

    $converter->convert(
        origin: ['base64' => $partes[1]],
        format: 'webp',
        destination: $pastaDestino,
        filename: $nomeArquivo,
        quality: 85,
    );

    return $converter->getFilename();
}
```

---

## Receita 3 — Dossiê Único em PDF A4 (Fotos + Páginas Selecionadas de PDFs)

Ideal para sistemas jurídicos, RH, imobiliárias e reembolsos corporativos onde o cliente envia fotos de comprovantes (algumas em retrato, outras deitadas em paisagem) junto com PDFs de múltiplas páginas:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

$converter->convert(
    origin: [
        'uploads/capa-requerimento.png',
        'uploads/rg-frente.jpg',
        'uploads/comprovante-paisagem.heic',
        // Pinça apenas as páginas 1 e 4 do contrato original
        [
            'path'  => 'uploads/contrato-assinado.pdf',
            'pages' => [1, 4],
        ],
        // Inclui todas as páginas do extrato anexo
        'uploads/extrato.pdf',
    ],
    format: 'pdf',
    destination: 'storage/dossies',
    filename: 'dossie-cliente-2026',
    quality: 88,
    background: 'white',
    pdf: [
        'size'        => 'a4',
        'orientation' => 'auto', // gira a folha A4 automaticamente para fotos em paisagem
        'dpi'         => 150,
        'resize'      => true,
        'bestfit'     => true,
        'enlarge'     => false,
    ],
);
```

---

## Receita 4 — Capa de Pré-visualização + Download ZIP de Todas as Páginas de um PDF

Em portais de documentos ou bibliotecas digitais, gere uma imagem leve da primeira página para exibir na vitrine e ofereça um endpoint que exporta todas as páginas em WebP dentro de um `.zip` gerado em memória:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

// 1. No upload do PDF: salva a miniatura da página 1 em disco
$converter->convert(
    origin: 'acervo/catalogo-2026.pdf',
    format: 'webp',
    destination: 'public/capas',
    filename: 'catalogo-2026-capa',
    quality: 80,
    pdf: [
        'pages' => 1,
        'dpi'   => 120,
    ],
);

// 2. Sob demanda na rota de download: gera o ZIP em memória (ou o .webp direto se o PDF tiver só 1 página)
$arquivo = $converter->convert(
    origin: 'acervo/catalogo-2026.pdf',
    format: 'webp',
    destination: ['data' => 'blob'],
    filename: 'catalogo-2026-paginas',
    quality: 82,
    pdf: [
        'pages'  => 'all',
        'dpi'    => 150,
        'output' => 'zip',
    ],
);

$mime = pathinfo($arquivo['filename'], PATHINFO_EXTENSION) === 'zip'
    ? 'application/zip'
    : 'image/webp';

header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . $arquivo['filename'] . '"');
header('Content-Length: ' . strlen($arquivo['data']));
echo $arquivo['data'];
```

---

## Receita 5 — Otimização de GIF Animado + Poster Estático para Lazy-Loading

Substitua GIFs pesados por WebP animado mantendo todos os quadros e extraia simultaneamente o primeiro quadro em JPEG para exibir como `poster` estático enquanto a página carrega (ou para usuários com `prefers-reduced-motion`):

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

// 1. Converte o GIF completo para WebP animado
$converter->convert(
    origin: 'midia/demo-produto.gif',
    format: 'webp',
    destination: 'public/midia',
    filename: 'demo-produto',
    quality: 80,
);

// 2. Extrai o 1º quadro como imagem estática leve para placeholder / poster
$converter->convert(
    origin: 'midia/demo-produto.gif',
    format: 'jpg',
    destination: 'public/midia',
    filename: 'demo-produto-poster',
    quality: 85,
    background: '#ffffff',
    animation: [
        'frames' => 1,
    ],
);
```

---

## Receita 6 — Transformando uma Apresentação PDF em Banner WebP Animado

Converta selecionadas páginas de um PDF de slides (intercaladas com uma tela final de chamada para ação em PNG) em um único banner WebP animado para redes internas ou vitrines:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

$converter->convert(
    origin: [
        [
            'path'  => 'marketing/oferta-semanal.pdf',
            'pages' => [1, 2, 3],
        ],
        'marketing/cta-final.png',
    ],
    format: 'webp',
    destination: 'public/banners',
    filename: 'vitrine-oferta',
    quality: 85,
    background: '#ffffff',
    pdf: [
        'dpi' => 144,
    ],
    animation: [
        'delay' => 2000, // 2 segundos em cada slide
        'loop'  => 0,    // repetição contínua
    ],
);
```

---

## Receita 7 — Worker de Fila / Cron em Lote com Isolamento de Falhas

Em rotinas agendadas que convertem uma fila de arquivos depositados em uma pasta `entrada/`, configure a instância uma vez, use `delete: true` para limpar apenas o que já foi convertido com sucesso e isole exceções por arquivo para que um item corrompido não interrompa o restante do lote:

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter([
    'format'      => 'webp',
    'destination' => __DIR__ . '/processados',
    'quality'     => 82,
    'delete'      => true,
]);

$relatorio = [
    'sucesso' => 0,
    'falhas'  => [],
];

if (!is_dir(__DIR__ . '/quarentena')) {
    mkdir(__DIR__ . '/quarentena', 0755, true);
}

foreach (glob(__DIR__ . '/fila-entrada/*') as $arquivo) {
    if (!is_file($arquivo)) {
        continue;
    }

    $nomeBase  = pathinfo($arquivo, PATHINFO_FILENAME);
    $extensao  = pathinfo($arquivo, PATHINFO_EXTENSION);
    $nomeUnico = $extensao !== '' ? "{$nomeBase}-{$extensao}" : $nomeBase;

    try {
        $converter->convert(
            origin: $arquivo,
            filename: $nomeUnico,
        );
        $relatorio['sucesso']++;
    } catch (\Throwable $e) {
        // Registra o diagnóstico completo e move o arquivo problemático para quarentena
        $relatorio['falhas'][] = json_decode($converter->display_errors('json') ?: '{}', true);
        @rename($arquivo, __DIR__ . '/quarentena/' . basename($arquivo));
    }
}
```

> [!NOTE]
> **Por que passar um `filename` único por arquivo (`foto-png`, `foto-jpg`):** se a pasta de entrada contiver dois arquivos com o mesmo nome-base e extensões diferentes (`foto.png` e `foto.jpg`), omitir `filename` faria ambos gerarem `processados/foto.webp` (sobrescrevendo o primeiro resultado) e, com `delete: true`, **as duas origens seriam apagadas**. Incluir a extensão original no nome de saída evita a colisão e a perda do primeiro arquivo.

---

[← Anterior: 09 — Segurança e Limitações](09-security-and-limitations.md) | [Índice da Wiki](README.md)
