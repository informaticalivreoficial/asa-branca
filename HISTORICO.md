# Histórico de manutenção — Quiosque Asa Branca

Registro das intervenções feitas no sistema. Atualizar a cada tarefa concluída.

Legenda: ✅ concluído · 🔄 em andamento · ⏳ pendente · ⚠️ atenção

## Resumo

| Data | Tarefa | Status | Commit |
| --- | --- | --- | --- |
| 2026-12-05 | Criar agente especializado `laravel-legado` | ✅ | `f85cfe7` |
| 2026-12-05 | Upgrade Laravel 10 → 11 | ✅ | ver git log |
| 2026-12-05 | Corrigir "página expirada" (419) no login | ✅ | ver git log |
| 2026-12-05 | Corrigir exibição das imagens do Cloudflare R2 | ✅ | ver git log |
| 2026-12-05 | Corrigir página de atendimento (camera.js + envio de e-mail) | ✅ | ver git log |
| 2026-12-05 | Reativar analytics (GA4) no dashboard do admin | ✅ | ver git log |
| 2026-12-05 | Corrigir deploy no Coolify (build + HTTPS + envs) | ✅ | ver git log |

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

## 2026-12-05 — "Página expirada" (419) no login

### Diagnóstico

- `.env` tinha `SESSION_SECURE_COOKIE=true` com `APP_URL=http://laravel.test`.
- O Laravel enviava os cookies `XSRF-TOKEN` e `asabranca_session` com a flag `Secure`.
- Em HTTP o navegador não devolve esses cookies; sem o cookie de sessão o token CSRF
  não confere e o POST `/login` retorna **419 Page Expired**.
- Reproduzido com `curl`: GET `/login` retornava `Set-Cookie: ...; secure; ...` e o POST
  em `http://laravel.test/login` retornava `HTTP/1.1 419`. Em `http://localhost` o curl
  aceitava o cookie, o que mascarava o problema.

### Correção

- `.env`: `SESSION_SECURE_COOKIE=false` (ambiente local em HTTP).
- `config/session.php`: quando a variável não existir, o padrão passa a ser `true`
  somente se `APP_URL` começar com `https://`.
- `.env.example`: documentada a variável com o aviso de usar `true` apenas em HTTPS.

### Validação

- Cookies passaram a ser enviados sem `secure` em HTTP.
- POST `/login` com credenciais inválidas retorna `302` para `/login` (erro de validação),
  não mais `419`.

### ⚠️ Produção

- Se o site de produção for servido **exclusivamente por HTTPS**, mantenha
  `SESSION_SECURE_COOKIE=true`. Se houver acesso HTTP (ou proxy terminando TLS sem
  `TrustProxies` configurado), o 419 volta a ocorrer.

## 2026-12-05 — Imagens do Cloudflare R2

### Diagnóstico

- O disco `r2` estava configurado com `R2_ROOT=asabranca`.
- Os caminhos salvos no banco **já incluem** o prefixo `asabranca/`
  (ex.: `asabranca/configuracoes/logomarca-....png`, `asabranca/slides/....jpg`),
  herdado do antigo `AWS_PASTA`.
- Resultado: o `Storage` procurava `asabranca/asabranca/...` no bucket; `exists()`
  retornava falso, o model caía na imagem padrão e as URLs geradas ficavam duplicadas.
- O bucket em si estava público e os objetos existiam em `asabranca/...` (validado com
  `HEAD` no domínio `r2.dev`, retornando `200` e `Content-Type` de imagem).

### Correção

- `.env`: `R2_ROOT=` (vazio), pois a subpasta já faz parte dos caminhos no banco.
- `.env`: `AWS_PASTA=asabranca/` restaurado, para que **novos uploads** continuem no
  mesmo layout dos arquivos antigos.
- `.env.example`: incluídas as variáveis do R2 e documentado o `R2_ROOT` vazio.

### Validação

- `Storage::disk('r2')->exists()` passou a retornar verdadeiro para logo, metaimg,
  favicon e slides.
- URLs geradas: `https://pub-....r2.dev/asabranca/...` → `200 OK` (Cloudflare).
- A home (`http://laravel.test/`) agora renderiza as imagens do R2.
- Teste de escrita/leitura/exclusão no bucket concluído com sucesso.

## 2026-12-05 — Página de atendimento (frontend + envio de e-mail)

### Erro 1: `Cannot read properties of null (reading 'setAttribute')`

- Causa: `camera.js` era inicializado no `master.blade.php` em **todas** as páginas
  (`$('#slide').camera(...)`), mas o elemento `#slide` só existe na home.
- Correção: inicialização protegida por `if ($('#slide').length)`.
- Validação: `/atendimento` retorna 200 e o HTML já contém a guarda; sem o erro no console.

### Erro 2: 500 ao enviar o formulário

- Causa: o SMTP (Mailtrap / Informática Livre) rejeitou o envio com
  `550 5.7.1 Sending from domain quiosqueasabranca.com.br is not allowed`.
  O `From` era o e-mail do site (`contato@quiosqueasabranca.com.br`), domínio não
  autorizado no provedor.
- Correção nos Mailables:
  - `App\Mail\Web\Atendimento`: `From` = `config('mail.from.address')`
    (`suporte@informaticalivre.com.br`), `To` = `config('mail.contact.address')`
    (`contato@quiosqueasabranca.com.br`) e `Reply-To` = e-mail do visitante.
  - `App\Mail\Web\AtendimentoRetorno`: auto-resposta ao visitante enviada pelo domínio
    autorizado, com `Reply-To` do Quiosque.
- `SendEmailController`: envio dentro de `try/catch`; em falha registra no log e devolve
  JSON amigável (não retorna mais 500).
