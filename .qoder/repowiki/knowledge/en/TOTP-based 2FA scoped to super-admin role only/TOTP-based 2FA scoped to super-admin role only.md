---
kind: design
name: TOTP-based 2FA scoped to super-admin role only
source: session
category: adr
---

# TOTP-based 2FA scoped to super-admin role only

_Source: coding plans from commit period 8277ef2 → df63ea3 — records intent at planning time; the implementation may lag or differ._

**Status:** accepted

## Context
The application needed a second factor for privileged accounts without disrupting the existing login flow for regular users. A full-site 2FA rollout would have required changes across every user-facing route and view, plus migration of all existing accounts.

## Decision drivers
- minimize blast radius on existing users
- protect privileged accounts first
- avoid changing the standard login UX

## Considered options
- **Site-wide TOTP for all users** _(rejected)_ — pros: uniform security posture; single codebase path; cons: requires migrating every user account; breaks current login UX for non-privileged users; higher rollout risk
- **Role-scoped TOTP (super-admin only) with two-step login** — pros: zero impact on regular users; can be enabled per-account; simple session-based challenge redirect after password auth; cons: two different login paths to maintain; secret must be stored encrypted in DB

## Decision
Implement Google Authenticator-style TOTP exclusively for `super-admin` users via a two-step login: after password verification, the controller checks `hasTwoFactorEnabled()` and either verifies an inline 6-digit code or redirects to `/two-factor-challenge`. Regular users bypass this entirely.

## Consequences
Login flow now branches for super-admins with 2FA enabled, requiring both the standard `AuthenticatedSessionController::store` and new `showTwoFactorChallenge`/`verifyTwoFactor` endpoints. The secret is persisted encrypted in `users.two_factor_secret`, so backup/restore procedures must handle it. Future expansion to other roles requires adding role checks alongside the existing super-admin guard.