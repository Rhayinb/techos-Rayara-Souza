# Requisitos Não Funcionais (RNF) - Sistema TechOS

Este documento especifica os requisitos de qualidade, desempenho, segurança e restrições técnicas para o desenvolvimento do sistema **TechOS**.

## 1. Desempenho e Escalabilidade
* **RNF01:** O sistema deve carregar as páginas principais e responder às requisições da API em um tempo inferior a 2 segundos sob condições normais de rede.
* **RNF02:** A arquitetura deve suportar o acesso simultâneo de pelo menos 50 usuários sem degradação perceptível de performance.

## 2. Segurança e Privacidade
* **RNF03:** As senhas dos usuários e administradores devem ser armazenadas de forma criptografada (ex: utilizando hash seguro como `bcrypt` ou equivalente).
* **RNF04:** O acesso às rotas administrativas do sistema deve ser restrito por meio de autenticação baseada em sessão ou tokens (ex: JWT), impedindo acesso anônimo.
* **RNF05:** O sistema deve realizar validação de dados tanto no lado cliente quanto no lado servidor para prevenir vulnerabilidades comuns (como SQL Injection e XSS).

## 3. Confiabilidade e Disponibilidade
* **RNF06:** O banco de dados relacional deve possuir rotinas de backup periódicas para evitar a perda de dados em caso de falhas no servidor local (XAMPP).

## 4. Usabilidade e Compatibilidade
* **RNF07:** A interface web (Frontend) deve ser responsiva, adaptando-se corretamente a diferentes resoluções de tela (desktops, tablets e smartphones).
* **RNF08:** O sistema deve ser compatível com os principais navegadores web modernos do mercado (Google Chrome, Mozilla Firefox, Microsoft Edge e Safari).

## 5. Manutenibilidade
* **RNF09:** O código-fonte deve seguir padrões de legibilidade e boas práticas de estruturação, contendo comentários explicativos nas regras de negócio mais complexas.