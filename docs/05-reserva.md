# PRD 01 — Reservas

**Secção:** Páginas

**Versão:** 1.0.0

**Status:** Planejado

**Dependências:**

- Utilizadores
- Autenticação e autorização

---

# Objectivo

Permitir que clientes forneçam seu terminais para serem contactados com intuito
de fazer uma reserva.


---

# Problema

Sem este módulo a página não possibilitaria a interação entre cliente e funciónario
causando perca de clientes.

---

# Objectivos do Módulo

- Permitir a um usuário fornecer seu terminais telefónicos para posteriormente ser
contacto e realizar a sua reserva.
- Permitir ao usuário detalhar a sua estadia no restaurante fornecendo detalhes aos funciónarios, 
possibilitando assim que os funcionários criei uma reserva personalizada.

---

# Utilizadores

| Perfil | Acesso |
|---|---|
| Usuário | Parcial, apenas a partir da página pública |
| Gerente | Completa, com a possibilidade consultar os detalhes da reserva e alterar o status da mesma |

---

# Histórias de Utilizador

## US001 — Editar título

Como usuário quero poder fornecer os terminais e dar detalhes da minha estadia e posteriormente ser contactado para
finalizar a minha reserva.

**Critérios de aceitação:**

- Quando uma reserva é submetida o seu status é configurado como pendente.

## US002 — Controlar visibilidade

Como gerente, quero visualizar reservas vindas de potênciais clientes e poder entrar em
contacto com eles e confirmar a reserva.

## US003 — Controlar visibilidade

Como gerente, quero poder marcar uma reserva como completa assim que realizada, para poder guardar
um histórico de reservas.

- O sistema deve lembrar ao gerente de alterar o status da reserva quando passar da data definida para reserva
mas só no caso de reservas confirmadas.


---

# Funcionalidades

## Manipulação dos dados

- Listar e consultar detalhes das reservas.
- Realizar uma reserva a partir da página pública do restaurante.
- Actualizar o status das reservas.
- Excluir reservas (SoftDeletes).

## Envios de emails
- Enviar email de que a reserva foi agendada ao usuário.
- Enviar email ao gerente sempre que uma reserva for realizada.


---

# Requisitos Funcionais

## RF001

O sistema deve listar todas as reservas existentes.

## RF002

O sistema deve permitir filtrar reservas por status.

## RF003

O sistema deve permitir a utilizadores autorizados excluir, actualizar status de uma reserva.

## RF004

O sistema deve fazer envio de email ao email enviado pelo usuário sempre que uma reserva é feita.

## RF005

O sistema deve fazer envio de email ao email do gerente sempre que um usuário realiza uma 
reserva.

---

# Regras de Negócio

## RN001

Uma reserva só pode ser marcada como completa durante ou depois da hora maracada
para reserva.

---

# Permissões

| Acção | Admin | Gerente |
|---|:---:|:---:|
| Listar e consultar | ✅ | ✅ |
| Mudar status | ✅ | ✅ |
| Excluir | ✅ | ✅ |


---

# APIs

## Secção de páginas

```http
GET /reservas
```

Retorna:

- Lista (tabela) com todas as reservas incluindo: nome do usuário, telefone, email, etc.  
E modal para ler a nota deixada na reserva.

---

```http
GET /reservas/{status}
```

Retorna:

- Lista (tabela) com reservas que possuem um status específico.

---

---
```http
DELTE /reservas/{id}
```

Retorna:

- Mensagem de que a reserva foi movida para reciclagem com successo.

---

# Requisitos Não Funcionais

## Performance

A listagem de reservas no CMS deverá carregar em menos de 2 segundos em condições de teste definidas (ambiente, volume de dados e ligação). O critério deverá ser medido antes da aceitação do módulo.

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
- Página web do restaurante

---


