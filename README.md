# Invoice Management

A compact full-stack module for viewing and editing supplier invoices. The project uses a Laravel REST API, a Nuxt frontend, PostgreSQL, and Docker Compose.

## Technology stack

- PHP 8.5
- Laravel 13
- PostgreSQL 18
- Nuxt 4
- Vue 3.5
- Tailwind CSS 4
- VeeValidate and Zod
- Docker Compose

## Getting started

### Requirements

- Docker with Docker Compose

### Installation

1. Create local environment files:

   ```bash
   cp .env.example .env
   cp backend/.env.example backend/.env
   ```

2. Build and start the containers:

   ```bash
   docker compose up -d --build
   ```

3. Generate the Laravel application key and run the migrations:

   ```bash
   docker compose exec backend php artisan key:generate
   docker compose exec backend php artisan migrate
   ```

The application is now available at:

- Frontend: [http://localhost:3000/invoices](http://localhost:3000/invoices)
- API: [http://localhost:8000/api/invoices](http://localhost:8000/api/invoices)
- Backend health check: [http://localhost:8000/up](http://localhost:8000/up)

The application starts with an empty database. To load an optional, repeat-safe demo dataset containing pending, approved, and rejected invoices, run:

```bash
docker compose exec backend php artisan db:seed
```

Invoices can also be created through `POST /api/invoices` using an API client such as Postman or cURL.

### Useful commands

```bash
# Show running services
docker compose ps

# Follow service logs
docker compose logs -f backend frontend

# Run backend tests
docker compose exec backend php artisan test

# Load or restore the optional demo invoices
docker compose exec backend php artisan db:seed

# Build the frontend
docker compose exec frontend npm run build

# Stop the application while preserving database data
docker compose down
```

## API

All endpoints return JSON.

| Method | Endpoint | Description | Success status |
| --- | --- | --- | --- |
| `GET` | `/api/invoices` | List invoices ordered by creation date | `200` |
| `GET` | `/api/invoices/{id}` | Retrieve one invoice | `200` |
| `POST` | `/api/invoices` | Create an invoice | `201` |
| `PUT` | `/api/invoices/{id}` | Update an invoice | `200` |

Expected error responses:

- `404 Not Found` when the invoice or API route does not exist.
- `409 Conflict` when attempting to update an invoice whose status is not `pending`.
- `422 Unprocessable Content` when request validation fails.

The API validates that:

- invoice numbers are unique;
- net amount is greater than zero;
- VAT amount is not negative;
- gross amount equals net amount plus VAT amount;
- due date is not earlier than issue date.

Invoices are created with the `pending` status. Status transitions were not part of the requested API endpoints, so the API does not expose a status-changing operation.

## Project structure

```text
.
├── backend/                 Laravel application
│   ├── app/Actions/         Create and update use cases
│   ├── app/DTOs/            Validated input passed to actions
│   ├── app/Http/            Controllers, requests, and resources
│   ├── app/Repositories/    Persistence abstraction and Eloquent implementation
│   └── database/            Schema migrations
├── frontend/                Nuxt application
│   └── app/
│       ├── components/      Status badge, loading state, and edit form
│       ├── pages/           Invoice list and details pages
│       ├── types/           API response types
│       └── utils/           Date and monetary formatters
└── docker-compose.yml       Frontend, backend, and PostgreSQL services
```

## Architecture decisions

### How are the frontend and backend structured?

The frontend and backend are independent applications joined by a JSON API.

On the backend, controllers only coordinate HTTP input and output. Form Requests handle validation, DTOs carry validated data, Actions contain the create and update use cases, and the repository encapsulates Eloquent persistence. API Resources provide a stable response shape. The rule that only pending invoices may be edited is enforced in the backend action rather than relying on the frontend.

On the frontend, Nuxt pages own data loading and page-level states. Reusable UI and form logic live in components, while API types and formatting functions are kept separately. The edit form uses VeeValidate with a Zod schema and sends the same constraints to the backend for final validation.

Monetary values are not added with floating-point arithmetic. The backend uses arbitrary-precision decimal arithmetic, while the frontend calculates the preview in integer cents.

### What trade-offs were made and why?

- Pagination was omitted because it is optional in the assignment and the expected dataset is small.
- A dedicated client-side state library was not introduced because the two pages share no complex global state.
- The frontend fetches the API from the browser. This keeps the Docker development setup simple and allows loading and retry states to be demonstrated clearly.
- A create-invoice page was not added because the frontend requirements cover listing, details, and editing; creation remains available through the required backend endpoint.
- Status transitions were left outside the API because no transition workflow or endpoint was specified.
- Automated integration and end-to-end coverage would be the next engineering step; the implementation was kept within the recommended assignment time.

### What would be improved for production?

- Add authentication and role-based authorization.
- Add pagination, filtering, searching, and server-side sorting.
- Define an explicit invoice status-transition workflow with audit history.
- Add backend feature tests, frontend component tests, and end-to-end tests in CI.
- Publish an OpenAPI contract and generate typed API clients from it.
- Add structured logging, monitoring, tracing, and error reporting.
- Add rate limiting and idempotency protection for invoice creation.
- Use production Docker images, a reverse proxy, managed secrets, and separate runtime configuration per environment.

### Which UX edge cases are handled?

- Loading skeletons prevent layout jumps while requests are running.
- List and detail pages provide explicit API error and retry states.
- An empty invoice list has a dedicated empty state.
- Desktop tables become touch-friendly cards on smaller screens.
- Statuses are visually distinct and also include text labels.
- Dates and currency amounts use readable locale-aware formatting.
- The edit form is disabled for non-pending invoices and the same rule is enforced by the API.
- Gross amount updates automatically as net and VAT values change.
- Invalid amounts and due dates are shown next to the corresponding fields.
- Server validation and conflict responses remain visible in the form.
- Save, success, dirty, submitting, and cancel states prevent accidental duplicate or unintended changes.
