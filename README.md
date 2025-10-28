### 📊 Project Overview: Expense Management Module

This project implements a self-contained **Expense Management module** within a modular Laravel backend architecture. It provides a complete set of CRUD (Create, Read, Update, Delete) API functionalities for managing user expenses, adhering to clean architecture principles, including a **Service Layer** and **Repository Pattern**.

# Requirements

    PHP >= 8.1
    Laravel 11.x/12.x
    MySQL/PostgreSQL/SQLite
    Composer

# Installation
  Clone the repository:
    git clone <repository-url>
    cd <project-directory>
  Install dependencies:
  composer install

  Copy .env file and generate key:
  cp .env.example .env
  php artisan key:generate

# Configuration

Set up mail and database queue for background jobs:
QUEUE_CONNECTION=database
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="Expenses App"

Create queue table and start worker:
php artisan queue:table
php artisan migrate
php artisan queue:work

# Module Structure 
Modules/Expenses/
├── Config/
├── Database/
│   ├── Factories/
│   ├── Migrations/
│   └── Seeders/
├── Events/
├── Listeners/
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/
├── Models/
├── Repositories/
├── Services/
└── Tests/

# Key Features
✅ Full CRUD operations for expenses

✅ Category management via Enum

✅ Date range and category filtering

✅ Repository pattern implementation

✅ Service layer for business logic

✅ Event-driven architecture (ExpenseCreated event)

✅ Database notifications

✅ API resource responses

✅ Comprehensive testing

✅ OpenAPI documentation

# API Endpoints
Method	Endpoint	Description
GET	/api/expenses	List all expenses
POST	/api/expenses	Create a new expense
GET	/api/expenses/{id}	Get a specific expense
PUT	/api/expenses/{id}	Update an expense
DELETE	/api/expenses/{id}	Delete an expense

# Sample API Requests

Create Expense (POST /api/expenses)
{
"title": "Title",
"amount": 45.75,
"category": "shopping",
"expense_date": "2024-01-16",
"notes": "Purchased pens and notebooks"
}
Get All Expenses (GET /api/expenses)
{
"success": true,
"data": [
{
"id": "uuid",
"title": "Title",
"amount": 45.75,
"category": "shopping",
"expense_date": "2024-01-16",
"notes": "Purchased pens and notebooks",
"created_at": "2025-10-28T12:00:00.000000Z",
"updated_at": "2025-10-28T12:00:00.000000Z"
}
]
}
# Architecture & Decisions

Modular structure using Modules/Expenses for domain isolation.

Models: Expense (UUID primary key, enums for category).

Repository-Service pattern for separation of business logic and data access.

Service Layer handles validation, business logic, and DB interaction.

Controllers handle API requests and responses only.

Form Requests for input validation.

Resource / ResourceCollection for consistent API responses.

Proper HTTP status codes via Symfony Response or Response facade.
# Events & Notifications

ExpenseCreated event fired on new expense creation.

Listener SendExpenseCreatedEmail sends email asynchronously via database queue.
# Testing
Run the test suite:
php artisan test Modules/Expenses/Tests
