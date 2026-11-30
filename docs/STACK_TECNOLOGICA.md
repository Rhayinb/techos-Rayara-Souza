# Seleção de Linguagens e Stack Tecnológica - Sistema TechOS

Este documento apresenta a análise comparativa das tecnologias avaliadas para o desenvolvimento do sistema **TechOS** e justifica a arquitetura escolhida com base nos Requisitos Não Funcionais (ISO 25010).

---

## 1. Matriz Comparativa de Backend (Node.js vs. PHP)

| Critério Técnico | Node.js (JavaScript / Express) | PHP 8 (Apache / XAMPP) |
| :--- | :--- | :--- |
| **Tipagem e Ecossistema de Pacotes** | Tipagem dinâmica (com opção de TypeScript) e gerenciamento de pacotes via **NPM** (maior ecossistema de bibliotecas open-source). | Tipagem dinâmica com suporte a tipagem estrita e gerenciamento de dependências via **Composer**[cite: 8]. |
| **Modelo de Execução** | Baseado em *Event Loop* assíncrono (*non-blocking I/O*), ideal para múltiplas conexões simultâneas em tempo real[cite: 8]. | Modelo tradicional *Request/Response* gerenciado pelo servidor web Apache, isolando cada requisição por processo[cite: 8]. |
| **Integração com JSON e MySQL** | Suporte nativo a JSON e integração via drivers assíncronos (`mysql2`) ou ORMs (Prisma/Sequelize)[cite: 8, 19]. | Suporte nativo a JSON (`json_encode`/`json_decode`) e integração robusta e segura com MySQL via extensão nativa **PDO**[cite: 8, 19]. |
| **Curva de Aprendizado e Ambiente** | Exige configuração manual de servidor HTTP e gerenciamento de processos em background. | Ambiente local integrado e pronto para uso imediato através do pacote **XAMPP** (Apache + MySQL + PHP)[cite: 2, 8]. |

---

## 2. Declaração da Stack Tecnológica Escolhida

Para o desenvolvimento do sistema **TechOS**, a stack oficial adotada é:
* **Frontend (Cliente):** HTML5 semântico, CSS3 responsivo e JavaScript (ES6+)[cite: 2, 13, 14].
* **Backend (Servidor / API):** PHP 8 executado em servidor local Apache via **XAMPP**[cite: 2, 8].
* **Banco de Dados:** MySQL Server gerenciado via **MySQL Workbench** e phpMyAdmin[cite: 2, 3].
* **Versionamento e Gestão:** Git, GitHub, GitHub Projects (Kanban) e VS Code[cite: 2, 4].

---

## 3. Justificativa Técnica Vinculada aos RNFs (Encontro 03)

A escolha pela stack **PHP 8 + XAMPP + MySQL** atende diretamente aos requisitos de qualidade definidos no arquivo `docs/RNF.md`:

1. **Desempenho (RNF01):** O PHP 8 possui compilação JIT (*Just-In-Time*) e baixo consumo de memória por requisição no Apache, garantindo tempos de resposta rápidos (abaixo de 250ms) nas consultas e cadastros de Ordens de Serviço[cite: 4].
2. **Segurança (RNF02 e RNF05):** O PHP oferece nativamente a função `password_hash()` (utilizando algoritmo `bcrypt` seguro) para proteção de credenciais e a interface **PDO** com *Prepared Statements*, neutralizando ataques de *SQL Injection*[cite: 4, 19].
3. **Confiabilidade e Portabilidade (RNF06):** A integração nativa entre o servidor web Apache e o banco MySQL dentro do ambiente XAMPP facilita a execução de backups SQL, migrações e implantação futura em hospedagens web padrão[cite: 20].s