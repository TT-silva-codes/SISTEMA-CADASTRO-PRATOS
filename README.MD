# Sistema de Gerenciamento de Pratos - Restaurante

Sistema para cadastro de usuários e gerenciamento de pratos de um restaurante, relacionando cada prato ao usuário responsável pelo cadastro.

## Sobre o Projeto

O restaurante não possui um controle centralizado dos pratos cadastrados pelos colaboradores. Este sistema resolve isso permitindo o cadastro de usuários e pratos, identificando quem cadastrou cada registro.

## Tecnologias Utilizadas

- PHP: linguagem de back-end responsável pela lógica de cadastro, edição, exclusão e listagem de usuários e pratos
- MySQL: banco de dados relacional utilizado para armazenar usuários e pratos, incluindo o relacionamento entre eles
- HTML: estruturação das páginas do sistema (formulários, listagens, telas de edição)
- CSS: estilização e organização visual da interface
- XAMPP: ambiente de desenvolvimento local, reunindo Apache, MySQL e PHP
- Apache: servidor web responsável por processar e executar as páginas PHP
- PDO / MySQLi (Prepared Statements): acesso ao banco de dados usado em todas as operações que recebem dados do usuário, prevenindo SQL Injection

## Funcionalidades

- Cadastrar usuário (nome e e-mail)
- Cadastrar prato (nome, descrição, preço, categoria), vinculado ao usuário responsável
- Listar pratos com o usuário responsável pelo cadastro
- Editar prato
- Excluir prato
- Listar pratos por usuário

## Requisitos Não Funcionais

- Validação de campos obrigatórios: nenhum cadastro é permitido com campos vazios
- Segurança dos dados: uso de Prepared Statements em todas as operações que recebem dados externos, prevenindo SQL Injection

## Estrutura do Banco de Dados

- usuarios: id, nome, e-mail
- pratos: id, nome, descrição, preço, categoria, id_usuario (chave estrangeira referenciando usuarios)

## Equipe

Projeto desenvolvido em equipe como primeira versão do sistema de gerenciamento de pratos do restaurante.