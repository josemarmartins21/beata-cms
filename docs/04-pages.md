# PRD 01 — Gestão de Páginas

**Secção:** Páginas

**Versão:** 1.0.0

**Status:** Planejado

**Dependências:**

- Utilizadores
- Autenticação e autorização

---

# Objectivo

Permitir que administradores e gerentes consultem as páginas do website, alterem os seus títulos e controlem a sua visibilidade pública sem depender constantemente da equipa de desenvolvimento.


---

# Problema

Sem este módulo, os funcionários não conseguem actualizar os títulos nem decidir quais as páginas que devem estar visíveis no website, sendo obrigados a contactar a equipa de desenvolvimento para alterações simples.

---

# Objectivos do Módulo

- Permitir consultar e actualizar informações essenciais de uma página.
- Permitir activar ou desactivar a visibilidade pública das páginas.
- Garantir que as alterações respeitam as regras de negócio e as permissões.
- Reduzir a dependência da equipa de desenvolvimento para alterações de rotina.

---

# Utilizadores

| Perfil | Acesso |
|---|---|
| Administrador | Completo, dentro das operações disponibilizadas pelo módulo |
| Gerente | Completo, dentro das operações disponibilizadas pelo módulo |

---

# Histórias de Utilizador

## US001 — Editar título

Como gerente, quero editar o título de uma página quando necessário para manter a informação apresentada aos clientes actualizada.

**Critérios de aceitação:**

- Um gerente autenticado e autorizado pode alterar o título.
- O título não pode estar vazio.
- A alteração é guardada e reflectida no website.
- O sistema apresenta uma confirmação ou um erro adequado.

## US002 — Controlar visibilidade

Como gerente, quero activar ou desactivar uma página para decidir quais as páginas que ficam disponíveis aos visitantes.

**Critérios de aceitação:**

- Um utilizador autorizado pode alterar o estado de visibilidade.
- As páginas inactivas deixam de estar acessíveis publicamente.
- O sistema impede a desactivação da última página activa.
- A alteração é guardada e o CMS apresenta o estado actualizado.

---

# Funcionalidades
- Editar titúlo
- Alterar visibilidade

## Manipulação dos dados

- Listar e consultar as páginas disponíveis.
- Actualizar o título das páginas.
- Activar e desactivar páginas.


---

# Requisitos Funcionais

## RF001

O sistema deve listar todas as páginas registadas, incluindo o título e o estado de visibilidade.

## RF002

O sistema deve permitir consultar os detalhes de uma página.

## RF003

O sistema deve permitir a utilizadores autorizados actualizar o título de uma página.

## RF004

O sistema deve permitir a utilizadores autorizados activar ou desactivar uma página, respeitando as regras de negócio.

---

# Regras de Negócio

## RN001

O website deve manter pelo menos uma página activa. O sistema deve rejeitar qualquer operação que deixe todas as páginas inactivas.

## RN002 

A página definida como inicial não pode ser desactivada sem que outra página seja previamente definida como inicial.

## RN003

Apenas utilizadores com permissões adequadas podem alterar as páginas.

## RN004

As páginas inactivas não devem ser disponibilizadas ao público, mesmo através do respectivo URL directo.

## RN005

O título de uma página não pode ser vazio.


---

# Permissões

| Acção | Admin | Gerente |
|---|:---:|:---:|
| Listar e consultar | ✅ | ✅ |
| Editar título | ✅ | ✅ |
| Activar/desactivar | ✅ | ✅ |


---

# APIs

## Secção de páginas

```http
GET /pages
```

Retorna:

- Lista de páginas com identificador, título e estado de visibilidade.
- Código HTTP `200` em caso de sucesso.
- Os cards são componentes da interface, não o formato da resposta da API.

---

```http
GET /pages/{id}
```

Retorna:

- Dados da página solicitada (`200`) ou erro de recurso não encontrado (`404`).

---


```http
PATCH /pages/{id}
```

Permite actualizar o título e/ou a visibilidade.

Retorna:

- Dados actualizados ou mensagem de sucesso (`200`).
- Erro de validação (`422`), autorização (`403`) ou recurso inexistente (`404`), conforme o caso.
- Se a alteração violar RN001 ou RN002, deve ser rejeitada com um erro documentado.

---

# Requisitos Não Funcionais

## Performance

A listagem de páginas no CMS deverá carregar em menos de 2 segundos em condições de teste definidas (ambiente, volume de dados e ligação). O critério deverá ser medido antes da aceitação do módulo.

---

## Responsividade

Compatível com:

- Desktop
- Tablet
- Mobile

---

## Segurança

- Exigir autenticação para aceder ao módulo administrativo.
- Validar permissões no backend, e não apenas na interface.
- Validar os dados recebidos antes de os guardar.
- Aplicar protecção CSRF às operações web baseadas em sessões, quando aplicável.

---

# Melhorias Futuras

- Histórico de alterações e identificação do utilizador responsável.
- Agendamento de publicação e desactivação.
- Pré-visualização antes da publicação.
- Gestão de páginas dinâmicas, caso não seja incluída na primeira versão.

---

# Dependências

Esta secção depende das seguintes secções:

- Utilizadores
- Autenticação e autorização

---

# Decisões Pendentes

- O CMS poderá criar e eliminar páginas ou apenas gerir páginas predefinidas?
- A página inicial será obrigatória e permanentemente activa?
- O módulo utilizará API JSON ou rotas web com Blade?
- A eliminação, se existir, será lógica ou definitiva?
