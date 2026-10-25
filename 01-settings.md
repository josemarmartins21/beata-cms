# PRD 01 — Settings

**Secção:** Configurações

**Versão:** 1.0.0

**Status:** Planejado

**Dependências:**

- Usuários


---

# Objetivo
Esta secção permitirá fazer personalizações do conteúdo essêncial da página
como: o nome, descrição, logotipo.


---

# Problema

Sem um painel que permite fazer mod. na indentidade da página
os funcioários não conseguiriam trazer a evolução da empresa à página
ficando preso em informações desactualizadas e chamadas constantes aos devs.

---

# Objetivos do Módulo

- Possibilitar a personalização da informação geral da página.
- Tornar a personalização mais rápida e flexivel podendo armazenar
o histórico de evolução identidade da empresa.

---

# Usuários

| Perfil | Acesso |
|---------|--------|
| Administrador | Completo |
| Gerente | Completo |


---

# Histórias de Utilizador

## US001

Como administrador, eu quero.

---

## US002

Como diretor,

Quero visualizar a receita mensal,

Para acompanhar o desempenho financeiro.

---

## US003

Como gestor comercial,

Quero visualizar imóveis disponíveis,

Para acompanhar as oportunidades de venda.

---

## US004

Como consultor,

Quero visualizar minhas visitas agendadas,

Para organizar meu dia.

---

# Funcionalidades


## Manipulação dos dados
- CRUD (criar, ler, actualizar, excluir) configurações da página
---

# Requisitos Funcionais

## RF001

CRUD (criar, ler, actualizar, excluir)

---

# Regras de Negócio

## RN001

Só será habilitada uma configuração de cada vez.


## RN002

A página não deve ficar sem uma configuração visível.

---



# Permissões

| Ação | Admin | Gerente | 
|-------|:----:|:-------:|
| CRUD | ✅ | ✅ | 


---


# APIs

## Secção de configurações

```
GET /settings-page
```

Retorna:

- Lista (tabela) de configurções

---

```
POST /settings-page
```

Retorna:

- Menssagem de sucesso!

---

```
UPDATE /settings-page/{id}
```

Retorna:

- Menssagem de sucesso!

---

```
DELETE /settings-page/{id}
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


---

# Dependências

Este módulo depende dos seguintes módulos:

- Utilizadores



