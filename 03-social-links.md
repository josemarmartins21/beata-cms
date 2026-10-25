# PRD 01 — Bunisess Hours

**Secção:** Links de redes social

**Versão:** 1.0.0

**Status:** Planejado

**Dependências:**

- Usuários


---

# Objetivo

Esta secção possibilitará os funcionários fazerem manipulação dos links
das redes sociais da empresa, podendo também adicionar facilmente o link da página (perfil)
de uma rede social criada depois que o site for no ar.

---

# Problema

Sem esta secção a página ficaria presa a um perfil em determinada
plataforma sem a possibilidade trazer o link do novo perfil da empresa
e fazendo com que a empresa perdesse seguidores (clientes).

---

# Objetivos do Módulo

- Permitir adicionar uma nova rede social da empresa.
- Actualizar o link do perfil na plataforma quando necessário.

---

# Usuários

| Perfil | Acesso |
|---------|--------|
| Administrador | Completo |
| Gerente | Completo |


---

# Histórias de Utilizador

## US001

Como gerente, quero poder adicionar perfis da empresa em plataformas digitais
quando necessário e posteriormente poder actualizar também.

---


# Funcionalidades


## Manipulação dos dados
- CRUD (criar, ler, actualizar, excluir) horários de trabalho
---

# Requisitos Funcionais

## RF001

CRUD (criar, ler, actualizar, excluir)

---

# Regras de Negócio

## RN001

Só poderá existir um link para cada plataforma.

## RN002

O gerente deverá ser capaz de decidir se deve apresentar ou
não o link na página.


---



# Permissões

| Ação | Admin | Gerente | 
|-------|:----:|:-------:|
| CRUD | ✅ | ✅ | 


---


# APIs

## Secção de configurações

```
GET /social-links
```

Retorna:

- Lista (tabela) de perfis da empresa em plataformas
digitais

---

```
POST /social-links
```

Retorna:

- Menssagem de sucesso!

---

```
UPDATE /social-linkss/{id}
```

Retorna:

- Menssagem de sucesso!

---

```
DELETE /social-links/{id}
```

Retorna:

- Menssagem de sucesso!

---

# Requisitos Não Funcionais

## Performance

Carregamento inferior a 2 segundos.

---

## Responsividade

Compatível com:

- Desktop
- Tablet
- Mobile

---

## Segurança

A secção deve respeitar o sistema de permissões.

---

# Melhorias Futuras


# Dependências

Este módulo depende dos seguintes módulos:

- Utilizadores