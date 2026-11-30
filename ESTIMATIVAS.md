# Estimativas Técnicas e Planejamento de Sprints (Planning Poker) - Sistema TechOS

Este documento apresenta a pontuação de complexidade das User Stories do projeto **TechOS** utilizando a escala relativa de Fibonacci (Story Points) e a distribuição do escopo nas 4 Sprints da unidade curricular[cite: 3].

## 1. Tabela de Estimativas (Planning Poker)

| ID | User Story (Issue) | Complexidade (Story Points) | Justificativa Técnica | Sprint Alocada |
| :--- | :--- | :---: | :--- | :--- |
| **US01** | Autenticação de Usuários | 8 | Envolve criptografia de senha (`bcrypt`), geração de token JWT e proteção de rotas. | Sprint 3 |
| **US02** | Gestão de Clientes | 2 | CRUD básico relacional (Cadastro, listagem, edição e exclusão de clientes). | Sprint 2 |
| **US03** | Cadastro de Equipamentos | 2 | CRUD simples com chave estrangeira vinculada à tabela de clientes. | Sprint 2 |
| **US04** | Abertura de Ordem de Serviço | 5 | Tela com validações de formulário, múltiplos relacionamentos e regras de negócio iniciais[cite: 6]. | Sprint 3 |
| **US05** | Atualização de Status da OS | 3 | Alteração de estado transacional e registro de laudo técnico pelo perfil técnico[cite: 6]. | Sprint 3 |
| **US06** | Relatórios e Listagem de OS | 3 | Consultas SQL com filtros e agregação para exibição de indicadores no dashboard. | Sprint 4 |

---

## 2. Critérios da Escala de Fibonacci Utilizada
* **1 a 2 pontos:** Tarefas simples ou CRUDs básicos sem complexidade arquitetural[cite: 6].
* **3 a 5 pontos:** Telas com validações avançadas, múltiplos campos e integração com serviços[cite: 6].
* **8 a 13 pontos:** Módulos críticos que exigem segurança avançada, criptografia, controle de sessão/tokens ou transações complexas de banco de dados[cite: 6].

---

## 3. Distribuição Geral do Escopo nas Sprints
* **Sprint 1 (Encontros 01 a 10):** Concepção, requisitos, diagramas, Kanban e modelagem inicial[cite: 3].
* **Sprint 2 (Encontros 11 a 20):** Estrutura de classes, encapsulamento, padrões de projeto e arquitetura MVC[cite: 3, 8].
* **Sprint 3 (Encontros 21 a 30):** Desenvolvimento do Frontend responsivo, consumo de API REST e segurança JWT[cite: 3, 13].
* **Sprint 4 (Encontros 31 a 40):** Persistência avançada no MySQL Workbench, transações ACID, testes de qualidade e deploy[cite: 3, 18].