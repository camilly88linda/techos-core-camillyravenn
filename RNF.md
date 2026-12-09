# Requisitos Não Funcionais (RNF) - TechOS

* **RNF01 [Desempenho]:** Endpoints da API devem responder em até 250ms sob 50 requisições simultâneas.
* **RNF02 [Segurança OWASP]:** Senhas armazenadas com hash bcrypt/password_hash utilizando custo de processamento >= 10.
* **RNF03 [Segurança JWT]:** Rotas privadas da API exigem token Bearer JWT assinado digitalmente com expiração de 8 horas.
* **RNF04 [Acessibilidade WCAG 2.1]:** A interface web deve possuir contraste mínimo de 4.5:1 e permitir navegação completa via teclado.
* **RNF05 [Confiabilidade]:** O servidor backend deve manter uma taxa de disponibilidade (uptime) de 99,9% em ambiente de produção.
* **RNF06 [Manutenibilidade]:** O código-fonte deve seguir o padrão de arquitetura MVC e manter uma cobertura de testes automatizados superior a 75%.
* **RNF07 [Desempenho de Banco de Dados]:** O banco de dados MySQL deve utilizar índices estruturados nas colunas de busca frequente para garantir consultas em menos de 100ms.
* **RNF08 [Segurança de Dados]:** Todas as interações com o banco de dados devem utilizar obrigatoriamente Prepared Statements para neutralizar falhas de SQL Injection.