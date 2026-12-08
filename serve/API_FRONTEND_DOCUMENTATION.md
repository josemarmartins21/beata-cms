# Documentação da API para o Frontend

Este documento descreve os contratos observáveis na implementação Laravel analisada. Não representa funcionalidades apenas sugeridas por nomes de rotas, Requests ou modelos quando o método de controller correspondente não existe.

## 1. Informações gerais

### Base URL e rotas

- As rotas definidas em `routes/api.php` recebem o prefixo `/api` do Laravel. A base é `{APP_URL}/api`; o domínio depende do ambiente e não está fixado no código.
- Prefixo administrativo: `/api/admin`.
- Prefixo público: `/api/public`.
- As rotas de sessão e recuperação de palavra-passe de `routes/auth.php` **não** têm `/api`: por exemplo, `POST {APP_URL}/login`.
- O endpoint CSRF do Sanctum é `GET {APP_URL}/sanctum/csrf-cookie`.
- `php artisan route:list` regista actualmente 50 rotas em `/api` (44 administrativas e 6 públicas). O total geral depende das rotas auxiliares dos pacotes instalados; rotas de autenticação, CSRF, armazenamento, health check e Boost não constituem endpoints de negócio documentados neste contrato.

### Formato, headers e conteúdo

Os controllers que usam `App\Traits\HttpResponse` devolvem JSON no formato:

```json
{
    "success": true,
    "message": "Mensagem de resultado ou null",
    "data": {}
}
```

Em erro tratado pelo mesmo helper:

```json
{
    "success": false,
    "message": "Descrição do erro"
}
```

O conteúdo de `data` varia entre objecto, array, lista e `null`. Recursos serializados são colocados dentro de `data`; a resposta exacta é indicada por módulo. A rota pública `GET /api/public/users` é uma excepção: devolve directamente uma lista Eloquent, sem `success`, `message` ou `data`. Login/registo/logout usam respostas 204, e recuperação de palavra-passe devolve `{ "status": "..." }`.

- Para JSON, enviar `Accept: application/json` e, em pedidos com corpo JSON, `Content-Type: application/json`.
- Para endpoints autenticados por sessão, o browser envia os cookies de sessão e XSRF; em chamadas cross-origin usar `credentials: 'include'`.
- Em pedidos stateful que alteram dados, enviar `X-XSRF-TOKEN` com o valor do cookie `XSRF-TOKEN` (URL-decoded). Obter/renovar o cookie primeiro em `/sanctum/csrf-cookie`.
- A configuração CORS aceita credenciais, todos os métodos/headers e a origem `FRONTEND_URL` (fallback `http://localhost:3000`). A origem efectiva depende do ambiente.
- Upload de ficheiro, se tentado, requer `multipart/form-data`; não definir manualmente o boundary. O backend aceita a validação do campo `logo`, mas o seu armazenamento não está confirmado, conforme os itens de atenção.

### Autenticação, sessão e CSRF

O middleware `statefulApi()` do Sanctum está activo. A autenticação administrativa usa `auth:sanctum`; o `web` guard configurado é baseado em sessão. Para um frontend browser na origem stateful, o fluxo implementado é cookie de sessão + CSRF, não um token Bearer emitido por esta API. Sanctum também pode verificar tokens Bearer, mas não foi encontrada rota da aplicação que emita tokens. Logo, o fluxo de token não está disponível para integração nova sem implementação adicional.

A sessão deve ser estabelecida com `GET /sanctum/csrf-cookie`, `POST /login` e cookies incluídos em todos os pedidos seguintes. O logout invalida a sessão e regenera o token CSRF. Cookies cross-site dependem dos domínios/configuração do ambiente e não são confirmáveis apenas pelo código versionado.

### Paginação, filtros e ordenação

Não foram encontrados parâmetros de paginação, filtros ou ordenação nas rotas documentadas. As listagens devolvem as colecções completas. Secções são ordenadas pelo backend por posição; a reordenação é feita pelo endpoint próprio. Não adicionar query parameters como se fossem suportados.

### Erros HTTP

- `401`: esperado pelo middleware `auth:sanctum` para pedido sem sessão/token válido. O corpo exacto depende do tratamento Laravel e do header `Accept`.
- `403`: o middleware `can:admin` pode responder 403. As verificações `PermissionChecker` lançam uma excepção com código 403, mas vários controllers capturam `Exception` e convertem-na em 500; não se deve pressupor 403 nesses endpoints.
- `404`: binding de modelo não encontrado e alguns casos explicitamente tratados, como slug público inexistente. O vínculo incorrecto entre página/secção retorna 404 em update/toggle; no `show` há uma conversão inconsistente que pode produzir 500.
- `409`: não foi encontrado tratamento explícito de conflito HTTP 409.
- `422`: falhas de validação HTTP (por Form Request ou `$request->validate()`) seguem o formato padrão Laravel `{message, errors}`. Regras de negócio seleccionadas também usam o envelope próprio e 422. Outros erros de service podem ser convertidos para 500.
- `500`: vários controllers capturam excepções e devolvem a mensagem da excepção. O detalhe exacto depende da excepção e pode expor mensagens internas.
- `204`: respostas sem corpo (login, registo e logout). O controller de eliminação de Website Setting tenta devolver JSON com status 204; clientes não devem depender de corpo numa resposta 204.

## 2. Catálogo de rotas

### Convenções de leitura

Todas as rotas abaixo são relativas a `{APP_URL}`. Nos exemplos, `BASE` significa `{APP_URL}` e `API` significa `{APP_URL}/api`. Os exemplos são JSON realistas, não capturas de uma base de dados. Campos de auditoria e timestamps são gerados pelo backend.

Todos os IDs de `Page`, `PageSection`, `SocialLink`, `WebsiteSetting`, `BusinessHour` e `User` usados nas rotas são UUID segundo os modelos/migrations. `Role` e `Permission` usam IDs inteiros. As rotas administrativas de utilizadores usam `UserResource`; a rota pública `/api/public/users` continua a devolver modelos directamente, sem esse Resource.

### 2.1. Autenticação e sessão

Estas rotas estão registadas fora de `/api`; as rotas `guest` recusam utilizador já autenticado. `POST /logout` exige `auth:sanctum`.

