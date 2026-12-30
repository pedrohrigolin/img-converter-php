# 09 — Segurança e Limitações

> **Language / Idioma:** [English](../en/09-security-and-limitations.md) | **[🟢 Português]**

[← Anterior: 08 — Erros e Diagnóstico](08-errors-and-diagnostics.md) | [Índice da Wiki](README.md) | [Próximo: 10 — Receitas Práticas e Casos de Uso Reais →](10-recipes-and-use-cases.md)

---

## Limitações e Comportamentos que Exigem Atenção

### 1. Saída sem `$destination` pode sobrescrever o arquivo de origem

Quando `$origin` é um caminho em disco e `$destination` fica `null`, a saída é gravada na mesma pasta do arquivo original usando o mesmo nome-base. Se a extensão final do formato escolhido coincidir com a extensão da origem (por exemplo, `foto.jpg` → `'jpg'`/`'jpeg'`, `documento.pdf` → `'pdf'` ou `anim.gif` → `'gif'`) e você não definir outro `$filename`, **o arquivo original será sobrescrito no local**.

- **Como evitar:** informe sempre um diretório dedicado em `$destination` ou um novo `$filename` quando quiser preservar o arquivo de entrada.
- *(Nota: no modo de lista, a classe bloqueia automaticamente qualquer saída que coincidiria com um dos arquivos de entrada.)*

### 2. `delete: true` apaga a origem mesmo em extrações parciais

O parâmetro `delete: true` remove o arquivo de entrada após gravar o resultado em outro caminho no disco — **mesmo quando apenas parte do conteúdo foi utilizada**:

- Extrair somente a página `1` de um PDF de 50 páginas com `delete: true` apagará o PDF de 50 páginas;
- Extrair somente o quadro `1` de um GIF animado com `delete: true` apagará o GIF inteiro.

Use `delete: true` apenas em fluxos descartáveis (como arquivos temporários recém-enviados) onde o arquivo de origem não precisa mais existir.

### 3. Todo PDF é rasterizado (mesmo em `PDF → PDF`)

A leitura de PDFs passa pelo Ghostscript via Imagick, convertendo cada página em uma matriz de pixels na densidade `dpi` configurada (padrão `72`). Isso implica que:

- Textos selecionáveis, fontes embutidas, gráficos vetoriais, links clicáveis, marcadores e campos de formulário **não são preservados como vetores** — cada página vira uma imagem;
- Em `72` DPI (padrão), textos pequenos ficam serrilhados; para documentos de leitura, use `pdf: ['dpi' => 150]` ou `pdf: ['dpi' => 300]` (ciente do aumento proporcional no consumo de RAM e tamanho final).

### 4. PDFs danificados podem sair incompletos

Se um PDF corrompido ou truncado for lido com `pages => 'all'`, o Ghostscript pode decodificar apenas as páginas iniciais legíveis (emitindo avisos em `stderr`) sem lançar exceção fatal ao Imagick, resultando em uma saída com menos páginas do que o documento original aparentava ter.

### 5. GD não preserva animação nem transparência em GIF

- **Animações:** sem a extensão Imagick instalada, converter um GIF ou WebP animado não gera erro — o GD decodifica apenas um quadro e gera uma imagem parada. O erro ocorre ao passar `$animation`, ou quando o Imagick está instalado, mas a configuração usa `library: 'gd'` com `strict: true` e a saída é animada (`gif` ou `webp`).
- **Transparência em GIF no GD:** ao salvar em `gif` pelo GD, imagens com canal alfa são achatadas sobre `$background` (ou sobre o fundo automático por contraste), pois o encoder GIF do GD não preserva transparência alfa.

### 6. Limites máximos de pixels no modo `stack`

Ao empilhar várias páginas de PDF ou quadros de animação em uma única tira vertical (`output => 'stack'`), o formato de destino impõe limites máximos de dimensão:

| Formato | Limite verificado pela classe | Alternativa recomendada |
| :--- | :--- | :--- |
| `webp` | `16.383` px | Usar `png`, `pdf`, `output => 'zip'`/`'files'` ou menos páginas/quadros |
| `jpg` | `65.500` px | Usar `png`, `pdf` ou `output => 'zip'`/`'files'` |
| `gif` | `65.535` px | Usar `png`, `output => 'animate'` ou `output => 'zip'`/`'files'` |
| `avif` | `65.535` px | Usar `png` ou `output => 'zip'`/`'files'` |

---

## Segurança ao Processar Uploads de Terceiros

### 1. Validação por MIME real (proteção contra extensão falsa)

A classe nunca confia na extensão do arquivo de entrada: ela inspeciona a assinatura binária real usando `mime_content_type()` (inclusive para `blob` e `base64`, gravados em `tmpfile()`). Se um atacante renomear um script `.php`, `.html` ou executável para `avatar.png`, a conversão é recusada antes mesmo de acionar o GD ou o Imagick.

### 2. Mantenha `allowSvg` e `allowPostScript` desativados

Por padrão, `allowSvg` e `allowPostScript` são `false` e rejeitam entradas `image/svg+xml` e PostScript/EPS mesmo quando o ImageMagick do servidor suporta esses formatos:

