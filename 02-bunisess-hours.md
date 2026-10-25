# PRD 01 — Bunisess Hours

**Secção:** Horas de trabalho

**Versão:** 1.0.0

**Status:** Planejado

**Dependências:**

- Usuários


---

# Objetivo

Esta secção possibilitará os funcionários definirem em que periódo a empresa funcionará em um determinado
dia da semana.

---

# Problema

Sem esta secção a página se limitaria a apresentar o mesmo periódo de trabalho mesmo
em dias que especiais como fins de semanas, feriados, folgas, etc. Fazendo com que os
funcinários andassem atrás dos devs para fazerem a mod.

---

# Objetivos do Módulo

- Manter o horário de trabalho sempre actualizado.
- Permitir decidir o horário de funcionamento em cada dia da semana.
- Poder actualizar o horário de cada dia quando necessário.

---

# Usuários

| Perfil | Acesso |
|---------|--------|
| Administrador | Completo |
| Gerente | Completo |


---

# Histórias de Utilizador

## US001

Como gerente, quero poder deixar claro a partir da página
o nosso horário funcionamento e poder fazer personalizações antessipadas quando
necessário.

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

Só poderão existir horas de trabalho dos 7 dias da semanas.


---



# Permissões

| Ação | Admin | Gerente | 
|-------|:----:|:-------:|
| CRUD | ✅ | ✅ | 


---


# APIs

## Secção de configurações

```
GET /bunisess-hours
```

Retorna:

- Lista (tabela) de horas de trabalho

---

```
POST /bunisess-hours
```

Retorna:

- Menssagem de sucesso!

---

```
UPDATE /bunisess-hours/{id}
```

Retorna:

- Menssagem de sucesso!

---

```
DELETE /bunisess-hours/{id}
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



