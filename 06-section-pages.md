# PRD 01 — Gestão de Secção de Página

**Secção:** Páginas

**Versão:** 1.0.0

**Status:** Planejado

**Dependências:**

- Utilizadores
- Autenticação e autorização

---

# Objectivo

Permitir que administradores e gerentes mod. o conteudo existente em
cada secção de uma página.


---

# Problema

Sem este módulo, os funcionários não conseguem actualizar o conteúdo das secções das páginas e nem decidir
qual secção deve ou não estar vísivel na página.

---

# Objectivos do Módulo

- Permitir consultar e actualizar todas as informações da secção de uma página.
- Permitir tornar ou não vísivel determinda secção de uma página.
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

Como gerente, quero editar o conteúdo da secção de uma página quando necessário para manter a informação apresentada aos clientes sempre actualizada.

**Critérios de aceitação:**

- Um gerente autenticado e autorizado pode alterar o conteúdo.
- O conteúdo não pode estar vazio (a secção não pode estar sem nada).
- A alteração é guardada e reflectida no website.
- O sistema apresenta uma confirmação ou um erro adequado.

## US002 — Controlar visibilidade

Como gerente, quero activar ou desactivar a secção de uma página para decidir quais as secções ficam disponíveis aos visitantes.

**Critérios de aceitação:**

- Um utilizador autorizado pode alterar o estado de visibilidade.
- As secções inactivas deixam de estar vísiveis publicamente.
- O sistema impede a desactivação da última secção activa.
- A alteração é guardada e o CMS apresenta o estado actualizado.

---

# Funcionalidades

## Manipulação dos dados

- Listar e consultar as secções disponíveis.
- Actualizar o conteúdo das secções.
- Activar e desactivar secções.
- Permitir reordenação das secções.


---

# Requisitos Funcionais

## RF001

O sistema deve listar todas as secções registadas dentro de cada end-point de detalhe de cada página, incluindo o título e o estado de visibilidade.

## RF002

O sistema deve permitir consultar os detalhes de uma secção também (imagens, texto longo).

## RF003

O sistema deve permitir a utilizadores autorizados actualizar o conteúdo de uma secção.

## RF004

O sistema deve permitir a utilizadores autorizados activar ou desactivar uma secção, respeitando as regras de negócio.

---

# Regras de Negócio

## RN001

Deve existir ao menos uma secção activa
para cada página.

## RN002

Apenas utilizadores com permissões adequadas podem alterar as secções.

## RN005

O conteúdo de uma secção não pode ser vazio deve existir ao menos um titulo com uma imagem.


---

# Permissões

| Acção | Admin | Gerente |
|---|:---:|:---:|
| Listar e consultar | ✅ | ✅ |
| Editar conteúdo geral | ✅ | ✅ |
| Activar/desactivar | ✅ | ✅ |


---

# APIs

## Secção de páginas

```http
GET /section-page
```

Retorna:

- Lista de secções com identificador, título, e estado de visibilidade.
- Código HTTP `200` em caso de sucesso.
- Devem ser apresentadas em formato de tabela dentro da visualização detalhada de cada página.

---

```http
GET /section-page/{id}
```

Retorna:

- Todos os detalhes da secção.

---


```http
PUT /section-page/{id}
```

Permite actualizar todo conteúdo da secção.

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

Por se definir...

---

# Dependências

Esta secção depende das seguintes secções:

- Utilizadores
- Autenticação e autorização