| Operação                | Método e URI                            | Nome                  | Controller                                      | Entrada e resultado confirmado                                                                                                                                                                                                                                                                  |
| ----------------------- | --------------------------------------- | --------------------- | ----------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Inicializar CSRF        | `GET /sanctum/csrf-cookie`              | `sanctum.csrf-cookie` | Laravel Sanctum                                 | Sem payload; define cookies CSRF para o fluxo stateful.                                                                                                                                                                                                                                         |
| Registar                | `POST /register`                        | `register`            | `RegisteredUserController@store`                | `name` string obrigatório máx. 255; `email` email obrigatório, lowercase, máx. 255, único; `password` obrigatório e confirmado por `password_confirmation`, regras `Password::defaults()`. Resposta 204; status começa inactivo por default, portanto não cria sessão até a conta ser activada. |
| Iniciar sessão          | `POST /login`                           | `login`               | `AuthenticatedSessionController@store`          | `email` string/email obrigatório; `password` string obrigatório; o usuário precisa ter `status = true` (`false` ou `null` falham como credenciais inválidas). `remember` é lido como booleano, mas não tem regra explícita. Resposta 204. Limite de 5 tentativas por email/IP.                  |
| Pedir recuperação       | `POST /forgot-password`                 | `password.email`      | `PasswordResetLinkController@store`             | `email` obrigatório e válido. Sucesso: `{ "status": "..." }`; erro de broker convertido em validação.                                                                                                                                                                                           |
| Redefinir palavra-passe | `POST /reset-password`                  | `password.store`      | `NewPasswordController@store`                   | `token`, `email`, `password`, `password_confirmation`; password sujeita a `Password::defaults()`. Sucesso: `{ "status": "..." }`; falha do broker como erro de validação.                                                                                                                       |
| Verificar email         | `GET /verify-email/{id}/{hash}`         | `verification.verify` | `VerifyEmailController`                         | Exige `auth`, URL assinada válida e throttle `6/min`; redireciona para frontend. O formato de destino depende da configuração. A funcionalidade efectiva de verificação não está confirmada no Model `User`.                                                                                    |
| Reenviar verificação    | `POST /email/verification-notification` | `verification.send`   | `EmailVerificationNotificationController@store` | Exige `auth` e throttle `6/min`; sem campos de payload confirmados. Resposta depende do estado de verificação.                                                                                                                                                                                  |
| Terminar sessão         | `POST /logout`                          | `logout`              | `AuthenticatedSessionController@destroy`        | Exige `auth:sanctum`; sem payload. Invalida sessão, regenera CSRF e responde 204.                                                                                                                                                                                                               |

Exemplo de login stateful:

```js
const baseUrl = "https://servidor.example";

await fetch(`${baseUrl}/sanctum/csrf-cookie`, {
    credentials: "include",
    headers: { Accept: "application/json" },
});

const login = await fetch(`${baseUrl}/login`, {
    method: "POST",
    credentials: "include",
    headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
        "X-XSRF-TOKEN": decodeURIComponent(readCookie("XSRF-TOKEN")),
    },
    body: JSON.stringify({ email: "admin@example.com", password: "password" }),
});

if (!login.ok) throw new Error(`Login falhou: ${login.status}`);
```

`readCookie` acima representa uma função do frontend para ler o cookie; a API não fornece essa função.

### 2.2. Páginas e secções

Todas as rotas administrativas deste módulo exigem `auth:sanctum` e a permissão indicada. As respostas de sucesso usam o envelope comum. Policies: `PagePolicy` e `PageSectionPolicy`.

| Método e URI                                              | Nome               | Controller/método                               | Permissão e dados                                                                                                                                                                                                          |
| --------------------------------------------------------- | ------------------ | ----------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `GET /api/admin/pages`                                    | `pages.index`      | `PageController@index`                          | `pages.view`. Sem input; lista `PageResource[]`.                                                                                                                                                                           |
| `GET /api/admin/pages/{page}`                             | `pages.show`       | `PageController@show`                           | `pages.view`. UUID no path; detalhe inclui secções ordenadas, visíveis ou não.                                                                                                                                             |
| `PUT` ou `PATCH /api/admin/pages/{page}`                  | `pages.update`     | `PageController@update`                         | `pages.update`. Body: `{ "title": "Sobre nós" }`; `title` opcional, mas se presente obrigatório, string máx. 100. `slug`, `status` e auditoria não são editáveis por este Request.                                         |
| `PATCH /api/admin/pages/{page}/toggle`                    | sem nome explícito | `TogglePageStatusController` (invokable)        | `pages.toggle`. Sem body; inverte `status`. Não permite desactivar a última página activa (422 confirmado).                                                                                                                |
| `GET /api/admin/pages/{page}/sections`                    | sem nome explícito | `PageSectionController@index`                   | `sections.view`. Lista secções da página, ordenadas por posição; inclui ocultas.                                                                                                                                           |
| `GET /api/admin/pages/{page}/sections/{section}`          | sem nome explícito | `PageSectionController@show`                    | `sections.view`. UUIDs no path; responde `PageSectionResource`. Erro de vínculo página/secção pode ser convertido em 500.                                                                                                  |
| `PUT /api/admin/pages/{page}/sections/{section}`          | sem nome explícito | `PageSectionController@update`                  | `sections.update`. `title` opcional nullable string máx. 255; `content` opcional objecto/array JSON. Campos adicionais são rejeitados; `id`, `page_id`, `key`, `position`, `is_visible` são proibidos.                     |
| `PATCH /api/admin/pages/{page}/sections/reorder`          | sem nome explícito | `PageSectionController@reorder`                 | `sections.reorder`. Body apenas `{ "section_ids": ["uuid", ...] }`; array obrigatório, mínimo 1, elementos UUID obrigatórios e distintos. Deve conter exactamente todas as secções daquela página; divergência produz 422. |
| `PATCH /api/admin/pages/{page}/sections/{section}/toggle` | sem nome explícito | `TogglePageSectionStatusController` (invokable) | `sections.toggle`. Body apenas `{ "is_visible": true }`, boolean obrigatório. Define o estado, não inverte. Página publicada não pode ficar sem secções visíveis (422).                                                    |

Resposta de página e secções:

```json
{
    "success": true,
    "message": null,
    "data": {
        "id": "uuid",
        "title": "Sobre nós",
        "slug": "sobre-nos",
        "status": true,
        "sections": [
            {
                "id": "uuid",
                "key": "intro",
                "title": "Introdução",
                "content": {},
                "is_visible": true,
                "position": 1
            }
        ],
        "created_by": "uuid",
        "updated_by": "uuid",
        "created_at": "2026-01-15T10:00:00.000000Z",
        "updated_at": "2026-01-15T10:00:00.000000Z"
    }
}
```

Na listagem `sections` só é incluído se a relação foi carregada; a lista administrativa carrega secções no detalhe, não na listagem. Os valores booleanos e conteúdo concreto dependem dos casts/JSON persistido.

### 2.3. Configuração do website

As rotas suportadas exigem `auth:sanctum` e as permissões `website.*`, verificadas através de `WebsiteSettingPolicy`.

| Método e URI                                                   | Nome                       | Controller/método                                  | Permissão e dados                                                                                                                            |
| -------------------------------------------------------------- | -------------------------- | -------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------- |
| `GET /api/admin/website-settings`                              | `website-settings.index`   | `WebsiteSettingController@index`                   | `website.view`; sem filtros, lista completa.                                                                                                 |
| `POST /api/admin/website-settings`                             | `website-settings.store`   | `WebsiteSettingController@store`                   | `website.create`; campos de criação definidos abaixo; sucesso 201.                                                                           |
| `GET /api/admin/website-settings/{website_setting}`            | `website-settings.show`    | `WebsiteSettingController@show`                    | `website.view`; UUID no path.                                                                                                                |
| `PUT` ou `PATCH /api/admin/website-settings/{website_setting}` | `website-settings.update`  | `WebsiteSettingController@update`                  | `website.update`; mesmos campos, todos opcionais, sujeitos às regras abaixo.                                                                 |
| `DELETE /api/admin/website-settings/{website_setting}`         | `website-settings.destroy` | `WebsiteSettingController@destroy`                 | `website.delete`; impede remover a configuração activa, mas o controller converte a excepção em 500. Status de sucesso configurado como 204. |
| `PATCH /api/admin/website-settings/{websiteSetting}/toggle`    | sem nome explícito         | `ToggleWebsiteSettingStatusController` (invokable) | `website.toggle`; sem body. Activa a configuração alvo e desactiva as restantes; não desactiva a alvo.                                       |

Campos de criação (e regras de actualização entre parênteses):

