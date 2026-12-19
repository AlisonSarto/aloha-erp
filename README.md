# Aloha ERP

Base do Aloha ERP com PHP 8.6, Laravel 13, Filament 5, PostgreSQL 18 e Redis 8. O painel usa a autenticação nativa do Filament; esta etapa não inclui regras de negócio.

## Requisitos

- Docker Engine com Docker Compose v2

## Iniciar

```sh
cp .env.example .env
```

Para desenvolvimento local, basta iniciar todos os serviços com:

```sh
docker compose up -d --build
```

O container da aplicação aguarda o PostgreSQL e o Redis ficarem saudáveis, executa as migrações e inicia o servidor Laravel. A aplicação fica disponível em http://localhost:8000 e o painel em http://localhost:8000/admin. PostgreSQL e Redis ficam acessíveis apenas na rede interna do Compose.

Os dados do PostgreSQL e do Redis ficam em volumes nomeados e sobrevivem à recriação dos containers. Para parar sem apagar os dados, use `docker compose down`. `docker compose down -v` remove os volumes e apaga os dados.

## Criar o primeiro administrador

Depois que a aplicação estiver saudável, execute o comando nativo do Filament e informe nome, e-mail e senha quando solicitado:

```sh
docker compose exec app php artisan make:filament-user
```

Use essas credenciais para entrar no painel em `/admin`.

## Configuração

O Compose lê as variáveis do `.env`; os valores do `.env.example` permitem iniciar o ambiente local sem configuração adicional. Se `APP_KEY` estiver vazia, a aplicação gera uma chave temporária ao iniciar. Para preservar dados criptografados ao recriar o container, obtenha uma chave com `docker compose exec app php artisan key:generate --show` e configure o valor impresso em `APP_KEY` no `.env`. A senha `development-only` do banco serve somente para desenvolvimento local; configure uma senha forte em `DB_PASSWORD` antes de expor o ambiente.
