# Sistema de Gerenciamento de Tarefas

Este é um sistema simples de gerenciamento de tarefas desenvolvido em PHP com MySQL. Permite cadastrar usuários, criar e gerenciar tarefas organizadas em um quadro Kanban com três colunas: "A Fazer", "Fazendo" e "Pronto".

## Funcionalidades

- **Cadastro de Usuários**: Permite registrar novos usuários com nome e e-mail.
- **Criação de Tarefas**: Criar novas tarefas associadas a um usuário, com descrição, setor, prioridade (baixa, média, alta) e status inicial "A Fazer".
- **Edição de Tarefas**: Editar tarefas existentes, incluindo mudança de status.
- **Visualização em Kanban**: Exibir tarefas em um quadro Kanban com três colunas, permitindo mover tarefas entre status.
- **Exclusão de Tarefas**: Remover tarefas do sistema.
- **Mudança de Status**: Alterar o status das tarefas diretamente do quadro Kanban.

## Estrutura do Projeto

- `index.php`: Página inicial com menu de navegação para as principais funcionalidades.
- `cadastro.php`: Página para cadastrar novos usuários.
- `criar_tarefa.php`: Página para criar ou editar tarefas.
- `ver_tarefas.php`: Página que exibe o quadro Kanban com todas as tarefas.
- `db.php`: Arquivo de configuração para conexão com o banco de dados MySQL.
- `db.sql`: Script SQL para criar o banco de dados e as tabelas necessárias.
- `recreate_db.php`: Script PHP para executar o script SQL e recriar o banco de dados.
- `query`: Arquivo de texto simples indicando o uso de MySQL (pode ser ignorado).

## Pré-requisitos

- **Servidor Web**: Apache (recomendado usar XAMPP para facilitar).
- **PHP**: Versão 7.0 ou superior.
- **MySQL**: Servidor de banco de dados MySQL.
- **Navegador Web**: Qualquer navegador moderno para acessar as páginas.

## Instalação

1. **Clone ou baixe o projeto**: Coloque os arquivos na pasta `htdocs` do XAMPP (ou equivalente em outro servidor).

2. **Configure o Banco de Dados**:
   - Inicie o XAMPP e ative os módulos Apache e MySQL.
   - Acesse o phpMyAdmin (geralmente em `http://localhost/phpmyadmin`).
   - Execute o script `db.sql` para criar o banco de dados e as tabelas, ou use o `recreate_db.php` acessando `http://localhost/atividade14/recreate_db.php` no navegador.

3. **Configure a Conexão**:
   - Edite o arquivo `db.php` se necessário para ajustar as credenciais do banco de dados (padrão: localhost, root, root, atividade14).

4. **Acesse o Sistema**:
   - Abra o navegador e vá para `http://localhost/atividade14/index.php`.

## Uso

1. **Página Inicial**: Acesse `index.php` para ver o menu principal.
2. **Cadastrar Usuário**: Clique em "Cadastrar Usuário" e preencha o formulário.
3. **Criar Tarefa**: Clique em "Criar Tarefa", selecione um usuário, preencha os detalhes e salve.
4. **Ver Tarefas**: Clique em "Ver Tarefas" para visualizar o quadro Kanban. Aqui você pode:
   - Editar tarefas clicando em "Editar".
   - Excluir tarefas clicando em "Excluir" (com confirmação).
   - Mover tarefas entre colunas clicando nos botões de status.

## Tecnologias Utilizadas

- **PHP**: Linguagem de programação para o backend.
- **MySQL**: Banco de dados para armazenar usuários e tarefas.
- **HTML/CSS**: Para a estrutura e estilo das páginas web.
- **JavaScript**: Usado minimamente para confirmações de exclusão.

## Notas

- O sistema usa prepared statements para prevenir SQL injection.
- As tarefas são ordenadas por data de cadastro (mais recentes primeiro).
- Certifique-se de que o banco de dados esteja acessível e as credenciais corretas no `db.php`.

Se houver dúvidas ou problemas, verifique os logs do servidor ou o phpMyAdmin para erros no banco de dados.
