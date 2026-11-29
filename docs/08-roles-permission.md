# PRD 01 — Gestão de Cargos e Permissões

**Secção:** Administração e Segurança  
**Versão:** 1.2.0  
**Estado:** Em planeamento

## 1. Dependências

- Gestão de Utilizadores.
- Autenticação.
- Spatie Laravel Permission.

---

## 2. Objectivo

Permitir que os administradores autorizados efectuem a gestão dos cargos e das permissões do sistema, controlando as funcionalidades que cada utilizador pode executar.

O módulo deverá permitir a atribuição e remoção de cargos, a gestão das permissões associadas aos cargos e a concessão ou remoção de permissões directamente aos utilizadores.

Deverá existir uma hierarquia de privilégios que diferencie o Super Administrador dos restantes administradores.

---

## 3. Problema

Sem este módulo, o sistema não dispõe de um mecanismo centralizado que permita controlar quais os utilizadores autorizados a executar determinadas operações.

A ausência deste mecanismo dificulta a gestão dos acessos, aumenta o risco de utilização indevida das funcionalidades e impede a aplicação consistente das regras de autorização.

---

## 4. Objectivos do Módulo

- Consultar os cargos disponíveis no sistema.
- Consultar as permissões disponíveis no sistema.
- Consultar os cargos acompanhados das respectivas permissões.
- Atribuir múltiplos cargos a um utilizador.
- Remover cargos de um utilizador.
- Conceder permissões directamente aos utilizadores.
- Remover permissões directamente atribuídas aos utilizadores.
- Conceder permissões aos cargos.
- Remover permissões dos cargos.
- Permitir que o Super Administrador promova utilizadores ao cargo de Administrador.
- Garantir a integridade da hierarquia de privilégios.

---

## 5. Utilizadores e níveis de acesso

| Perfil | Acesso |
|---|---|
| Super Administrador | Acesso integral à gestão de cargos e permissões, incluindo a promoção de utilizadores a Administrador. |
| Administrador | Consultar cargos e permissões, atribuir e remover cargos, conceder e remover permissões directas e gerir permissões dos cargos dentro das restrições estabelecidas. |
| Gerente | Sem acesso. |
| Funcionário | Sem acesso. |

**Nota:** O Super Administrador possui privilégios superiores aos do Administrador. As operações reservadas ao primeiro não podem ser executadas pelos restantes perfis.

---

# 6. Histórias de Utilizador

## US001 — Conceder Permissão Directa

Como administrador, quero conceder uma permissão directamente a um utilizador para permitir a execução de determinada funcionalidade que não esteja contemplada nos cargos que possui.

**Critérios de aceitação:**

- Apenas utilizadores autenticados com cargo de Administrador ou Super Administrador podem executar esta operação.
- O sistema deve permitir conceder uma permissão directamente a qualquer utilizador registado.
- Apenas permissões relacionadas com a gestão do website podem ser concedidas directamente.
- A permissão concedida deve passar a integrar as autorizações efectivas do utilizador.
- A operação não deve alterar os cargos nem as permissões associadas aos cargos do utilizador.
- O sistema não deve permitir a duplicação da mesma atribuição.

## US002 — Remover Permissão Directa

Como administrador, quero remover uma permissão concedida directamente a um utilizador para manter o sistema controlado e assegurar que os acessos correspondem às necessidades actuais.

**Critérios de aceitação:**

- Apenas Administradores e Super Administradores podem executar esta operação.
- O sistema deve remover exclusivamente a atribuição directa da permissão.
- A remoção não deve afectar permissões herdadas através dos cargos.
- O utilizador deve perder a autorização caso não possua a mesma permissão através de outro cargo.
- A operação deve ser permitida mesmo quando o utilizador estiver desactivado.

## US003 — Atribuir Cargo

Como administrador, quero atribuir cargos aos utilizadores para lhes conceder indirectamente um conjunto de permissões.

**Critérios de aceitação:**

- Um utilizador pode possuir múltiplos cargos simultaneamente.
- Um utilizador deve possuir, no mínimo, um cargo.
- A atribuição de um cargo não deve remover os cargos que o utilizador já possui.
- O sistema deve impedir a atribuição duplicada do mesmo cargo.
- Um utilizador activo ou desactivado pode ter os seus cargos modificados.
- Apenas o Super Administrador pode atribuir o cargo de Administrador.
- O cargo de Super Administrador não pode ser atribuído através desta operação.

