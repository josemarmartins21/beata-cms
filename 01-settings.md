# PRD 01 — Settings (Configurações do Website)

**Secção:** Configurações  
**Versão:** 1.1.0  
**Estado:** Planeado  
**Dependências:** Utilizadores; Autenticação e autorização

---

# Objectivo

Permitir que administradores e gerentes criem, consultem, actualizem e eliminem configurações de identidade do website, mantendo várias configurações guardadas e alternando facilmente entre elas. Apenas uma configuração pode estar activa de cada vez.

---

# Problema

Sem uma gestão autónoma das configurações, a equipa precisa de recorrer aos programadores para actualizar o nome, a descrição e o logótipo apresentados no website. Além disso, a ausência de configurações reutilizáveis dificulta alternar entre identidades preparadas para diferentes ocasiões.

---

# Objectivos do Módulo

- Permitir guardar várias configurações independentes de identidade do website.
- Permitir activar uma configuração com uma única acção administrativa.
- Preservar os dados das configurações inactivas para reutilização futura.
- Garantir que apenas uma configuração está activa de cada vez.
- Reduzir a dependência da equipa de desenvolvimento nas alterações de rotina.

---

# Âmbito e Limitações

**Incluído na versão 1.1.0:** criação, listagem, consulta, edição, eliminação de configurações inactivas e activação de uma configuração; nome interno identificador, nome público do website, descrição e logótipo.

**Fora do âmbito:** histórico detalhado de edições, restauro de versões anteriores, agendamento de activação, fluxo de aprovação, pré-visualização avançada e edição da estrutura das páginas. Estes pontos podem ser avaliados posteriormente.

**Premissa funcional:** ao editar uma configuração activa, as alterações aprovadas pela validação passam a ser utilizadas pelo website após guardar. Não existe uma etapa separada de publicação nesta versão.

---

# Utilizadores

| Perfil | Acesso |
|---|---|
| Administrador | Criar, consultar, editar, activar e eliminar configurações inactivas |
| Gerente | Criar, consultar, editar, activar e eliminar configurações inactivas |

Os dois perfis possuem as mesmas permissões nesta versão; a autorização deve ser verificada no backend.

---

# Histórias de Utilizador

## US001 — Criar configuração

Como administrador ou gerente, quero criar uma configuração de identidade, para preparar uma alternativa sem alterar a identidade actualmente apresentada.

**Critérios de aceitação:**

- O utilizador autenticado e autorizado pode criar uma configuração.
- São validados os campos obrigatórios e o logótipo, quando enviado.
- Quando já existe uma configuração activa, a nova é criada como inactiva.
- Na configuração inicial do sistema, a primeira configuração válida torna-se activa.
- O sistema confirma o sucesso ou apresenta erros de validação.

## US002 — Consultar configurações

Como administrador ou gerente, quero consultar as configurações guardadas e identificar a activa, para escolher rapidamente qual utilizar.

**Critérios de aceitação:**

- A listagem apresenta identificador, nome interno, nome público, estado e data de actualização.
- É possível consultar os detalhes de uma configuração.
- A configuração activa é claramente identificada.

## US003 — Editar configuração

Como administrador ou gerente, quero editar os dados de uma configuração, para manter a identidade do website actualizada.

**Critérios de aceitação:**

- É possível editar nome interno, nome público, descrição e logótipo.
- A alteração de uma configuração inactiva não altera o website público.
- A alteração de uma configuração activa reflecte-se no website após guardar.
- O estado de activação não pode ser alterado pelo endpoint genérico de edição.
- Os dados são validados e os erros são apresentados de forma clara.

## US004 — Activar configuração

Como administrador ou gerente, quero activar uma configuração guardada, para alternar rapidamente a identidade do website.

**Critérios de aceitação:**

- A activação é feita através de uma acção específica.
- A configuração anteriormente activa é desactivada automaticamente.
- A operação é atómica: não pode deixar duas configurações activas ou nenhuma por falha parcial.
- Activar uma configuração já activa não produz efeitos adicionais e retorna sucesso.
- A configuração seleccionada passa a ser utilizada pelo website público.

## US005 — Eliminar configuração inactiva

Como administrador ou gerente, quero eliminar configurações que já não são necessárias, para manter a lista organizada.

**Critérios de aceitação:**

- Apenas configurações inactivas podem ser eliminadas.
- A eliminação de uma configuração activa é rejeitada com um erro de negócio.
- A eliminação exige confirmação na interface administrativa.
- A eliminação não modifica os dados das restantes configurações.

---

