# Wiki de Uso — `img-converter-php`

> **Language / Idioma:** [English](../en/README.md) | **[🟢 Português]**

Bem-vindo ao guia prático de uso do **`img-converter-php` (`v1.0.0`)**.

Esta Wiki é focada em **formas reais de uso** da classe `Imgconverter`: você pode começar pela conversão mais simples possível (`PNG → JPG` em três linhas) e avançar gradualmente até fluxos completos com arquivos em memória (`blob`/`base64`), uploads HTTP (`$_FILES`), documentos PDF paginados, animações GIF/WebP, mesclagem de listas heterogêneas e pipelines resilientes de produção.

Para a visão geral do projeto, arquitetura e ambientes testados, consulte o **[README em Português](../../README.pt-BR.md)**. Para diretrizes de contribuição, consulte o **[Guia de Contribuição](../../CONTRIBUTING.pt-BR.md)**.

---

## Panorama Geral

Todas as conversões passam pelo método `convert()`, combinando configuração reutilizável (`new Imgconverter($config)` ou `$converter->initialize($config)`) com argumentos por chamada:

- **1 arquivo de entrada** → outra imagem (`webp`, `avif`, `jpg`, `png`, `ico`, `tiff`, etc.), um documento `pdf`, páginas soltas ou um arquivo `.zip`.
- **1 PDF de entrada** (Imagick + Ghostscript) → páginas selecionadas salvas em novo `pdf`, empilhadas em uma imagem única (`stack`), compactadas em `zip` ou gravadas separadamente (`files`).
- **1 GIF ou WebP animado** (Imagick) → outra animação (`gif` ↔ `webp`), extração ou inversão de quadros, imagem estática congelada, tira vertical (`stack`), `pdf` multipágina, `zip` ou `files`.
- **Lista de entradas** (Imagick) → múltiplos arquivos, páginas de PDFs e quadros de animações unidos em um único **`pdf`**, **`gif`** ou **`webp`**.

---

## Trilha de Leitura Sugerida

- **Primeiros passos (Iniciante):** [Capítulo 01](01-installation-and-frameworks.md) → [Capítulo 02](02-inputs-and-outputs.md) → [Capítulo 03](03-image-options.md).
- **Documentos, animações e lotes (Intermediário):** [Capítulo 04 (PDF)](04-pdf.md) → [Capítulo 05 (GIF/WebP)](05-animated-gif-and-webp.md) → [Capítulo 06 (Listas)](06-lists.md).
- **Produção, arquitetura e receitas completas (Avançado):** [Capítulo 07 (Configuração)](07-configuration-and-priority.md) → [Capítulo 08 (Erros)](08-errors-and-diagnostics.md) → [Capítulo 09 (Segurança)](09-security-and-limitations.md) → [Capítulo 10 (Receitas Reais)](10-recipes-and-use-cases.md).

---

## Capítulos da Wiki

| Cap. | Documento | O que você encontra |
| :--- | :--- | :--- |
| **01** | [Instalação e Frameworks](01-installation-and-frameworks.md) | Sua primeira conversão (`PNG → JPG`), verificação do ambiente, uso sem Composer (`require_once`) ou via Composer (Packagist), e integração em PHP puro, CodeIgniter 3, Laravel e CodeIgniter 4. |
| **02** | [Entradas e Saídas](02-inputs-and-outputs.md) | Caminho, `blob`, `base64`, Data URIs de `<canvas>`, uploads `$_FILES` e downloads HTTP; destinos em disco e em memória; `getFilename()` e regras de `delete: true`. |
| **03** | [Opções de Imagem](03-image-options.md) | Formatos e aliases (`availableFormats()`), WebP/AVIF, fotos `HEIC`/`TIFF`/`PSD`, vetores `SVG`/`EPS` em alta DPI, escala de `quality`, cores de `background`, contraste automático (`brightness`) e `.ico`. |
| **04** | [Trabalhando com PDF](04-pdf.md) | Imagem para PDF (tamanho exato, presets `A4`/`Letter`, medidas customizadas em pontos como etiquetas e slides `16:9`, `enlarge`, `dpi`) e PDF para imagens/ZIP/novo PDF com filtragem e reordenação de páginas. |
| **05** | [GIF e WebP Animados](05-animated-gif-and-webp.md) | Conversão GIF ↔ WebP, ajuste de `delay` e `loop`, congelamento em 1 quadro, inversão de animação (*reverse*), storyboard em PDF, sprite sheet (`stack`), `zip` e `files`. |
| **06** | [Listas de Arquivos](06-lists.md) | Mesclagem de múltiplos PDFs, dossiês mistos (imagens + trechos de PDF + animações), transformação de PDF de slides em animação WebP/GIF e listas geradas em memória. |
| **07** | [Configuração e Prioridade](07-configuration-and-priority.md) | Todas as chaves de `initialize()`, hierarquia `argumento → configuração → padrão`, processamento em lote, redefinição de opções, fallback entre GD/Imagick (`strict`) e `getLibraries()`. |
| **08** | [Erros e Diagnóstico](08-errors-and-diagnostics.md) | Diferença entre `InvalidArgumentException` e `RuntimeException`, todos os campos de `display_errors('json')`, integração com logs estruturados e painel HTML de desenvolvimento. |
| **09** | [Segurança e Limitações](09-security-and-limitations.md) | Sobrescrita, `delete` parcial, rasterização de PDFs, limites de pixels, bloqueio de SVG/PostScript, `policy.xml`, validação completa de uploads de terceiros e proteção de logs. |
| **10** | [Receitas Práticas e Casos de Uso Reais](10-recipes-and-use-cases.md) | 7 fluxos completos prontos para adaptar: e-commerce multi-formato, avatar de `<canvas>`, dossiê PDF A4, preview + ZIP de PDF, otimização de GIF, PDF para slideshow animado e worker de fila/cron. |

---

**Próximo capítulo:** [01 — Instalação e Frameworks →](01-installation-and-frameworks.md)
