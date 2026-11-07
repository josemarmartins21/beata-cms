# PRD 01 — Gestão de Secções de Página

**Secção:** Páginas  
**Versão:** 1.1.0  
**Status:** Planeado  
**Dependências:**

- Utilizadores
- Autenticação e autorização
- Gestão de páginas

---

# Objectivo

Permitir que administradores e gerentes consultem, actualizem, activem, desactivem e reordenem as secções previamente criadas pela equipa de desenvolvimento, sem modificar a estrutura técnica do website.

---

# Problema

Sem este módulo, os funcionários dependem da equipa de desenvolvimento para actualizar conteúdos, controlar a visibilidade e ajustar a ordem das secções das páginas.

---

# Objectivos do Módulo

- Consultar as secções associadas a cada página.
- Actualizar os campos de conteúdo disponibilizados para cada secção.
- Controlar a visibilidade das secções.
- Reordenar secções dentro da respectiva página, quando permitido.
- Respeitar as regras de negócio, validações e permissões.
- Reduzir intervenções técnicas para alterações de rotina.

---

# Utilizadores

| Perfil | Acesso |
|---|---|
| Administrador | Consultar, editar conteúdo, alterar visibilidade e reordenar |
| Gerente | Consultar, editar conteúdo, alterar visibilidade e reordenar |
| Visitante | Visualizar apenas as secções públicas e activas de páginas publicadas |

---

# Histórias de Utilizador

## US001 — Editar conteúdo da secção

Como gerente, quero actualizar os campos de conteúdo permitidos de uma secção para manter a informação apresentada aos visitantes actualizada.

**Critérios de aceitação:**

- Um utilizador autenticado e autorizado pode editar apenas os campos disponibilizados para a secção.
- O sistema aplica as validações específicas da secção identificada pela sua `key`.
- Campos não aplicáveis podem permanecer vazios; os campos obrigatórios da secção devem continuar válidos após a actualização.
- A `key`, a associação à página e a estrutura da secção não podem ser alteradas nesta operação.
- Após uma actualização bem-sucedida, os dados são guardados e apresentados no website de acordo com a visibilidade da secção e o estado da página.
- O CMS apresenta confirmação ou erro apropriado.

## US002 — Controlar visibilidade

Como gerente, quero activar ou desactivar uma secção para controlar quais os conteúdos ficam visíveis aos visitantes.

**Critérios de aceitação:**

- Apenas utilizadores autorizados podem alterar a visibilidade.
- Uma secção desactivada não é apresentada publicamente.
- O sistema impede desactivar a última secção activa de uma página publicada.
- A alteração é persistida e o CMS apresenta o estado actualizado.
- Uma tentativa inválida devolve uma mensagem de erro compreensível.

## US003 — Reordenar secções

Como gerente, quero alterar a ordem das secções de uma página para controlar a sequência em que são apresentadas.

**Critérios de aceitação:**

- Apenas utilizadores autorizados podem reordenar secções.
- A reordenação afecta exclusivamente secções da mesma página.
- O sistema rejeita identificadores duplicados, desconhecidos ou pertencentes a outras páginas.
- A operação actualiza as posições de forma atómica, sem deixar posições inconsistentes em caso de falha.
- A ordem persistida é reflectida na apresentação pública, respeitando a visibilidade.
- Restrições de posição definidas pelos programadores, quando existirem, são respeitadas.

## US004 — Consultar secções

Como gerente, quero consultar as secções de uma página e os seus detalhes para identificar os conteúdos que posso gerir.

**Critérios de aceitação:**

- A listagem apresenta, no mínimo, identificador, `key`, título, visibilidade e posição.
- Os detalhes incluem os campos de conteúdo disponíveis.
- As secções são listadas pela sua posição.
- O acesso administrativo requer autenticação e autorização.

---

# Funcionalidades

## Manipulação dos dados

- Listar as secções de uma página.
- Consultar os detalhes de uma secção.
- Actualizar título, descrição e imagem, quando aplicáveis.
- Activar e desactivar secções.
- Reordenar secções dentro de uma página.

## Fora do âmbito

- Criar ou eliminar secções pela interface administrativa ou API do CMS.
- Alterar a `key`, o tipo de apresentação ou a estrutura visual das secções pelos gestores.
- Transferir uma secção para outra página.
- Criar novos layouts ou componentes pelo CMS.
- Fluxo de rascunhos, aprovação e publicação diferida nesta versão.

---

# Requisitos Funcionais

## RF001 — Listagem

O sistema deve listar as secções de cada página, incluindo `id`, `key`, título, visibilidade e posição, ordenadas por `position`.

## RF002 — Detalhes

O sistema deve permitir consultar os detalhes de uma secção, incluindo os campos de conteúdo partilhados, como título, descrição e referência à imagem.

