# Contribution Guide

> **Language / Idioma:** **[🟢 English]** | [Português](CONTRIBUTING.pt-BR.md)

Thank you for your interest in contributing to **`img-converter-php`**. This guide explains how to report bugs, propose enhancements, follow the project's code and documentation conventions, and format your commits and Pull Requests.

---

## 1. Reporting Bugs

Before opening a new Issue on **[GitHub Issues](https://github.com/pedrohrigolin/img-converter-php/issues)**, check whether the behavior is already covered under **[Limitations and Security](README.md#-limitations-and-security)** or **[Wiki Chapter 09](docs/en/09-security-and-limitations.md)** (such as PDF rasterization, GD not preserving animations, or in-place overwriting when `$destination` is omitted).

When reporting a bug, please include:

1. **Environment:** operating system, exact PHP version (`php -v`), and active SAPI (CLI, PHP-FPM, Apache);
2. **Image extensions:** `ext-imagick` + ImageMagick + Ghostscript (`gs --version`) versions and/or `ext-gd` build details (`php --ri imagick` and `php --ri gd`);
3. **Minimal reproducible snippet:** exact `initialize()` and `convert()` calls, along with the input file's format and approximate dimensions;
4. **Diagnostic details:** the caught exception message and, if available, the output of `display_errors('json')` (strip any private server paths before posting).

> [!CAUTION]
> If you discover a **security vulnerability**, avoid posting exploitable payloads with sensitive details in public Issues; describe the technical vector responsibly along with the conditions required to reproduce it.

---

## 2. Proposing Changes and New Features

For public API changes, new parameters in `convert()` / `initialize()`, or changes to default behavior, please open an Issue first describing the use case and backward-compatibility impact before writing a large Pull Request.

Project scope guidelines:

- **Single-file design and zero external dependencies:** the entire library must remain self-contained inside `Imgconverter.php`, relying solely on PHP `>= 8.0` and standard/native extensions (`fileinfo`, `imagick`, `gd`, `zip`, `zlib`).
- **Backward compatibility:** preserve both the `pedrohrigolin\ImgConverter` namespace **and** the global `Imgconverter` `class_alias()` at the bottom of the file so CodeIgniter 3 applications and non-namespaced scripts continue to work out of the box.

---

## 3. Code and Documentation Standards

### Code (`Imgconverter.php`)

- **PHP 8.0+ compatibility:** do not use PHP 8.1+ syntax (such as `readonly`, enums, intersection types, native `never` return types, or first-class callable syntax) so PHP 8.0 runtimes remain supported.
- **Per-call state isolation:** `convert()` must never overwrite object configuration properties (`$this->library`, `$this->pdf`, `$this->animation`, `$this->params`). Option merges and library fallbacks must stay in local variables scoped to the call.
- **Secure defaults:** risky input formats (such as SVG and PostScript/EPS) must stay disabled by default, file names (`$filename`) must reject directory separators (`/` and `\`), and disk writes must go through atomic writing in `saveFile()`.
- **Comments and docblocks in English:** all docblocks and inline comments inside `Imgconverter.php` must be written in **English**, documenting Intelephense-compatible array shapes (`array{...}`), `@param`, `@return`, and accurate `@throws` tags (without obvious inline comments that merely restate the next line).
- **Syntax check:** validate PHP syntax before submitting any change:
  ```bash
  php -l Imgconverter.php
  ```

### Bilingual Documentation

- **English as primary language and mandatory parity:** every change affecting usage, options, requirements, or limitations must update both languages in the same Pull Request:
  - `README.md` ↔ `README.pt-BR.md`
  - `CONTRIBUTING.md` ↔ `CONTRIBUTING.pt-BR.md`
  - `docs/en/*.md` ↔ `docs/pt-br/*.md`
- **Accuracy against code:** document only behaviors, defaults, and exceptions that actually exist in `Imgconverter.php`.
- **Example formatting:** in `convert()` code examples, prefer named arguments, one per line.

---

## 4. Pull Request Workflow and Commit Convention

### Step by Step

1. Fork `https://github.com/pedrohrigolin/img-converter-php` and clone it locally:
   ```bash
   git clone https://github.com/<your-username>/img-converter-php.git
   cd img-converter-php
   ```
2. Create a topic branch from the main branch (`feat/feature-name`, `fix/short-description`, `docs/wiki-update`).
3. Make your changes in focused commits and verify `php -l Imgconverter.php`.
4. Push your branch (`git push origin <your-branch>`) and open a Pull Request clearly describing the problem solved and the environments where you verified the change.

### Commit Messages (Conventional Commits in English)

All commit messages must be written in **English** using **Conventional Commits** (`feat`, `fix`, `docs`, `refactor`, `chore`):

```text
fix(animation): apply custom delay when converting single animated files

Why
- The delay option in $animation was validated but only applied when
  building animations from an input list.

What
- Apply ticks-per-second and centisecond delay to frames in
  convertFrames() whenever $options['delay'] is not null.
```

### Pre-PR Checklist

- [ ] `php -l Imgconverter.php` passes with no syntax errors
- [ ] PHP 8.0+ compatibility and the global `Imgconverter` `class_alias` are preserved
- [ ] Docblocks and inline comments in `Imgconverter.php` are in English and match the implementation
- [ ] Bilingual parity is preserved across English (`README.md`, `CONTRIBUTING.md`, `docs/en/`) and Portuguese (`README.pt-BR.md`, `CONTRIBUTING.pt-BR.md`, `docs/pt-br/`)
- [ ] Relative links, language selectors, and Wiki navigation bars are verified in both languages
