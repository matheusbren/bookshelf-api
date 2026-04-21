# BookShelf API

API RESTful desenvolvida em Laravel para gerenciamento de uma estante de livros pessoal, organizada por gêneros literários.

## Tecnologias

- PHP 8.3
- Laravel 11
- MySQL 8.0
- Docker + Docker Compose
- Nginx

## Requisitos

- Docker e Docker Compose instalados

## Instalação e execução

### 1. Clone o repositório

```bash
git clone https://github.com/matheusbren/bookshelf-api.git
cd bookshelf-api
```

### 2. Suba os containers

```bash
docker compose up -d --build
```

### 3. Popule o banco de dados

```bash
docker compose exec app php artisan db:seed
```

A API estará disponível em `http://localhost:3000`.

## Endpoints

### Gêneros

| Método | Rota | Descrição |
|--------|------|-----------|
| GET | `/api/genres` | Listar todos os gêneros |
| POST | `/api/genres` | Criar um gênero |
| GET | `/api/genres/{id}` | Exibir um gênero |
| PUT | `/api/genres/{id}` | Atualizar um gênero |
| DELETE | `/api/genres/{id}` | Excluir um gênero |
| GET | `/api/genres/{id}/books` | Listar livros de um gênero |

### Livros

| Método | Rota | Descrição |
|--------|------|-----------|
| GET | `/api/books` | Listar todos os livros |
| POST | `/api/books` | Criar um livro |
| GET | `/api/books/{id}` | Exibir um livro |
| PUT | `/api/books/{id}` | Atualizar um livro |
| DELETE | `/api/books/{id}` | Excluir um livro |

## Exemplos de uso

### Criar um gênero

```bash
curl -X POST http://localhost:3000/api/genres \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"name": "Ficção Científica", "description": "Ficção baseada em ciência e tecnologia"}'
```

### Criar um livro

```bash
curl -X POST http://localhost:3000/api/books \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"genre_id": 1, "title": "Duna", "author": "Frank Herbert", "pages": 412, "status": "to_read"}'
```

## Estrutura das tabelas

### genres

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | Chave primária |
| name | varchar | Nome do gênero |
| description | text | Descrição (opcional) |
| created_at | timestamp | — |
| updated_at | timestamp | — |

### books

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | Chave primária |
| genre_id | bigint | FK para genres (cascade) |
| title | varchar | Título do livro |
| author | varchar | Autor |
| pages | int | Número de páginas (opcional) |
| status | enum | `to_read`, `reading`, `finished` |
| rating | int | Avaliação de 1 a 5 (opcional) |
| created_at | timestamp | — |
| updated_at | timestamp | — |

## Testes no Postman

Importe o arquivo `bookstore-api.postman_collection.json` no Postman. A variável `base_url` já está configurada para `http://localhost:3000/api`.

## Comandos úteis

```bash
# Parar os containers
docker compose down

# Parar e remover o banco de dados
docker compose down -v

# Ver logs da aplicação
docker compose logs app -f

# Acessar o container da aplicação
docker compose exec app bash
```