## RF003 — Actualização

O sistema deve permitir actualizar somente os campos editáveis de uma secção, de acordo com as regras definidas pelos programadores.

## RF004 — Visibilidade

O sistema deve permitir activar ou desactivar secções, respeitando as regras de negócio.

## RF005 — Reordenação

O sistema deve permitir alterar a posição das secções dentro da mesma página, respeitando eventuais restrições estruturais.

## RF006 — Identificação lógica

O sistema deve armazenar uma `key` estável para cada secção, definida pela equipa de desenvolvimento e não editável pelos gestores.

## RF007 — Validação contextual

O sistema deve aplicar validações específicas por `key`, mesmo que todas as secções partilhem os mesmos campos de dados.

---

# Modelo de Dados Proposto

## Entidade `page_sections`

| Campo | Tipo sugerido | Regra |
|---|---|---|
| `id` | BIGINT | Chave primária |
| `page_id` | BIGINT | Obrigatório; referência a `pages.id` |
| `key` | VARCHAR(100) | Obrigatório; imutável pelo CMS |
| `title` | VARCHAR(255) | Opcional na tabela; validação por secção |
| `description` | TEXT | Opcional na tabela; validação por secção |
| `image` | VARCHAR(255) | Opcional; referência ao ficheiro |
| `is_visible` | BOOLEAN | Obrigatório; valor inicial definido pelos programadores |
| `position` | INT | Obrigatório; ordem na página |
| `created_at` | TIMESTAMP | Registo de criação |
| `updated_at` | TIMESTAMP | Registo da última alteração |

**Restrições propostas:**

- Chave única composta: `UNIQUE(page_id, key)`.
- Chave estrangeira: `page_id` referencia `pages.id`.
- A `key` identifica uma secção lógica; não substitui o `id` utilizado na API.
- As posições devem ser geridas consistentemente por página; a estratégia de unicidade/renumeração deve ser aplicada na implementação.
- A estrutura acima cobre uma imagem por secção; uma galeria com múltiplas imagens exigiria uma extensão do modelo ou um módulo próprio.

**Exemplos de `key`:** `hero`, `about_us`, `highlights`.

---

# Regras de Negócio

## RN001 — Secção activa em página publicada

Cada página publicada deve possuir pelo menos uma secção activa. O sistema deve rejeitar operações que violem esta condição, incluindo a publicação de uma página sem secções activas. Páginas não publicadas podem ter todas as secções desactivadas.

## RN002 — Autorização

Apenas utilizadores autenticados com permissões adequadas podem consultar e modificar secções na área administrativa.

## RN003 — Gestão estrutural

A criação e a eliminação de secções são exclusivas da equipa de desenvolvimento, por meio de código, migrações, seeders ou outro processo técnico controlado. Administradores e gerentes não podem executar estas operações no CMS.

## RN004 — Estrutura de dados partilhada

Todas as secções partilham os mesmos campos de conteúdo. A utilização e a obrigatoriedade de cada campo dependem da finalidade da secção e são definidas pelos programadores.

## RN005 — Conteúdo válido

Uma secção deve satisfazer as regras de conteúdo específicas da sua `key`. Não é obrigatório que todas tenham simultaneamente título, descrição e imagem. A validação deve considerar o estado final do registo, incluindo uma imagem já guardada quando não for enviada outra.

## RN006 — Identidade estável

A combinação `page_id` + `key` deve ser única. A `key` não pode ser alterada através da interface ou dos endpoints administrativos.

## RN007 — Ordenação

A ordenação aplica-se apenas às secções da mesma página. A operação deve preservar a integridade dos dados e respeitar secções com posição fixa, caso existam.

## RN008 — Publicação e visibilidade

As alterações aprovadas pela validação são persistidas imediatamente. A secção só é apresentada publicamente se estiver activa e a página estiver publicada. A introdução de rascunhos ou aprovação editorial fica para uma versão futura.

---

# Permissões

| Acção | Admin | Gerente |
|---|:---:|:---:|
| Listar e consultar | ✅ | ✅ |
| Editar conteúdo permitido | ✅ | ✅ |
| Activar/desactivar | ✅ | ✅ |
| Reordenar | ✅ | ✅ |
| Criar/eliminar secções no CMS | ❌ | ❌ |
| Alterar `key` ou estrutura | ❌ | ❌ |

---

# APIs

**Prefixo sugerido:** `/api/v1`. Os endpoints abaixo são administrativos e exigem autenticação e autorização.

## Listar secções de uma página

```http
GET /api/v1/pages/{pageId}/sections
```

**Resposta (`200`):** lista ordenada com `id`, `key`, `title`, `is_visible` e `position`.

**Erros:** `403` (sem permissão), `404` (página inexistente).