| Campo         | Tipo e validação                                                                        | Criar         | Actualizar                                      |
| ------------- | --------------------------------------------------------------------------------------- | ------------- | ----------------------------------------------- |
| `name`        | string, máx. 100                                                                        | obrigatório   | opcional; se enviado não pode ser nulo/vazio    |
| `description` | string ou null                                                                          | opcional/null | opcional/null                                   |
| `logo`        | ficheiro de imagem jpeg/png/jpg/webp, máx. 2048 KB, ou null                             | opcional/null | opcional/null                                   |
| `phone`       | string máx. 25; regex de telefone angolano `^(?:\+244\x7C00244)?(?:22\x7C9[1-9])\d{7}$` | obrigatório   | opcional; se enviado obrigatório e válido       |
| `email`       | email máx. 150 ou null                                                                  | opcional/null | opcional/null                                   |
| `address`     | string máx. 255                                                                         | obrigatório   | opcional; se enviado não pode ser nulo/vazio    |
| `plus_code`   | string máx. 30 ou null                                                                  | opcional/null | opcional/null                                   |
| `latitude`    | numérico entre -90 e 90 ou null                                                         | opcional/null | opcional/null                                   |
| `longitude`   | numérico entre -180 e 180 ou null                                                       | opcional/null | opcional/null                                   |
| `currency`    | string de `AKZ`, `AOA`, `KZ`                                                            | opcional      | opcional, mas quando enviado obrigatório/valido |

`is_active`, `id`, `logo_path` e timestamps não são campos de entrada deste Request. Activação é controlada pelo endpoint `toggle`. O Resource devolve `logo` com o valor de `logo_path`, não uma URL gerada confirmada.

```json
{
    "success": true,
    "message": "Website setting created successfully",
    "data": {
        "id": "uuid",
        "name": "Restaurante",
        "description": null,
        "logo": null,
        "phone": "+244923456789",
        "email": "contacto@example.com",
        "address": "Luanda",
        "plus_code": null,
        "latitude": -8.8383,
        "longitude": 13.2344,
        "currency": "AOA",
        "is_active": true,
        "created_at": "2026-01-15T10:00:00.000000Z",
        "updated_at": "2026-01-15T10:00:00.000000Z"
    }
}
```

### 2.4. Ligações de redes sociais

Todas exigem sessão `auth:sanctum`. A policy define `social-links.view/create/update/delete/toggle`; na implementação apenas a listagem chama explicitamente `checkPermission`. Criar, actualizar, eliminar e toggle estão, portanto, protegidos por autenticação, mas **não** pela permissão específica.

| Método e URI                                           | Nome                   | Controller/método                  | Dados e autorização efectiva                                                                                                                                                     |
| ------------------------------------------------------ | ---------------------- | ---------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `GET /api/admin/social-links`                          | `social-links.index`   | `SocialLinkController@index`       | Chama `social-links.view`; sem input, lista completa.                                                                                                                            |
| `POST /api/admin/social-links`                         | `social-links.store`   | `SocialLinkController@store`       | `platform` obrigatório string máx. 50 único; `url` obrigatório URL string máx. 255 único conforme Request; `is_active` boolean obrigatório. 201. Apenas autenticação verificada. |
| `PUT` ou `PATCH /api/admin/social-links/{social_link}` | `social-links.update`  | `SocialLinkController@update`      | `platform` opcional string máx. 50 único excluindo registo actual; `url` opcional URL string máx. 255; `is_active` opcional boolean. Apenas autenticação verificada.             |
| `DELETE /api/admin/social-links/{social_link}`         | `social-links.destroy` | `SocialLinkController@destroy`     | Sem body; sucesso `{success:true,message,data:[]}`. Apenas autenticação verificada.                                                                                              |
| `PATCH /api/admin/social-links/{socialLink}/toggle`    | sem nome explícito     | `ToggleSocialLinkStatusController` | Sem body; inverte `is_active`; apenas autenticação verificada.                                                                                                                   |

`SocialLinkResource`: `id` (UUID), `platform` string, `url` string, `is_active` boolean, `created_at` e `updated_at` ISO-8601. O endpoint público devolve apenas `platform` e `url` dos links activos.

### 2.5. Horários de funcionamento

`GET` e `PUT/PATCH` exigem autenticação e `business-hours.view/update`. `BusinessHourPolicy` contém apenas essas capacidades. O Request de criação existe, mas o método `store` não existe no controller; o mesmo vale para `destroy`. Essas operações não são contratos funcionais.

| Método e URI                                               | Nome                    | Controller/método               | Dados                                                                                                                                                                                                                                                                                                            |     |
| ---------------------------------------------------------- | ----------------------- | ------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --- |
| `GET /api/admin/business-hours`                            | `business-hours.index`  | `BusinessHourController@index`  | `business-hours.view`; lista completa, sem paginação.                                                                                                                                                                                                                                                            |     |
| `PUT` ou `PATCH /api/admin/business-hours/{business_hour}` | `business-hours.update` | `BusinessHourController@update` | `business-hours.update`; `day_of_week` opcional inteiro 1–7 único; `opens_at` e `closes_at` opcionais nullable `HH:mm`, obrigatórios em conjunto quando um acompanha o outro; `closes_at` depois de `opens_at`. Enviar ambas como `null` fecha o horário. Ver limitação de payload parcial nos itens de atenção. |
| `GET /api/public/business-hours`                           | sem nome explícito      | `PublicBusinessHourController`  | Público; devolve todos os horários com `id`, `day_of_week`, `opens_at`, `closes_at` e `is_open`.                                                                                                                                                                                                                 |     |

O Request de criação define `day_of_week` obrigatório inteiro de 1 a 7 e único; horas são opcionais/null, mas se uma for fornecida a outra também é requerida e `closes_at` deve ser posterior. O Resource devolve `day_of_week` como nome do dia em português (Domingo a Sábado), horários `HH:mm:ss` ou null, `created_by`, `updated_by`, timestamps. Esta representação é diferente da entrada numérica.

### 2.6. Cargos e permissões

Todas as rotas exigem `auth:sanctum` **e** middleware `can:admin`. O Gate `admin` permite utilizadores com papel `Administrador`; o `Gate::before` concede bypass global a `Super Administrador`. Dentro do controller há verificações adicionais pelas policies, com excepção de `promote`, protegida pelo Gate e pelas regras do serviço. As falhas capturadas por `catch (Exception)` são frequentemente devolvidas como 500 mesmo quando a excepção original tem código 403.

