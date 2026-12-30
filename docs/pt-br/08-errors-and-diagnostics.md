# 08 — Erros e Diagnóstico

> **Language / Idioma:** [English](../en/08-errors-and-diagnostics.md) | **[🟢 Português]**

[← Anterior: 07 — Configuração e Prioridade](07-configuration-and-priority.md) | [Índice da Wiki](README.md) | [Próximo: 09 — Segurança e Limitações →](09-security-and-limitations.md)

---

## Exceções Lançadas

A biblioteca sinaliza falhas lançando exceções nativas do PHP:

| Exceção | Quando é lançada |
| :--- | :--- |
| **`InvalidArgumentException`** | Argumentos estruturalmente inválidos: `$format` ausente/vazio, `$destination` resultante de booleano (`'1'` ou `''`), `$filename` contendo barras `/` ou `\` ou parâmetro inválido em `display_errors()`. |
| **`RuntimeException`** | Falhas operacionais, de ambiente ou de validação: nenhuma biblioteca carregada, extensão `zip` ou `mime_content_type` indisponível, opção inválida em `initialize()` / `$pdf` / `$animation`, arquivo inexistente, `base64` inválido ou MIME/formato de saída não aceito, página/quadro inexistente, dimensão acima do limite do formato, falha de escrita atômica ou falha ao excluir a origem. |

*(Além dessas duas exceções lançadas diretamente pela classe, falhas internas graves do ImageMagick durante decodificação ou composição podem propagar `ImagickException` ou `ImagickPixelException` — por isso recomenda-se capturar `\Throwable` ou `\Exception` na borda do seu serviço.)*

---

## Capturando Falhas e Lendo o Contexto com `display_errors()`

Durante uma conversão, a classe registra o contexto da operação (origem, MIME detectado, formato alvo, qualidade, bibliotecas escolhida/usada, caminho de destino e motivo da falha). Se a conversão termina com sucesso (ou quando `initialize()` é chamado), esse buffer de erro é limpo automaticamente.

Quando uma `RuntimeException` ocorre, você pode inspecionar o diagnóstico completo dentro do bloco `catch`:

### 1. Diagnóstico em JSON para logs internos (recomendado)

```php
use pedrohrigolin\ImgConverter\Imgconverter;

$converter = new Imgconverter();

try {
    $converter->convert(
        origin: 'uploads/entrada.png',
        format: 'webp',
        destination: 'saida/protegida',
        quality: 85,
    );
} catch (\Throwable $e) {
    // Registra o contexto estruturado no log da aplicação
    error_log($converter->display_errors('json'));
}
```

Exemplo de JSON retornado por `$converter->display_errors('json')` em uma falha de permissão de escrita:

```json
{
    "Original file:": "uploads/entrada.png",
    "Original file format:": "image/png",
    "Delete original file:": "FALSE",
    "Chosen name for the converted file:": "entrada.webp",
    "Destination for the file after conversion:": "saida/protegida/entrada.webp (file_put_contents(...): Failed to open stream: Permission denied)",
    "Conversion format:": "webp",
    "Conversion quality:": "85",
    "Used library:": "Imagick",
    "Error message:": "An error occurred while converting the file, please try again!",
    "Error type:": "Error converting the file!",
    "Error line:": "2882"
}
```

### Campos possíveis no relatório de `display_errors()`

Apenas os campos já preenchidos até o momento em que a falha ocorreu são incluídos na saída:

| Chave no JSON / Título no HTML | Significado |
| :--- | :--- |
| `Original file:` | Caminho normalizado da entrada, ou `Blob` / `Base64` para entradas em memória. |
| `Original file format:` | MIME real detectado por `mime_content_type()`. |
| `Delete original file:` | `TRUE` ou `FALSE` conforme o parâmetro `$delete` efetivo. |
| `Chosen name for the converted file:` | Nome final calculado (`nome.ext`) antes da gravação em disco. |
| `Destination for the file after conversion:` | Caminho completo onde a gravação ou exclusão falhou, acompanhado do motivo nativo do PHP quando disponível. |
| `Conversion format:` | Formato solicitado na chamada. |
| `Conversion quality:` | Qualidade efetiva da chamada. |
| `Background color:` | Cor de fundo solicitada (omitido quando vazio ou quando o formato preserva transparência). |
| `Chosen library:` | Biblioteca definida pelo usuário (`Imagick` ou `Gd`; omitido em detecção automática). |
| `Used library:` | Biblioteca efetivamente selecionada para executar a conversão. |
| `Error message:` | Mensagem descritiva do erro (a mesma de `$e->getMessage()`). |
| `Error type:` | Categoria curta do erro (ex.: `File not found!`, `File format not accepted!`, `Invalid PDF option.`). |
| `Error line:` | Linha interna de `Imgconverter.php` onde `fail()` foi acionado. |

### Integrando com Loggers Estruturados (Monolog / PSR-3 / Laravel `Log`)

Como `display_errors('json')` retorna uma string JSON válida, basta decodificá-la para passá-la como array de contexto ao seu logger PSR-3:

```php
try {
    $converter->convert(
        origin: $caminhoEntrada,
        format: 'avif',
        destination: $pastaDestino,
    );
} catch (\InvalidArgumentException $e) {
    // Erro de programação / parâmetro inválido enviado à chamada
    $logger->warning('Parâmetro inválido na conversão de imagem', [
        'exception' => $e->getMessage(),
    ]);
} catch (\Throwable $e) {
    // Falha operacional ou arquivo rejeitado: anexa o contexto completo do Imgconverter
    $contexto = json_decode($converter->display_errors('json') ?: '{}', true);

    $logger->error('Falha ao converter arquivo de mídia', [
        'exception'   => $e->getMessage(),
        'imgconverter' => $contexto,
    ]);
}
```

### 2. Saída em HTML (apenas em ambiente local de desenvolvimento)

Chamar `$converter->display_errors()` sem argumentos (`null`) imprime diretamente (`echo`) um painel HTML formatado com os campos preenchidos do erro (ou retorna `null` sem imprimir nada caso não exista erro registrado):

```php
try {
    $converter->convert(
        origin: 'inexistente.png',
        format: 'jpg',
    );
} catch (\RuntimeException $e) {
    // APENAS em ambiente local de desenvolvimento:
    $converter->display_errors();
}
```

> [!CAUTION]
> **Nunca chame `display_errors()` para exibir mensagens ao usuário final em produção.** O relatório expõe caminhos completos de diretórios do servidor, números de linha internos e mensagens brutas do sistema operacional. Em produção, registre `display_errors('json')` em log privado e mostre uma mensagem amigável genérica ao usuário.

---

[← Anterior: 07 — Configuração e Prioridade](07-configuration-and-priority.md) | [Índice da Wiki](README.md) | [Próximo: 09 — Segurança e Limitações →](09-security-and-limitations.md)
