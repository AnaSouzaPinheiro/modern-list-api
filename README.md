# Modern List API

A RESTful API for a to-do list application, built with pure PHP — no frameworks. Supports tasks, lists, tags, users, and productivity stats.

## Stack

- PHP 8.0+
- MySQL / MariaDB
- JWT authentication (custom implementation, 7-day expiry)
- Composer (autoload + dotenv)

## Architecture

```
api/src/
├── Controllers/   → HTTP layer: receives requests and delegates to Services
├── Services/      → Business logic, JWT validation
├── Models/        → Database queries (PDO, prepared statements)
├── Http/          → Request, Response, Route, JWT
├── Utils/         → Validator
└── routes/        → Route definitions
```

## Setup

### 1. Clone and install dependencies

```bash
git clone https://github.com/AnaSouzaPinheiro/modern-list-api.git
cd modern-list-api
composer install
```

### 2. Configure environment

```bash
cp .env.example .env
```

Edit `.env` with your database credentials and a strong JWT secret:

```env
db_host=localhost
db_port=3306
db_name=modern_to_do_list
db_user=root
db_pass=your_database_password
jwt_secret=your-strong-random-secret-key
```

### 3. Import the database schema

```bash
mysql -u root -p < database.sql
```

### 4. Configure your web server

Point the document root to the `api/` directory. The included `.htaccess` handles URL rewriting for Apache.

**Nginx example:**
```nginx
location / {
    try_files $uri $uri/ /index.php?url=$uri&$args;
}
```

---

## Authentication

All protected routes require a Bearer token in the `Authorization` header:

```
Authorization: Bearer <your_jwt_token>
```

Tokens are obtained via `POST /users/login` and expire after **7 days**.

---

## Endpoints

### Auth / Users

| Method | Route             | Auth | Description        |
|--------|-------------------|------|--------------------|
| POST   | `/users/register` | ✗    | Create account     |
| POST   | `/users/login`    | ✗    | Login, returns JWT |
| GET    | `/users/fetch`    | ✓    | Get current user   |
| PUT    | `/users/update`   | ✓    | Update user        |
| DELETE | `/users/delete`   | ✓    | Delete account     |

### Tasks

| Method | Route               | Auth | Description      |
|--------|---------------------|------|------------------|
| GET    | `/tasks`            | ✓    | List tasks       |
| GET    | `/task/{id}/fetch`  | ✓    | Get single task  |
| POST   | `/task/create`      | ✓    | Create task      |
| PUT    | `/task/{id}/update` | ✓    | Update task      |
| DELETE | `/task/{id}/delete` | ✓    | Delete task      |

**Query filters for `GET /tasks`:**

| Param     | Values / Format                                                    | Description              |
|-----------|--------------------------------------------------------------------|--------------------------|
| `search`  | string                                                             | Search title/description |
| `list_id` | integer                                                            | Filter by list           |
| `status`  | `c` (completed) · `p` (pending)                                   | Filter by status         |
| `date`    | `YYYY-MM-DD`                                                       | Filter by date           |
| `view`    | `today` · `upcoming` · `overdue` · `all` · `completed` · `inbox`  | Smart views              |
| `order`   | `due_asc` · `due_desc` · `favorite` · `created_desc` · `created_asc` | Sort order            |

### Lists

| Method | Route               | Auth | Description  |
|--------|---------------------|------|--------------|
| GET    | `/lists`            | ✓    | All lists    |
| GET    | `/list/{id}/fetch`  | ✓    | Single list  |
| POST   | `/list/create`      | ✓    | Create list  |
| PUT    | `/list/{id}/update` | ✓    | Update list  |
| DELETE | `/list/{id}/delete` | ✓    | Delete list  |

### Tags

| Method | Route              | Auth | Description  |
|--------|--------------------|------|--------------|
| GET    | `/tags`            | ✓    | All tags     |
| GET    | `/tag/{id}/fetch`  | ✓    | Single tag   |
| POST   | `/tag/create`      | ✓    | Create tag   |
| PUT    | `/tag/{id}/update` | ✓    | Update tag   |
| DELETE | `/tag/{id}/delete` | ✓    | Delete tag   |

### Stats

| Method | Route          | Auth | Description          |
|--------|----------------|------|----------------------|
| GET    | `/stats/today` | ✓    | Today's task stats   |
| GET    | `/stats/week`  | ✓    | This week's stats    |

---

## Request / Response examples

**Register**
```json
POST /users/register
{ "name": "John", "email": "john@email.com", "password": "secret" }
```

**Create a task**
```json
POST /task/create
{
    "fk_list_id": 1,
    "title": "Buy groceries",
    "description": "Milk, eggs, bread",
    "favorite": "F",
    "due_datetime": "2026-05-20 18:00:00",
    "tags": [1, 2]
}
```

**List tasks with filters**
```
GET /tasks?view=today&order=favorite
GET /tasks?search=groceries&status=p
```

---

## Inspiration

The base routing and architecture pattern was inspired by [EricNeves/yt-api-com-php](https://github.com/EricNeves/yt-api-com-php), a PHP pure API tutorial by [@nevescode](https://www.youtube.com/@nevescode).
