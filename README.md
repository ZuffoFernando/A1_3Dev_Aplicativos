# Desenvolvimento Web e Aplicativos

Projeto da disciplina **Desenvolvimento Web e Aplicativos** evoluído com autenticação, perfis e autorização em Laravel, mantendo o padrão de interface com Materialize.

## Requisitos

- Docker Desktop
- Docker Compose
- Visual Studio Code (recomendado)
- GitHub (Clone do projeto)

## Setup do projeto

0. Clonar projeto do GitHub
```bash
git clone https://github.com/ZuffoFernando/A1_3Dev_Aplicativos
```

1. Criar arquivo de ambiente:

```bash
cp .env.example .env
```

2. Subir os containers:

```bash
docker compose up -d --build
```

3. Instalar dependências PHP:

```bash
docker compose exec app composer install
```

4. Gerar chave da aplicação:

```bash
docker compose exec app php artisan key:generate
```

5. Rodar migrations e seeders:

```bash
docker compose exec app php artisan migrate --seed
```

6. Acessar no navegador:

```text
http://localhost:8080
```

## Autenticação e Perfis

O sistema possui autenticação com `Auth` e dois perfis iniciais:

- Administrador
- Vendedor

### Usuários de teste

- `admin@stabilized.com` / `123456` (Administrador)
- `vendedor@stabilized.com` / `123456` (Vendedor)

## Permissões por perfil

### Administrador

- Acessa dashboard, clientes, veículos e vendas.
- Cadastra perfis e usuários.
- Exclui clientes, veículos e vendas.
- Altera status da venda (`pendente`, `aprovada`, `cancelada`).
- Visualiza todas as vendas.

### Vendedor

- Acessa dashboard, clientes, veículos e vendas.
- Cadastra e edita vendas próprias.
- Não acessa telas administrativas de perfis e usuários.
- Não exclui registros.
- Não altera status de vendas.
- Visualiza somente suas próprias vendas no dashboard e relatório de vendas.

## Regras de autorização implementadas

1. Somente administrador pode excluir clientes, veículos e vendas.
2. Vendedor só pode editar as próprias vendas.
3. Vendedor não pode acessar telas administrativas (`/users` e `/perfis`).
4. Somente administrador pode aprovar/cancelar/alterar status da venda.
5. Usuários não autenticados são redirecionados para `/login`.

## Mensagens e redirecionamentos

- Acesso sem autenticação redireciona para login.
- Acesso sem permissão redireciona ao dashboard com mensagem.
- Operações não autorizadas retornam mensagem clara na tela.

## Observações

- As funcionalidades originais de clientes, veículos e vendas foram preservadas.
- As novas funcionalidades foram adicionadas por novas migrations, seeders, controllers, middleware, rotas e views.
