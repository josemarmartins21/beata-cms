# Beata CMS - API

API em Laravel para gestão de utilizadores, páginas, secções, links sociais, definições do website e horários de funcionamento.

## Requisitos

- PHP 8.3 ou superior
- Composer
- MySQL
- Extensões PHP do PDO e do MySQL (`pdo_mysql`, `mysqli`)

## Instalação

1. Entre na pasta do projeto:

```bash
cd /home/josimar-martins-dev/Documentos/github/beata-cms/serve
```

2. Instale as dependências PHP:

```bash
composer install
```

3. Crie o ficheiro de ambiente:

```bash
cp .env.example .env
```

4. Gere a chave da aplicação:

```bash
php artisan key:generate
```

5. Crie uma base de dados MySQL vazia. Por exemplo:

```sql
CREATE DATABASE beata_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

6. Configure a conexão MySQL no ficheiro `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beata_cms
DB_USERNAME=seu_utilizador
DB_PASSWORD=sua_palavra_passe
```

Também pode manter os seguintes valores para sessão, fila e cache em base de dados:

```dotenv
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

7. Execute as migrações e os seeders:

```bash
php artisan migrate --seed
```

O seeder cria uma conta administrativa de exemplo:

- Email: `josemar@email.com`
- Palavra-passe: `password`

> Utilize estas credenciais apenas em ambiente local.

8. Limpe os caches de configuração após alterar o `.env`:

```bash
php artisan optimize:clear
```

## Executar a aplicação

Inicie o servidor local do Laravel:

```bash
php artisan serve
```

Por padrão, a aplicação ficará disponível em:

- Aplicação/API: `http://localhost:8000`
- Rotas públicas da API: `http://localhost:8000/api/public`
- Rotas administrativas da API: `http://localhost:8000/api/admin`
- Rotas de autenticação: `http://localhost:8000/login`

Para verificar todas as rotas disponíveis:

```bash
php artisan route:list
```

## Testes

Execute a suíte de testes com:

```bash
php artisan test
```

Ou, de forma compacta:

```bash
php artisan test --compact
```

## Base de dados

Para recriar completamente o banco MySQL:

```bash
php artisan migrate:fresh --seed
```

Esse comando apaga todas as tabelas e repopula o banco com os dados dos seeders.

## Frontend

A API pode ser integrada com o frontend definido em `FRONTEND_URL`. A configuração padrão do ambiente atual é `http://localhost:5173`.

A aplicação atual não inclui uma pasta ou configuração de frontend nesta raiz. Consulte `API_FRONTEND_DOCUMENTATION.md` para os endpoints, autenticação por sessão/cookies e formato das respostas.