## US004 — Gerir Permissões dos Cargos

Como administrador, quero conceder ou remover permissões dos cargos para controlar as funcionalidades disponíveis em cada nível da organização.

**Critérios de aceitação:**

- Apenas Administradores e Super Administradores podem executar estas operações.
- Cargos diferentes de Administrador e Super Administrador só podem possuir permissões relacionadas com a gestão do website.
- O sistema não deve permitir que um Administrador altere as permissões do cargo de Super Administrador.
- O sistema não deve permitir que um Administrador modifique as permissões privilegiadas do próprio cargo de Administrador.
- O sistema deve impedir que um cargo fique sem permissões.
- O sistema deve impedir atribuições duplicadas.
- A alteração das permissões de um cargo deve reflectir-se nas autorizações efectivas dos utilizadores que o possuem.

## US005 — Consultar Cargos

Como administrador, quero consultar os cargos disponíveis e as respectivas permissões para compreender os níveis de acesso existentes no sistema.

**Critérios de aceitação:**

- Apenas Administradores e Super Administradores podem consultar os cargos.
- O sistema deve apresentar o identificador e o nome de cada cargo.
- O sistema deve permitir consultar as permissões associadas a cada cargo.
- Os resultados devem ser ordenados alfabeticamente pelo nome do cargo.

## US006 — Consultar Permissões

Como administrador, quero consultar todas as permissões disponíveis no sistema para conhecer as funcionalidades que podem ser atribuídas aos utilizadores e cargos.

**Critérios de aceitação:**

- Apenas Administradores e Super Administradores podem consultar as permissões.
- O sistema deve apresentar o identificador e o nome de cada permissão.
- As permissões devem ser apresentadas de forma ordenada.
- O sistema deve permitir identificar as permissões relacionadas com a gestão do website.

## US007 — Promover Utilizador a Administrador

Como Super Administrador, quero promover utilizadores ao cargo de Administrador para delegar responsabilidades de gestão do sistema.

**Critérios de aceitação:**

- Apenas o Super Administrador pode atribuir o cargo de Administrador.
- O Super Administrador pode promover qualquer utilizador registado.
- O sistema deve impedir que um Administrador promova a si próprio ou a outro utilizador.
- O sistema deve garantir que existe apenas um utilizador com o cargo de Super Administrador.
- O cargo de Super Administrador não pode ser removido, transferido ou modificado através das operações normais de gestão de cargos.
- A promoção deve ser registada no histórico de auditoria.

---

# 7. Funcionalidades

## 7.1. Consulta

- Listar todos os cargos disponíveis.
- Consultar um cargo específico e as respectivas permissões.
- Listar todas as permissões disponíveis.
- Consultar as permissões efectivas de um utilizador, distinguindo as permissões directas das herdadas através dos cargos.

## 7.2. Gestão de cargos

- Atribuir um cargo a um utilizador.
- Remover um cargo de um utilizador.
- Permitir múltiplos cargos por utilizador.
- Impedir a remoção do último cargo de um utilizador.
- Restringir a atribuição do cargo de Administrador ao Super Administrador.

## 7.3. Gestão de permissões

- Conceder permissões directamente aos utilizadores.
- Remover permissões directamente atribuídas aos utilizadores.
- Conceder permissões aos cargos.
- Remover permissões dos cargos.
- Restringir as permissões atribuíveis directamente aos utilizadores e aos cargos não privilegiados.

## 7.4. Fora do âmbito

- Criar novos cargos.
- Excluir cargos.
- Editar os nomes dos cargos.
- Editar as descrições dos cargos.
- Criar novas permissões através da interface administrativa.
- Excluir permissões existentes.
- Alterar o nome ou identificador técnico das permissões.

Os cargos e as permissões serão definidos e mantidos através de Seeders e alterações controladas no código da aplicação.

---

# 8. Requisitos Funcionais

**RF001 — Listagem de Cargos**

O sistema deve permitir listar os cargos disponíveis, apresentando o respectivo identificador e nome.

**RF002 — Detalhes de um Cargo**

O sistema deve permitir consultar um cargo específico, incluindo as permissões associadas.

**RF003 — Listagem de Permissões**

O sistema deve apresentar todas as permissões disponíveis, incluindo o respectivo identificador e nome.

**RF004 — Atribuição de Cargo**

