Aplicação A1/2 Fernando Grahl Zuffo

Sistema de Cadastro e Vendas de Veículos e Clientes

Requisitos

Docker - Para rodar o ambiente PHP, NGNIX e MySQL
https://www.docker.com/products/docker-desktop/

Verificar versionamento do Docker
Docker --version
Docker composse version

Editor de código

Sugestão VSCODE
https://code.visualstudio.com/

Descompactar o projeto
cd <pasta_do_projeto>

Criar arquivo de ambiente
cp .env.example .env

Subir o containers com o Docker
Docker composse up -d --build
(Este comando pode demorar)

Instalar as libraries do Laravel
Docker compose exec app composer install

Gerar a chave da aplicação
Docker compose exec app php artisan key:generate

Executar e acessar a aplicação
http://localhost:8080

Problemas e Troubleshoot
Docker pode não iniciar, verificar Docker desktop
Port 8080 padrão pode estar em uso por outro serviço e/ou aplicação

Em alguns casos é necessário derrubar o Docker e subir novamente
Docker composse down
Docker composse up -d

MySQL Workbench
Pode ser necessário criar a tabela de serviço para acessar

Acessar o MySQL Workbench 
Nova Conexão -> Name (Stabilized) -> Hostname (127.0.0.1) -> Port (3307)
Username (fernando) -> password (admin) 
* ESTA SEÇÃO É PURAMENTE ACADÊMICA, PARA APLICAÇÕES REAIS NÃO DEVEMOS DIVULGAR CHAVES, USUÁRIOS E SENHAS RELACIONADOS AO BANCO DE DADOS. *

Migrations
Algumas migrations podem não criar as tabelas do banco de dados, sendo assim é possível criá-las manualmente por:
Docker composse exec app php artisan migrate