| Método e URI                                              | Nome               | Controller/método                   | Permissão/payload                                                                                                                |
| --------------------------------------------------------- | ------------------ | ----------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `GET /api/admin/roles`                                    | sem nome explícito | `RoleController@index`              | `roles.view`; devolve `{id,name}[]`.                                                                                             |
| `GET /api/admin/roles/{role}`                             | sem nome explícito | `RoleController@show`               | `roles.view`; devolve `{id,name,permissions:[{id,name}]}`.                                                                       |
| `GET /api/admin/permissions`                              | sem nome explícito | `PermissionController@index`        | `permissions.view`; devolve `{id,name}[]`.                                                                                       |
| `PUT /api/admin/users/{user}/roles/administrator`         | sem nome explícito | `RoleController@promote`            | Só Gate `admin`; sem body; serviço limita promoção ao papel `Super Administrador`; sucesso `data: []`.                           |
| `PUT /api/admin/users/{user}/roles/{role}`                | sem nome explícito | `RoleController@assign`             | `roles.assign`; sem body; atribui cargo e regista auditoria.                                                                     |
| `DELETE /api/admin/users/{user}/roles/{role}`             | sem nome explícito | `RoleController@remove`             | `roles.remove`; sem body; não permite remover o último cargo nem remover cargo Super Administrador.                              |
| `PUT /api/admin/users/{user}/permissions/{permission}`    | sem nome explícito | `PermissionController@assignDirect` | `permissions.assign`; sem body; serviço só permite permissão com prefixo `website.`.                                             |
| `DELETE /api/admin/users/{user}/permissions/{permission}` | sem nome explícito | `PermissionController@removeDirect` | `permissions.remove`; sem body; regista auditoria.                                                                               |
| `PUT /api/admin/roles/{role}/permissions/{permission}`    | sem nome explícito | `RoleController@assignPermission`   | `permissions.assign`; sem body; restrições a cargos privilegiados e permissões fora de `website.` para cargos não privilegiados. |
| `DELETE /api/admin/roles/{role}/permissions/{permission}` | sem nome explícito | `RoleController@removePermission`   | `permissions.remove`; sem body; restrições adicionais do serviço.                                                                |
| `GET /api/admin/users/{user}/permissions`                 | sem nome explícito | `PermissionController@effective`    | `permissions.view`; devolve permissões directas, herdadas (com cargo) e nomes efectivos.                                         |

Todas as operações de atribuição/remoção têm body vazio; os IDs estão no path. A API não tem endpoint de criação de cargos/permissões. O payload de `effective` tem as chaves `direct`, `inherited` e `effective`; cada item directo contém `id,name`, herdado contém `id,name,role`, e `effective` é lista de nomes.

### Gestão administrativa de utilizadores

Estas rotas exigem `auth:sanctum` e a permissão indicada pela `UserPolicy`. Não estão dentro do grupo `can:admin`; o acesso é verificado pelas permissões `users.*`. O `Gate::before` concede bypass ao papel `Super Administrador`.

| Método e URI                             | Nome               | Controller/método                        | Permissão e dados                                                                                                                                                                        |
| ---------------------------------------- | ------------------ | ---------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `GET /api/admin/users`                   | `users.index`      | `UserController@index`                   | `users.view`; aceita filtro opcional `name` (string); devolve lista completa de `UserResource`, sem paginação.                                                                           |
| `POST /api/admin/users`                  | `users.store`      | `UserController@store`                   | `users.create`; `name`, `email`, `password`, `password_confirmation` obrigatórios; `role` opcional. Resposta 201 com `UserResource`.                                                     |
| `GET /api/admin/users/{user}`            | `users.show`       | `UserController@show`                    | `users.view`; UUID no path; devolve `UserResource`.                                                                                                                                      |
| `PUT` ou `PATCH /api/admin/users/{user}` | `users.update`     | `UserController@update`                  | `users.update`; aceita `name` e `email` opcionais; o status não é editável por esta rota.                                                                                                |
| `DELETE /api/admin/users/{user}`         | `users.destroy`    | `UserController@destroy`                 | `users.delete`; impede excluir utilizador com papel `Super Administrador` (403). O controller configura resposta 204; o frontend não deve depender de corpo.                             |
| `PATCH /api/admin/users/{user}/toggle`   | sem nome explícito | `ToggleUserStatusController` (invokable) | `users.toggle`; sem body; inverte `status`. `null` é interpretado como inactivo. Responde `UserResource` com mensagem de activação/desactivação. O login actual não consulta este campo. |

### 2.7. Leitura pública

Estas rotas não têm middleware de autenticação e devolvem o envelope comum, excepto `public/users`.

| Método e URI                       | Nome               | Controller/método                            | Resposta/condições                                                                                                                                                  |
| ---------------------------------- | ------------------ | -------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `GET /api/public/pages`            | sem nome explícito | `PublicPageController@index`                 | Lista páginas activas com `id,title,slug`; sem secções carregadas.                                                                                                  |
| `GET /api/public/pages/{slug}`     | sem nome explícito | `PublicPageController@show`                  | Slug string; página activa e secções visíveis ordenadas por posição. Slug inexistente ou página inactiva: 404 com mensagem `Página não encontrada.`                 |
| `GET /api/public/website-settings` | sem nome explícito | `PublicWebsiteSettingController` (invokable) | Configuração activa; 404 se não existir. Campos públicos descritos abaixo.                                                                                          |
| `GET /api/public/social-links`     | sem nome explícito | `PublicSocialLinkController` (invokable)     | Lista apenas links activos, cada um com `platform,url`.                                                                                                             |
| `GET /api/public/business-hours`   | sem nome explícito | `PublicBusinessHourController` (invokable)   | Lista todos os horários de funcionamento, incluindo `id`, `day_of_week`, `opens_at`, `closes_at` e o campo calculado `is_open`.                                     |
| `GET /api/public/users`            | sem nome explícito | Closure em `routes/api.php`                  | Sem autenticação; devolve directamente `User::with('roles','permissions')->get()`, sem Resource ou envelope. **Não consumir no frontend; ver alerta de segurança.** |

O Resource público de página contém `id`, `title`, `slug`, `sections`. Cada secção usa os campos `id,key,title,content,is_visible,position`; no endpoint público são seleccionadas apenas secções visíveis. A listagem de páginas não inclui a relação `sections`.

O Resource público de configurações contém `id,name,description,logo,phone,email,address,plus_code,latitude,longitude,currency`. O Resource público de redes sociais contém somente `platform,url`. O Resource público de horários contém `id`, `day_of_week` como nome do dia em português, `opens_at`/`closes_at` em `HH:mm:ss` ou null e `is_open` como booleano calculado pelo backend.

## 3. Mapeamento das operações CRUD

`—` significa que não existe operação suportada. As rotas resource adicionais registadas mas sem método controller estão marcadas como **registadas/quebradas**, não como capacidade CRUD.

