# Relatório de Testes de Integração - Sprint 2 (TechOS)

## 1. Objetivo
Validar a integração entre a interface frontend (HTML/CSS), o backend (PHP 8 com PDO) e o banco de dados relacional MySQL (XAMPP/Workbench) para os módulos de Clientes, Equipamentos e Ordens de Serviço.

## 2. Casos de Teste Executados
| ID | Módulo | Descrição do Teste | Resultado Esperado | Status |
|----|--------|--------------------|---------------------|--------|
| CT01 | Clientes | Cadastro de novo cliente via formulário | Inserção bem-sucedida na tabela `clientes` | **APROVADO** |
| CT02 | Clientes | Listagem de clientes cadastrados | Exibição correta dos dados em formato de tabela | **APROVADO** |
| CT03 | Equipamentos | Cadastro de equipamento vinculado a cliente | Associação via chave estrangeira (`cliente_id`) | **APROVADO** |
| CT04 | Equipamentos | Listagem de equipamentos com dados do dono | Consulta com `JOIN` exibindo o nome do cliente | **APROVADO** |
| CT05 | Ordens de Serviço | Abertura de nova OS | Registro da OS vinculado a cliente e equipamento | **APROVADO** |
| CT06 | Ordens de Serviço | Listagem geral de OSs | Exibição unificada de status, defeito e valores | **APROVADO** |

## 3. Conclusão
Todos os testes funcionais e de integração da Sprint 2 foram executados com sucesso, garantindo a estabilidade do sistema TechOS.