O sistema deve permitir atribuir múltiplos cargos a um utilizador, preservando os cargos anteriormente atribuídos.

**RF005 — Atribuição de Permissões**

O sistema deve permitir conceder permissões directamente aos utilizadores e associar permissões aos cargos, respeitando as regras de negócio.

**RF006 — Remoção de Cargo**

O sistema deve permitir remover um cargo de um utilizador, desde que a operação não viole a regra do cargo mínimo obrigatório ou as restrições de privilégios.

**RF007 — Remoção de Permissão**

O sistema deve permitir remover permissões directamente atribuídas aos utilizadores ou associadas aos cargos, respeitando as respectivas regras de negócio.

A remoção de todas as permissões associadas a um cargo deve ser permitida.

**RF008 — Promoção a Administrador**

O sistema deve permitir exclusivamente ao Super Administrador promover utilizadores ao cargo de Administrador.

**RF009 — Consulta de Permissões Efectivas**

O sistema deve permitir consultar as permissões efectivas de um utilizador, identificando a sua origem:

- Permissão directa.
- Permissão herdada através de cargo.

---

# 9. Modelo de Dados

O módulo utilizará o modelo de dados disponibilizado pelo Laravel Spatie Permission, sem necessidade de desenvolver tabelas próprias para a gestão das relações entre utilizadores, cargos e permissões.

Tabelas principais:

| Tabela | Responsabilidade |
|---|---|
| roles | Armazenar os cargos. |
| permissions | Armazenar as permissões. |
| model_has_roles | Associar cargos aos utilizadores. |
| model_has_permissions | Associar permissões directamente aos utilizadores. |
| role_has_permissions | Associar permissões aos cargos. |

A implementação deverá respeitar os seguintes aspectos:

- Utilização do `guard_name` adequado à autenticação da aplicação.
- Utilização dos identificadores definidos no modelo de dados da aplicação.
- Definição dos cargos e permissões através de Seeders.
- Garantia de unicidade das atribuições através das restrições existentes no modelo do Spatie.

O Super Administrador deverá ser identificado através de um cargo exclusivo, cuja atribuição será protegida por regras específicas da aplicação.

---

# 10. Regras de Negócio

**RN001 — Cargo Mínimo Obrigatório**

Todo utilizador registado deve possuir, no mínimo, um cargo.

O sistema não deve permitir a remoção do último cargo de um utilizador.

**RN002 — Remoção de Permissões Directas**

Um utilizador pode ter todas as suas permissões directas removidas.

A partir desse momento, as suas autorizações serão determinadas exclusivamente pelas permissões herdadas através dos cargos que possui.

**RN003 — Permissões dos Cargos**

Um cargo pode existir sem possuir permissões associadas.

O sistema deve permitir criar e manter cargos sem permissões, possibilitando a preparação e configuração gradual dos respectivos níveis de acesso.

A ausência de permissões não deve ser considerada uma inconsistência.

Um utilizador que possua exclusivamente cargos sem permissões e não tenha permissões directas não poderá executar funcionalidades protegidas por permissões.

A atribuição e remoção de permissões devem continuar sujeitas às restantes regras de negócio e restrições de privilégios.

**RN004 — Múltiplos Cargos**

Um utilizador pode possuir múltiplos cargos simultaneamente.

A existência de permissões repetidas entre diferentes cargos não constitui uma inconsistência e não deve impedir a atribuição dos mesmos.

**RN005 — Concessão de Permissões Directas**

As permissões concedidas directamente aos utilizadores devem estar limitadas às permissões relacionadas com a gestão do website.

**RN006 — Permissões Efectivas**

As permissões efectivas de um utilizador correspondem à união das permissões concedidas directamente com as permissões herdadas através dos seus cargos.

A remoção de uma permissão directa não implica a remoção da mesma autorização quando esta continuar a ser herdada através de outro cargo.

**RN007 — Restrição de Privilégios**

Apenas o Super Administrador pode conceder o cargo de Administrador.

Um Administrador não pode modificar as permissões privilegiadas do seu próprio cargo nem do cargo de Super Administrador.

**RN008 — Exclusividade do Super Administrador**

Deve existir apenas um utilizador associado ao cargo de Super Administrador.

O sistema deve impedir a atribuição, remoção ou transferência desse cargo através das operações normais de gestão.

**RN009 — Utilizadores Desactivados**

A alteração dos cargos e permissões de utilizadores desactivados é permitida.

