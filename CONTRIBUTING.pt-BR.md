# Guia de Contribuição

> **Language / Idioma:** [English](CONTRIBUTING.md) | **[🟢 Português]**

Obrigado pelo interesse em contribuir com o **`img-converter-php`**. Este documento descreve como reportar bugs, propor melhorias, seguir o padrão de código e documentação do projeto e formatar seus commits e Pull Requests.

---

## 1. Como Reportar Bugs

Antes de abrir uma nova Issue em **[GitHub Issues](https://github.com/pedrohrigolin/img-converter-php/issues)**, verifique se o comportamento já não está documentado na seção de **[Limitações e Segurança](README.pt-BR.md#-limitações-e-segurança)** ou no **[Capítulo 09 da Wiki](docs/pt-br/09-security-and-limitations.md)** (como rasterização de PDFs, não preservação de animações no GD ou sobrescrita quando `$destination` é omitido).

Ao relatar um bug, inclua:

1. **Ambiente:** sistema operacional, versão exata do PHP (`php -v`) e SAPI utilizado (CLI, PHP-FPM, Apache);
2. **Extensões de imagem:** versão do `ext-imagick` + ImageMagick + Ghostscript (`gs --version`) e/ou configuração do `ext-gd` (`php --ri imagick` e `php --ri gd`);
3. **Código mínimo reproduzível:** chamada exata a `initialize()` e `convert()`, indicando formato e dimensões aproximadas do arquivo de entrada;
4. **Diagnóstico obtido:** mensagem da exceção capturada e, se disponível, o retorno de `display_errors('json')` (remova caminhos privados do seu servidor antes de publicar).

> [!CAUTION]
> Se você encontrar uma **vulnerabilidade de segurança**, evite publicar payloads exploráveis em Issues abertas com dados sensíveis; descreva o vetor técnico de forma responsável indicando as condições necessárias para reprodução.

---

## 2. Como Propor Mudanças e Novas Funcionalidades

Para mudanças de API pública, novos parâmetros em `convert()` / `initialize()` ou alterações de comportamento padrão, abra primeiro uma Issue descrevendo o caso de uso e o impacto de compatibilidade antes de desenvolver um Pull Request extenso.

Diretrizes de escopo do projeto:

- **Arquivo único e zero dependências externas:** toda a biblioteca deve permanecer contida em `Imgconverter.php`, dependendo exclusivamente do PHP `>= 8.0` e de extensões nativas/padrão (`fileinfo`, `imagick`, `gd`, `zip`, `zlib`).
- **Compatibilidade retroativa:** mantenha o namespace `pedrohrigolin\ImgConverter` **e** o `class_alias()` global `Imgconverter` ao final do arquivo para não quebrar projetos em CodeIgniter 3 ou scripts sem namespace.

---

## 3. Padrão de Código e Documentação

### Código (`Imgconverter.php`)

- **Compatibilidade com PHP 8.0+:** não utilize sintaxes exclusivas do PHP 8.1+ (como `readonly`, enums, interseção de tipos, `never` nativo em assinaturas ou `First-class callable syntax`) para preservar a execução em PHP 8.0.
- **Isolamento de estado por chamada:** `convert()` nunca deve sobrescrever propriedades de configuração do objeto (`$this->library`, `$this->pdf`, `$this->animation`, `$this->params`). Resoluções e fallbacks devem viver em variáveis locais da chamada.
- **Segurança por padrão:** entradas potencialmente perigosas (como SVG e PostScript/EPS) permanecem desativadas por padrão, nomes de arquivo (`$filename`) não devem aceitar separadores de diretório (`/` ou `\`) e gravações em disco devem usar escrita atômica via `saveFile()`.
- **Comentários e docblocks em inglês:** todo docblock e comentário interno dentro de `Imgconverter.php` deve ser escrito em **inglês**, descrevendo shapes de arrays (`array{...}`) compatíveis com o Intelephense, `@param`, `@return` e `@throws` reais (sem comentários óbvios que apenas repetem a linha seguinte).
- **Verificação de sintaxe:** antes de enviar qualquer alteração em PHP, valide a sintaxe com:
  ```bash
  php -l Imgconverter.php
  ```

### Documentação bilíngue

- **Inglês como idioma principal e paridade obrigatória:** toda alteração que afete uso, opções, requisitos ou limitações deve atualizar os dois idiomas no mesmo Pull Request:
  - `README.md` ↔ `README.pt-BR.md`
  - `CONTRIBUTING.md` ↔ `CONTRIBUTING.pt-BR.md`
  - `docs/en/*.md` ↔ `docs/pt-br/*.md`
- **Fidelidade ao código:** documente apenas comportamentos, valores padrão e exceções que realmente existam em `Imgconverter.php`.
- **Estilo dos exemplos:** nos exemplos de `convert()`, prefira argumentos nomeados, um por linha.

---

## 4. Fluxo de Pull Request e Padrão de Commits

### Passo a passo

1. Faça um fork de `https://github.com/pedrohrigolin/img-converter-php` e clone-o localmente:
   ```bash
   git clone https://github.com/<seu-usuario>/img-converter-php.git
   cd img-converter-php
   ```
2. Crie uma branch descritiva a partir da branch principal (`feat/nome-do-recurso`, `fix/descricao-curta`, `docs/ajuste-wiki`).
3. Realize as alterações mantendo os commits focados e verifique `php -l Imgconverter.php`.
4. Envie sua branch (`git push origin <sua-branch>`) e abra o Pull Request descrevendo claramente o problema resolvido e os ambientes em que você validou a mudança.

### Mensagens de commit (Conventional Commits em inglês)

Todas as mensagens de commit devem ser escritas em **inglês**, seguindo o padrão **Conventional Commits** (`feat`, `fix`, `docs`, `refactor`, `chore`):

```text
fix(animation): apply custom delay when converting single animated files

Why
- The delay option in $animation was validated but only applied when
  building animations from an input list.

What
- Apply ticks-per-second and centisecond delay to frames in
  convertFrames() whenever $options['delay'] is not null.
```

### Checklist antes de abrir o PR

- [ ] `php -l Imgconverter.php` executado sem erros de sintaxe
- [ ] Compatibilidade com PHP 8.0+ e `class_alias` global `Imgconverter` preservadas
- [ ] Docblocks e comentários internos de `Imgconverter.php` em inglês e sincronizados com o código
- [ ] Paridade bilíngue mantida entre arquivos em inglês (`README.md`, `CONTRIBUTING.md`, `docs/en/`) e português (`README.pt-BR.md`, `CONTRIBUTING.pt-BR.md`, `docs/pt-br/`)
- [ ] Links relativos, seletores de idioma e barras de navegação da Wiki conferidos nos dois idiomas