# Funcionalidades

## Manipulação dos dados

- Criar configurações de identidade.
- Listar e consultar configurações existentes.
- Actualizar os dados de uma configuração.
- Activar uma configuração, desactivando automaticamente a anterior.
- Eliminar configurações inactivas.
- Identificar visualmente a configuração activa.

---

# Requisitos Funcionais

## RF001 — Listagem

O sistema deve listar as configurações guardadas, indicando qual está activa.

## RF002 — Consulta

O sistema deve permitir consultar os detalhes de uma configuração pelo seu identificador.

## RF003 — Criação

O sistema deve permitir criar uma configuração com nome interno, nome público, descrição e logótipo opcional, respeitando as validações definidas.

## RF004 — Actualização

O sistema deve permitir actualizar os campos editáveis sem modificar implicitamente o estado de activação.

## RF005 — Activação

O sistema deve disponibilizar uma operação específica para activar uma configuração existente, substituindo atomicamente a anterior.

## RF006 — Eliminação

O sistema deve permitir eliminar apenas configurações inactivas.

## RF007 — Leitura pública

O website público deve consumir exclusivamente os dados da configuração activa. Não deve expor as configurações inactivas ao visitante.

## RF008 — Validação e feedback

O sistema deve validar os dados recebidos e apresentar mensagens de sucesso e erro adequadas.

---

# Regras de Negócio

## RN001 — Múltiplas configurações

O sistema pode armazenar várias configurações de identidade do website.

## RN002 — Activação exclusiva

No estado operacional, exactamente uma configuração deve estar activa.

## RN003 — Alternância atómica

Activar uma configuração desactiva automaticamente a anterior na mesma operação transaccional, com controlo de concorrência.

## RN004 — Preservação de dados

Desactivar uma configuração não elimina nem modifica os seus dados de identidade.

## RN005 — Configuração inicial

Antes da configuração inicial, o sistema pode não possuir registos. A primeira configuração válida criada deve tornar-se activa. Após essa inicialização, o sistema não pode ficar sem configuração activa.

## RN006 — Eliminação protegida

É proibido eliminar a configuração activa. O utilizador deve activar outra configuração antes de eliminar a anterior.

## RN007 — Edição isolada

Editar uma configuração inactiva não altera o website público. Editar a configuração activa actualiza a identidade pública após guardar.

## RN008 — Campos de identidade

O nome interno e o nome público são obrigatórios. A descrição e o logótipo são opcionais nesta versão. Os limites e formatos devem ser aplicados no backend.

## RN009 — Activação separada

A criação e a edição não podem activar uma configuração existente implicitamente. A activação ocorre apenas pela operação específica, excepto no primeiro registo inicial.

---

# Permissões

| Acção | Administrador | Gerente |
|---|:---:|:---:|
| Listar e consultar | ✅ | ✅ |
| Criar | ✅ | ✅ |
| Editar | ✅ | ✅ |
| Activar | ✅ | ✅ |
| Eliminar configuração inactiva | ✅ | ✅ |
| Eliminar configuração activa | ❌ | ❌ |

---

# Estrutura de Dados Proposta

**Tabela:** `website_settings`

| Campo | Tipo sugerido | Observação |
|---|---|---|
| `id` | BIGINT | Chave primária |
| `label` | VARCHAR(100) | Nome interno obrigatório, usado no CMS |
| `site_name` | VARCHAR(150) | Nome público obrigatório |
| `description` | TEXT NULL | Descrição pública opcional |
| `logo_path` | VARCHAR(255) NULL | Caminho para o ficheiro armazenado |
| `is_active` | BOOLEAN | Estado de activação |
| `created_at` | TIMESTAMP | Data de criação |
| `updated_at` | TIMESTAMP | Data de actualização |

**Integridade:** a exclusividade da configuração activa deve ser garantida por uma estratégia transaccional com bloqueio apropriado e, quando suportado pela base de dados, por uma restrição de unicidade adequada. Uma simples verificação de aplicação antes de gravar não é suficiente em cenários concorrentes. A regra de existir uma configuração activa após inicialização também deve ser protegida pela lógica de escrita.

**Logótipo:** o ficheiro deve ser armazenado num sistema de ficheiros adequado; a base de dados guarda apenas a referência. A substituição e eliminação devem tratar ficheiros órfãos com segurança.

---

# APIs

Os endpoints abaixo são uma proposta de contrato administrativo. O prefixo de versão/autenticação poderá ser definido pela arquitectura geral do projecto.

## Listar configurações

```http
GET /settings
```