| Recurso           | Operação                  | Método     | Endpoint                                                                                                                                  | Permissão efectiva                                                |
| ----------------- | ------------------------- | ---------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------- |
| Páginas           | Listar                    | GET        | `/api/admin/pages`                                                                                                                        | `pages.view`                                                      |
| Páginas           | Consultar                 | GET        | `/api/admin/pages/{page}`                                                                                                                 | `pages.view`                                                      |
| Páginas           | Criar                     | —          | —                                                                                                                                         | Não suportado                                                     |
| Páginas           | Actualizar                | PUT/PATCH  | `/api/admin/pages/{page}`                                                                                                                 | `pages.update`                                                    |
| Páginas           | Eliminar                  | —          | —                                                                                                                                         | Não suportado                                                     |
| Secções           | Listar                    | GET        | `/api/admin/pages/{page}/sections`                                                                                                        | `sections.view`                                                   |
| Secções           | Consultar                 | GET        | `/api/admin/pages/{page}/sections/{section}`                                                                                              | `sections.view`                                                   |
| Secções           | Criar/Eliminar            | —          | —                                                                                                                                         | Não suportado                                                     |
| Secções           | Actualizar                | PUT        | `/api/admin/pages/{page}/sections/{section}`                                                                                              | `sections.update`                                                 |
| Secções           | Reordenar/visibilidade    | PATCH      | `/api/admin/pages/{page}/sections/reorder`, `/api/admin/pages/{page}/sections/{section}/toggle`                                           | `sections.reorder`, `sections.toggle`                             |
| Ligações sociais  | Listar                    | GET        | `/api/admin/social-links`                                                                                                                 | Sessão + `social-links.view`                                      |
| Ligações sociais  | Consultar                 | GET        | `/api/admin/social-links/{social_link}`                                                                                                   | Registado, controller `show` inexistente                          |
| Ligações sociais  | Criar                     | POST       | `/api/admin/social-links`                                                                                                                 | Só sessão (sem `social-links.create`)                             |
| Ligações sociais  | Actualizar                | PUT/PATCH  | `/api/admin/social-links/{social_link}`                                                                                                   | Só sessão (sem `social-links.update`)                             |
| Ligações sociais  | Eliminar                  | DELETE     | `/api/admin/social-links/{social_link}`                                                                                                   | Só sessão (sem `social-links.delete`)                             |
| Ligações sociais  | Activar/desactivar        | PATCH      | `/api/admin/social-links/{socialLink}/toggle`                                                                                             | Só sessão (sem `social-links.toggle`)                             |
| Website Settings  | Listar                    | GET        | `/api/admin/website-settings`                                                                                                             | `website.view`                                                    |
| Website Settings  | Consultar                 | GET        | `/api/admin/website-settings/{website_setting}`                                                                                           | `website.view`                                                    |
| Website Settings  | Criar                     | POST       | `/api/admin/website-settings`                                                                                                             | `website.create`                                                  |
| Website Settings  | Actualizar                | PUT/PATCH  | `/api/admin/website-settings/{website_setting}`                                                                                           | `website.update`                                                  |
| Website Settings  | Eliminar                  | DELETE     | `/api/admin/website-settings/{website_setting}`                                                                                           | `website.delete`                                                  |
| Website Settings  | Activar configuração      | PATCH      | `/api/admin/website-settings/{websiteSetting}/toggle`                                                                                     | `website.toggle`                                                  |
| Utilizadores      | Listar/consultar          | GET        | `/api/admin/users`, `/api/admin/users/{user}`                                                                                             | `users.view`                                                      |
| Utilizadores      | Criar                     | POST       | `/api/admin/users`                                                                                                                        | `users.create`                                                    |
| Utilizadores      | Actualizar                | PUT/PATCH  | `/api/admin/users/{user}`                                                                                                                 | `users.update`                                                    |
| Utilizadores      | Eliminar                  | DELETE     | `/api/admin/users/{user}`                                                                                                                 | `users.delete`                                                    |
| Utilizadores      | Activar/desactivar        | PATCH      | `/api/admin/users/{user}/toggle`                                                                                                          | `users.toggle`                                                    |
| Horários          | Listar                    | GET        | `/api/admin/business-hours`                                                                                                               | `business-hours.view`                                             |
| Horários          | Consultar individualmente | —          | —                                                                                                                                         | Não existe `show`                                                 |
| Horários          | Criar                     | POST       | `/api/admin/business-hours`                                                                                                               | Rota registada, método `store` inexistente                        |
| Horários          | Actualizar                | PUT/PATCH  | `/api/admin/business-hours/{business_hour}`                                                                                               | `business-hours.update`                                           |
| Horários          | Eliminar                  | DELETE     | `/api/admin/business-hours/{business_hour}`                                                                                               | Rota registada, método `destroy` inexistente                      |
| Cargos/permissões | Listar/consultar          | GET        | `/api/admin/roles`, `/api/admin/roles/{role}`, `/api/admin/permissions`, `/api/admin/users/{user}/permissions`                            | `can:admin` + permissões `roles.view`/`permissions.view`          |
| Cargos/permissões | Atribuir/remover          | PUT/DELETE | URLs sob `/api/admin/users/...` e `/api/admin/roles/...` da secção 2.6                                                                    | `can:admin` + `roles.assign/remove` e `permissions.assign/remove` |
| Conteúdo público  | Consultar                 | GET        | `/api/public/pages`, `/api/public/pages/{slug}`, `/api/public/website-settings`, `/api/public/social-links`, `/api/public/business-hours` | Público                                                           |

Não há endpoints de CRUD para pratos ou reservas nem upload genérico persistente. Existe leitura pública de horários, mas não CRUD público.

## 4. Contratos de dados

### Páginas

| Direcção                | Campos                                                                                                                             |
| ----------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| Entrada de actualização | `title` opcional, string máx. 100. Nenhum campo de criação está exposto por endpoint.                                              |
| Saída administrativa    | `id` UUID, `title`, `slug`, `status`, `sections` apenas quando carregadas, `created_by`, `updated_by`, `created_at`, `updated_at`. |
| Saída pública           | `id`, `title`, `slug`, `sections`; a listagem não carrega `sections`, detalhe inclui apenas secções visíveis.                      |
| Gerado/não editável     | ID, slug, status (alterado por toggle), autoria e timestamps; secções têm gestão própria.                                          |

### Secções de página

| Direcção                | Campos                                                                                                                                                     |
| ----------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Entrada de actualização | `title` opcional nullable string máx. 255; `content` opcional array/objeto JSON. O conteúdo interno não tem validação de chaves ou tipos.                  |
| Entrada de ordenação    | `section_ids`: lista exacta, sem duplicados, de UUIDs das secções da página.                                                                               |
| Entrada de visibilidade | `is_visible`: boolean obrigatório e único campo permitido.                                                                                                 |
| Saída                   | `id` UUID, `key`, `title`, `content`, `is_visible`, `position`.                                                                                            |
| Gerado/não editável     | `id`, `page_id`, `key`, `position` e visibilidade na actualização normal; são explicitamente proibidos no Request.                                         |
| Relações                | pertence a uma página. As rotas recebem ambos IDs; validar vínculo pai/filho no backend é requisito, embora `show` tenha tratamento de erro inconsistente. |

### Website Settings

| Direcção             | Campos                                                                                                                                                                        |
| -------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------- |
| Entrada criação      | `name`, `phone`, `address` obrigatórios; `description`, `logo`, `email`, `plus_code`, `latitude`, `longitude`, `currency` opcionais conforme regras da secção 2.3.            |
| Entrada actualização | Mesmos campos, todos opcionais; campos com `sometimes                                                                                                                         | required` não aceitam null/vazio quando enviados. |
| Saída administrativa | `id`, `name`, `description`, `logo` (de `logo_path`), `phone`, `email`, `address`, `plus_code`, `latitude`, `longitude`, `currency`, `is_active`, `created_at`, `updated_at`. |
| Saída pública        | Mesmos campos de conteúdo, sem `is_active` nem timestamps.                                                                                                                    |
| Gerado/não editável  | `id`, `logo_path` (não é input), `is_active` (toggle separado), timestamps.                                                                                                   |
| Relações             | Sem relações serializadas. Apenas uma configuração activa é mantida pelo serviço de toggle; existência/uniqueness global não inferida além da lógica implementada.            |

### Ligações sociais

| Direcção             | Campos                                                                                                                                               |
| -------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- |
| Entrada criação      | `platform` string obrigatório máx. 50 e único; `url` URL obrigatório máx. 255 e único no Request de criação; `is_active` boolean obrigatório.        |
| Entrada actualização | `platform` opcional com unicidade excluindo o registo; `url` opcional URL máx. 255 (sem regra de unicidade no update); `is_active` opcional boolean. |
| Saída administrativa | `id`, `platform`, `url`, `is_active`, `created_at`, `updated_at`.                                                                                    |
| Saída pública        | Apenas `platform`, `url`, filtrados para links activos.                                                                                              |
| Gerado/não editável  | ID e timestamps; toggle altera `is_active`.                                                                                                          |
| Relações             | Nenhuma relação serializada.                                                                                                                         |

### Horários de funcionamento

