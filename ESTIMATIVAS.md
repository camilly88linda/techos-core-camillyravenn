# Estimativas Técnicas e Story Points — TechOS

## Tabela de Backlog e Pontuação (Planning Poker / Fibonacci)

| ID | User Story | Complexidade | Story Points (Fibonacci) | Justificativa Técnica / Alocação na Sprint |
| :--- | :--- | :--- | :--- | :--- |
| **US01** | Abertura de Ordem de Serviço | Média | **5 pts** | Envolve validação de formulário, associação de chaves estrangeiras e retorno de status HTTP 201 (Sprint 3). |
| **US02** | Autenticação de Usuário (Login) | Alta | **8 pts** | Envolve hash criptográfico seguro (bcrypt), geração de tokens JWT e middleware de proteção (Sprint 3). |
| **US03** | Gestão de Clientes | Simples | **2 pts** | CRUD básico de registo e listagem de dados de clientes (Sprint 3). |
| **US04** | Cadastro de Equipamentos | Simples | **3 pts** | Registo com vínculo relacional simples a um cliente existente (Sprint 3). |
| **US05** | Atualização de Status da OS | Média | **5 pts** | Lógica de negócio para transição de estados e atualização em tempo real (Sprint 3). |
| **US06** | Relatório e Consulta de Atendimentos | Média | **5 pts** | Consultas parametrizadas e filtragem de registos por período (Sprint 4). |

* **Total de Pontos da Aplicação:** 28 Story Points distribuídos pelas Sprints.