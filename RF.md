# Requisitos Funcionais (RF) e Casos de Uso - Sistema TechOS

Este documento descreve as funcionalidades principais e os fluxos de interação dos usuários no sistema de gestão de ordens de serviço **TechOS**.

## 1. Atores do Sistema
* **Administrador / Atendente:** Responsável por cadastrar clientes, abrir ordens de serviço, atribuir técnicos e gerar relatórios.
* **Técnico:** Responsável por visualizar as ordens atribuídas, registrar diagnósticos, peças utilizadas e atualizar o status do atendimento.

## 2. Requisitos Funcionais (RF)

### Gestão de Acesso e Usuários
* **RF01:** O sistema deve permitir que usuários (Administradores e Técnicos) realizem login utilizando e-mail e senha.
* **RF02:** O administrador deve poder cadastrar, listar, editar e inativar usuários e técnicos do sistema.

### Gestão de Clientes
* **RF03:** O sistema deve permitir o cadastro de novos clientes contendo nome completo/razão social, CPF/CNPJ, telefone, e-mail e endereço.
* **RF04:** O sistema deve permitir consultar, editar e excluir (ou inativar) registros de clientes cadastrados.

### Gestão de Ordens de Serviço (OS)
* **RF05:** O sistema deve permitir a abertura de uma nova Ordem de Serviço vinculada a um cliente cadastrado, contendo descrição do equipamento/problema, data de abertura e prioridade.
* **RF06:** O sistema deve permitir atualizar o status da Ordem de Serviço seguindo o fluxo: *Aberta*, *Em Análise*, *Aguardando Peça*, *Concluída* ou *Cancelada*.
* **RF07:** O técnico deve poder registrar o laudo técnico, serviços executados e o valor total do atendimento na Ordem de Serviço.
* **RF08:** O sistema deve permitir filtrar e pesquisar Ordens de Serviço por número, nome do cliente, técnico responsável ou status.

## 3. Casos de Uso Principais

### UC01 — Abrir Nova Ordem de Serviço
* **Ator Principal:** Administrador / Atendente.
* **Pré-condição:** O usuário deve estar autenticado no sistema e o cliente já deve estar cadastrado.
* **Fluxo Principal:**
  1. O atendente acessa o menu "Ordens de Serviço" e clica em "Nova OS".
  2. O sistema exibe o formulário de abertura.
  3. O atendente seleciona o cliente, informa o equipamento, descreve o defeito relatado e define o técnico responsável.
  4. O atendente confirma o cadastro.
  5. O sistema valida os campos obrigatórios, salva a OS com status inicial *Aberta* e gera um número de protocolo.

### UC02 — Atualizar e Concluir Ordem de Serviço
* **Ator Principal:** Técnico.
* **Pré-condição:** Existir uma OS registrada no sistema.
* **Fluxo Principal:**
  1. O técnico localiza a OS na listagem e seleciona a opção "Editar / Atender".
  2. O técnico preenche o diagnóstico técnico, informa o valor do serviço e altera o status para *Concluída*.
  3. O técnico salva as alterações.
  4. O sistema registra a data de fechamento e atualiza o histórico da OS.