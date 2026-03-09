## API - Documentação da Atividade


### 1. Arquitetura e Organização em Camadas

O projeto segue uma organização inspirada em **Arquitetura Limpa**, separando responsabilidades em camadas:

- **Controllers / Routes**  
  - Diretório: `app/Http/Controllers/Api` e `routes/api.php`  
  - Função: receber as requisições HTTP, validar dados de entrada, chamar os serviços e retornar respostas JSON padronizadas.

- **Usecases / Services**  
  - Diretório: `app/Services`  
  - Classes: `UserService`, `CourseService`, `EnrollmentService`  
  - Função: concentrar a lógica de negócio (regras de matrícula, validações adicionais, fluxo de criação/atualização/remoção).

- **Repositories**  
  - Diretório: `app/Repositories` e `app/Repositories/Contracts`  
  - Função: encapsular o acesso ao banco de dados via Eloquent, expondo métodos de alto nível (`all`, `find`, `create`, `update`, etc.), desacoplando a lógica de negócio do ORM.

- **Entities / Models**  
  - Diretório: `app/Models`  
  - Modelos: `User`, `Course`, `Enrollment`  
  - Função: representar as entidades de domínio, definir atributos e relacionamentos Eloquent.

- **Infrastructure (ORM / Banco / Exceptions)**  
  - Migrations: `database/migrations`  
  - Configuração de rotas e tratamento global de exceções: `bootstrap/app.php`  
  - Bindings de repositories no container de DI: `app/Providers/AppServiceProvider.php`

**Justificativa (parágrafo para entrega):**  
A organização do projeto segue uma abordagem baseada em Arquitetura Limpa, separando o código em camadas de controllers, services, repositories e models. Os *controllers* ficam responsáveis apenas por receber a requisição HTTP, validar os dados e delegar o processamento para os *services*, que implementam a lógica de negócio (como regras de matrícula, validações adicionais e orquestração entre entidades). Os *repositories* encapsulam o acesso ao banco de dados via Eloquent, evitando que a lógica de negócio dependa diretamente do ORM. Já os *models* representam as entidades de domínio (User, Course, Enrollment) e seus relacionamentos. Essa divisão reduz o acoplamento, torna o código mais legível, facilita testes e manutenção, atendendo aos princípios de Clean Code e aos conceitos de Arquitetura Limpa solicitados na atividade.

### 2. Modelagem do Banco e Relacionamentos

- **User**
  - Tabela: `users`
  - Campos principais: `id`, `name`, `email` (único), `created_at`  
  - Relacionamentos:
    - `hasMany(Enrollment)` → um usuário possui várias matrículas
    - `belongsToMany(Course, 'enrollments')` → cursos em que o usuário está matriculado

- **Course**
  - Tabela: `courses`
  - Campos: `id`, `title`, `description`, `workload` (em horas), `created_at`
  - Relacionamentos:
    - `hasMany(Enrollment)` → um curso possui várias matrículas
    - `belongsToMany(User, 'enrollments')`

- **Enrollment**
  - Tabela: `enrollments`
  - Campos: `id`, `user_id`, `course_id`, `enrolled_at`, `created_at`
  - Relacionamentos:
    - `belongsTo(User)`
    - `belongsTo(Course)`
  - Restrição: índice único em (`user_id`, `course_id`) para impedir matrícula duplicada.

### 3. Endpoints da API

Todos os endpoints estão sob o prefixo `/api`.

#### 3.1. Usuários

- **Listar usuários**  
  - `GET /api/users`

- **Criar usuário**  
  - `POST /api/users`  
  - Corpo JSON:
    ```json
    {
      "name": "João",
      "email": "joao@example.com"
    }
    ```

- **Buscar usuário por ID**  
  - `GET /api/users/{id}`

- **Atualizar usuário**  
  - `PUT /api/users/{id}`  
  - Corpo JSON (parcial):
    ```json
    {
      "name": "Novo Nome",
      "email": "novoemail@example.com"
    }
    ```

- **Excluir usuário**  
  - `DELETE /api/users/{id}`

#### 3.2. Cursos

- **Listar cursos**  
  - `GET /api/courses`

- **Criar curso**  
  - `POST /api/courses`  
  - Corpo JSON:
    ```json
    {
      "title": "Laravel Básico",
      "description": "Curso de API com Laravel",
      "workload": 40
    }
    ```

- **Buscar curso por ID**  
  - `GET /api/courses/{id}`

- **Atualizar curso**  
  - `PUT /api/courses/{id}`

- **Excluir curso**  
  - `DELETE /api/courses/{id}`

#### 3.3. Matrículas

- **Criar matrícula**  
  - `POST /api/enrollments`  
  - Corpo JSON:
    ```json
    {
      "user_id": 1,
      "course_id": 1
    }
    ```
  - Regras:
    - Não permite matrícula duplicada (verifica combinação `user_id` + `course_id`).
    - Valida se o usuário e o curso existem antes de criar.

#### 3.4. Consulta Relacional

- **Listar cursos em que um usuário está matriculado**  
  - `GET /api/users/{id}/courses`
  - Retorno:
    ```json
    {
      "success": true,
      "message": "Cursos do usuário retornados com sucesso.",
      "data": {
        "user": {
          "id": 1,
          "name": "João",
          "email": "joao@example.com",
          "created_at": "2026-03-09T12:00:00.000000Z"
        },
        "courses": [
          {
            "id": 1,
            "title": "Laravel Básico",
            "description": "Curso de API com Laravel",
            "workload": 40,
            "created_at": "2026-03-09T12:00:00.000000Z",
            "updated_at": "2026-03-09T12:00:00.000000Z",
            "pivot": {
              "user_id": 1,
              "course_id": 1,
              "enrolled_at": "2026-03-09T12:30:00.000000Z",
              "created_at": "2026-03-09T12:30:00.000000Z",
              "updated_at": "2026-03-09T12:30:00.000000Z"
            }
          }
        ]
      }
    }
    ```

### 4. Padrão de Respostas e Tratamento de Erros

Todas as respostas da API seguem um padrão JSON consistente:

```json
{
  "success": false,
  "message": "User not found",
  "data": null
}
```

- **`success`**: indica se a operação foi bem-sucedida (`true` ou `false`).
- **`message`**: mensagem amigável explicando o resultado.
- **`data`**: dados retornados (objeto/lista) ou `null`.

O trait `ApiResponse` centraliza esse padrão, e o arquivo `bootstrap/app.php` adiciona tratamento global para exceções comuns em APIs:

- `ModelNotFoundException` / `NotFoundHttpException` → retornam HTTP 404 com JSON padronizado:
  ```json
  {
    "success": false,
    "message": "Recurso não encontrado.",
    "data": null
  }
  ```
- Exceções gerais (`Throwable`) em requisições que esperam JSON retornam HTTP 500 com mensagem de erro consistente.

### 5. Como Executar o Projeto

1. Instalar dependências (se ainda não instaladas):
   ```bash
   composer install
   ```
2. Configurar o banco SQLite em `.env` (já está apontando para SQLite por padrão) e criar o arquivo `database/database.sqlite` vazio.
3. Rodar as migrations:
   ```bash
   php artisan migrate
   ```
4. Subir o servidor:
   ```bash
   php artisan serve
   ```
5. Testar os endpoints a partir da URL base `http://localhost:8000/api`.