- Formulário passou a usar `POST` (rota aceita `GET` e `POST` por compatibilidade).
- `.env`: `MAIL_FROM_NAME="Quiosque Asa Branca"`; removida duplicidade de
  `MAIL_CONTACT_ADDRESS`; `.env.example` documenta `MAIL_CONTACT_NAME/ADDRESS`.

### Validação

- Envio direto do Mailable: `ENVIADO OK`.
- POST `http://laravel.test/sendEmail` com CSRF: `200` e
  `{"sucess":"Obrigado Renato Montanari sua mensagem foi enviada com sucesso!"}`.
- E-mails de teste entregues ao destinatário `contato@quiosqueasabranca.com.br`.

## 2026-12-05 — Analytics no dashboard do admin

### Diagnóstico

- O commit `5b52dc1` ("fix spatie") comentou todas as chamadas do Analytics no
  `AdminController` e removeu o JavaScript dos gráficos do `dashboard.blade.php`.
  Por isso os cards apareciam vazios.
- O código antigo usava `Analytics::performQuery(..., 'ga:sessions', ...)`, API da
  Universal Analytics, incompatível com o GA4 e com o `spatie/laravel-analytics` 5.x.
- Credenciais e `ANALYTICS_PROPERTY_ID` estão corretos: a API respondeu normalmente
  no teste (`activeUsers`, `screenPageViews`, `deviceCategory`, `yearMonth`).

### Correção

- `AdminController@home` voltou a buscar dados, agora via GA4:
  - acessos por `yearMonth` (`activeUsers` e `screenPageViews`) dos últimos 6 meses;
  - dispositivos por `deviceCategory` (`activeUsers`);
  - páginas mais visitadas dos últimos 30 dias.
- Consultas dentro de `try/catch`; falha na API não derruba mais o dashboard (mostra aviso).
- `admin/dashboard.blade.php`: gráfico de barras (visitantes x pageviews), rosca de
  dispositivos e tabela de páginas mais visitadas; renderização condicional quando não
  há dados.
- `config/adminlte.php`: Chart.js passou a usar o arquivo local
  `public/vendor/chart.js/Chart.bundle.min.js` em vez do CDN.

### Validação

- Dashboard renderizado com dados reais:
  `06/2026` a `12/2026`, ex.: nov/2026 com 44 visitantes e 61 pageviews.
- Chart.js local responde `200`; testes continuam passando.

## 2026-12-05 — Deploy no Coolify (Railpack)

### Erro do build

Deploy `fplbmh91ikdgxqtjzdgcus89` falhou em:

```
#45 php artisan config:cache
SQLSTATE[HY000] [2002] getaddrinfo for <DB_HOST> failed
(select * from `menus` where `id_pai` is null and `status` = 1 ...)
ERROR: process "php artisan config:cache" did not complete successfully
```

Causa: `AppServiceProvider::boot()` consultava menus, configurações e cardápio. O
Railpack roda `config:cache`/`route:cache` no **build**, quando o banco ainda não está
acessível.

### Correção

- `AppServiceProvider`: consultas movidas para um **view composer**
  (`View::composer(['web.*', 'admin.*', 'adminlte::*', 'errors.*'])`), executado somente
  quando a view é renderizada. Comandos de build não tocam mais no banco.
- Testado `php artisan config:cache` com `DB_HOST` inválido: sucesso.
- `TrustProxies`: `$proxies = '*'` para o Laravel detectar HTTPS via
  `X-Forwarded-Proto` do proxy do Coolify. Sem isso os redirects saíam para `http://`
  (com cookie `Secure`, o login se perderia).
- Envs do app ajustadas no Coolify (runtime + buildtime):
  `R2_ROOT` vazio, `AWS_PASTA=asabranca/`, `ANALYTICS_CREDENTIALS_BASE64`,
  `MAIL_FROM_NAME`, `MAIL_CONTACT_NAME/ADDRESS`, `SESSION_SECURE_COOKIE=true`,
  `RAILPACK_SKIP_MIGRATIONS=true`.

### Validação em produção

- Deploy `ptskohabtfkxpvjftntkozbr`: **finished**; container `Up`, status `running`.
- `https://quiosqueasabranca.com.br` → `200`; `/login` → `200`;
  `/admin` redireciona para **https** `/login`.
- Cookie de sessão `Secure` + POST de login com CSRF → `302` (sem 419).
- R2: `Storage::disk('r2')->exists()` OK e URL pública
  `https://pub-....r2.dev/asabranca/...` funcionando.
- Analytics GA4 no container de produção: consulta OK (`ANALYTICS_PROPERTY_ID=347513497`).
- E-mail de atendimento enviado com sucesso pelo container de produção.

## Pendências / checklist de deploy

- [x] Atualizar o `.env` de produção com `R2_ROOT=` (vazio) e `AWS_PASTA=asabranca/`.
- [x] Conferir `SESSION_SECURE_COOKIE` conforme o esquema (HTTP/HTTPS) de produção.
- [x] Rodar `php artisan optimize:clear` (ou `config:cache` + `route:cache`) após o deploy.
- [ ] Em produção, manter `MAIL_FROM_ADDRESS` em domínio autorizado no SMTP e
      `MAIL_CONTACT_ADDRESS=contato@quiosqueasabranca.com.br`.
- [ ] Conferir em produção `ANALYTICS_PROPERTY_ID` e `ANALYTICS_CREDENTIALS_BASE64`
      (conta de serviço precisa de acesso de leitura à propriedade GA4).
- [ ] Planejar saída do Laravel 11 (EOL) para 12/13 e revisar os 27 advisories.
- [ ] Avaliar remoção/substituição do pacote abandonado `werneckbh/qr-code`.