## Consultar uma secção

```http
GET /api/v1/pages/{pageId}/sections/{sectionId}
```

**Resposta (`200`):** detalhes e campos editáveis da secção.

**Erros:** `403`, `404`. A secção deve pertencer à página indicada.

## Actualizar conteúdo

```http
PATCH /api/v1/pages/{pageId}/sections/{sectionId}
Content-Type: application/json
```

**Exemplo de corpo:**

```json
{
  "title": "A nossa história",
  "description": "Conheça o nosso restaurante."
}
```

- Apenas campos permitidos são aceites; campos omitidos permanecem inalterados.
- O campo `image` deve ser tratado por um mecanismo de upload validado, caso o sistema permita substituir imagens.
- `id`, `page_id`, `key`, `position` e `is_visible` não podem ser alterados por este endpoint.

**Resposta:** `200` com dados actualizados.

**Erros:** `403`, `404`, `422` (dados inválidos ou campos não permitidos).

## Alterar visibilidade

```http
PATCH /api/v1/pages/{pageId}/sections/{sectionId}/visibility
Content-Type: application/json
```

**Corpo:**

```json
{
  "is_visible": false
}
```

**Resposta:** `200` com estado actualizado.

**Erros:** `403`, `404`, `422` (por exemplo, violação da RN001).

## Reordenar secções

```http
PATCH /api/v1/pages/{pageId}/sections/reorder
Content-Type: application/json
```

**Corpo de exemplo:**

```json
{
  "section_ids": [3, 1, 2]
}
```

- A lista deve conter exactamente os identificadores das secções reordenáveis da página, sem duplicados.
- A ordem do array determina a ordem pretendida.
- A actualização deve ocorrer numa transacção.

**Resposta:** `200` com a nova ordem.

**Erros:** `403`, `404`, `422` (lista inválida ou violação de restrições).

**Nota:** `PUT` poderá ser adoptado para substituição integral do recurso, caso esse contrato seja definido futuramente; `PATCH` foi escolhido aqui para alterações parciais.

---

# Requisitos Não Funcionais

## Performance

A listagem de secções e a consulta dos detalhes no CMS devem responder em menos de 2 segundos nas condições de teste a definir (ambiente, volume de dados, latência e percentil medido). O critério deve ser validado antes da aceitação.

## Responsividade

A interface administrativa deve funcionar em desktop, tablet e mobile.

## Segurança

- Exigir autenticação para os endpoints administrativos.
- Verificar permissões no backend, não apenas na interface.
- Validar os dados recebidos e impedir atribuição massiva de campos protegidos.
- Validar tipo, tamanho e dimensões de imagens, quando aplicável.
- Proteger operações web baseadas em sessão contra CSRF, quando aplicável.
- Tratar e apresentar conteúdo textual de forma segura para reduzir riscos de XSS.
- Garantir que endpoints públicos não expõem secções desactivadas ou páginas não publicadas.

## Integridade

- Executar reordenações em transacções.
- Garantir a unicidade de `page_id` + `key` na base de dados.
- Prevenir alterações indevidas de relações entre páginas e secções.

---

# Critérios de Aceitação do Módulo

- [ ] O administrador e o gerente conseguem listar e consultar secções autorizadas.
- [ ] A actualização respeita os campos e validações específicos da `key`.
- [ ] O CMS não permite alterar a `key`, criar ou eliminar secções.
- [ ] A última secção activa de uma página publicada não pode ser desactivada.
- [ ] A visibilidade pública respeita o estado da secção e da página.
- [ ] A reordenação não mistura secções de páginas diferentes e é atómica.
- [ ] A API devolve respostas e erros consistentes.
- [ ] A interface é responsiva e as permissões são verificadas no backend.

---

# Melhorias Futuras

- Pré-visualização antes da publicação.
- Rascunhos e aprovação editorial.
- Histórico de alterações e auditoria por utilizador.
- Controlo de concorrência para evitar sobrescrita de edições simultâneas.
- Suporte a galerias e conteúdos compostos, caso necessário.

---

# Decisões e Pontos Pendentes

**Decisões confirmadas:**

- Apenas os programadores criam as secções.
- Todas as secções partilham campos de dados, usados conforme a finalidade.
- A `key` identifica logicamente cada secção e é controlada pelos programadores.

**Premissas a validar:**

- Alterações publicadas imediatamente, sem fluxo de rascunhos.
- Regra de pelo menos uma secção activa aplicada apenas a páginas publicadas.
- Possibilidade de reordenar todas as secções, excepto as explicitamente fixadas pelos programadores.
- Conjunto inicial de campos partilhados: título, descrição e imagem.

---

# Dependências

- Utilizadores.
- Autenticação e autorização.
- Gestão de páginas, incluindo o estado de publicação da página.
