# Beata CMS — Módulo Authorization & Permissions

Módulo frontend de administração de utilizadores, cargos e permissões, integrado com a API Laravel existente (Sanctum stateful). Desenvolvido em HTML5 + CSS3 + JavaScript Vanilla (ES6+), sem frameworks.

## Estrutura

```
authorization/
├── index.html
├── assets/
│   ├── css/
│   │   ├── base.css            # tokens, reset, tipografia
│   │   ├── layout.css          # shell, sidebar, páginas, login
│   │   ├── components.css      # botões, tabelas, badges, modal, toast, loader
│   │   └── authorization.css   # estilos específicos do módulo
│   ├── js/
│   │   ├── app.js              # router (hash), sessão, layout
│   │   ├── config/api.config.js
│   │   ├── services/           # api, auth, user, role, permission
│   │   ├── modules/            # dashboard, users, roles, permissions
│   │   ├── components/         # modal, toast, table, badge, loader
│   │   └── utils/              # dom, formatters, validation
│   └── images/
└── README.md
```

## Configuração

1. A API usa `http://localhost:8000` por padrão. Para outro ambiente, definir `window.BEATA_API_BASE_URL` antes de carregar `assets/js/app.js` ou alterar o fallback em `assets/js/config/api.config.js`:
   ```html
   <script>
     window.BEATA_API_BASE_URL = "https://servidor.example";
   </script>
   <script type="module" src="assets/js/app.js"></script>
   ```
2. Servir a pasta `authorization/` por HTTP na origem configurada em `FRONTEND_URL` no backend. Embora o fallback documentado seja `http://localhost:3000`, o backend deste ambiente responde CORS para `http://localhost:5173`; Sanctum precisa permitir credenciais e cookies nessa origem.

- Neste ambiente: `php -S localhost:5173 -t .` a partir desta pasta.

3. Não abrir via `file://` — os cookies de sessão e o CSRF exigem origem HTTP.
4. Fazer login com uma conta activa (`status = true`). O limite de 5 tentativas por email/IP está activo no backend.

## Contexto de autorização do utilizador autenticado

**Limitação da API:** não existe endpoint para obter as permissões efectivas do utilizador autenticado. `/api/public/users` está explicitamente proibido para este fim.

O módulo aceita contexto injectado pelo dashboard hospedeiro antes de carregar `app.js`:

```html
<script>
  window.BEATA_AUTH = {
    roles: ["Administrador"],
    permissions: [
      "users.view",
      "users.create",
      "users.update",
      "users.toggle",
      "users.delete",
      "roles.view",
      "roles.assign",
      "roles.remove",
      "permissions.view",
      "permissions.assign",
      "permissions.remove",
    ],
  };
</script>
```

- Se injectado, os controlos são mostrados/ocultados conforme essas permissões (com bypass total para `Super Administrador`, espelhando o `Gate::before`).
- Se não injectado, o módulo opera em modo permissivo de UI (fail-open): apresenta os controlos e deixa o backend recusar o que não for autorizado. A API continua a ser a autoridade final — o controlo de UI nunca é mecanismo de segurança.

## Autenticação e segurança

- Fluxo stateful: `GET /sanctum/csrf-cookie` → `POST /login` → cookies incluídos em todos os pedidos (`credentials: "include"`).
- Header `X-XSRF-TOKEN` (valor URL-decoded do cookie `XSRF-TOKEN`) em todos os pedidos que alteram dados.
- Sem Bearer tokens (a API não emite tokens).
- Sem `localStorage`/`sessionStorage` para palavras-passe, cookies ou CSRF.
- Sem `innerHTML` com dados dinâmicos — todo o DOM é construído com `createElement`/`textContent`.
- Respostas 204 processadas sem `response.json()`.
- Envelope `{success, message, data}` e formato de validação 422 `{message, errors}` reconhecidos pelo cliente centralizado.
- Erros 500 apresentados com mensagem genérica e profissional (alguns controllers convertem 403/erros de domínio em 500 — o cliente não os interpreta como validação).

## Funcionalidades implementadas

| Área                  | Operações                                                                                                                                  |
| --------------------- | ------------------------------------------------------------------------------------------------------------------------------------------ |
| Overview              | Indicadores calculados das respostas reais (utilizadores, activos/inactivos, cargos, permissões) + acesso rápido                           |
| Utilizadores          | Listar (pesquisa por `name`), consultar, criar, editar (nome/email), activar/desactivar, eliminar                                          |
| Detalhe de utilizador | Cargos (atribuir/remover com regras), promoção especial, permissões directas/herdadas/efectivas, atribuição directa limitada a `website.*` |
| Cargos                | Listar, consultar detalhe com permissões agrupadas por recurso, atribuir/remover permissões com restrições                                 |
| Permissões            | Catálogo agrupado por recurso (só leitura)                                                                                                 |

## Limitações da API reflectidas no módulo

1. **Sem CRUD de cargos** — não existem endpoints; não há botões de criar/editar/eliminar cargos.
2. **Sem CRUD de permissões** — catálogo é só leitura.
3. **Sem endpoint de permissões do utilizador autenticado** — ver secção de contexto acima.
4. **Criação de utilizadores sem `role`** — o pedido `POST /api/admin/users` falha na atribuição de cargo; o módulo cria sem cargo e o cargo é atribuído depois via `PUT /users/{user}/roles/{role}`.
5. **Atribuição directa limitada a `website.*`** — o select de atribuição directa só oferece `website.*`; o backend é sempre tratado como autoridade.
6. **Nunca remover o último cargo** — bloqueado na UI e tratado o erro do backend.
7. **`Super Administrador` não removível** — botão de remoção desactivado com explicação.
8. **Promoção especial restrita** — só visível quando o contexto indica `Super Administrador`; confirmação explícita obrigatória.
9. **Utilizadores `Super Administrador` não elimináveis** — eliminação bloqueada na UI; 403 tratado.
10. **`status` não bloqueia login** — a acção activar/desactivar é apresentada como marcador persistido, não como revogação de sessão.
11. **Listagens sem paginação** — sem paginação fictícia.
12. **Permissões efectivas reais** — o detalhe de utilizador separa claramente directas, herdadas (com cargo de origem) e efectivas; uma permissão herdada nunca é apresentada como directa.
13. **Erros heterogéneos** — 401/403/404/422/500 com mensagens distintas; 500 nunca interpretado como validação.

## Decisões de UX relevantes

- Nenhum `alert()`/`confirm()` nativo — modais e toasts próprios.
- Operações destrutivas (eliminar, remover cargo/permissão, promover) exigem confirmação explícita.
- Botões desactivados durante operações em curso (sem submissões duplicadas).
- Erros de validação 422 apresentados junto dos campos respectivos.
- Estados de loading, vazio, erro e sucesso em todas as páginas.
- Design responsivo; referência visual: Linear / Vercel / Stripe Dashboard (organização e hierarquia, sem cópia).