| Direcção                               | Campos                                                                                                                                                                                                       |
| -------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Entrada de criação prevista no Request | `day_of_week` inteiro 1–7 único; `opens_at` e `closes_at` opcionais nullable `HH:mm`, mas dependentes um do outro; encerramento depois da abertura. A rota correspondente não funciona por falta de `store`. |
| Entrada de actualização                | Mesmos campos opcionais, `day_of_week` único exceptuando o registo. O tratamento de alguns payloads parciais pode falhar; ver itens de atenção.                                                              |
| Saída                                  | `id`, `day_of_week` como nome português, `opens_at`/`closes_at` em `HH:mm:ss` ou null, `created_by`, `updated_by`, timestamps.                                                                               |
| Gerado/não editável                    | ID, auditoria, timestamps. Não existe endpoint `show`, `store` funcional ou `destroy` funcional.                                                                                                             |
| Público                                | `id`, `day_of_week` como nome do dia em português, `opens_at`/`closes_at` em `HH:mm:ss` ou null e `is_open` como booleano calculado pelo backend.                                                            |

### Cargos, permissões e utilizadores

| Direcção             | Campos                                                                                                                             |
| -------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| Cargos               | Lista `{id:int,name:string}`; detalhe inclui `permissions:[{id:int,name:string}]`.                                                 |
| Permissões           | Lista `{id:int,name:string}`.                                                                                                      |
| Permissões efectivas | `{direct:[{id,name}], inherited:[{id,name,role}], effective:[name,...]}`.                                                          |
| Entrada              | IDs de utilizador/cargo/permissão no path; atribuições não aceitam body.                                                           |
| Gerado/não editável  | IDs, `created_at` e dados não incluídos no Resource. A administração usa `UserResource`; a rota pública de utilizadores não o usa. |
| Relações             | Utilizador-cargo e utilizador-permissão directa; cargo-permissão. As permissões efectivas juntam directas e herdadas.              |

O `UserResource` administrativo devolve `id`, `name`, `email`, `status`, `created_at` e `roles` (lista de nomes). Na criação, `name` é string até 255 caracteres, `email` é obrigatório, lowercase, válido, até 255 e único, `password` tem de ser confirmado e cumprir `Password::defaults()`, e `role` é opcional e deve corresponder a um cargo existente. Não enviar `status` na criação: a coluna usa default `false`. Na actualização, `name` e `email` são opcionais; o email mantém as regras de formato e unicidade, ignorando o utilizador actual. O status é alterado exclusivamente pelo endpoint toggle. A migração define `status` nullable com default `false`; o toggle interpreta `null` como `false` antes de inverter.

Apesar da validação de `role` na criação, a chamada actual ao service de atribuição não corresponde à sua assinatura (que espera modelos `User` e `Role`, não o valor textual do campo). Como o utilizador é criado antes dessa chamada, a falha pode deixar o registo criado. Não depender da atribuição de cargo em `POST /api/admin/users` até esse fluxo ser corrigido; criar sem `role` e usar a rota própria `PUT /api/admin/users/{user}/roles/{role}`.

## 5. Permissões e autorização

Foram encontradas 30 permissões no `RolePermissionSeeder`. A disponibilidade na base de dados em execução depende dos seeds executados; `DatabaseSeeder` chama `RolePermissionSeeder`, mas deixa outros seeders comentados.

| Permissão               | Recurso/operação                      | Endpoint(s)                                                                                                          |
| ----------------------- | ------------------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| `website.view`          | Consultar configuração                | `GET /api/admin/website-settings`, `GET /api/admin/website-settings/{website_setting}`                               |
| `website.create`        | Criar configuração                    | `POST /api/admin/website-settings`                                                                                   |
| `website.update`        | Actualizar configuração               | `PUT/PATCH /api/admin/website-settings/{website_setting}`                                                            |
| `website.delete`        | Eliminar configuração                 | `DELETE /api/admin/website-settings/{website_setting}`                                                               |
| `website.toggle`        | Activar configuração                  | `PATCH /api/admin/website-settings/{websiteSetting}/toggle`                                                          |
| `pages.view`            | Consultar páginas                     | `GET /api/admin/pages`, `GET /api/admin/pages/{page}`                                                                |
| `pages.update`          | Actualizar página                     | `PUT/PATCH /api/admin/pages/{page}`                                                                                  |
| `pages.toggle`          | Activar/desactivar página             | `PATCH /api/admin/pages/{page}/toggle`                                                                               |
| `sections.view`         | Consultar secções                     | `GET /api/admin/pages/{page}/sections`, `GET /api/admin/pages/{page}/sections/{section}`                             |
| `sections.update`       | Actualizar secção                     | `PUT /api/admin/pages/{page}/sections/{section}`                                                                     |
| `sections.reorder`      | Reordenar secções                     | `PATCH /api/admin/pages/{page}/sections/reorder`                                                                     |
| `sections.toggle`       | Alterar visibilidade                  | `PATCH /api/admin/pages/{page}/sections/{section}/toggle`                                                            |
| `social-links.view`     | Consultar ligações sociais            | `GET /api/admin/social-links`                                                                                        |
| `social-links.create`   | Criar ligação social                  | `POST /api/admin/social-links` (semeada, mas não verificada no controller)                                           |
| `social-links.update`   | Actualizar ligação social             | `PUT/PATCH /api/admin/social-links/{social_link}` (semeada, mas não verificada no controller)                        |
| `social-links.delete`   | Eliminar ligação social               | `DELETE /api/admin/social-links/{social_link}` (semeada, mas não verificada no controller)                           |
| `social-links.toggle`   | Activar/desactivar ligação social     | `PATCH /api/admin/social-links/{socialLink}/toggle` (semeada, mas não verificada no controller)                      |
| `business-hours.view`   | Listar horários                       | `GET /api/admin/business-hours`                                                                                      |
| `business-hours.update` | Actualizar horário                    | `PUT/PATCH /api/admin/business-hours/{business_hour}`                                                                |
| `users.view`            | Listar/consultar utilizadores         | `GET /api/admin/users`, `GET /api/admin/users/{user}`                                                                |
| `users.create`          | Criar utilizador                      | `POST /api/admin/users`                                                                                              |
| `users.update`          | Actualizar utilizador                 | `PUT/PATCH /api/admin/users/{user}`                                                                                  |
| `users.delete`          | Eliminar utilizador                   | `DELETE /api/admin/users/{user}`                                                                                     |
| `users.toggle`          | Activar/desactivar utilizador         | `PATCH /api/admin/users/{user}/toggle`                                                                               |
| `roles.view`            | Consultar cargos                      | `GET /api/admin/roles`, `GET /api/admin/roles/{role}`                                                                |
| `roles.assign`          | Atribuir cargo a utilizador           | `PUT /api/admin/users/{user}/roles/{role}`                                                                           |
| `roles.remove`          | Remover cargo de utilizador           | `DELETE /api/admin/users/{user}/roles/{role}`                                                                        |
| `permissions.view`      | Consultar permissões/efectivas        | `GET /api/admin/permissions`, `GET /api/admin/users/{user}/permissions`                                              |
| `permissions.assign`    | Atribuir permissão directa ou a cargo | `PUT /api/admin/users/{user}/permissions/{permission}`, `PUT /api/admin/roles/{role}/permissions/{permission}`       |
| `permissions.remove`    | Remover permissão directa ou de cargo | `DELETE /api/admin/users/{user}/permissions/{permission}`, `DELETE /api/admin/roles/{role}/permissions/{permission}` |

Regras adicionais:

