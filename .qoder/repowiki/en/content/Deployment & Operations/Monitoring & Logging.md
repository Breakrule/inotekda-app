# Monitoring & Logging

<cite>
**Referenced Files in This Document**
- [logging.php](file://config/logging.php)
- [activitylog.php](file://config/activitylog.php)
- [2025_09_18_032933_create_activity_log_table.php](file://database/migrations/2025_09_18_032933_create_activity_log_table.php)
- [ActivityLogController.php](file://app/Http/Controllers/Admin/ActivityLogController.php)
- [index.blade.php](file://resources/views/admin/activity-logs/index.blade.php)
- [AuthenticatedSessionController.php](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php)
- [web.php](file://routes/web.php)
- [LoginImprovementsTest.php](file://tests/Feature/LoginImprovementsTest.php)
- [database.php](file://config/database.php)
- [AppSetting.php](file://app/Models/AppSetting.php)
- [composer.lock](file://composer.lock)
</cite>

## Table of Contents
1. [Introduction](#introduction)
2. [Project Structure](#project-structure)
3. [Core Components](#core-components)
4. [Architecture Overview](#architecture-overview)
5. [Detailed Component Analysis](#detailed-component-analysis)
6. [Dependency Analysis](#dependency-analysis)
7. [Performance Considerations](#performance-considerations)
8. [Troubleshooting Guide](#troubleshooting-guide)
9. [Conclusion](#conclusion)
10. [Appendices](#appendices)

## Introduction
This document describes monitoring and logging for INOTEKDA operations. It covers Laravel logging configuration, log rotation strategies, centralized logging setup, activity logging for audit trails, user actions tracking, system events monitoring, performance monitoring integration points, database query logging, application metrics collection, alerting mechanisms, log analysis procedures, troubleshooting workflows, security event logging, compliance requirements, and log retention policies.

## Project Structure
INOTEKDA leverages Laravel’s logging subsystem and the spatie/activitylog package for activity auditing. Logging is configured centrally, while activity logs are persisted to a dedicated database table and surfaced in an administrative view. Authentication flows are instrumented to record login/logout events.

```mermaid
graph TB
subgraph "Application"
CfgLogging["config/logging.php"]
CfgActivity["config/activitylog.php"]
CtrlAuth["app/Http/Controllers/Auth/AuthenticatedSessionController.php"]
CtrlActivity["app/Http/Controllers/Admin/ActivityLogController.php"]
ViewActivity["resources/views/admin/activity-logs/index.blade.php"]
RouteWeb["routes/web.php"]
MigActivity["database/migrations/*_create_activity_log_table.php"]
DB["Database"]
end
CfgLogging --> DB
CfgActivity --> DB
CtrlAuth --> DB
CtrlActivity --> DB
ViewActivity --> CtrlActivity
RouteWeb --> CtrlActivity
RouteWeb --> CtrlAuth
MigActivity --> DB
```

**Diagram sources**
- [logging.php:53-130](file://config/logging.php#L53-L130)
- [activitylog.php:3-52](file://config/activitylog.php#L3-L52)
- [AuthenticatedSessionController.php:54-80](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L54-L80)
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [index.blade.php:1-79](file://resources/views/admin/activity-logs/index.blade.php#L1-L79)
- [web.php:70-76](file://routes/web.php#L70-L76)
- [2025_09_18_032933_create_activity_log_table.php:11-25](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L11-L25)

**Section sources**
- [logging.php:1-133](file://config/logging.php#L1-L133)
- [activitylog.php:1-53](file://config/activitylog.php#L1-L53)
- [2025_09_18_032933_create_activity_log_table.php:1-35](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L1-L35)
- [AuthenticatedSessionController.php:1-91](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L1-L91)
- [ActivityLogController.php:1-28](file://app/Http/Controllers/Admin/ActivityLogController.php#L1-L28)
- [index.blade.php:1-79](file://resources/views/admin/activity-logs/index.blade.php#L1-L79)
- [web.php:1-109](file://routes/web.php#L1-L109)

## Core Components
- Laravel Logging Configuration: Defines default channel, deprecation channel, and multiple channels including stack, single, daily, slack, papertrail, stderr, syslog, errorlog, null, and emergency. Supports environment-driven levels and handlers.
- Activity Logging: Package-based audit trail persisted to a dedicated database table with configurable retention and default log name.
- Authentication Instrumentation: Login and logout events are recorded with contextual properties (IP, user agent).
- Administrative Audit UI: Paginated listing of activity logs with a “Clear All Logs” action.

**Section sources**
- [logging.php:21-130](file://config/logging.php#L21-L130)
- [activitylog.php:8-52](file://config/activitylog.php#L8-L52)
- [AuthenticatedSessionController.php:54-80](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L54-L80)
- [ActivityLogController.php:10-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L27)
- [index.blade.php:8-22](file://resources/views/admin/activity-logs/index.blade.php#L8-L22)

## Architecture Overview
The logging architecture integrates Laravel’s Monolog-based channels with optional centralized sinks (Papertrail, Slack). Activity logs are stored in a relational table and exposed via an admin controller and Blade view. Authentication requests trigger activity entries.

```mermaid
sequenceDiagram
participant U as "User"
participant R as "Routes/web.php"
participant C as "AuthenticatedSessionController"
participant DB as "Database"
participant AC as "ActivityLogController"
participant V as "admin/activity-logs/index.blade.php"
U->>R : "POST /login"
R->>C : "store(LoginRequest)"
C->>DB : "Verify credentials and update last_login_*"
C->>DB : "activity() : User logged in successfully (+properties)"
C-->>U : "Redirect"
U->>R : "GET /admin/activity-logs"
R->>AC : "index()"
AC->>DB : "select latest Activity with causer/subject"
AC-->>V : "render paginated list"
```

**Diagram sources**
- [web.php:54-62](file://routes/web.php#L54-L62)
- [AuthenticatedSessionController.php:30-70](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L30-L70)
- [ActivityLogController.php:10-15](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L15)
- [index.blade.php:44-67](file://resources/views/admin/activity-logs/index.blade.php#L44-L67)

## Detailed Component Analysis

### Laravel Logging Configuration
- Default channel selection is environment-driven and supports stacking multiple channels.
- Daily rotation is configurable with retention window.
- Centralized sinks include Slack and Papertrail via Monolog handlers.
- STDERR and syslog/errorlog handlers enable container/syslog integration.
- Deprecations channel is configurable with optional stack traces.

Operational guidance:
- Use the stack channel to combine file and syslog outputs for local and centralized logging.
- Configure LOG_LEVEL to control verbosity per environment.
- For production, prefer daily rotation with appropriate LOG_DAILY_DAYS and centralize with Papertrail or Slack.

**Section sources**
- [logging.php:21-130](file://config/logging.php#L21-L130)

### Log Rotation Strategies
- Daily channel rotates logs by day with configurable retention window.
- Single channel writes continuously; use external log rotators (e.g., logrotate) for size-based rotation.
- Emergency channel ensures persistence during critical failures.

Best practices:
- Align retention with compliance requirements (e.g., 90–365 days).
- Archive rotated logs off-instance for long-term retention.
- Monitor disk usage and alert on low space.

**Section sources**
- [logging.php:68-74](file://config/logging.php#L68-L74)

### Centralized Logging Setup
- Papertrail handler configured via environment variables for TLS delivery.
- Slack handler configured via webhook URL for critical alerts.
- STDERR and syslog handlers integrate with container orchestration and system logging daemons.

Implementation tips:
- Define PAPERTRAIL_URL, PAPERTRAIL_PORT, LOG_SLACK_WEBHOOK_URL in environment.
- Validate connectivity and credentials for remote sinks.
- Use structured formatting processors where applicable.

**Section sources**
- [logging.php:85-95](file://config/logging.php#L85-L95)
- [logging.php:76-83](file://config/logging.php#L76-L83)
- [logging.php:97-106](file://config/logging.php#L97-L106)
- [logging.php:108-119](file://config/logging.php#L108-L119)

### Activity Logging Implementation
- Enabled/disabled via ACTIVITY_LOGGER_ENABLED.
- Retention period set to 365 days by default.
- Default log name and database connection are configurable.
- Migration creates a normalized table with polymorphic causer/subject and JSON properties.

Audit coverage:
- Authentication events (login/logout) are captured with IP and user agent.
- Admins can purge all activity records via a dedicated endpoint.

**Section sources**
- [activitylog.php:8-52](file://config/activitylog.php#L8-L52)
- [2025_09_18_032933_create_activity_log_table.php:11-25](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L11-L25)
- [AuthenticatedSessionController.php:54-80](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L54-L80)
- [ActivityLogController.php:20-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L20-L27)

### Administrative Audit Trail UI
- Paginated listing of recent activities with description, actor (causer), and timestamp.
- “Clear All Logs” action authorized for administrators.

Security note:
- Ensure only authorized roles can access admin routes and clear logs.

**Section sources**
- [ActivityLogController.php:10-15](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L15)
- [index.blade.php:28-74](file://resources/views/admin/activity-logs/index.blade.php#L28-L74)
- [web.php:70-76](file://routes/web.php#L70-L76)

### Authentication Security Events
- On successful login, activity is recorded with IP and user agent.
- On logout, activity is recorded.
- Tests assert presence of login/out entries in the activity log.

Compliance alignment:
- Captures identity, time, and device attributes for auditability.

**Section sources**
- [AuthenticatedSessionController.php:54-80](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L54-L80)
- [LoginImprovementsTest.php:306-323](file://tests/Feature/LoginImprovementsTest.php#L306-L323)

### Database Connectivity and Metrics
- Database connections configured for SQLite, MySQL/MariaDB, PostgreSQL, and SQL Server.
- Redis client and options configured for caching and session backends.

Metrics and tracing:
- Integrate database query logging via framework instrumentation.
- Track slow queries and connection pool saturation.
- Use Redis INFO and metrics for cache health.

**Section sources**
- [database.php:34-113](file://config/database.php#L34-L113)
- [database.php:144-171](file://config/database.php#L144-L171)

### Application Settings for Monitoring
- AppSetting model supports storing and retrieving key/value pairs.
- Can be used to toggle monitoring-related flags or store metric endpoints.

**Section sources**
- [AppSetting.php:14-29](file://app/Models/AppSetting.php#L14-L29)

### External Dependencies for Monitoring
- Composer lists Monolog and numerous handlers suggesting support for centralized sinks (e.g., Elasticsearch, Graylog, Rollbar, AMQP, MongoDB).
- Use these handlers to forward logs to SIEM or log aggregation platforms.

**Section sources**
- [composer.lock:3374-3394](file://composer.lock#L3374-L3394)

## Dependency Analysis
```mermaid
graph LR
AuthCtrl["AuthenticatedSessionController.php"] --> ActivityHelper["activity() helper"]
ActivityHelper --> ActivityModel["Spatie Activity Model"]
ActivityModel --> ActivityTable["activity_log table"]
ActivityCtrl["ActivityLogController.php"] --> ActivityModel
ActivityView["admin/activity-logs/index.blade.php"] --> ActivityCtrl
LoggingCfg["config/logging.php"] --> Monolog["Monolog Handlers"]
Monolog --> Syslog["syslog"]
Monolog --> Stderr["stderr"]
Monolog --> Papertrail["papertrail"]
Monolog --> Slack["slack"]
DBConn["config/database.php"] --> DB["Database"]
```

**Diagram sources**
- [AuthenticatedSessionController.php:54-80](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L54-L80)
- [activitylog.php:38-38](file://config/activitylog.php#L38-L38)
- [2025_09_18_032933_create_activity_log_table.php:11-25](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L11-L25)
- [ActivityLogController.php:10-15](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L15)
- [index.blade.php:44-67](file://resources/views/admin/activity-logs/index.blade.php#L44-L67)
- [logging.php:53-130](file://config/logging.php#L53-L130)
- [database.php:34-113](file://config/database.php#L34-L113)

**Section sources**
- [AuthenticatedSessionController.php:54-80](file://app/Http/Controllers/Auth/AuthenticatedSessionController.php#L54-L80)
- [ActivityLogController.php:10-15](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L15)
- [logging.php:53-130](file://config/logging.php#L53-L130)
- [database.php:34-113](file://config/database.php#L34-L113)

## Performance Considerations
- Prefer daily rotation with moderate retention to balance disk usage and audit needs.
- Use stack channels to offload high-volume logs to syslog/Papertrail while keeping local archives.
- For heavy traffic, consider rate-limiting non-critical logs and consolidating noisy subsystems.
- Monitor database growth for activity_log and prune according to policy.

[No sources needed since this section provides general guidance]

## Troubleshooting Guide
Common scenarios and resolutions:
- Logs not appearing in syslog/Papertrail:
  - Verify LOG_CHANNEL and LOG_* environment variables.
  - Confirm network connectivity and credentials for remote sinks.
- Activity logs missing:
  - Ensure ACTIVITY_LOGGER_ENABLED=true and migration applied.
  - Check that activity() calls occur in controllers or middleware.
- Admin audit UI empty:
  - Confirm pagination and filters; verify database connectivity.
- Disk pressure from logs:
  - Reduce retention or switch to centralized logging; archive old files.

**Section sources**
- [logging.php:21-130](file://config/logging.php#L21-L130)
- [activitylog.php:8-52](file://config/activitylog.php#L8-L52)
- [2025_09_18_032933_create_activity_log_table.php:11-25](file://database/migrations/2025_09_18_032933_create_activity_log_table.php#L11-L25)
- [ActivityLogController.php:10-15](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L15)

## Conclusion
INOTEKDA employs a robust, layered logging strategy combining Laravel’s built-in Monolog channels, optional centralized sinks, and a dedicated activity audit trail. Authentication flows are instrumented for security and compliance, while administrative dashboards enable oversight. By tuning rotation, retention, and alerting, operators can maintain observability, meet legal and regulatory obligations, and troubleshoot efficiently.

[No sources needed since this section summarizes without analyzing specific files]

## Appendices

### Alerting Mechanisms
- Slack channel for critical events (LOG_LEVEL critical).
- Papertrail for searchable, long-term retention and alerting rules.
- Syslog/stderr for integration with SIEM and log aggregators.

**Section sources**
- [logging.php:76-83](file://config/logging.php#L76-L83)
- [logging.php:85-95](file://config/logging.php#L85-L95)
- [logging.php:108-119](file://config/logging.php#L108-L119)
- [logging.php:97-106](file://config/logging.php#L97-L106)

### Log Analysis Procedures
- Use Papertrail or syslog destinations for search and filtering by user, IP, and timestamp.
- Export activity logs from the admin UI for periodic reviews.
- Correlate authentication events with system errors for incident analysis.

**Section sources**
- [index.blade.php:44-67](file://resources/views/admin/activity-logs/index.blade.php#L44-L67)
- [ActivityLogController.php:10-15](file://app/Http/Controllers/Admin/ActivityLogController.php#L10-L15)

### Compliance and Retention
- Activity logs retained for 365 days by default; adjust via configuration.
- Maintain immutable archives for legal holds; enforce deletion policies via admin interface.
- Record sensitive attributes (IP, user agent) only as necessary for investigations.

**Section sources**
- [activitylog.php:14-14](file://config/activitylog.php#L14-L14)
- [ActivityLogController.php:20-27](file://app/Http/Controllers/Admin/ActivityLogController.php#L20-L27)

### Database Query Logging and Metrics
- Enable query logging in the database configuration for development and diagnostics.
- Track slow queries and connection counts; monitor Redis metrics for cache health.

**Section sources**
- [database.php:34-113](file://config/database.php#L34-L113)
- [database.php:144-171](file://config/database.php#L144-L171)