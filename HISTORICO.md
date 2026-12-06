# Histórico de manutenção — Quiosque Asa Branca

Registro das intervenções feitas no sistema. Atualizar a cada tarefa concluída.

Legenda: ✅ concluído · 🔄 em andamento · ⏳ pendente · ⚠️ atenção

## Resumo

| Data | Tarefa | Status | Commit |
| --- | --- | --- | --- |
| 2026-12-05 | Criar agente especializado `laravel-legado` | ✅ | `f85cfe7` |
| 2026-12-05 | Upgrade Laravel 10 → 11 | ✅ | ver git log |
| 2026-12-05 | Corrigir "página expirada" (419) no login | ⏳ | — |
| 2026-12-05 | Corrigir exibição das imagens do Cloudflare R2 | ⏳ | — |

## Ambiente

- Laravel Sail (Docker): `laravel.test` (PHP 8.3), `mariadb`.
- Comandos sempre pelo Sail: `./vendor/bin/sail artisan ...`, `./vendor/bin/sail composer ...`.
- O PHP do host não tem `pdo_mysql`; por isso o `artisan` local falha. Usar o container.

## 2026-12-05 — Agente especializado

- Criado `.opencode/agents/laravel-legado.md` (modo `all`), com contexto do projeto,
  convenções, armadilhas de CSRF/sessão, R2 e upgrade.
- O arquivo está versionado via `git add -f` (a pasta `.opencode/` é ignorada pelo git).

## 2026-12-05 — Upgrade Laravel 10 → 11

### Dependências atualizadas

| Pacote | De | Para |
| --- | --- | --- |
| laravel/framework | 10.48.29 | 11.57.2 |
| laravel/sanctum | 3.3.3 | 4.4.0 |
| nunomaduro/collision | 7.12.0 | 8.5.0 |
| laravel/sail | 1.41.0 | 1.70.0 |
| jeroennoten/laravel-adminlte | 3.15.0 | 3.16.0 |
| spatie/laravel-analytics | 5.5.1 | 5.6.0 |
| spatie/laravel-sitemap | 6.4.0 | 7.4.0 |
| maatwebsite/excel | 3.1.64 | 3.1.70 |
| laravel/tinker | 2.10.1 | 2.11.1 |

### Alterações de código

- `composer.json`: versões acima; removido `weidner/goutte` (não suporta Laravel 11 /
  Symfony 7) e adicionados `symfony/browser-kit` e `symfony/http-client`.
- `app/Http/Controllers/Web/WebController.php`: `Goutte\Client` → `Symfony\Component\BrowserKit\HttpBrowser`
  (mesma API usada: `request()` + `filter()`).
- `config/app.php`: removidos provider e alias do pacote `weidner/goutte`.
- `config/sanctum.php`: middleware atualizado para o formato do Sanctum 4 /
  `Illuminate\Foundation\Http\Middleware\ValidateCsrfToken`.

### Validação

- `composer update --with-all-dependencies` concluído.
- `php artisan about` → Laravel 11.57.2 / PHP 8.3.37.
- `php artisan route:list --path=login` → rotas GET/POST `login` presentes.

### ⚠️ Segurança

- O Laravel 11 está em fim de vida e o `composer audit` acusa 27 advisories.
- O Composer 2.11 bloqueia versões com advisory por padrão; o update exigiu
  `--no-blocking`. Registrar como dívida técnica: planejar Laravel 12/13.
- Pacote `werneckbh/qr-code` está abandonado (sem substituto sugerido).