- `200 OK`: lista com `id`, `label`, `site_name`, `is_active` e `updated_at`.
- `401 Unauthorized` / `403 Forbidden`, conforme o contexto.

## Consultar configuração

```http
GET /settings/{id}
```

- `200 OK`: dados da configuração.
- `404 Not Found`: configuração inexistente.

## Criar configuração

```http
POST /settings
```

Campos: `label`, `site_name`, `description` (opcional), `logo` (opcional).

- `201 Created`: configuração criada.
- `422 Unprocessable Content`: dados inválidos.

## Actualizar configuração

```http
PATCH /settings/{id}
```

Permite actualizar os campos editáveis, sem aceitar `is_active` no payload. Para envio de ficheiros, pode utilizar-se `multipart/form-data` conforme o contrato da aplicação.

- `200 OK`: configuração actualizada.
- `404 Not Found`: inexistente.
- `422 Unprocessable Content`: dados inválidos.

## Activar configuração

```http
PATCH /settings/{id}/activate
```

- `200 OK`: configuração activa confirmada.
- `404 Not Found`: inexistente.
- `409 Conflict`: conflito de estado não resolvido, quando aplicável.

## Eliminar configuração

```http
DELETE /settings/{id}
```

- `204 No Content`: configuração inactiva eliminada.
- `404 Not Found`: inexistente.
- `409 Conflict`: tentativa de eliminar configuração activa.

## Consultar configuração pública activa

```http
GET /public/settings
```

- `200 OK`: apenas os campos públicos da configuração activa.
- A rota pública não disponibiliza operações de escrita nem configurações inactivas.

**Exemplo de resposta pública:**

```json
{
  "site_name": "Restaurante Exemplo",
  "description": "Sabores especiais todos os dias.",
  "logo_url": "/storage/logos/identidade-principal.png"
}
```

---

# Requisitos Não Funcionais

## Performance

As operações de listagem e consulta no CMS devem responder em menos de 2 segundos em condições de teste documentadas. A leitura pública da configuração activa deve evitar consultas desnecessárias e, caso utilize cache, invalidá-la após edição ou activação.

## Responsividade

A interface administrativa deve funcionar em desktop, tablet e mobile.

## Segurança

- Exigir autenticação nas rotas administrativas.
- Validar autorização no backend para todas as operações.
- Validar tamanho e tipo MIME real dos ficheiros enviados; definir limites concretos antes da implementação.
- Tratar nomes e descrições como dados não confiáveis e escapar a saída no website.
- Aplicar protecção CSRF quando forem utilizadas sessões web.
- Não aceitar alteração directa de `is_active` na criação/edição normal.
- Utilizar transacções e controlo de concorrência na alternância.

## Fiabilidade

Falhas durante a activação não podem produzir um estado parcial. O website deve continuar a apresentar a última configuração activa válida.

---

# Casos de Teste de Aceitação

| Caso | Resultado esperado |
|---|---|
| Criar a primeira configuração | É criada e activada |
| Criar outra configuração | É guardada como inactiva |
| Activar configuração inactiva | Passa a activa e a anterior fica inactiva |
| Activar configuração já activa | Operação idempotente, sem duplicação |
| Editar configuração inactiva | Website público mantém a identidade activa |
| Editar configuração activa | Website público apresenta os novos dados |
| Eliminar configuração activa | Operação rejeitada |
| Eliminar configuração inactiva | Registo eliminado |
| Duas activaçōes simultâneas | Estado final mantém exactamente uma activa |
| Enviar ficheiro inválido | Operação rejeitada com erro de validação |
| Utilizador não autorizado altera configuração | Operação rejeitada |

---

# Melhorias Futuras

- Histórico de alterações e identificação do utilizador responsável.
- Pré-visualização antes da activação.
- Agendamento da activação de configurações.
- Duplicação de configurações para acelerar campanhas.
- Restauro de versões anteriores.

---

# Dependências

- Utilizadores.
- Autenticação e autorização.
- Armazenamento de ficheiros para logótipos.

---

# Decisões Confirmadas e Premissas

**Confirmado:** é possível guardar várias configurações e alternar facilmente entre elas; apenas uma está activa de cada vez; configurações inactivas permanecem disponíveis.

**Premissas propostas para validação:** ambos os perfis têm permissões equivalentes; a primeira configuração activa-se automaticamente; edições na configuração activa são publicadas ao guardar; campos de identidade mínimos são `label`, `site_name`, `description` e `logo_path`; a eliminação é definitiva e apenas permitida para configurações inactivas.