Contudo, a desactivação de um utilizador deve continuar a impedir a sua autenticação e utilização do sistema, independentemente das permissões que possua.

**RN010 — Integridade das Operações**

As operações que envolvem alterações de cargos e permissões devem ser executadas de forma atómica.

Em caso de falha, o sistema deve reverter as alterações realizadas na mesma operação.

**RN011 — Auditoria**

Todas as alterações de cargos e permissões devem ser registadas, incluindo:

- Utilizador responsável pela operação.
- Utilizador ou cargo afectado.
- Tipo de operação executada.
- Permissão ou cargo afectado.
- Estado anterior e estado posterior, quando aplicável.
- Data e hora da operação.

---

# 11. Matriz de Permissões

| Acção | Super Admin | Admin | Gerente | Funcionário |
|---|:---:|:---:|:---:|:---:|
| Listar cargos e permissões | ✅ | ✅ | ❌ | ❌ |
| Consultar detalhes dos cargos | ✅ | ✅ | ❌ | ❌ |
| Consultar permissões efectivas dos utilizadores | ✅ | ✅ | ❌ | ❌ |
| Atribuir cargos comuns | ✅ | ✅ | ❌ | ❌ |
| Remover cargos comuns | ✅ | ✅ | ❌ | ❌ |
| Conceder permissões directas | ✅ | ✅ | ❌ | ❌ |
| Remover permissões directas | ✅ | ✅ | ❌ | ❌ |
| Gerir permissões dos cargos comuns | ✅ | ✅ | ❌ | ❌ |
| Atribuir cargo de Administrador | ✅ | ❌ | ❌ | ❌ |
| Modificar permissões privilegiadas do Administrador | ✅ | ❌ | ❌ | ❌ |
| Gerir cargo de Super Administrador | ❌ | ❌ | ❌ | ❌ |

**Observações:**

1. O Super Administrador não pode modificar o próprio cargo através das operações normais deste módulo.
2. O cargo de Super Administrador não pode ser transferido através da interface administrativa.
3. As operações privilegiadas devem possuir verificações específicas no backend.
4. A matriz representa as capacidades de cada perfil, não substituindo as regras de negócio adicionais.

---

# 12. API

**Prefixo:** `/api/v1`

Todos os endpoints administrativos exigem autenticação e autorização no backend.

Os exemplos utilizam identificadores UUID para utilizadores e cargos, caso essa seja a estratégia adoptada nos respectivos modelos. Os identificadores das permissões devem respeitar o modelo implementado.

## 12.1. Consulta de Cargos

**Listar cargos**

```http
GET /api/v1/roles
```

Resposta `200`:

```json
{
    "data": [
        {
            "id": "uuid",
            "name": "Administrador"
        },
        {
            "id": "uuid",
            "name": "Gerente"
        }
    ]
}
```

**Consultar detalhes de um cargo**

```http
GET /api/v1/roles/{role}
```

Resposta `200`:

```json
{
    "data": {
        "id": "uuid",
        "name": "Gerente",
        "permissions": [
            {
                "id": 1,
                "name": "website.view"
            },
            {
                "id": 2,
                "name": "website.update"
            }
        ]
    }
}
```

## 12.2. Consulta de Permissões

**Listar permissões**

```http
GET /api/v1/permissions
```

Resposta `200`:

```json
{
    "data": [
        {
            "id": 1,
            "name": "website.view"
        },
        {
            "id": 2,
            "name": "website.update"
        }
    ]
}
```

## 12.3. Gestão de Cargos dos Utilizadores

**Atribuir cargo**

```http
PUT /api/v1/users/{user}/roles/{role}
```

**Remover cargo**

```http
DELETE /api/v1/users/{user}/roles/{role}
```

Ambas as operações devem validar a existência dos registos e respeitar as regras de negócio.

## 12.4. Gestão de Permissões Directas

**Conceder permissão directa**

```http
PUT /api/v1/users/{user}/permissions/{permission}
```

**Remover permissão directa**

```http
DELETE /api/v1/users/{user}/permissions/{permission}
```

A concessão deve permitir exclusivamente permissões relacionadas com a gestão do website.

## 12.5. Gestão de Permissões dos Cargos

**Conceder permissão a um cargo**

```http
PUT /api/v1/roles/{role}/permissions/{permission}
```

**Remover permissão de um cargo**