- Todas as rotas `/api/admin/*` requerem sessão Sanctum.
- `roles` e `permissions` também passam por `can:admin`; o Gate aceita papel `Administrador`, com bypass global para `Super Administrador`.
- Nas policies, as operações CRUD de cargos/permissões usam as permissões acima. `promote` não chama policy, mas está no grupo `can:admin` e o serviço restringe o destino ao cargo Super Administrador.
- Só Super Administrador pode promover através do serviço; não se pode remover o último cargo nem o cargo Super Administrador.
- Concessão directa é limitada a permissões `website.*`. Cargos diferentes de Administrador/Super Administrador têm restrições de atribuição a permissões não-web; há verificações extra do serviço para preservar cargos privilegiados.
- Rotas `/api/public/*` não têm autorização explícita. `GET /api/public/users` expõe utilizadores, cargos e permissões sem autenticação.
- Social links: `view` verifica permissão; mutações dependem apenas de autenticação, embora existam policies e permissões seedadas.
- Form Requests validam a forma e os valores da entrada HTTP; services podem aplicar validações adicionais de domínio e invariantes. Diferenças entre essas camadas não são, por si só, inconsistências. A autorização é feita nos controllers/policies, não pelo `authorize()` dos Requests.

## 6. Guia de implementação do frontend

### Administração de páginas e secções

- Página de listagem: tabela com título, slug e estado; detalhe/editor usa título e secções ordenadas.
- Editor de secção: campo de título e editor JSON/conteúdo para `content`; não presumir esquema interno de conteúdo, pois não há validação interna confirmada.
- Controlo de visibilidade: switch/checkbox booleano com acção explícita `is_visible`; impedir visualmente ocultar a última secção visível de página publicada, mas tratar 422 do backend como autoridade final.
- Reordenação: lista ordenável; enviar lista completa dos UUIDs, sem duplicados, em `section_ids`.
- Acção de estado da página: botão/toggle sem payload. O estado actual está em `status`; o endpoint inverte o estado.
- Não apresentar criação/eliminações de página/secção: não há endpoints correspondentes.
- Permissões de interface: esconder/impedir edição sem `pages.update`, `pages.toggle`, `sections.update`, `sections.toggle` ou `sections.reorder`; a API fornece apenas `effective` de utilizador, não um endpoint para o próprio utilizador obter permissões de sessão.

### Configuração do website

- Tabela/lista: nome, telefone, email, endereço, moeda e `is_active`; detalhe com campos públicos completos.
- Formulário: texto para nome, telefone, email, endereço, Plus Code; textarea para descrição; campos numéricos para latitude/longitude; select de moeda com `AKZ`, `AOA`, `KZ`; input file de imagem só depois de confirmar persistência do upload no backend.
- `is_active` não é enviado na criação/actualização. Usar a acção separada de activar configuração.
- Eliminar configuração activa deverá ser bloqueado visualmente quando se conhece `is_active`, mas o endpoint também falha com 500 em vez de um erro de domínio apropriado.
- Permissões: `website.view/create/update/delete/toggle` conforme acção.

### Ligações sociais

- Tabela: plataforma, URL, estado activo e timestamps; formulário com `platform`, `url`, `is_active`.
- `is_active` é checkbox/switch no formulário de criação/edição; existe também endpoint toggle sem payload.
- Interface deve restringir mutações por `social-links.*` apenas como intenção de produto: actualmente o backend não as verifica, pelo que a autorização efectiva é só sessão.
- Lista pública deve usar `/api/public/social-links`, que omite IDs, estado e timestamps.

### Horários

- Tabela semanal prevista: dia, hora de abertura e hora de fecho. Select de dia 1–7 na entrada (1 Domingo, 2 Segunda-feira, ..., 7 Sábado), time inputs `HH:mm`.
- Exibir resposta do Resource traduzindo `day_of_week` recebido como nome; não comparar directamente com inteiro de entrada.
- Neste momento só leitura e tentativa de actualização estão implementadas; não construir criação/eliminação como fluxos funcionais sem correcção backend. Testar a actualização com cautela por causa de campos parciais/nulos.
- Usar `GET /api/public/business-hours` para leitura pública. A resposta inclui `is_open`, calculado pelo backend.

### Administração de cargos e permissões

- Página de cargos: tabela `name`; detalhe com lista de permissões `{id,name}`.
- Página de permissões: lista de nomes; detalhe de utilizador com separação directa/herdada/efectiva.
- Controlos de atribuição usam acções sem formulário: IDs vão no path, body vazio. Confirmação antes de remover cargo/permissão e feedback para regras de cargo privilegiado.
- A interface de atribuição directa deve limitar escolhas a `website.*`; cargos não privilegiados não devem receber permissões fora do âmbito web.
- Não há criação/edição de cargos ou permissões, nem endpoint dedicado para obter o utilizador autenticado e as suas permissões efectivas. Não deduzir autorização de UI a partir de `/api/public/users`.

### Administração de utilizadores

- Listar e consultar utilizadores através de `GET /api/admin/users` e `GET /api/admin/users/{user}`; a listagem aceita `name` como filtro opcional e não é paginada.
- Criar utilizadores com `name`, `email`, `password`, `password_confirmation` e, opcionalmente, `role`. A resposta contém `id`, `name`, `email`, `status`, `created_at` e `roles`.
- Editar `name` e/ou `email` por `PUT/PATCH /api/admin/users/{user}`. Não enviar `status` nessa operação: activar/desactivar é uma acção separada.
- Usar `PATCH /api/admin/users/{user}/toggle` sem body para inverter o status; actualizar o switch com o `data.status` devolvido. Tratar 403 como falta de permissão quando recebido; falhas internas podem chegar como 500.
- O toggle altera o campo persistido, mas a autenticação actual não verifica `status`; não apresentar esta acção como revogação efectiva de sessões ou bloqueio de login.
- Proteger os controlos segundo `users.view/create/update/delete/toggle`. A exclusão do papel `Super Administrador` é recusada com 403; não apresentar a exclusão como bem-sucedida nesse caso.

Exemplo de alternância, usando a função `apiJson` definida abaixo:

```js
const updatedUser = await apiJson(`/admin/users/${user.id}/toggle`, {
    method: "PATCH",
    xsrfToken: readCookie("XSRF-TOKEN"),
});

setUser((current) => ({ ...current, status: updatedUser.status }));
```

### Estados comuns de interface

- Carregamento: indicar estado enquanto o pedido decorre; bloquear submissões duplicadas em mutações.
- Vazio: apresentar lista vazia quando `data` é `[]`; em detalhes tratar 404 como recurso removido/inexistente.
- Sucesso: verificar `response.ok`, e para endpoints com envelope verificar `success` antes de usar `data`.
- Validação: mapear `errors` do Laravel para campos e também aceitar `{success:false,message}` para erros de domínio.
- Autenticação/autorização: tratar 401 para sessão expirada; 403 quando devolvido pelo middleware `can:admin`; não assumir que uma falha de policy virá sempre como 403, pois certos controllers devolvem 500.
- Conflito: não existe contrato 409 confirmado.

## 7. Exemplos de integração

### Função de pedido JSON com erros

