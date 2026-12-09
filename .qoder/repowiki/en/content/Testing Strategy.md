# Testing Strategy

<cite>
**Referenced Files in This Document**
- [tests/Pest.php](file://tests/Pest.php)
- [tests/TestCase.php](file://tests/TestCase.php)
- [phpunit.xml](file://phpunit.xml)
- [composer.json](file://composer.json)
- [tests/Feature/Auth/AuthenticationTest.php](file://tests/Feature/Auth/AuthenticationTest.php)
- [tests/Feature/LoginImprovementsTest.php](file://tests/Feature/LoginImprovementsTest.php)
- [tests/Feature/Auth/RegistrationTest.php](file://tests/Feature/Auth/RegistrationTest.php)
- [tests/Feature/Auth/PasswordResetTest.php](file://tests/Feature/Auth/PasswordResetTest.php)
- [tests/Feature/Auth/PasswordUpdateTest.php](file://tests/Feature/Auth/PasswordUpdateTest.php)
- [tests/Feature/Auth/EmailVerificationTest.php](file://tests/Feature/Auth/EmailVerificationTest.php)
- [tests/Feature/Auth/PasswordConfirmationTest.php](file://tests/Feature/Auth/PasswordConfirmationTest.php)
- [tests/Feature/ManageUsersTest.php](file://tests/Feature/ManageUsersTest.php)
- [tests/Feature/PortalInovasiTest.php](file://tests/Feature/PortalInovasiTest.php)
- [tests/Feature/ProfileTest.php](file://tests/Feature/ProfileTest.php)
- [tests/Feature/ExampleTest.php](file://tests/Feature/ExampleTest.php)
- [app/Models/User.php](file://app/Models/User.php)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [app/Http/Controllers/ProfileController.php](file://app/Http/Controllers/ProfileController.php)
- [app/Http/Controllers/UserController.php](file://app/Http/Controllers/UserController.php)
- [app/Http/Controllers/PortalController.php](file://app/Http/Controllers/PortalController.php)
- [app/Livewire/Admin/ManageUsers.php](file://app/Livewire/Admin/ManageUsers.php)
- [app/Livewire/PortalInovasi.php](file://app/Livewire/PortalInovasi.php)
- [app/Policies/UserPolicy.php](file://app/Policies/UserPolicy.php)
- [app/Http/Requests/Auth/LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)
- [database/factories/UserFactory.php](file://database/factories/UserFactory.php)
- [database/migrations/0001_01_01_000000_create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php)
</cite>

## Table of Contents
1. [Introduction](#introduction)
2. [Project Structure](#project-structure)
3. [Core Components](#core-components)
4. [Architecture Overview](#architecture-overview)
5. [Detailed Component Analysis](#detailed-component-analysis)
6. [Dependency Analysis](#dependency-analysis)
7. [Performance Considerations](#performance-considerations)
8. [Security and Compliance Testing](#security-and-compliance-testing)
9. [Troubleshooting Guide](#troubleshooting-guide)
10. [Conclusion](#conclusion)
11. [Appendices](#appendices)

## Introduction
This document describes INOTEKDA’s testing approach and quality assurance processes. The project uses PestPHP for expressive, fast PHP testing integrated with Laravel’s testing ecosystem. The current suite includes 92 passing tests covering authentication flows, profile management, user management, portal functionality, innovation CRUD operations, and authorization policies. The documentation explains test organization, feature testing patterns, unit testing approaches, automation, best practices, CI considerations, quality metrics, and guidance for writing and debugging tests.

## Project Structure
The testing structure follows Laravel conventions with PestPHP configuration and a clear separation between Feature and Unit tests. Pest is configured to extend the base Laravel TestCase, enable database refresh, and automatically discover Feature tests.

```mermaid
graph TB
subgraph "Test Orchestration"
PEST["tests/Pest.php"]
BASE["tests/TestCase.php"]
XML["phpunit.xml"]
COMPOSER["composer.json"]
end
subgraph "Feature Tests"
AUTH["tests/Feature/Auth/*"]
MANAGE_USERS["tests/Feature/ManageUsersTest.php"]
PORTAL["tests/Feature/PortalInovasiTest.php"]
PROFILE["tests/Feature/ProfileTest.php"]
EXAMPLE["tests/Feature/ExampleTest.php"]
end
subgraph "Application Under Test"
MODELS["app/Models/*"]
CONTROLLERS["app/Http/Controllers/*"]
LIVETW["app/Livewire/*"]
POLICIES["app/Policies/*"]
REQUESTS["app/Http/Requests/*"]
FACTORIES["database/factories/*"]
MIGRATIONS["database/migrations/*"]
end
PEST --> BASE
XML --> PEST
COMPOSER --> PEST
AUTH --> MODELS
MANAGE_USERS --> LIVETW
PORTAL --> LIVETW
PROFILE --> CONTROLLERS
MANAGE_USERS --> POLICIES
PORTAL --> CONTROLLERS
AUTH --> CONTROLLERS
AUTH --> REQUESTS
MODELS --> FACTORIES
MODELS --> MIGRATIONS
```

**Diagram sources**
- [tests/Pest.php:14-16](file://tests/Pest.php#L14-L16)
- [tests/TestCase.php:7-10](file://tests/TestCase.php#L7-L10)
- [phpunit.xml:7-13](file://phpunit.xml#L7-L13)
- [composer.json:33-34](file://composer.json#L33-L34)

**Section sources**
- [tests/Pest.php:14-16](file://tests/Pest.php#L14-L16)
- [tests/TestCase.php:7-10](file://tests/TestCase.php#L7-L10)
- [phpunit.xml:7-13](file://phpunit.xml#L7-L13)
- [composer.json:33-34](file://composer.json#L33-L34)

## Core Components
- PestPHP configuration and base TestCase extension
- Feature tests organized by domain (Auth, Profile, ManageUsers, PortalInovasi)
- Livewire component tests for admin and portal UI
- Policy-driven authorization tests
- Factory-based model fixtures
- Environment and database configuration for testing

Key implementation references:
- Pest bootstrapping and suite discovery: [tests/Pest.php:14-16](file://tests/Pest.php#L14-L16)
- Base test case class: [tests/TestCase.php:7-10](file://tests/TestCase.php#L7-L10)
- Test suites and environment variables: [phpunit.xml:7-38](file://phpunit.xml#L7-L38)
- Pest and Laravel plugin dependencies: [composer.json:33-34](file://composer.json#L33-L34)

**Section sources**
- [tests/Pest.php:14-16](file://tests/Pest.php#L14-L16)
- [tests/TestCase.php:7-10](file://tests/TestCase.php#L7-L10)
- [phpunit.xml:7-38](file://phpunit.xml#L7-L38)
- [composer.json:33-34](file://composer.json#L33-L34)

## Architecture Overview
The testing architecture leverages PestPHP’s expressive DSL with Laravel’s HTTP and database testing capabilities. Feature tests simulate real user journeys through controllers and Livewire components, asserting redirects, authorization, and data persistence. Policies and requests are validated through targeted assertions.

```mermaid
sequenceDiagram
participant Dev as "Developer"
participant Pest as "PestPHP Runner"
participant Base as "Tests\\TestCase"
participant Ctrl as "Controller"
participant Model as "Model"
participant DB as "Database"
Dev->>Pest : Run Feature Test
Pest->>Base : Extend TestCase + RefreshDatabase
Base->>Ctrl : Dispatch HTTP Request
Ctrl->>Model : Validate Request + Authorize
Model->>DB : Persist/Query Data
DB-->>Model : Result
Model-->>Ctrl : Response Payload
Ctrl-->>Base : HTTP Response
Base-->>Pest : Assertions Pass/Fail
Pest-->>Dev : Test Outcome
```

**Diagram sources**
- [tests/Pest.php:14-16](file://tests/Pest.php#L14-L16)
- [tests/TestCase.php:7-10](file://tests/TestCase.php#L7-L10)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [app/Models/User.php](file://app/Models/User.php)
- [database/migrations/0001_01_01_000000_create_users_table.php](file://database/migrations/0001_01_01_000000_create_users_table.php)

## Detailed Component Analysis

### Authentication and Login Improvements
This suite validates login UX enhancements including honeypot protection, math CAPTCHA, email verification gating, last login tracking, activity logging, rate limiting, CSRF/session regeneration, and role-based redirection.

```mermaid
sequenceDiagram
participant U as "User"
participant C as "AuthenticatedSessionController"
participant V as "LoginRequest"
participant S as "Session"
participant A as "Activity Log"
U->>C : POST /login (email, password, website, captcha)
C->>V : Validate request (honeypot, captcha)
V-->>C : Validated
C->>S : Regenerate session + CSRF token
C->>A : Log successful login
C-->>U : Redirect (dashboard or inovasi.saya)
```

**Diagram sources**
- [tests/Feature/LoginImprovementsTest.php:12-118](file://tests/Feature/LoginImprovementsTest.php#L12-L118)
- [tests/Feature/Auth/AuthenticationTest.php:11-41](file://tests/Feature/Auth/AuthenticationTest.php#L11-L41)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [app/Http/Requests/Auth/LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)

Key behaviors covered:
- Honeypot rejection and acceptance
- CAPTCHA generation, validation, and missing-field handling
- Email verification prerequisite
- Last login timestamp/IP updates
- Activity logging on login/logout
- Rate limiting after repeated failures
- Session and CSRF token regeneration
- Role-based redirect logic

**Section sources**
- [tests/Feature/LoginImprovementsTest.php:12-395](file://tests/Feature/LoginImprovementsTest.php#L12-L395)
- [tests/Feature/Auth/AuthenticationTest.php:11-63](file://tests/Feature/Auth/AuthenticationTest.php#L11-L63)
- [app/Http/Controllers/Auth/AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [app/Http/Requests/Auth/LoginRequest.php](file://app/Http/Requests/Auth/LoginRequest.php)

### Password Management and Email Verification
End-to-end flows for password reset, password update, and email verification are covered with notification faking and event assertions.

```mermaid
sequenceDiagram
participant U as "User"
participant F as "Forgot Password"
participant R as "Reset Password"
participant E as "Email Verification"
U->>F : Request reset link
F-->>U : Link sent (notification)
U->>R : Submit new password with token
R-->>U : Redirect to login
U->>E : Visit verification route
E-->>U : Verified and redirected
```

**Diagram sources**
- [tests/Feature/Auth/PasswordResetTest.php:13-60](file://tests/Feature/Auth/PasswordResetTest.php#L13-L60)
- [tests/Feature/Auth/PasswordUpdateTest.php:6-40](file://tests/Feature/Auth/PasswordUpdateTest.php#L6-L40)
- [tests/Feature/Auth/EmailVerificationTest.php:16-31](file://tests/Feature/Auth/EmailVerificationTest.php#L16-L31)

**Section sources**
- [tests/Feature/Auth/PasswordResetTest.php:13-60](file://tests/Feature/Auth/PasswordResetTest.php#L13-L60)
- [tests/Feature/Auth/PasswordUpdateTest.php:6-40](file://tests/Feature/Auth/PasswordUpdateTest.php#L6-L40)
- [tests/Feature/Auth/EmailVerificationTest.php:16-31](file://tests/Feature/Auth/EmailVerificationTest.php#L16-L31)

### Profile Management
Profile updates, email verification status preservation, and account deletion with password confirmation are tested.

```mermaid
sequenceDiagram
participant U as "User"
participant PC as "ProfileController"
participant DB as "Database"
U->>PC : PATCH /profile (name, email)
PC->>DB : Update user record
DB-->>PC : Updated
PC-->>U : Redirect with no errors
U->>PC : DELETE /profile (password)
PC->>DB : Soft/hard delete
DB-->>PC : Deleted
PC-->>U : Redirect home, guest
```

**Diagram sources**
- [tests/Feature/ProfileTest.php:15-68](file://tests/Feature/ProfileTest.php#L15-L68)
- [app/Http/Controllers/ProfileController.php](file://app/Http/Controllers/ProfileController.php)

**Section sources**
- [tests/Feature/ProfileTest.php:15-86](file://tests/Feature/ProfileTest.php#L15-L86)
- [app/Http/Controllers/ProfileController.php](file://app/Http/Controllers/ProfileController.php)

### User Management (Admin)
Livewire-based admin user and OPD management is comprehensively tested for authorization, tab switching, search/filtering, pagination, delete actions, and feedback messaging. Policy enforcement prevents self-deletion and protects linked records.

```mermaid
sequenceDiagram
participant Admin as "Super Admin"
participant MW as "ManageUsers (Livewire)"
participant UC as "UserController"
participant Pol as "UserPolicy"
participant DB as "Database"
Admin->>MW : Load component
MW->>Pol : authorize('view', Users)
Pol-->>MW : Allowed
Admin->>MW : Search/filter users
MW->>DB : Paginated query
Admin->>MW : Confirm delete user
MW->>Pol : authorize('delete', target)
Pol-->>MW : Denied if self
MW->>UC : Delete action
UC->>DB : Remove user
DB-->>UC : Deleted
UC-->>MW : Feedback success/error
```

**Diagram sources**
- [tests/Feature/ManageUsersTest.php:21-257](file://tests/Feature/ManageUsersTest.php#L21-L257)
- [app/Livewire/Admin/ManageUsers.php](file://app/Livewire/Admin/ManageUsers.php)
- [app/Http/Controllers/UserController.php](file://app/Http/Controllers/UserController.php)
- [app/Policies/UserPolicy.php](file://app/Policies/UserPolicy.php)

**Section sources**
- [tests/Feature/ManageUsersTest.php:21-479](file://tests/Feature/ManageUsersTest.php#L21-L479)
- [app/Livewire/Admin/ManageUsers.php](file://app/Livewire/Admin/ManageUsers.php)
- [app/Http/Controllers/UserController.php](file://app/Http/Controllers/UserController.php)
- [app/Policies/UserPolicy.php](file://app/Policies/UserPolicy.php)

### Portal and Innovation Discovery
Portal functionality tests validate OPD dropdown rendering, filter reset, multi-filter logic, empty states, hero statistics, accessibility attributes, and role-based access to dashboards.

```mermaid
sequenceDiagram
participant Pub as "Public User"
participant PI as "PortalInovasi (Livewire)"
participant PC as "PortalController"
participant DB as "Database"
Pub->>PC : GET /
PC-->>Pub : Render homepage with stats
Pub->>PI : Load portal component
PI->>DB : Fetch approved innovations (filtered)
DB-->>PI : Results
PI-->>Pub : Render cards and filters
```

**Diagram sources**
- [tests/Feature/PortalInovasiTest.php:188-252](file://tests/Feature/PortalInovasiTest.php#L188-L252)
- [app/Livewire/PortalInovasi.php](file://app/Livewire/PortalInovasi.php)
- [app/Http/Controllers/PortalController.php](file://app/Http/Controllers/PortalController.php)

**Section sources**
- [tests/Feature/PortalInovasiTest.php:188-366](file://tests/Feature/PortalInovasiTest.php#L188-L366)
- [app/Livewire/PortalInovasi.php](file://app/Livewire/PortalInovasi.php)
- [app/Http/Controllers/PortalController.php](file://app/Http/Controllers/PortalController.php)

### Authorization Policies
Authorization tests validate forbidden access for regular users to admin pages and confirm allowed access for super admins. Policy enforcement is exercised during delete operations and component rendering.

```mermaid
flowchart TD
Start(["Access Attempt"]) --> CheckRole["Check User Role"]
CheckRole --> IsAdmin{"Is Super Admin?"}
IsAdmin --> |Yes| Allow["Allow Access"]
IsAdmin --> |No| Deny["Return 403 Forbidden"]
Allow --> End(["Proceed"])
Deny --> End
```

**Diagram sources**
- [tests/Feature/ManageUsersTest.php:21-35](file://tests/Feature/ManageUsersTest.php#L21-L35)
- [tests/Feature/PortalInovasiTest.php:321-335](file://tests/Feature/PortalInovasiTest.php#L321-L335)
- [app/Policies/UserPolicy.php](file://app/Policies/UserPolicy.php)

**Section sources**
- [tests/Feature/ManageUsersTest.php:21-35](file://tests/Feature/ManageUsersTest.php#L21-L35)
- [tests/Feature/PortalInovasiTest.php:321-335](file://tests/Feature/PortalInovasiTest.php#L321-L335)
- [app/Policies/UserPolicy.php](file://app/Policies/UserPolicy.php)

## Dependency Analysis
PestPHP and Laravel testing plugins are declared in composer.json, enabling Pest’s expressive syntax and Laravel-specific testing traits. The phpunit.xml defines test suites and environment variables for the testing environment.

```mermaid
graph LR
Composer["composer.json"] --> PestDep["pestphp/pest"]
Composer --> LaravelPlugin["pestphp/pest-plugin-laravel"]
PestDep --> PestCfg["tests/Pest.php"]
LaravelPlugin --> PestCfg
PestCfg --> Suites["phpunit.xml Suites"]
```

**Diagram sources**
- [composer.json:33-34](file://composer.json#L33-L34)
- [tests/Pest.php:14-16](file://tests/Pest.php#L14-L16)
- [phpunit.xml:7-13](file://phpunit.xml#L7-L13)

**Section sources**
- [composer.json:33-34](file://composer.json#L33-L34)
- [tests/Pest.php:14-16](file://tests/Pest.php#L14-L16)
- [phpunit.xml:7-13](file://phpunit.xml#L7-L13)

## Performance Considerations
- Use database refresh sparingly; group related tests to minimize teardown/rebuild overhead.
- Prefer factory seeding for deterministic datasets and avoid heavy fixture loading.
- Leverage Pest’s concise assertions to reduce assertion overhead.
- Keep Livewire component tests focused on UI state transitions and minimal backend calls.
- Use environment variables to disable non-essential services (cache, queues, telescope) during tests.

## Security and Compliance Testing
- Authentication: Validate CAPTCHA, rate limiting, session and CSRF regeneration, and activity logging.
- Authorization: Enforce policy checks for sensitive operations (delete, view admin pages).
- Email verification: Ensure unverified users are blocked from login and verification links are signed and time-bound.
- Password management: Confirm password confirmation for destructive actions and enforce minimum length requirements.
- Data integrity: Assert database changes for login timestamps/IPs and activity logs.

## Troubleshooting Guide
Common issues and resolutions:
- Database state leakage: Ensure tests use the RefreshDatabase trait via Pest configuration and avoid long-lived state between tests.
- Session/CAPTCHA mismatches: Verify session data is seeded before posting to login endpoints.
- Livewire component failures: Use Livewire::actingAs and assert component state transitions and HTML presence.
- Policy denials: Confirm roles and ownership before invoking protected actions; assert feedback messages for graceful error handling.
- Environment variables: Confirm APP_ENV and DB_* variables are set correctly for the testing environment.

**Section sources**
- [tests/Pest.php:14-16](file://tests/Pest.php#L14-L16)
- [phpunit.xml:20-37](file://phpunit.xml#L20-L37)
- [tests/Feature/ManageUsersTest.php:245-257](file://tests/Feature/ManageUsersTest.php#L245-L257)

## Conclusion
INOTEKDA’s testing strategy centers on PestPHP’s expressive DSL, Laravel’s robust testing facilities, and domain-focused feature tests. The suite validates critical user journeys, security controls, authorization, and UI interactions. By adhering to the outlined best practices and leveraging the provided automation and configuration, teams can maintain high-quality, reliable software delivery.

## Appendices

### Writing New Tests
- Place Feature tests under tests/Feature and use Pest’s test()/it() functions.
- Use factories to create deterministic models and seed session data when needed.
- Validate redirects, authorization, and database changes with targeted assertions.
- For Livewire components, use Livewire::actingAs and assert component state and rendered content.

**Section sources**
- [tests/Pest.php:14-16](file://tests/Pest.php#L14-L16)
- [database/factories/UserFactory.php](file://database/factories/UserFactory.php)

### Test Automation and CI
- Run tests locally via the project script: npm script “test” executes Laravel’s test command.
- Configure CI to install dependencies, prepare the database, and execute phpunit with the defined suites.

**Section sources**
- [composer.json:68-71](file://composer.json#L68-L71)
- [phpunit.xml:7-13](file://phpunit.xml#L7-L13)

### Quality Metrics
- Maintain high coverage across critical flows: authentication, authorization, profile management, admin operations, and portal features.
- Track flakiness by isolating external dependencies (notifications, URLs) using fakes/stubs.
- Monitor test duration and refactor slow tests by reducing database writes and using lightweight assertions.

### Debugging Test Failures
- Enable verbose output and review assertion messages.
- Temporarily dump session state, request payloads, and database snapshots.
- Use Pest’s built-in helpers and Laravel’s testing assertions to narrow down failures.