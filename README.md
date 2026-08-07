# Student API — Sanctum

A RESTful Student Management API built with Laravel and Laravel Sanctum. Authenticated users can register, log in, and manage their own students through a fully token-protected API. The project follows the Service Repository Pattern and demonstrates Events, Listeners, Queued Jobs, and Feature Testing.

## Features

- Token-based authentication with Laravel Sanctum
- Full CRUD for students, scoped to the authenticated user
- Data isolation — each user only sees and manages their own students
- Service Repository Pattern for separation of concerns
- Form Request validation for all inputs
- API Resources for consistent, controlled JSON responses
- Event-driven architecture — a `StudentCreated` event fires on creation, logged by a listener
- Queued welcome emails sent asynchronously via a background job
- Global exception handling for clean, consistent API error responses
- Feature test coverage for authentication, CRUD, and validation

## Tech Stack

- **Framework:** Laravel
- **Authentication:** Laravel Sanctum
- **Database:** MySQL
- **Queue Driver:** Database
- **Mail Testing:** Mailtrap

## Architecture

The project follows a layered Service Repository Pattern:

```
Request
  → Middleware (auth:sanctum)
    → Form Request (validation)
      → Controller (HTTP only)
        → Service (business logic, events, jobs)
          → Repository (database queries)
            → Model / Database
```

- **Controller** — receives the HTTP request and returns the response. Contains no business logic.
- **Service** — orchestrates business logic, fires events, and dispatches jobs.
- **Repository** — the only layer that talks to the database.
- **Form Requests** — validate and authorize incoming data before it reaches the controller.
- **API Resources** — shape and format the JSON returned to the client, hiding internal fields.

## Project Structure

```
app/
├── Http/
│   ├── Controllers/     → AuthController, StudentController
│   ├── Requests/        → RegisterRequest, LoginRequest, StoreStudentRequest, UpdateStudentRequest
│   └── Resources/       → StudentResource
├── Models/               → User, Student
├── Services/             → StudentService
├── Repositories/         → StudentRepository
├── Events/               → StudentCreated
├── Listeners/             → LogStudentCreated
├── Jobs/                  → SendWelcomeEmail
├── Mail/                  → WelcomeStudentMail
└── Helpers/                → ApiResponse

database/
├── migrations/            → users, students, personal_access_tokens
└── factories/              → StudentFactory

tests/
└── Feature/                → StudentTest
```

## Setup

### 1. Clone and install dependencies

```bash
git clone <repository-url>
cd student-api-sanctum
composer install
```

### 2. Environment configuration

```bash
cp .env.example .env
php artisan key:generate
```

Update the following in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_api
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
```

### 3. Database

Create a database named `student_api`, then run:

```bash
php artisan migrate
```

### 4. Run the application

In one terminal, start the server:

```bash
php artisan serve
```

In a second terminal, start the queue worker (required for the welcome email job to send):

```bash
php artisan queue:work
```

The API will be available at `http://localhost:8000/api`.

## API Endpoints

### Authentication (public)

| Method | Endpoint         | Description                          |
|--------|------------------|---------------------------------------|
| POST   | `/api/register`  | Register a new user, returns a token |
| POST   | `/api/login`     | Log in, returns a fresh token        |

### Authentication (protected)

Requires `Authorization: Bearer <token>` header.

| Method | Endpoint       | Description                                   |
|--------|----------------|------------------------------------------------|
| POST   | `/api/logout`  | Invalidate the current session's token         |

### Students (protected)

Requires `Authorization: Bearer <token>` header. Every response is scoped to the authenticated user.

| Method | Endpoint              | Description                          |
|--------|-----------------------|----------------------------------------|
| GET    | `/api/students`       | List all students created by the user |
| POST   | `/api/students`       | Create a new student                  |
| GET    | `/api/students/{id}`  | Retrieve a single student              |
| PUT    | `/api/students/{id}`  | Update a student (partial update supported) |
| DELETE | `/api/students/{id}`  | Delete a student                       |

## Example Requests

**Register**
```json
POST /api/register
{
    "name": "Chinmay Sharma",
    "email": "chinmay@test.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Create a student**
```json
POST /api/students
Authorization: Bearer <token>

{
    "name": "Aarav Shah",
    "email": "aarav@test.com",
    "course": "Laravel Advanced"
}
```

**Update a student (partial update)**
```json
PUT /api/students/1
Authorization: Bearer <token>

{
    "course": "Laravel Expert"
}
```

## Status Codes

| Code | Meaning                          |
|------|-----------------------------------|
| 200  | Success (GET, PUT, DELETE)        |
| 201  | Resource created (POST)            |
| 401  | Missing or invalid token           |
| 403  | Authenticated but not authorized   |
| 404  | Resource not found                 |
| 422  | Validation failed                  |

## Testing

Run the feature test suite:

```bash
php artisan test
```

Tests cover:
- Authenticated user can create a student
- Unauthenticated requests are rejected
- Authenticated user only sees their own students
- Validation rejects missing required fields

## Background Processing

When a student is created:

1. The student is saved via the repository.
2. A `StudentCreated` event is fired.
3. `LogStudentCreated` listener writes an entry to `storage/logs/laravel.log`.
4. A `SendWelcomeEmail` job is dispatched to the queue.
5. The queue worker (`php artisan queue:work`) picks up the job and sends the welcome email via Mailtrap, without blocking the API response.

## Known Limitations & Future Improvements

- No eager loading on the `user` relationship in `StudentResource`, resulting in an N+1 query on the student index endpoint.
- No ownership check on `show()` — any authenticated user can view another user's student by ID. This should be addressed with a Laravel Policy.
- No pagination on the student index endpoint.
- No rate limiting on authentication routes.
- No soft deletes — deleted students cannot currently be recovered.

## License

This project is open-sourced for educational purposes.