CONTROLE DE TAREFAS
===================

SOBRE O PROJETO

O Controle de Tarefas é uma aplicação web desenvolvida com Laravel, com o objetivo de facilitar o cadastro, a organização e o acompanhamento de atividades.

O sistema permite gerenciar tarefas, definir prioridades, acompanhar prazos, consultar usuários e visualizar indicadores por meio de um dashboard e relatórios.


FUNCIONALIDADES

1. AUTENTICAÇÃO DE USUÁRIOS
   - Cadastro de usuários.
   - Login e logout.
   - Proteção de páginas por autenticação.

2. GERENCIAMENTO DE TAREFAS
   - Cadastro de tarefas.
   - Edição de tarefas.
   - Exclusão de tarefas.
   - Atualização do status.
   - Definição de prioridades.
   - Cadastro de datas de vencimento.

3. ORGANIZAÇÃO
   - Classificação por prioridade: baixa, média e alta.
   - Acompanhamento por status: pendente, em andamento e concluída.
   - Ordenação de tarefas.

4. CONSULTAS
   - Consulta de tarefas.
   - Consulta de usuários.
   - Visualização geral das informações.
   - Acompanhamento de tarefas por usuário.

5. DASHBOARD E RELATÓRIOS
   - Visualização da quantidade total de tarefas.
   - Indicadores de tarefas concluídas.
   - Indicadores de tarefas pendentes.
   - Acompanhamento de tarefas em andamento.

6. CONTATOS
   - Cadastro de mensagens.
   - Consulta de contatos.
   - Edição e exclusão de registros.


TECNOLOGIAS UTILIZADAS

- PHP 8.1+
- Laravel 10
- MySQL
- HTML
- CSS
- JavaScript
- React
- Vite
- Composer
- npm


REQUISITOS PARA EXECUÇÃO

- PHP 8.1 ou superior.
- Composer.
- MySQL.
- Node.js e npm.


COMO EXECUTAR O PROJETO

1. Clone o repositório:

git clone URL_DO_REPOSITORIO

2. Acesse a pasta do projeto:

cd controleTarefas-main

3. Instale as dependências:

composer install

4. Configure o arquivo de ambiente:

Copie o arquivo .env.example para .env.

5. Configure as informações do banco de dados no arquivo .env.

Exemplo:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=controle_tarefas
DB_USERNAME=root
DB_PASSWORD=

6. Gere a chave da aplicação:

php artisan key:generate

7. Execute as migrations:

php artisan migrate

8. Instale as dependências do front-end:

npm install

9. Compile os arquivos:

npm run build

10. Inicie o servidor:

php artisan serve

11. Acesse pelo navegador:

http://127.0.0.1:8000


ESTRUTURA DO PROJETO

app/
Contém os controllers, models e middleware.

database/
Contém as migrations e seeders do banco de dados.

public/
Contém arquivos públicos, folhas de estilo e imagens.

resources/
Contém as views e arquivos do front-end.

routes/
Contém as rotas da aplicação.

config/
Contém os arquivos de configuração do Laravel.


BANCO DE DADOS

O projeto possui as seguintes tabelas principais:

users
Armazena os dados utilizados na autenticação.

tarefa
Armazena as informações das tarefas.

usuario
Armazena informações complementares dos usuários.

tarefa_usuario
Realiza o relacionamento entre tarefas e usuários.

contatos
Armazena as mensagens enviadas pelo formulário de contato.


OBSERVAÇÕES DE SEGURANÇA

Não publique o arquivo .env.
Não compartilhe senhas ou credenciais reais.
Utilize dados fictícios para testes e demonstrações.


DESENVOLVIMENTO

Projeto desenvolvido com o objetivo de aplicar conhecimentos
em desenvolvimento web, programação back-end, banco de dados
e gerenciamento de tarefas.


LICENÇA

Projeto desenvolvido para fins de estudo e portfólio.
As tecnologias utilizadas seguem suas respectivas licenças.
