# Laravel CRUD — Estoque de Tecnologia

Sistema de gerenciamento de estoque desenvolvido utilizando
a arquitetura monolítica MVC, permitindo cadastrar, consultar,
editar e excluir produtos tecnológicos.

## Tecnologias

- PHP 8.5
- Laravel 13
- PostgreSQL 19
- Docker
- Docker Compose
- Composer 2
- Blade, HTML e CSS
- PHPUnit
- SQLite (ambiente de testes)
- Git e GitHub
- GitHub Actions

## Requisitos

- Git
- Docker Desktop
- Docker Compose
- WSL 2 com Ubuntu 24.04 LTS (Windows)
- VS Code

## Como executar o projeto

### 1. Clonar o repositório

```bash
git clone https://github.com/Carlos21-dev/laravel-crud-estoque.git
cd laravel-crud-estoque
```

### 2. Configurar o ambiente

```bash
cp -n .env.example .env
```

Configure as seguintes variáveis no arquivo .env:

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=estoque
DB_USERNAME=postgres
DB_PASSWORD=sua_senha
```

Substitua sua_senha por uma senha local.

### 3. Construir a imagem Docker

```bash
docker compose build app
```

### 4. Instalar as dependências

```bash
docker compose run --rm --no-deps \
  --user "$(id -u):$(id -g)" \
  -e COMPOSER_HOME=/tmp/composer \
  app composer install
```

### 5. Gerar a chave da aplicação

Caso a APP_KEY esteja vazia:

```bash
docker compose run --rm --no-deps \
  --user "$(id -u):$(id -g)" \
  app php artisan key:generate
```

### 6. Iniciar os containers

```bash
docker compose up -d
```

Verificar os containers:

```bash
docker compose ps
```

Verificar se o PostgreSQL está pronto:

```bash
docker compose exec db pg_isready -U postgres -d estoque
```

### 7. Executar as migrations

```bash
docker compose exec app php artisan migrate
```

### 8. Acessar a aplicação

http://localhost:8000/products

## Funcionalidades

- Cadastrar produtos
- Consultar produtos
- Editar produtos
- Excluir produtos
- Validar os campos do formulário

Cada produto possui nome, quantidade, descrição e preço.

Os registros são armazenados no PostgreSQL.

## Produtos de demonstração

| Nome | Quantidade | Descrição | Preço |
|---|---:|---|---:|
| Monitor | 5 | Monitor 24 polegadas | R$ 899,90 |
| Teclado | 10 | Teclado mecânico | R$ 249,90 |
| Mouse | 15 | Mouse óptico | R$ 129,90 |
| Headset | 8 | USB | R$ 199,90 |
| SSD | 12 | NVMe 1 TB | R$ 399,90 |

Os produtos devem ser cadastrados pela interface em uma
nova instalação. Os dados locais não são enviados ao GitHub.

## Arquitetura MVC

- Model: app/Models/Product.php
- View: resources/views/products/
- Controller: app/Http/Controllers/ProductController.php
- Routes: routes/web.php
- Migrations: database/migrations/

O Model manipula os dados, a View apresenta a interface
e o Controller coordena as operações do sistema.

## Testes automatizados

Limpar o cache das configurações:

```bash
docker compose exec app php artisan config:clear
```

Executar os testes:

```bash
docker compose exec \
  -e APP_ENV=testing \
  -e DB_CONNECTION=sqlite \
  -e DB_DATABASE=:memory: \
  -e DB_URL= \
  app php artisan test
```

Os testes utilizam SQLite em memória para preservar
os dados armazenados no PostgreSQL.

São verificadas as operações de cadastro, consulta,
atualização, exclusão e validação dos produtos.

Resultado da execução local:

- 7 testes aprovados
- 19 assertions
- 0 falhas

## Pipeline CI

A integração contínua utiliza GitHub Actions.

A pipeline constrói a imagem Docker, instala as
dependências, configura o ambiente e executa os testes
automaticamente em pushes e Pull Requests relacionados
às branches main e develop.

Arquivo de configuração:

.github/workflows/ci.yml

## Encerrar a aplicação

```bash
docker compose down
```

Os dados permanecem armazenados no volume do PostgreSQL.

## Desenvolvedor

Carlos Eduardo
