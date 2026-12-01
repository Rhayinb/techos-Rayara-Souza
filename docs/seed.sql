USE techos;

INSERT INTO clientes (nome, telefone) VALUES
('Indústria Pernambucana Ltda', '(81) 99999-1111'),
('Comércio Belo Jardim S/A', '(81) 98888-2222');

INSERT INTO equipamentos (cliente_id, modelo, numero_serie) VALUES
(1, 'Servidor Dell PowerEdge T40', 'SN-BR-2026-001'),
(2, 'Workstation Lenovo ThinkStation', 'SN-BR-2026-002');