```http
DELETE /api/v1/roles/{role}/permissions/{permission}
```

As operações devem respeitar as restrições associadas aos cargos privilegiados.

## 12.6. Promoção a Administrador

**Promover utilizador**

```http
PUT /api/v1/users/{user}/roles/administrator
```

Esta operação deve ser autorizada exclusivamente ao Super Administrador.

O endpoint não deve permitir a atribuição do cargo de Super Administrador.

## 12.7. Consulta de Permissões Efectivas

```http
GET /api/v1/users/{user}/permissions
```

Resposta `200`:

```json
{
    "data": {
        "direct": [
            {
                "id": 1,
                "name": "website.update"
            }
        ],
        "inherited": [
            {
                "id": 2,
                "name": "website.view",
                "role": "Gerente"
            }
        ],
        "effective": [
            "website.view",
            "website.update"
        ]
    }
}
```

---

## 13. Tratamento de Erros da API

| Código HTTP | Situação |
|---|---|
| 401 | Utilizador não autenticado. |
| 403 | Utilizador autenticado, mas sem autorização para executar a operação. |
| 404 | Utilizador, cargo ou permissão inexistente. |
| 409 | Conflito com uma regra de integridade ou estado do sistema. |
| 422 | Dados inválidos ou violação de regras de negócio. |
| 500 | Erro interno inesperado. |

As respostas devem apresentar mensagens compreensíveis, sem expor detalhes internos, stack traces ou informações sensíveis da aplicação.

---

# 14. Requisitos Não Funcionais

## 14.1. Performance

As operações de listagem e consulta de cargos e permissões devem responder em menos de 2 segundos nas condições de teste previamente definidas.

O desempenho deverá ser avaliado considerando o volume de dados, o ambiente de execução e o percentil de resposta.

## 14.2. Responsividade

A interface administrativa deve funcionar correctamente em:

- Desktop.
- Tablet.
- Dispositivos móveis.

## 14.3. Segurança

- Exigir autenticação para todos os endpoints administrativos.
- Verificar as permissões no backend.
- Impedir a atribuição de permissões não autorizadas.
- Impedir a elevação indevida de privilégios.
- Validar os dados recebidos.
- Impedir a atribuição massiva de campos protegidos.
- Proteger operações baseadas em sessão contra CSRF, quando aplicável.
- Não expor informações internas em mensagens de erro.
- Garantir que utilizadores desactivados não conseguem utilizar o sistema.
- Garantir a integridade das operações de atribuição e remoção.
- Invalidar ou actualizar correctamente o cache de permissões após alterações.

## 14.4. Auditoria e Rastreabilidade

As operações de gestão de cargos e permissões devem possuir registo de auditoria.

O histórico deve permitir identificar quem executou determinada alteração, quando ocorreu e quais os dados afectados.

---

# 15. Critérios de Aceitação do Módulo

- [ ] O Administrador consegue listar os cargos disponíveis.
- [ ] O Administrador consegue consultar as permissões associadas aos cargos.
- [ ] O Administrador consegue consultar todas as permissões disponíveis.
- [ ] O Administrador consegue atribuir cargos aos utilizadores.
- [ ] O Administrador consegue remover cargos dos utilizadores, respeitando as regras de negócio.
- [ ] O Administrador consegue conceder permissões directamente aos utilizadores.
- [ ] O Administrador consegue remover permissões directamente atribuídas aos utilizadores.
- [ ] O Administrador consegue conceder permissões aos cargos.
- [ ] O Administrador consegue remover permissões dos cargos.
- [ ] O sistema impede que um utilizador fique sem cargos.
- [ ] O sistema impede que um cargo fique sem permissões.
- [ ] Apenas permissões relacionadas com a gestão do website podem ser atribuídas directamente aos utilizadores e aos cargos não privilegiados.
- [ ] Apenas o Super Administrador consegue promover utilizadores a Administrador.
- [ ] O sistema impede a modificação ou transferência do cargo de Super Administrador.
- [ ] As permissões efectivas dos utilizadores reflectem correctamente as permissões directas e herdadas.
- [ ] As operações administrativas são registadas no histórico de auditoria.
- [ ] As operações de atribuição e remoção respeitam as regras de integridade.
- [ ] Os resultados das consultas são apresentados por ordem alfabética.

---

# 16. Dependências

- Gestão de Utilizadores.
- Autenticação.
- Laravel Spatie Permission.