- **SVG** é baseado em XML e pode acionar leitura de recursos externos (SSRF/XXE) ou consumo excessivo de memória em renderizadores (`librsvg`/ImageMagick);
- **PostScript/EPS** é uma linguagem interpretada pelo Ghostscript com histórico recorrente de vulnerabilidades graves ao processar arquivos maliciosos.

Só ative essas flags para ativos internos e confiáveis sob controle da própria aplicação.

### 3. Proteja o servidor contra *decompression bombs* (`policy.xml` e validação prévia)

Um arquivo de poucos kilobytes enviado por um usuário mal-intencionado pode declarar dimensões de dezenas de milhares de pixels e esgotar vários gigabytes de RAM ao ser descomprimido na memória. Ao aceitar uploads externos:

1. **Limite o tamanho do arquivo no upload** (PHP `upload_max_filesize` / validação da camada HTTP);
2. **Inspecione dimensões antes de converter** (por exemplo, com `getimagesize()` para formatos raster comuns) rejeitando larguras/alturas absurdas para o seu caso de uso;
3. **Endureça o `/etc/ImageMagick-*/policy.xml` do servidor**, definindo tetos explícitos de recursos (`memory`, `map`, `width`, `height`, `area`, `disk` e `time`) e desabilitando coders desnecessários:

```xml
<policymap>
  <policy domain="resource" name="memory" value="256MiB"/>
  <policy domain="resource" name="map" value="512MiB"/>
  <policy domain="resource" name="width" value="16KP"/>
  <policy domain="resource" name="height" value="16KP"/>
  <policy domain="resource" name="area" value="128MP"/>
  <policy domain="resource" name="disk" value="1GiB"/>
  <policy domain="resource" name="time" value="30"/>
</policymap>
```

### 4. Caminhos de saída (`$destination` vs. `$filename`)

- A classe **bloqueia automaticamente** qualquer `/` ou `\` dentro de `$filename` (`InvalidArgumentException`), impedindo *path traversal* pelo nome do arquivo.
- Já `$destination` aceita caminhos de diretórios por definição (e cria pastas inexistentes com `mkdir(..., 0755, true)`). Portanto, **`$destination` deve ser sempre definido pela sua aplicação**, nunca concatenado diretamente a partir de parâmetros enviados pelo cliente sem validação estrita.

### 5. Não exponha `display_errors()` ao usuário final

`display_errors()` (tanto em HTML quanto em JSON) foi feito para diagnóstico do desenvolvedor e revela estrutura interna de diretórios, linha do código-fonte e mensagens do sistema operacional. Registre o retorno de `display_errors('json')` apenas em logs internos do servidor e retorne mensagens genéricas na interface pública.

---

## Exemplo Completo: Endpoint Seguro de Upload de Imagem

O exemplo abaixo reúne todas as práticas recomendadas para processar um upload público com segurança:

```php
<?php

require_once __DIR__ . '/Imgconverter.php';

use pedrohrigolin\ImgConverter\Imgconverter;

function processarAvatarUpload(array $arquivo): string
{
    if (($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new \RuntimeException('Falha no envio do arquivo.');
    }

    // 1. Confirma que o arquivo veio de um upload HTTP legítimo e respeita 8 MiB
    $tmp = $arquivo['tmp_name'];
    if (!is_uploaded_file($tmp) || filesize($tmp) > 8 * 1024 * 1024) {
        throw new \RuntimeException('Arquivo inválido ou acima do limite permitido.');
    }

    // 2. Valida dimensões máximas antes de descomprimir (ex.: máx. 6000x6000 / 25 MP)
    $dimensoes = @getimagesize($tmp);
    if ($dimensoes === false) {
        throw new \RuntimeException('Não foi possível ler as dimensões da imagem.');
    }

    [$largura, $altura] = $dimensoes;
    if ($largura > 6000 || $altura > 6000 || ($largura * $altura) > 25_000_000) {
        throw new \RuntimeException('As dimensões da imagem excedem o limite permitido.');
    }

    // 3. Destino fixo controlado pelo servidor e nome aleatório seguro (sem usar $_FILES['name'])
    $pastaDestino = __DIR__ . '/storage/public/avatars';
    $nomeSeguro   = bin2hex(random_bytes(16));

    $converter = new Imgconverter([
        'allowSvg'        => false,
        'allowPostScript' => false,
    ]);

    try {
        $converter->convert(
            origin: $tmp,
            format: 'webp',
            destination: $pastaDestino,
            filename: $nomeSeguro,
            quality: 82,
        );
    } catch (\Throwable $e) {
        // 4. Registra detalhes internos apenas no log privado do servidor
        error_log($converter->display_errors('json'));
        throw new \RuntimeException('Não foi possível processar a imagem enviada.');
    }

    return $nomeSeguro . '.webp';
}
```

---

[← Anterior: 08 — Erros e Diagnóstico](08-errors-and-diagnostics.md) | [Índice da Wiki](README.md) | [Próximo: 10 — Receitas Práticas e Casos de Uso Reais →](10-recipes-and-use-cases.md)
