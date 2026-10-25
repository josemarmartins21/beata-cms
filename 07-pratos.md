# PRD 01 — Gestão de Cardápio (pratos) do Restaturante

**Secção:** Pratos

**Versão:** 1.0.0

**Status:** Planejado
**Dependências:**

- Utilizadores
- Autenticação e autorização

---

# Objectivo

Permitir que administradores e gerentes registem e manipulem as informações pratos que vão
chegando a cozinha do restaurante.


---

# Problema

Sem esta secção não seria trivial a inserção de pratos novos do restaurante ao website, fazendo 
com que os usuário não conteplem as delícias mais recentes do restaturante em um curto periodo 
de tempo.

---

# Objectivos do Módulo

- Permitir consultar e actualizar os pratos do restaturantes.
- Permitir adicionar os pratos mais recentes do cardápio do restaurante.
- Permitir alterar a visibilidade dos pratos do restaurante.
- Reduzir a dependência da equipa de desenvolvimento para alterações de rotina.

---

# Utilizadores

| Perfil | Acesso |
|---|---|
| Administrador | Completo, dentro das operações disponibilizadas pelo módulo |
| Gerente | Completo, dentro das operações disponibilizadas pelo módulo |

---

# Histórias de Utilizador

## US001 — Editar prato

Como gerente, quero poder actaulizar a descrição, fotografia de um determinado prato
no cardápio do restaurante.

**Critérios de aceitação:**

- Um prato deve possuir apenas uma imagem vísivel.

## US002 — Adicionar pratos

Como gerente, quero poder adicionar os pratos que vão chegando a nossa cozinha
para manter os clientes actualizados sobre as novidades dentro da nossa cozinha.

**Critérios de aceitação:**

- Deve ser definido um nª máximo de pratos a serem apresentados na página.


## US002 — Excluir Prato

Como gerente, quero poder excluir pratos que já não estão ser comercializados dentro
do nosso restaurantes.

**Critérios de aceitação:**

- Deve existir ao menos 1 prato a ser apresentado na página púbilica.

---

# Funcionalidades

## Manipulação dos dados

- Listar e consultar detalhes de um prato.
- Actualizar dados de uma prato.
- Alterar a visibilidade de um prato.
- Alternar a imagem a ser apresentada de um prato.


---

# Requisitos Funcionais

## RF001

O deve listar os pratos a partir da sua categoria.

## RF002

O sistema deve permitir consultar os detalhes uma prato.

## RF003

O sistema deve permitir vincular várias imagens a um prato.

## RF004

O sistema deve permitir selecionar qual imagem deve acompanhar o prato no website.

---

# Regras de Negócio

## RN001

Deve existir ao um nª de pratos vísivel.

## RN002

Apenas utilizadores com permissões adequadas podem alterar as secções.

## RN003

Um prato não pode ser publicado sem uma imagem.

## RN003

Deve existir no máximo uma imagem activa para cada prato.


---

# Permissões

| Acção | Admin | Gerente | Usuário
|---|:---:|:---:|:---:|
| Listar e consultar | ✅ | ✅ |  ✅ |
| Editar detalhes | ✅ | ✅ | X |
| Activar/desactivar | ✅ | ✅ | X |
| Criar | ✅ | ✅ | X |
| Excluir | ✅ | ✅ | X |


---

# APIs

## Pratos

```http
GET /pratos
```

Retorna:

- Lista cards de pratos com uma imagem, nome, preço, botão de ver mais.

---

```http
POST /pratos
```

Retorna:

- Detalhes do prato criado.

---

```http
POST /pratos/imagens
```


Permite realizar um upload de uma imagem de um prato.

---

```http
PATCH /pratos/imagens/active
```


Permite tornar a imagem como imagem visível do prato na página.

---

```http
GET /pratos/{id}
```

Retorna:

- Todos os detalhes do prato selecioando.

---

```http
DELETE /pratos/{id}
```

Retorna:

- Permite exluir um prato caso seja possível em função
das regras de negócio.

---


```http
PUT /pratos/{id}
```

Permite actualizar todo conteúdo do prato.

Retorna:

- Dados actualizados ou mensagem de sucesso (`200`).
- Erro de validação (`422`), autorização (`403`) ou recurso inexistente (`404`), conforme o caso.
- Se a alteração violar RN001 ou RN002, deve ser rejeitada com um erro documentado.

---

# Requisitos Não Funcionais

## Performance

A listagem dos pratos no CMS deverá carregar em menos de 2 segundos em condições de teste definidas (ambiente, volume de dados e ligação). O critério deverá ser medido antes da aceitação do módulo.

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
