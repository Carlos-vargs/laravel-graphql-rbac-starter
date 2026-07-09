# Laravel GraphQL RBAC Starter

[![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![GraphQL](https://img.shields.io/badge/GraphQL-Lighthouse-E10098?logo=graphql&logoColor=white)](https://lighthouse-php.com/)
[![Repository](https://img.shields.io/badge/GitHub-Carlos--vargs%2Flaravel--graphql--rbac--starter-181717?logo=github)](https://github.com/Carlos-vargs/laravel-graphql-rbac-starter)
[![Build](https://img.shields.io/badge/build-local-lightgrey)](#testing)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](#license)

A backend-only foundation for building secure GraphQL APIs with Laravel. It
provides token authentication, role-based access control (RBAC), user
administration, and configurable production error reporting.

## About the Project

Starting a new API often means rebuilding the same infrastructure: login and
token lifecycle, authorization rules, user management, role assignment,
permission checks, pagination, and operational error notifications. This
project packages those concerns into a reusable Laravel starter.

The API exposes a single GraphQL endpoint through Lighthouse. Laravel Sanctum
authenticates personal access tokens, while Spatie Laravel Permission stores and
evaluates roles and permissions using the `sanctum` guard. Laravel policies and
gates translate those permissions into authorization decisions for each
operation.

The starter includes:

- Token-based login and logout, profile updates, and password changes
- User creation, editing, activation, soft deletion, and restoration
- Role and permission listing and assignment
- A `super-admin` authorization bypass through `Gate::before`
- Paginated administrative GraphQL queries
- Slack and Telegram exception reporters with sanitization and throttling
- Feature and unit tests for authentication, authorization, and reporting

### Architecture

```mermaid
flowchart LR
    C[API Client] -->|POST /graphql| L[Lighthouse GraphQL]
    L -->|Bearer token| S[Laravel Sanctum]
    S --> R[Query or Mutation Resolver]
    R --> G[Laravel Gate and Policies]
    G --> P[Spatie Roles and Permissions]
    G --> A[Application Action]
    A --> E[(Eloquent and Database)]
    L -. unhandled exception .-> X[Error Report Manager]
    X --> N[Null, Slack, or Telegram Reporter]
```

The logical request flow is:

1. Lighthouse validates the GraphQL document and maps the field to a resolver.
2. The `@guard(with: ["sanctum"])` directive authenticates protected fields.
3. The resolver asks a Laravel gate or policy to authorize the operation.
4. Spatie resolves the authenticated user's roles and permissions.
5. A focused action class executes the application use case and persists data.
6. Lighthouse serializes the result according to the GraphQL schema.
7. Unexpected exceptions are sanitized, deduplicated, and sent to the selected
   reporting driver.

This separation keeps GraphQL resolvers thin, makes business operations reusable,
and centralizes authorization at explicit policy boundaries.

## Built With

| Technology | Purpose |
| --- | --- |
| [PHP 8.4](https://www.php.net/) | Application runtime |
| [Laravel 13](https://laravel.com/) | Application framework and service container |
| [Lighthouse 6](https://lighthouse-php.com/) | GraphQL schema and execution engine |
| [Laravel Sanctum 4](https://laravel.com/docs/sanctum) | Personal access token authentication |
| [Spatie Laravel Permission 8](https://spatie.be/docs/laravel-permission) | Roles and permissions |
| [PHPUnit 12](https://phpunit.de/) | Automated testing |
| [Laravel Pint](https://laravel.com/docs/pint) | PHP code formatting |
| PostgreSQL | Application persistence |

## Getting Started

### Prerequisites

- PHP `8.4` with the extensions required by Laravel
- Composer `2.x`
- PostgreSQL
- Git

### Installation

1. Clone the repository and enter it:

   ```bash
   git clone https://github.com/Carlos-vargs/laravel-graphql-rbac-starter.git
   cd laravel-graphql-rbac-starter
   ```

2. Install dependencies:

   ```bash
   composer install
   ```

3. Create the local environment file:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure the database and initial administrator in `.env`:

   ```dotenv
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=laravel_graphql_rbac
   DB_USERNAME=postgres
   DB_PASSWORD=your-database-password

   ADMIN_NAME="Super Admin"
   ADMIN_EMAIL=admin@example.com
   ADMIN_PASSWORD=replace-with-a-strong-password
   ```

   Create the configured PostgreSQL database and grant the configured user
   access before running migrations.

5. Create the schema and seed RBAC data:

   ```bash
   php artisan migrate --seed
   ```

   The seeders create the `super-admin`, `admin`, and `user` roles, register all
   base permissions, and assign `super-admin` to the configured administrator.

6. Start the development server:

   ```bash
   php artisan serve
   ```

   The GraphQL endpoint is available at `http://127.0.0.1:8000/graphql`.

## Configuration

The most relevant environment variables are:

| Variable | Default | Description |
| --- | --- | --- |
| `GRAPHQL_PLAYGROUND_ENABLED` | `true` | Enables the local GraphQL IDE |
| `LIGHTHOUSE_CACHE_ENABLE` | `false` | Enables compiled schema caching |
| `ADMIN_EMAIL` | `admin@example.com` | Seeded administrator email |
| `ADMIN_PASSWORD` | `password` | Seeded administrator password |
| `ERROR_REPORTER_ENABLED` | `false` | Enables external exception reporting |
| `ERROR_REPORTER_DRIVER` | `null` | `null`, `slack`, or `telegram` |
| `ERROR_REPORTER_OPTIONS` | `{}` | JSON configuration for the selected driver |
| `ERROR_REPORTER_THROTTLE_SECONDS` | `300` | Duplicate report suppression period |

Slack configuration:

```dotenv
ERROR_REPORTER_ENABLED=true
ERROR_REPORTER_DRIVER=slack
ERROR_REPORTER_OPTIONS='{"webhook_url":"https://hooks.slack.com/services/...","channel":"#errors"}'
```

Telegram configuration:

```dotenv
ERROR_REPORTER_ENABLED=true
ERROR_REPORTER_DRIVER=telegram
ERROR_REPORTER_OPTIONS='{"bot_token":"your-bot-token","chat_id":"your-chat-id"}'
```

Validation, authentication, authorization, not-found, and rate-limit exceptions
are intentionally excluded from external reporting. Request payloads,
authorization headers, cookies, passwords, and tokens are not included.

## Usage

All requests are sent to:

```text
POST /graphql
```

### Authenticate

```graphql
mutation Login {
  login(
    input: {
      email: "admin@example.com"
      password: "replace-with-a-strong-password"
      device_name: "local-development"
    }
  ) {
    token
    token_type
    user {
      id
      name
      email
    }
  }
}
```

Send the returned token with subsequent requests:

```http
Authorization: Bearer <token>
Accept: application/json
Content-Type: application/json
```

### Fetch the Current User

```graphql
query Me {
  me {
    id
    name
    email
    is_active
    roles {
      name
    }
    permissions {
      name
    }
  }
}
```

### List Users

```graphql
query Users {
  users(first: 15, page: 1) {
    data {
      id
      name
      email
      is_active
    }
    paginatorInfo {
      currentPage
      lastPage
      total
    }
  }
}
```

### Create a Role and Assign Permissions

```graphql
mutation CreateRole {
  createRole(input: { name: "support", guard_name: "sanctum" }) {
    id
    name
  }
}
```

```graphql
mutation ConfigureRole {
  syncRolePermissions(
    id: 4
    permissions: ["users.view", "profile.view", "profile.update"]
  ) {
    id
    name
    permissions {
      name
    }
  }
}
```

### RBAC Model

Permissions use dot-separated resource/action names such as `users.view`,
`users.create`, `roles.update`, and `profile.change-password`.

- `super-admin` receives every permission and bypasses policy checks.
- `admin` receives the base permissions except `users.force-delete`.
- `user` is created without administrative permissions.

Authentication proves identity; authorization remains enforced independently by
policies and gates. Adding `@guard` to a field does not replace a permission
check.

## Testing

Run the test suite:

```bash
composer test
```

Check formatting:

```bash
vendor/bin/pint --test
```

For a clean database verification:

```bash
php artisan migrate:fresh --seed --env=testing
php artisan test
```

## Production Checklist

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Replace the seeded administrator password before deployment.
- Disable GraphQL Playground and enable the Lighthouse schema cache.
- Add rate limiting appropriate for the `/graphql` endpoint.
- Configure a persistent cache for permission and report throttling data.
- Store reporting credentials in secrets management, never in source control.
- Review every new query and mutation for both authentication and authorization.

## Contributing

Contributions are welcome through focused pull requests:

1. Fork the repository and create a branch from the default branch.
2. Keep changes aligned with the existing action, resolver, and policy layers.
3. Add or update tests for all behavioral changes.
4. Run `composer test` and `vendor/bin/pint --test`.
5. Open a pull request describing the problem, approach, and verification.

For security issues, use a private disclosure channel instead of a public issue.

## License

This project is distributed under the MIT License, as declared in
`composer.json`.