```js
async function apiJson(path, { method = "GET", body, xsrfToken } = {}) {
    const response = await fetch(`https://servidor.example/api${path}`, {
        method,
        credentials: "include",
        headers: {
            Accept: "application/json",
            ...(body === undefined
                ? {}
                : { "Content-Type": "application/json" }),
            ...(xsrfToken ? { "X-XSRF-TOKEN": xsrfToken } : {}),
        },
        ...(body === undefined ? {} : { body: JSON.stringify(body) }),
    });

    if (response.status === 401)
        throw new Error("Sessão não autenticada ou expirada.");
    if (response.status === 403)
        throw new Error("Sem autorização para esta operação.");

    const payload = response.status === 204 ? null : await response.json();
    if (response.status === 422) {
        const error = new Error(payload.message ?? "Dados inválidos.");
        error.validationErrors = payload.errors ?? {};
        throw error;
    }
    if (!response.ok || payload?.success === false) {
        throw new Error(
            payload?.message ?? `Pedido falhou (${response.status}).`,
        );
    }

    return payload?.data ?? payload;
}
```

O envelope e o tratamento 422 acima reflectem formatos distintos existentes. Em alguns controllers, erros de autorização/regra de negócio são convertidos em 500. A função não interpreta esse 500 como validação.

### Actualizar título de página

```js
const page = await apiJson("/admin/pages/UUID_DA_PAGINA", {
    method: "PATCH",
    body: { title: "Sobre nós" },
    xsrfToken: readCookie("XSRF-TOKEN"),
});
```

### Reordenar secções

```js
const updatedSections = await apiJson(
    "/admin/pages/UUID_DA_PAGINA/sections/reorder",
    {
        method: "PATCH",
        body: { section_ids: ["UUID_SECCAO_1", "UUID_SECCAO_2"] },
        xsrfToken: readCookie("XSRF-TOKEN"),
    },
);
```

### Tratar validação 422 campo a campo

```js
try {
    await apiJson("/admin/social-links", {
        method: "POST",
        body: {
            platform: "Website",
            url: "https://example.com",
            is_active: true,
        },
        xsrfToken: readCookie("XSRF-TOKEN"),
    });
} catch (error) {
    if (error.validationErrors) {
        // Associar cada chave de error.validationErrors ao campo correspondente.
        renderFieldErrors(error.validationErrors);
    } else {
        renderRequestError(error.message);
    }
}
```

### Leitura pública

```js
const response = await fetch(
    "https://servidor.example/api/public/pages/sobre-nos",
    {
        headers: { Accept: "application/json" },
    },
);
const payload = await response.json();
if (!response.ok || !payload.success)
    throw new Error(payload.message ?? "Falha ao carregar página.");
const publicPage = payload.data;
```

### Upload

O Request de Website Settings aceita campo de ficheiro `logo`; o processamento/persistência não está confirmado. Se o frontend precisar de experimentar este endpoint, usar `FormData` sem definir `Content-Type` manualmente:

```js
const form = new FormData();
form.append("name", "Restaurante");
form.append("phone", "+244923456789");
form.append("address", "Luanda");
form.append("logo", fileInput.files[0]);

const response = await fetch(
    "https://servidor.example/api/admin/website-settings",
    {
        method: "POST",
        credentials: "include",
        headers: {
            Accept: "application/json",
            "X-XSRF-TOKEN": readCookie("XSRF-TOKEN"),
        },
        body: form,
    },
);
```

Não há upload genérico separado. Até se confirmar o armazenamento no serviço, o frontend não deve assumir que o ficheiro será persistido ou que `logo` de resposta é URL acessível.

## 8. Comportamentos observáveis e itens que requerem atenção

As validações de Form Request e de service pertencem a camadas diferentes: o Request valida o payload HTTP e o service protege regras/invariantes do domínio. A existência de regras adicionais ou diferentes no service não é, isoladamente, uma inconsistência. Os itens abaixo registam apenas comportamentos observáveis com impacto no contrato ou no consumo pelo frontend.

1. **Rota pública de utilizadores expõe dados:** `/api/public/users` não tem autenticação nem Resource. Devolve os modelos e relações `roles`/`permissions`; campos não ocultados pelo modelo podem incluir UUID, nome, email e `email_verified_at`. Não consumir como API de frontend e rever a exposição.
2. **Rotas resource sem método implementado:** `POST` e `DELETE /api/admin/business-hours`, `GET /api/admin/social-links/create`, `GET /api/admin/social-links/{social_link}`, `GET /api/admin/social-links/{social_link}/edit`, `GET /api/admin/website-settings/create` e `GET /api/admin/website-settings/{website_setting}/edit` aparecem no route:list, mas o método indicado não existe no controller. O total é 7 rotas registadas sem operação funcional confirmada.
3. **Autorização incompleta em social links:** mutações e toggle não chamam `checkPermission`, apesar das policies/permissões existirem. A listagem chama `social-links.view`; o resto requer apenas sessão.
4. **Actualização de Business Hour pode falhar para payload parcial:** embora o Request aceite campos opcionais, o service precisa dos valores de abertura e fecho para montar a actualização; enviar apenas `day_of_week` pode deixar chaves ausentes, e horas persistidas nulas podem provocar erro ao formatar. Isto é uma limitação concreta de execução, não uma inconsistência por haver validações em duas camadas. Além disso, a saída representa dia como nome enquanto a entrada usa inteiro.
5. **Actualização pode fechar um horário:** enviar `opens_at` e `closes_at` simultaneamente como `null` limpa ambos os campos; a leitura pública devolve os dois como `null` e `is_open: false`.
6. **Upload de logo não comprovado:** Requests validam `logo`, mas o campo persistido do Resource/Model é `logo_path`; não foi encontrada conversão/armazenamento de UploadedFile no serviço. O logo pode não ser persistido.
7. **Status de erro inconsistente:** vários controllers capturam `Exception` e retornam 500, incluindo erros de permissão originalmente 403, regras de atribuição/remover cargo e falhas de update. O cliente deve mostrar erro genérico para 500 e não o tratar como erro de campo.
8. **Relação página/secção:** update/toggle abortam com 404 antes do `try` para IDs de secção não pertencentes à página; o `show` faz validação dentro do serviço e o controller pode converter o erro em 500.
9. **Uniqueness de URL social inconsistente:** criação valida URL única, actualização não. Não foi confirmado que URLs repetidas são rejeitadas na actualização.
10. **Resource de Website Setting e status 204:** a resposta de eliminação foi codificada com envelope JSON e status 204, mas clientes HTTP normalmente não recebem corpo com esse status.
11. **Autenticação por token ausente:** Sanctum está configurado, mas não existe endpoint de emissão de token na aplicação. O contrato implementado para browser é sessão stateful.
12. **Verificação de email não confirmada:** controllers e rotas existem, mas `User` não implementa `MustVerifyEmail` nem o contrato de verificação foi confirmado. Login não verifica estado de email.
13. **Seeders:** `RolePermissionSeeder` contém 30 permissões, mas `DatabaseSeeder` deixa outros seeders comentados. Um `PermissionSeeder` separado contém nomenclatura diferente e não é chamado por `DatabaseSeeder`; estado real depende dos seeds aplicados à base.
14. **Funcionalidades sem rotas:** pratos, reservas, criação de páginas/secções, criação/eliminações completas de horários, emissão de tokens Sanctum e upload com persistência não têm endpoint funcional confirmado. Existe apenas leitura pública em `GET /api/public/business-hours`. Requests, Models, Policies ou Services isolados não são contrato API.
15. **Atribuição de cargo durante criação de utilizador:** `POST /api/admin/users` valida `role`, mas o controller não passa os modelos esperados pelo service; além disso, o utilizador é criado antes da tentativa. Não enviar `role` nesse endpoint até a integração ser corrigida; atribuir depois pela rota específica de cargos.
